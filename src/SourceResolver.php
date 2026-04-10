<?php

namespace SzymonBorowski\ServiceConfig;

use InvalidArgumentException;
use SzymonBorowski\ServiceConfig\Contracts\SourceInterface;
use SzymonBorowski\ServiceConfig\Models\ConfigOption;

class SourceResolver
{
    public function resolve(?string $source): array
    {
        if ($source === null) {
            return [];
        }

        if (str_starts_with($source, 'option_group:')) {
            return $this->resolveFromDatabase(substr($source, 13));
        }

        return $this->resolveFromClass($source);
    }

    private function resolveFromDatabase(string $group): array
    {
        return ConfigOption::forGroup($group)
            ->active()
            ->orderBy('sort_order')
            ->get()
            ->map(fn (ConfigOption $option) => [
                'value' => $option->value,
                'label' => $option->label,
            ])
            ->all();
    }

    private function resolveFromClass(string $fqcn): array
    {
        $instance = app($fqcn);

        if (!$instance instanceof SourceInterface) {
            throw new InvalidArgumentException(
                "Source class {$fqcn} must implement " . SourceInterface::class
            );
        }

        return $instance->toOptionArray();
    }
}
