<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $url
 * @property string $category
 * @property string $visibility
 * @property string|null $access_passcode
 * @property string|null $description
 * @property array<int, string>|null $tech_stack
 * @property int $sort_order
 * @property bool $is_active
 */
class LabApp extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'url',
        'category',
        'visibility',
        'access_passcode',
        'description',
        'tech_stack',
        'sort_order',
        'is_active',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'access_passcode',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tech_stack' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<UptimeSnapshot, $this>
     */
    public function snapshots(): HasMany
    {
        return $this->hasMany(UptimeSnapshot::class);
    }

    /**
     * @return HasOne<UptimeSnapshot, $this>
     */
    public function latestSnapshot(): HasOne
    {
        return $this->hasOne(UptimeSnapshot::class)->latestOfMany('checked_at');
    }

    /**
     * Human-readable label for the category.
     */
    public function categoryLabel(): string
    {
        return match ($this->category) {
            'public_demo' => 'Public Demo',
            'client_staging' => 'Client Staging',
            'internal_tool' => 'Lab Tool',
            default => 'Public Demo',
        };
    }

    /**
     * Human-readable label for the visibility level.
     */
    public function visibilityLabel(): string
    {
        return match ($this->visibility) {
            'public' => 'Public',
            'client_private' => 'Client Private',
            'internal' => 'Internal',
            default => 'Public',
        };
    }
}
