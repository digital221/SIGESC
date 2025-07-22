<?php

namespace App\Console\Commands;

use App\Models\ConsularCard;
use App\Notifications\CardExpiryReminder;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendCardReminders extends Command
{
    protected $signature = 'cards:send-reminders {--days=30}';
    protected $description = 'Envoie des rappels pour les cartes consulaires qui expirent bientôt';

    public function handle()
    {
        $days = $this->option('days');
        $expiryDate = Carbon::now()->addDays($days);

        $cards = ConsularCard::query()
            ->where('expiry_date', '<=', $expiryDate)
            ->where('expiry_date', '>', Carbon::now())
            ->where('is_active', true)
            ->whereDoesntHave('renewals', function ($query) {
                $query->where('status', '!=', 'rejected');
            })
            ->with(['citizen', 'consulate'])
            ->get();

        $count = 0;
        foreach ($cards as $card) {
            $card->citizen->notify(new CardExpiryReminder($card));
            $count++;
        }

        $this->info("{$count} rappels envoyés pour les cartes expirant dans {$days} jours.");
    }
}
