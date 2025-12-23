<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('invoice:calculate-due-date-status')->daily();
        $schedule->command('quotation:calculate-expiry-date-status')->daily();
        $schedule->command('purchase-order:calculate-expiry-date-status')->daily();
        $schedule->command('purchase-bill:calculate-due-date-status')->daily();
        $schedule->command('subscribe:checking')->daily();

        // $schedule->command('journal-entry:calculate-carry-foward-yearly')->yearly();
        // $schedule->command('journal-entry:calculate-carry-foward-retained-earning')->yearly();
        // $schedule->command('journal-entry:calculate-carry-foward-monthly')->monthly();

        $schedule->command('calculate:report-daily')->daily();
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
