<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $lab_app_id
 * @property string $status
 * @property int|null $latency_ms
 * @property float|null $uptime_24h
 * @property Carbon $checked_at
 */
class UptimeSnapshot extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'lab_app_id',
        'status',
        'latency_ms',
        'uptime_24h',
        'checked_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latency_ms' => 'integer',
            'uptime_24h' => 'float',
            'checked_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<LabApp, $this>
     */
    public function labApp(): BelongsTo
    {
        return $this->belongsTo(LabApp::class);
    }
}
