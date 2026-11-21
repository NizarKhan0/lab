<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\TechStack;
use Illuminate\Database\Seeder;

class TechStackSeeder extends Seeder
{
    /**
     * Seed the master tech stacks aligned with nizarkhan.dev skills.
     */
    public function run(): void
    {
        $stacks = [
            ['name' => 'PHP', 'category' => 'backend', 'sort_order' => 1],
            ['name' => 'Laravel', 'category' => 'backend', 'sort_order' => 2],
            ['name' => 'Livewire', 'category' => 'backend', 'sort_order' => 3],
            ['name' => 'Filament', 'category' => 'backend', 'sort_order' => 4],
            ['name' => 'Python', 'category' => 'backend', 'sort_order' => 5],
            ['name' => 'Go', 'category' => 'backend', 'sort_order' => 6],
            ['name' => 'Yii2', 'category' => 'backend', 'sort_order' => 7],
            ['name' => 'MySQL', 'category' => 'database', 'sort_order' => 8],
            ['name' => 'SQLite', 'category' => 'database', 'sort_order' => 9],
            ['name' => 'JavaScript', 'category' => 'frontend', 'sort_order' => 10],
            ['name' => 'jQuery', 'category' => 'frontend', 'sort_order' => 11],
            ['name' => 'Alpine.js', 'category' => 'frontend', 'sort_order' => 12],
            ['name' => 'Tailwind CSS', 'category' => 'frontend', 'sort_order' => 13],
            ['name' => 'Flux UI', 'category' => 'frontend', 'sort_order' => 14],
            ['name' => 'Bootstrap', 'category' => 'frontend', 'sort_order' => 15],
            ['name' => 'HTML', 'category' => 'frontend', 'sort_order' => 16],
            ['name' => 'CSS', 'category' => 'frontend', 'sort_order' => 17],
            ['name' => 'Docker', 'category' => 'devops_tools', 'sort_order' => 18],
            ['name' => 'Cloudflare Tunnel', 'category' => 'devops_tools', 'sort_order' => 19],
            ['name' => 'Git', 'category' => 'devops_tools', 'sort_order' => 20],
            ['name' => 'GitHub', 'category' => 'devops_tools', 'sort_order' => 21],
            ['name' => 'GitHub Actions', 'category' => 'devops_tools', 'sort_order' => 22],
            ['name' => 'Linux / Ubuntu', 'category' => 'devops_tools', 'sort_order' => 23],
            ['name' => 'Postman', 'category' => 'devops_tools', 'sort_order' => 24],
            ['name' => 'JIRA', 'category' => 'devops_tools', 'sort_order' => 25],
            ['name' => 'Claude', 'category' => 'devops_tools', 'sort_order' => 26],
            ['name' => 'OpenCode', 'category' => 'devops_tools', 'sort_order' => 27],
            ['name' => 'Antigravity', 'category' => 'devops_tools', 'sort_order' => 28],
        ];

        foreach ($stacks as $stack) {
            TechStack::query()->updateOrCreate(
                ['name' => $stack['name']],
                $stack,
            );
        }
    }
}
