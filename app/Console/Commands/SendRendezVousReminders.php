<?php

namespace App\Console\Commands;

use App\Http\Controllers\RendezVousController;
use Illuminate\Console\Command;

class SendRendezVousReminders extends Command
{
    protected $signature = 'app:send-reminders';
    protected $description = 'Envoyer les rappels de rendez-vous par email';

    public function handle()
    {
        $count = RendezVousController::sendDailyReminders();
        $this->info("$count rappels envoyés avec succès.");
    }
}
