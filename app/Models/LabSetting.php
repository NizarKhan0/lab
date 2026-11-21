<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property string $site_title
 * @property string $tagline
 * @property string|null $description
 * @property string|null $logo_path
 * @property string|null $favicon_path
 * @property Carbon|null $last_synced_at
 * @property Carbon|null $updated_at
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
        'logo_path',
        'favicon_path',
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
            ],
        );
    }

    /**
     * Public URL for the uploaded sidebar/portal logo, or null if using default SVG.
     */
    public function logoUrl(): ?string
    {
        if (blank($this->logo_path)) {
            return null;
        }

        return Storage::disk('public')->url($this->logo_path);
    }

    /**
     * Public URL for the active favicon (uploaded file or default SVG).
     */
    public function faviconUrl(): string
    {
        if (blank($this->favicon_path)) {
            return '/favicon.svg?v=2';
        }

        $version = $this->updated_at->timestamp ?? 1;

        return Storage::disk('public')->url($this->favicon_path).'?v='.$version;
    }
}
