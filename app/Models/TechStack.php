<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $category
 * @property int $sort_order
 */
class TechStack extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'category',
        'sort_order',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /**
     * Human-readable category label.
     */
    public function categoryLabel(): string
    {
        return match ($this->category) {
            'backend' => 'Backend',
            'frontend' => 'Frontend',
            'database' => 'Database',
            'devops_tools' => 'DevOps & Tools',
            default => 'Backend',
        };
    }
}
