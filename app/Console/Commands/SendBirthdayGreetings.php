<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Citizen;
use App\Models\NotificationTemplate;
use App\Services\ConsulateConfigService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Services\WhatsAppService;

class SendBirthdayGreetings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-birthday-greetings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::now()->format('m-d');
        $citizens = Citizen::whereRaw('DATE_FORMAT(date_of_birth, "%m-%d") = ?', [$today])
            ->whereNotNull('email')
            ->where('is_active', true)
            ->get();

        if ($citizens->isEmpty()) {
            $this->info('Aucun citoyen à fêter aujourd\'hui.');
            return;
        }

        $template = NotificationTemplate::where('channel', 'email')
            ->where('type', 'birthday_greetings')
            ->where('enabled', true)
            ->first();

        if (!$template) {
            $this->error('Template de notification anniversaire non trouvé.');
            return;
        }

        // Récupération des infos du consulat
        $consulateInfo = ConsulateConfigService::getInfo();
        $entityType = ucfirst($consulateInfo['type'] ?? 'Consul');
        $entityHead = $consulateInfo['consul_name'] ?? 'Le Consul';
        if (strtolower($entityType) === 'ambassade') {
            $entityType = 'Ambassadeur';
            $entityHead = $consulateInfo['consul_name'] ?? 'L\'Ambassadeur';
        }
        $logoUrl = $consulateInfo['logo'] ?? ConsulateConfigService::getLogoUrl();

        $whatsappTemplate = NotificationTemplate::where('channel', 'whatsapp')
            ->where('type', 'birthday_greetings')
            ->where('enabled', true)
            ->first();
        $whatsappService = new WhatsAppService();

        foreach ($citizens as $citizen) {
            $vars = [
                'first_name' => $citizen->first_name,
                'last_name' => $citizen->last_name,
                'consulate' => $consulateInfo['name'] ?? '',
                'entity_type' => $entityType,
                'entity_head' => $entityHead,
                'logo_url' => $logoUrl,
            ];
            $subject = $template->subject;
            $content = $template->content;
            foreach ($vars as $key => $value) {
                $subject = str_replace(['{{ ' . $key . ' }}', '{' . $key . '}'], $value, $subject);
                $content = str_replace(['{{ ' . $key . ' }}', '{' . $key . '}'], $value, $content);
            }
            try {
                Mail::send([], [], function ($message) use ($citizen, $subject, $content) {
                    $message->to($citizen->email)
                        ->subject($subject)
                        ->html($content);
                });
                $this->info("Email d'anniversaire envoyé à : {$citizen->email}");
            } catch (\Exception $e) {
                Log::error('Erreur envoi email anniversaire', [
                    'citizen_id' => $citizen->id,
                    'email' => $citizen->email,
                    'error' => $e->getMessage(),
                ]);
                $this->error("Erreur lors de l'envoi à {$citizen->email} : " . $e->getMessage());
            }

            // Envoi WhatsApp si numéro présent et template dispo
            if ($whatsappTemplate && $citizen->phone && $whatsappService->isEnabled()) {
                $waContent = $whatsappTemplate->content;
                foreach ($vars as $key => $value) {
                    $waContent = str_replace(['{{ ' . $key . ' }}', '{' . $key . '}'], $value, $waContent);
                }
                try {
                    $whatsappService->sendMessage($citizen->phone, $waContent, [
                        'template' => 'birthday_greetings',
                        'citizen_id' => $citizen->id,
                    ]);
                    $this->info("WhatsApp d'anniversaire envoyé à : {$citizen->phone}");
                } catch (\Exception $e) {
                    Log::error('Erreur envoi WhatsApp anniversaire', [
                        'citizen_id' => $citizen->id,
                        'phone' => $citizen->phone,
                        'error' => $e->getMessage(),
                    ]);
                    $this->error("Erreur WhatsApp à {$citizen->phone} : " . $e->getMessage());
                }
            }
        }
    }
}
