<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * You can register commands here or rely on automatic discovery if your command
     * class lives under app/Console/Commands.
     *
     * @var array<int, class-string>
     */
    protected $commands = [
        // Optionally list commands explicitly, e.g.:
        // \App\Console\Commands\PurgeArchivedInventory::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     */
    protected function schedule(Schedule $schedule)
    {
        // run daily at 02:00am — change the time as you prefer
        $schedule->command('inventory:purge-archived')->dailyAt('02:00')->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands()
    {
        // loads commands in app/Console/Commands automatically
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
