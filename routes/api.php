<?php

use Illuminate\Support\Facades\Route;
use SzymonBorowski\ServiceConfig\Http\Controllers\ConfigController;
use SzymonBorowski\ServiceConfig\Http\Controllers\ConfigDefinitionController;
use SzymonBorowski\ServiceConfig\Http\Controllers\ConfigOptionController;

Route::prefix('api/config')->group(function () {
    Route::get('/', [ConfigController::class, 'index']);
    Route::get('/{path}', [ConfigController::class, 'show'])->where('path', '[a-zA-Z0-9._-]+');
    Route::put('/{path}', [ConfigController::class, 'store'])->where('path', '[a-zA-Z0-9._-]+');
    Route::delete('/{path}', [ConfigController::class, 'destroy'])->where('path', '[a-zA-Z0-9._-]+');
});

Route::prefix('api/config-definitions')->group(function () {
    Route::get('/', [ConfigDefinitionController::class, 'index']);
    Route::get('/{path}', [ConfigDefinitionController::class, 'show'])->where('path', '[a-zA-Z0-9._-]+');
});

Route::prefix('api/config-options')->group(function () {
    Route::get('/{group}', [ConfigOptionController::class, 'index']);
    Route::post('/{group}', [ConfigOptionController::class, 'store']);
    Route::put('/{group}/{value}', [ConfigOptionController::class, 'update']);
    Route::delete('/{group}/{value}', [ConfigOptionController::class, 'destroy']);
});
