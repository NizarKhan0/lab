<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\LabSetting;
use Illuminate\Database\Seeder;

class LabSettingSeeder extends Seeder
{
    /**
     * Seed the singleton lab settings record idempotently.
     */
    public function run(): void
    {
        LabSetting::query()->firstOrCreate(
            ['id' => 1],
            [
                'site_title' => 'MyLabCore',
                'tagline' => 'Self-Hosted Staging Lab & Service Command Center',
                'description' => 'Self-hosted staging hub, service directory, and live status portal.',
                'uptime_kuma_url' => null,
                'uptime_kuma_slug' => 'status',
            ],
        );
    }
}
