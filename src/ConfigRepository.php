<?php

namespace SzymonBorowski\ServiceConfig;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use SzymonBorowski\ServiceConfig\Contracts\ConfigRepositoryInterface;
use SzymonBorowski\ServiceConfig\Enums\FrontendType;
use SzymonBorowski\ServiceConfig\Models\ConfigDefinition;
use SzymonBorowski\ServiceConfig\Models\ConfigValue;

class ConfigRepository implements ConfigRepositoryInterface
{
    public function __construct(
        private readonly SourceResolver $sourceResolver,
    ) {}

    public function get(string $path, mixed $default = null): mixed
    {
        $configValue = ConfigValue::where('path', $path)->first();

        if ($configValue) {
            return $configValue->typed_value;
        }

        $definition = ConfigDefinition::where('path', $path)->first();

        if ($definition) {
            return $definition->typed_default_value ?? $default;
        }

        return $default;
    }

    public function set(string $path, mixed $value): ConfigValue
    {
        $definition = ConfigDefinition::where('path', $path)->firstOrFail();

        $this->validate($definition, $value);

        $storedValue = $this->prepareForStorage($definition, $value);

        return ConfigValue::updateOrCreate(
            ['definition_id' => $definition->id, 'path' => $path],
            ['value' => $storedValue],
        );
    }

    public function getDefinition(string $path): ?ConfigDefinition
    {
        return ConfigDefinition::where('path', $path)->first();
    }

    public function all(): array
    {
        $definitions = ConfigDefinition::with('value')
            ->orderBy('sort_order')
            ->get();

        $result = [];

        foreach ($definitions as $definition) {
            $result[$definition->path] = $definition->value
                ? $definition->value->typed_value
                : $definition->typed_default_value;
        }

        return $result;
    }

    public function delete(string $path): bool
    {
        return (bool) ConfigValue::where('path', $path)->delete();
    }

    public function getOptions(string $path): array
    {
        $definition = ConfigDefinition::where('path', $path)->first();

        if (!$definition || !$definition->frontend_type->hasOptions()) {
            return [];
        }

        return $this->sourceResolver->resolve($definition->source);
    }

    public function getWithMeta(string $path): ?array
    {
        $definition = ConfigDefinition::with('value')
            ->where('path', $path)
            ->first();

        if (!$definition) {
            return null;
        }

        $value = $definition->value
            ? $definition->value->typed_value
            : $definition->typed_default_value;

        $options = $definition->frontend_type->hasOptions()
            ? $this->sourceResolver->resolve($definition->source)
            : [];

        return [
            'value' => $value,
            'definition' => $definition,
            'options' => $options,
        ];
    }

    private function validate(ConfigDefinition $definition, mixed $value): void
    {
        $rules = $definition->validation_rules ?? [];

        if (!empty($rules)) {
            $validator = Validator::make(
                ['value' => $value],
                ['value' => $rules],
            );

            if ($validator->fails()) {
                throw new ValidationException($validator);
            }
        }

        if ($definition->frontend_type->hasOptions()) {
            $this->validateAgainstOptions($definition, $value);
        }
    }

    private function validateAgainstOptions(ConfigDefinition $definition, mixed $value): void
    {
        $options = $this->sourceResolver->resolve($definition->source);
        $allowedValues = array_column($options, 'value');

        $valuesToCheck = is_array($value) ? $value : [$value];

        foreach ($valuesToCheck as $v) {
            if (!in_array((string) $v, $allowedValues, true)) {
                throw ValidationException::withMessages([
                    'value' => "The value '{$v}' is not a valid option.",
                ]);
            }
        }
    }

    private function prepareForStorage(ConfigDefinition $definition, mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($definition->frontend_type === FrontendType::Multiselect && is_array($value)) {
            return implode(',', $value);
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        return (string) $value;
    }
}
