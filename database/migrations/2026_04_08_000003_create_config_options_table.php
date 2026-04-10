<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('service-config.tables.options', 'config_options'), function (Blueprint $table) {
            $table->id();
            $table->string('option_group')->index();
            $table->string('value');
            $table->string('label');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['option_group', 'value']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('service-config.tables.options', 'config_options'));
    }
};
