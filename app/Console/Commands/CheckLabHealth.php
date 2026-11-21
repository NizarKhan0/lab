<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\HealthCheckService;
use Illuminate\Console\Command;

class CheckLabHealth extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lab:check-health';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run HTTP health checks for all active lab applications';

    /**
     * Execute the console command.
     */
    public function handle(HealthCheckService $healthCheckService): int
    {
        $checked = $healthCheckService->checkAll();

        $this->info("Checked {$checked} lab application(s).");

        return self::SUCCESS;
    }
}
