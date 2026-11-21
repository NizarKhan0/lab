<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\LabSetting;
use Illuminate\Support\Facades\Http;
use Throwable;

class UptimeKumaSyncService
{
    /**
     * Sync monitor statuses from Uptime Kuma when configured.
     *
     * Returns the number of monitors found, or 0 when unconfigured/unreachable.
     */
    public function syncAll(): int
    {
        $settings = LabSetting::current();

        if (blank($settings->uptime_kuma_url)) {
            return 0;
        }

        $baseUrl = rtrim((string) $settings->uptime_kuma_url, '/');
        $slug = urlencode($settings->uptime_kuma_slug ?: 'status');

        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->get("{$baseUrl}/api/status-page/{$slug}");

            if (! $response->successful()) {
                return 0;
            }

            $payload = $response->json();
            $monitorCount = 0;

            if (is_array($payload) && isset($payload['publicGroupList']) && is_array($payload['publicGroupList'])) {
                foreach ($payload['publicGroupList'] as $group) {
                    if (is_array($group) && isset($group['monitorList']) && is_array($group['monitorList'])) {
                        $monitorCount += count($group['monitorList']);
                    }
                }
            }

            $settings->forceFill([
                'last_synced_at' => now(),
            ])->save();

            return $monitorCount;
        } catch (Throwable) {
            return 0;
        }
    }

    /**
     * Determine whether Uptime Kuma integration is configured.
     */
    public function isConfigured(): bool
    {
        return filled(LabSetting::current()->uptime_kuma_url);
    }
}
