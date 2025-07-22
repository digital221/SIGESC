<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ConsularCard;
use App\Models\Citizen;
use App\Services\WhatsAppService;
use Carbon\Carbon;

class SendExpirationReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:expiration {--days=30 : Number of days before expiration to send reminder}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send WhatsApp reminders for expiring cards and passports';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        $whatsapp = new WhatsAppService();

        if (!$whatsapp->isEnabled()) {
            $this->warn('WhatsApp service is not enabled. Skipping reminders.');
            return Command::SUCCESS;
        }

        $this->info("Sending expiration reminders for items expiring in {$days} days...");

        // Send card expiration reminders
        $this->sendCardReminders($days, $whatsapp);

        // Send passport expiration reminders
        $this->sendPassportReminders($days, $whatsapp);

        return Command::SUCCESS;
    }

    /**
     * Send reminders for expiring cards
     */
    protected function sendCardReminders($days, WhatsAppService $whatsapp)
    {
        $expirationDate = Carbon::now()->addDays($days)->toDateString();

        $expiringCards = ConsularCard::with('citizen')
            ->where('status', 'delivered')
            ->whereDate('expiry_date', '=', $expirationDate)
            ->get();

        $this->info("Found {$expiringCards->count()} cards expiring in {$days} days");

        foreach ($expiringCards as $card) {
            if (!$card->citizen || !$card->citizen->phone) {
                $this->warn("Skipping card {$card->card_number} - No phone number");
                continue;
            }

            try {
                $sent = $whatsapp->notifyCardExpiring($card->citizen, $card);

                if ($sent) {
                    $this->info("✓ Reminder sent for card {$card->card_number} to {$card->citizen->phone}");

                    // Log the reminder
                    \Log::info('Card expiration reminder sent', [
                        'card_id' => $card->id,
                        'citizen_id' => $card->citizen->id,
                        'phone' => $card->citizen->phone,
                        'expiry_date' => $card->expiry_date
                    ]);
                } else {
                    $this->error("✗ Failed to send reminder for card {$card->card_number}");
                }
            } catch (\Exception $e) {
                $this->error("✗ Error sending reminder for card {$card->card_number}: {$e->getMessage()}");
            }
        }
    }

    /**
     * Send reminders for expiring passports
     */
    protected function sendPassportReminders($days, WhatsAppService $whatsapp)
    {
        $expirationDate = Carbon::now()->addDays($days)->toDateString();

        $citizensWithExpiringPassports = Citizen::whereNotNull('passport_number')
            ->whereNotNull('passport_expiry_date')
            ->whereNotNull('phone')
            ->whereDate('passport_expiry_date', '=', $expirationDate)
            ->get();

        $this->info("Found {$citizensWithExpiringPassports->count()} passports expiring in {$days} days");

        foreach ($citizensWithExpiringPassports as $citizen) {
            try {
                $sent = $whatsapp->notifyPassportExpiring($citizen);

                if ($sent) {
                    $this->info("✓ Passport reminder sent to {$citizen->phone} for passport {$citizen->passport_number}");

                    // Log the reminder
                    \Log::info('Passport expiration reminder sent', [
                        'citizen_id' => $citizen->id,
                        'passport_number' => $citizen->passport_number,
                        'phone' => $citizen->phone,
                        'expiry_date' => $citizen->passport_expiry_date
                    ]);
                } else {
                    $this->error("✗ Failed to send passport reminder to {$citizen->phone}");
                }
            } catch (\Exception $e) {
                $this->error("✗ Error sending passport reminder to {$citizen->phone}: {$e->getMessage()}");
            }
        }
    }
}
