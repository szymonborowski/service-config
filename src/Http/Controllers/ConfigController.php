<?php

namespace SzymonBorowski\ServiceConfig\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use SzymonBorowski\ServiceConfig\Contracts\ConfigRepositoryInterface;
use SzymonBorowski\ServiceConfig\Http\Requests\StoreConfigValueRequest;

class ConfigController extends Controller
{
    public function __construct(
        private readonly ConfigRepositoryInterface $config,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json($this->config->all());
    }

    public function show(string $path): JsonResponse
    {
        $path = $this->normalizePath($path);
        $meta = $this->config->getWithMeta($path);

        if ($meta === null) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json([
            'path' => $path,
            'value' => $meta['value'],
        ]);
    }

    public function store(StoreConfigValueRequest $request, string $path): JsonResponse
    {
        $path = $this->normalizePath($path);
        $configValue = $this->config->set($path, $request->validated('value'));

        return response()->json([
            'path' => $path,
            'value' => $configValue->typed_value,
        ], 201);
    }

    public function destroy(string $path): JsonResponse
    {
        $path = $this->normalizePath($path);
        $this->config->delete($path);

        return response()->json(null, 204);
    }

    private function normalizePath(string $path): string
    {
        return str_replace('.', '/', $path);
    }
}
