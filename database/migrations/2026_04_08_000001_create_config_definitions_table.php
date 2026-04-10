<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('service-config.tables.definitions', 'config_definitions'), function (Blueprint $table) {
            $table->id();
            $table->string('path')->unique();
            $table->string('label');
            $table->string('backend_type', 20);
            $table->string('frontend_type', 20)->default('text');
            $table->string('source')->nullable();
            $table->text('default_value')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->json('validation_rules')->nullable();
            $table->boolean('is_encrypted')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('service-config.tables.definitions', 'config_definitions'));
    }
};
