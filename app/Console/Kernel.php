<?php
// app/Console/Kernel.php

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
        // Generate notifikasi setiap pagi jam 06:00
        $schedule->command('notifikasi:generate')
                 ->dailyAt('06:00')
                 ->timezone('Asia/Jakarta');

        // Generate reminder setiap hari jam 08:00
        $schedule->command('notifikasi:generate')
                 ->dailyAt('08:00')
                 ->timezone('Asia/Jakarta');

        // Generate alert siswa alpa setiap hari jam 14:00
        $schedule->command('notifikasi:generate')
                 ->dailyAt('14:00')
                 ->timezone('Asia/Jakarta');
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