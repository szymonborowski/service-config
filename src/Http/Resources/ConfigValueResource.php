<?php

namespace SzymonBorowski\ServiceConfig\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConfigValueResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'path' => $this->path,
            'value' => $this->typed_value,
            'definition' => new ConfigDefinitionResource($this->whenLoaded('definition')),
            'updated_at' => $this->updated_at,
        ];
    }
}
