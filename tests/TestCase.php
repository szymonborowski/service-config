<?php

namespace SzymonBorowski\ServiceConfig\Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use SzymonBorowski\ServiceConfig\ServiceConfigServiceProvider;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            ServiceConfigServiceProvider::class,
        ];
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }
}
