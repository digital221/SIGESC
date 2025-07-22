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
        // $schedule->command('inspire')->hourly();

        // Send expiration reminders daily at 9:00 AM
        $schedule->command('reminders:expiration --days=30')
            ->dailyAt('09:00')
            ->description('Send 30-day expiration reminders');

        $schedule->command('reminders:expiration --days=7')
            ->dailyAt('09:00')
            ->description('Send 7-day expiration reminders');

        $schedule->command('reminders:expiration --days=1')
            ->dailyAt('09:00')
            ->description('Send 1-day expiration reminders');

        // Envoi des rappels pour les cartes expirant dans 30 jours
        $schedule->command('cards:send-reminders')
            ->daily()
            ->at('09:00')
            ->appendOutputTo(storage_path('logs/card-reminders.log'));

        // Envoi des rappels pour les cartes expirant dans 7 jours
        $schedule->command('cards:send-reminders --days=7')
            ->daily()
            ->at('09:00')
            ->appendOutputTo(storage_path('logs/card-reminders.log'));

        // Envoi automatique des emails d'anniversaire aux citoyens
        $schedule->command('app:send-birthday-greetings')
            ->dailyAt('08:00')
            ->description('Envoi automatique des emails de joyeux anniversaire aux citoyens');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
