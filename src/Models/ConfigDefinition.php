<?php

namespace SzymonBorowski\ServiceConfig\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use SzymonBorowski\ServiceConfig\Enums\BackendType;
use SzymonBorowski\ServiceConfig\Enums\FrontendType;

class ConfigDefinition extends Model
{
    protected $guarded = [];

    public function getTable(): string
    {
        return config('service-config.tables.definitions', 'config_definitions');
    }

    protected function casts(): array
    {
        return [
            'backend_type' => BackendType::class,
            'frontend_type' => FrontendType::class,
            'validation_rules' => 'array',
            'is_encrypted' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function value(): HasOne
    {
        return $this->hasOne(ConfigValue::class, 'definition_id');
    }

    public function getTypedDefaultValueAttribute(): mixed
    {
        if ($this->default_value === null) {
            return null;
        }

        return $this->backend_type->cast($this->default_value);
    }
}
