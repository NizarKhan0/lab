<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\LabApp;
use App\Models\LabSetting;
use App\Models\UptimeSnapshot;
use Illuminate\Support\Facades\Http;
use Throwable;

class HealthCheckService
{
    /**
     * Probe all active lab applications via direct HTTP requests and store snapshots.
     */
    public function checkAll(): int
    {
        $apps = LabApp::query()->where('is_active', true)->get();
        $checkedAt = now();
        $checkedCount = 0;

        foreach ($apps as $app) {
            $startedAt = hrtime(true);
            $status = 'down';
            $latencyMs = null;

            try {
                $response = Http::timeout(4)->get($app->url);
                $latencyMs = max(1, (int) round((hrtime(true) - $startedAt) / 1_000_000));

                if ($response->successful() || $response->redirect() || in_array($response->status(), [401, 403], true)) {
                    $status = 'up';
                }
            } catch (Throwable) {
                $status = 'down';
            }

            UptimeSnapshot::query()->create([
                'lab_app_id' => $app->id,
                'status' => $status,
                'latency_ms' => $latencyMs,
                'uptime_24h' => null,
                'checked_at' => $checkedAt,
            ]);

            $checkedCount++;
        }

        LabSetting::current()->forceFill([
            'last_synced_at' => $checkedAt,
        ])->save();

        return $checkedCount;
    }
}
