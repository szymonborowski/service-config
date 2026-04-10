<?php

namespace SzymonBorowski\ServiceConfig\Contracts;

use SzymonBorowski\ServiceConfig\Models\ConfigDefinition;
use SzymonBorowski\ServiceConfig\Models\ConfigValue;

interface ConfigRepositoryInterface
{
    public function get(string $path, mixed $default = null): mixed;

    public function set(string $path, mixed $value): ConfigValue;

    public function getDefinition(string $path): ?ConfigDefinition;

    public function all(): array;

    public function delete(string $path): bool;

    public function getOptions(string $path): array;

    public function getWithMeta(string $path): ?array;
}
