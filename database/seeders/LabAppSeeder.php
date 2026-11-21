<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\LabApp;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LabAppSeeder extends Seeder
{
    /**
     * Seed the initial staging and lab applications idempotently.
     */
    public function run(): void
    {
        $apps = [
            [
                'slug' => 'kilat',
                'name' => 'Kilat AI',
                'url' => 'https://kilat.mylabcore.com/',
                'category' => 'public_demo',
                'visibility' => 'public',
                'access_passcode' => null,
                'description' => 'AI prompt engineering and workflow generation platform.',
                'tech_stack' => ['Laravel', 'Livewire', 'MySQL', 'Docker'],
                'uptime_kuma_monitor_id' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'slug' => 'portfolio',
                'name' => 'Nizar Portfolio',
                'url' => 'https://nizarkhan.dev/',
                'category' => 'public_demo',
                'visibility' => 'public',
                'access_passcode' => null,
                'description' => 'Personal developer portfolio and case study showcase.',
                'tech_stack' => ['Laravel', 'Livewire', 'Tailwind CSS', 'Docker'],
                'uptime_kuma_monitor_id' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'slug' => 'lppkn-staging',
                'name' => 'LPPKN Staging',
                'url' => 'https://lppkn.mylabcore.com/',
                'category' => 'client_staging',
                'visibility' => 'client_private',
                'access_passcode' => Hash::make('lppkn-demo'),
                'description' => 'Passcode-protected client staging environment.',
                'tech_stack' => ['Laravel', 'MySQL', 'Cloudflare Tunnel'],
                'uptime_kuma_monitor_id' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'slug' => 'uptime-kuma',
                'name' => 'Uptime Kuma',
                'url' => 'https://uptime.mylabcore.com/status',
                'category' => 'internal_tool',
                'visibility' => 'public',
                'access_passcode' => null,
                'description' => 'Real-time service monitoring and public status page.',
                'tech_stack' => ['Uptime Kuma', 'Docker'],
                'uptime_kuma_monitor_id' => null,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'slug' => 'bentopdf',
                'name' => 'BentoPDF',
                'url' => 'https://bentopdf.mylabcore.com/',
                'category' => 'internal_tool',
                'visibility' => 'internal',
                'access_passcode' => null,
                'description' => 'Self-hosted PDF toolkit for merging, splitting, and editing.',
                'tech_stack' => ['BentoPDF', 'Docker'],
                'uptime_kuma_monitor_id' => null,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'slug' => 'metube',
                'name' => 'MeTube',
                'url' => 'https://mt.mylabcore.com/',
                'category' => 'internal_tool',
                'visibility' => 'internal',
                'access_passcode' => null,
                'description' => 'Self-hosted media downloader utility.',
                'tech_stack' => ['MeTube', 'Docker'],
                'uptime_kuma_monitor_id' => null,
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($apps as $app) {
            $slug = $app['slug'];
            unset($app['slug']);

            LabApp::query()->updateOrCreate(
                ['slug' => $slug],
                $app,
            );
        }
    }
}
