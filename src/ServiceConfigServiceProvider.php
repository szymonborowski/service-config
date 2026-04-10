<?php

namespace SzymonBorowski\ServiceConfig;

use Illuminate\Support\ServiceProvider;
use SzymonBorowski\ServiceConfig\Contracts\ConfigRepositoryInterface;

class ServiceConfigServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/service-config.php', 'service-config');

        $this->app->singleton(SourceResolver::class);

        $this->app->singleton(ConfigRepositoryInterface::class, ConfigRepository::class);
    }

    public function boot(): void
    {
        $this->publishesMigrations([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ]);

        $this->publishes([
            __DIR__ . '/../config/service-config.php' => config_path('service-config.php'),
        ], 'service-config');

        $this->loadRoutesFrom(__DIR__ . '/../routes/api.php');
    }
}
