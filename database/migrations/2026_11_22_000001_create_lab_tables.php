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
        Schema::create('lab_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('site_title', 120)->default('MyLabCore');
            $table->string('tagline', 255)->default('Self-Hosted Staging Lab & Service Command Center');
            $table->text('description')->nullable();
            $table->string('logo_path', 255)->nullable();
            $table->string('favicon_path', 255)->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });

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
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['visibility', 'is_active', 'sort_order']);
        });

        Schema::create('uptime_snapshots', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lab_app_id')->constrained('lab_apps')->cascadeOnDelete();
            $table->enum('status', ['up', 'down', 'maintenance', 'unknown'])->default('unknown');
            $table->integer('latency_ms')->nullable();
            $table->decimal('uptime_24h', 5, 2)->nullable();
            $table->timestamp('checked_at');
            $table->timestamps();

            $table->index(['lab_app_id', 'checked_at']);
        });

        Schema::create('tech_stacks', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 80)->unique();
            $table->enum('category', ['backend', 'frontend', 'database', 'devops_tools'])->default('backend');
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['category', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tech_stacks');
        Schema::dropIfExists('uptime_snapshots');
        Schema::dropIfExists('lab_apps');
        Schema::dropIfExists('lab_settings');
    }
};
