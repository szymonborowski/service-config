<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('service-config.tables.values', 'config_values'), function (Blueprint $table) {
            $table->id();
            $table->foreignId('definition_id')
                ->constrained(config('service-config.tables.definitions', 'config_definitions'))
                ->cascadeOnDelete();
            $table->string('path')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('service-config.tables.values', 'config_values'));
    }
};
