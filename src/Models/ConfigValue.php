<?php

namespace SzymonBorowski\ServiceConfig\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConfigValue extends Model
{
    protected $guarded = [];

    public function getTable(): string
    {
        return config('service-config.tables.values', 'config_values');
    }

    public function definition(): BelongsTo
    {
        return $this->belongsTo(ConfigDefinition::class, 'definition_id');
    }

    public function getTypedValueAttribute(): mixed
    {
        if ($this->value === null) {
            return null;
        }

        $definition = $this->definition;

        if (!$definition) {
            return $this->value;
        }

        if ($definition->frontend_type === \SzymonBorowski\ServiceConfig\Enums\FrontendType::Multiselect) {
            return array_map(
                fn (string $v) => $definition->backend_type->cast(trim($v)),
                explode(',', $this->value),
            );
        }

        return $definition->backend_type->cast($this->value);
    }
}
