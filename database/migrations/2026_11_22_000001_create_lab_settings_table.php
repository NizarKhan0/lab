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
            $table->string('uptime_kuma_url', 255)->nullable();
            $table->string('uptime_kuma_slug', 80)->default('status');
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_settings');
    }
};
