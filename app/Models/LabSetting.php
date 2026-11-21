<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $site_title
 * @property string $tagline
 * @property string|null $description
 * @property string|null $uptime_kuma_url
 * @property string $uptime_kuma_slug
 * @property Carbon|null $last_synced_at
 */
class LabSetting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'site_title',
        'tagline',
        'description',
        'uptime_kuma_url',
        'uptime_kuma_slug',
        'last_synced_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_synced_at' => 'datetime',
        ];
    }

    /**
     * Retrieve or initialize the singleton lab settings record.
     */
    public static function current(): self
    {
        return static::query()->firstOrCreate(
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
