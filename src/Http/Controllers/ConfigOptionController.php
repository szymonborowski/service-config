<?php

namespace SzymonBorowski\ServiceConfig\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use SzymonBorowski\ServiceConfig\Http\Requests\StoreConfigOptionRequest;
use SzymonBorowski\ServiceConfig\Http\Resources\ConfigOptionResource;
use SzymonBorowski\ServiceConfig\Models\ConfigOption;

class ConfigOptionController extends Controller
{
    public function index(string $group): JsonResponse
    {
        $options = ConfigOption::forGroup($group)
            ->orderBy('sort_order')
            ->get();

        return response()->json(ConfigOptionResource::collection($options));
    }

    public function store(StoreConfigOptionRequest $request, string $group): JsonResponse
    {
        $option = ConfigOption::create([
            'option_group' => $group,
            ...$request->validated(),
        ]);

        return response()->json(new ConfigOptionResource($option), 201);
    }

    public function update(StoreConfigOptionRequest $request, string $group, string $value): JsonResponse
    {
        $option = ConfigOption::forGroup($group)
            ->where('value', $value)
            ->firstOrFail();

        $option->update($request->validated());

        return response()->json(new ConfigOptionResource($option));
    }

    public function destroy(string $group, string $value): JsonResponse
    {
        ConfigOption::forGroup($group)
            ->where('value', $value)
            ->delete();

        return response()->json(null, 204);
    }
}
