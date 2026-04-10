<?php

namespace SzymonBorowski\ServiceConfig\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ConfigOption extends Model
{
    protected $guarded = [];

    public function getTable(): string
    {
        return config('service-config.tables.options', 'config_options');
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeForGroup(Builder $query, string $group): Builder
    {
        return $query->where('option_group', $group);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
