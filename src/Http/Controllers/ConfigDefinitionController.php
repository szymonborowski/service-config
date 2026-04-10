<?php

namespace SzymonBorowski\ServiceConfig\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use SzymonBorowski\ServiceConfig\Contracts\ConfigRepositoryInterface;
use SzymonBorowski\ServiceConfig\Http\Resources\ConfigDefinitionResource;
use SzymonBorowski\ServiceConfig\Models\ConfigDefinition;
use SzymonBorowski\ServiceConfig\SourceResolver;

class ConfigDefinitionController extends Controller
{
    public function __construct(
        private readonly SourceResolver $sourceResolver,
    ) {}

    public function index(): JsonResponse
    {
        $definitions = ConfigDefinition::orderBy('sort_order')->get();

        return response()->json(ConfigDefinitionResource::collection($definitions));
    }

    public function show(string $path): JsonResponse
    {
        $path = str_replace('.', '/', $path);

        $definition = ConfigDefinition::where('path', $path)->first();

        if (!$definition) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $definition->resolvedOptions = $definition->frontend_type->hasOptions()
            ? $this->sourceResolver->resolve($definition->source)
            : [];

        return response()->json(new ConfigDefinitionResource($definition));
    }
}
