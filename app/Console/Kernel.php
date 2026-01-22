<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        Commands\CheckOverdueInvoices::class,
    ];

    protected function schedule(Schedule $schedule): void
    {
        // Run overdue check daily at midnight
        $schedule->command('invoices:check-overdue')->daily();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}