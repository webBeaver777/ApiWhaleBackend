<?php

declare(strict_types=1);

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Modules\User\Schedule\UserTimeOnService;
use Modules\Variable\Schedule\Variables\DailySchedule;
use Modules\Variable\Schedule\Variables\SixHoursSchedule;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('telescope:prune')->daily();

        $schedule->call(new DailySchedule)->dailyAt('7:00');
        $schedule->call(new SixHoursSchedule)->everySixHours();

        // for gamification
        // $schedule->call(new UserTimeOnService())->monthly();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
    }
}
