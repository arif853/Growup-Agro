<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        \App\Console\Commands\CalculateDailyRoi::class,
        \App\Console\Commands\ProcessMatureProjects::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('roi:calculate-daily')->dailyAt('00:01');
        $schedule->command('projects:process-mature')->dailyAt('00:05');
        // $schedule->command('roi:calculate-daily')->dailyAt('00:01')->timezone('Asia/Dhaka')->onOneServer()->withoutOverlapping();
        // $schedule->command('projects:process-mature')->dailyAt('00:05')->timezone('Asia/Dhaka')->onOneServer()->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
