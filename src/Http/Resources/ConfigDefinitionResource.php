<?php

namespace SzymonBorowski\ServiceConfig\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConfigDefinitionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'path' => $this->path,
            'label' => $this->label,
            'backend_type' => $this->backend_type->value,
            'frontend_type' => $this->frontend_type->value,
            'source' => $this->source,
            'default_value' => $this->typed_default_value,
            'sort_order' => $this->sort_order,
            'validation_rules' => $this->validation_rules,
            'is_encrypted' => $this->is_encrypted,
            'options' => $this->whenLoaded('resolvedOptions', fn () => $this->resolvedOptions),
        ];
    }
}
