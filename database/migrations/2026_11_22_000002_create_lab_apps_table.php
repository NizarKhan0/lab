<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lab_apps', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 80)->unique();
            $table->string('url', 255);
            $table->enum('category', ['public_demo', 'client_staging', 'internal_tool'])->default('public_demo');
            $table->enum('visibility', ['public', 'client_private', 'internal'])->default('public');
            $table->string('access_passcode', 255)->nullable();
            $table->text('description')->nullable();
            $table->json('tech_stack')->nullable();
            $table->string('uptime_kuma_monitor_id', 40)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['visibility', 'is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_apps');
    }
};
