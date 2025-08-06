<?php

namespace App\Services\Elections;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Models\User;
use App\Models\Voter;
use App\Models\ElectionObserver;
use App\Models\ElectoralAgent;
use Exception;

class UltraMsgService
{
    private $baseUrl;
    private $token;
    private $instanceId;

    public function __construct()
    {
        $this->baseUrl = config('services.ultramsg.base_url', 'https://api.ultramsg.com');
        $this->token = config('services.ultramsg.token');
        $this->instanceId = config('services.ultramsg.instance_id');
    }

    /**
     * Envoyer une notification WhatsApp
     */
    public function sendMessage(string $phone, string $message, array $options = []): array
    {
        try {
            $phone = $this->formatPhoneNumber($phone);
            
            $payload = [
                'token' => $this->token,
                'to' => $phone,
                'body' => $message,
                'priority' => $options['priority'] ?? 1,
                'referenceId' => $options['reference_id'] ?? uniqid('election_'),
            ];

            $response = Http::timeout(30)
                ->post("{$this->baseUrl}/{$this->instanceId}/messages/chat", $payload);

            $result = [
                'success' => $response->successful(),
                'data' => $response->json(),
                'status_code' => $response->status(),
                'phone' => $phone,
                'message' => $message,
                'sent_at' => now(),
            ];

            // Log de l'envoi
            $this->logNotification($result);

            return $result;

        } catch (Exception $e) {
            Log::error('UltraMsg Error: ' . $e->getMessage(), [
                'phone' => $phone ?? null,
                'message' => $message ?? null,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'phone' => $phone ?? null,
                'message' => $message ?? null,
            ];
        }
    }

    /**
     * Notification validation électeur
     */
    public function notifyVoterValidation(Voter $voter, string $status): array
    {
        $stationName = $voter->votingStation->name ?? 'À définir';
        $stationAddress = $voter->votingStation->address ?? 'À définir';
        $stationPhone = $voter->votingStation->phone ?? config('app.contact_phone');
        $rejectionReason = $voter->rejection_reason ?? 'Documents incomplets';
        $suspensionReason = $voter->suspension_reason ?? 'Vérification en cours';
        
        $messages = [
            'approved' => "🗳️ ÉLECTIONS CONSULAIRES\n\n✅ Votre inscription électorale a été APPROUVÉE.\n\nBureau de vote : {$stationName}\nAdresse : {$stationAddress}\n\nVous recevrez les détails du scrutin prochainement.\n\n📞 Contact : {$stationPhone}",
            
            'rejected' => "🗳️ ÉLECTIONS CONSULAIRES\n\n❌ Votre inscription électorale a été REJETÉE.\n\nRaison : {$rejectionReason}\n\nVous pouvez soumettre une nouvelle demande avec les documents requis.\n\n📞 Contact : " . config('app.contact_phone'),
            
            'suspended' => "🗳️ ÉLECTIONS CONSULAIRES\n\n⚠️ Votre inscription électorale a été SUSPENDUE temporairement.\n\nRaison : {$suspensionReason}\n\nVous serez informé de la suite.\n\n📞 Contact : " . config('app.contact_phone'),
        ];

        $message = $messages[$status] ?? $messages['rejected'];
        
        return $this->sendMessage($voter->phone, $message, [
            'reference_id' => "voter_validation_{$voter->id}_{$status}",
            'priority' => 1
        ]);
    }

    /**
     * Notification affectation bureau
     */
    public function notifyVoterAssignment(Voter $voter): array
    {
        $station = $voter->votingStation;
        
        $message = "🗳️ AFFECTATION BUREAU DE VOTE\n\n";
        $message .= "📍 Vous êtes affecté(e) au bureau :\n";
        $message .= "• {$station->name}\n";
        $message .= "• {$station->address}\n";
        if ($station->phone) {
            $message .= "• 📞 {$station->phone}\n";
        }
        $message .= "\n⏰ Horaires : 8h00 - 18h00";
        $message .= "\n📋 N'oubliez pas votre pièce d'identité !";

        return $this->sendMessage($voter->phone, $message, [
            'reference_id' => "voter_assignment_{$voter->id}",
            'priority' => 1
        ]);
    }

    /**
     * Notification accréditation observateur
     */
    public function notifyObserverAccreditation(ElectionObserver $observer, string $status): array
    {
        $rejectionReason = $observer->rejection_reason ?? 'Critères non remplis';
        
        $messages = [
            'accredited' => "🗳️ ACCRÉDITATION OBSERVATEUR\n\n✅ Votre accréditation d'observateur électoral a été APPROUVÉE.\n\nOrganisation : {$observer->organization}\nType : {$observer->type}\n\nVous recevrez votre badge et les instructions prochainement.\n\n📞 Contact : " . config('app.contact_phone'),
            
            'rejected' => "🗳️ ACCRÉDITATION OBSERVATEUR\n\n❌ Votre demande d'accréditation a été REJETÉE.\n\nRaison : {$rejectionReason}\n\nVous pouvez soumettre une nouvelle demande.\n\n📞 Contact : " . config('app.contact_phone'),
        ];

        $message = $messages[$status] ?? $messages['rejected'];
        
        return $this->sendMessage($observer->phone, $message, [
            'reference_id' => "observer_accreditation_{$observer->id}_{$status}",
            'priority' => 1
        ]);
    }

    /**
     * Notification agent électoral
     */
    public function notifyAgentAssignment(ElectoralAgent $agent): array
    {
        $message = "🗳️ AFFECTATION AGENT ÉLECTORAL\n\n";
        $message .= "✅ Vous êtes désigné(e) comme :\n";
        $message .= "• Rôle : " . ucfirst($agent->role) . "\n";
        $message .= "• Bureau : {$agent->votingStation->name}\n";
        $message .= "• Adresse : {$agent->votingStation->address}\n";
        $message .= "\n📅 Date : " . $agent->election->election_date->format('d/m/Y');
        $message .= "\n⏰ Présence obligatoire à 7h30";
        $message .= "\n\n📋 Vous recevrez les instructions détaillées prochainement.";

        return $this->sendMessage($agent->phone, $message, [
            'reference_id' => "agent_assignment_{$agent->id}",
            'priority' => 1
        ]);
    }

    /**
     * Notification incident électoral
     */
    public function notifyIncidentReported($incident): array
    {
        $message = "🚨 INCIDENT ÉLECTORAL SIGNALÉ\n\n";
        $message .= "📍 Bureau : {$incident->votingStation->name}\n";
        $message .= "🔢 Référence : {$incident->reference_number}\n";
        $message .= "⚠️ Type : {$incident->type}\n";
        $message .= "📝 Description : " . substr($incident->description, 0, 100) . "...\n";
        $message .= "\n👤 Signalé par : {$incident->reporter->name}";
        $message .= "\n⏰ " . $incident->created_at->format('d/m/Y H:i');

        // Notifier les superviseurs
        $supervisors = User::permission('manage_incidents')->get();
        $results = [];

        foreach ($supervisors as $supervisor) {
            if ($supervisor->phone) {
                $results[] = $this->sendMessage($supervisor->phone, $message, [
                    'reference_id' => "incident_reported_{$incident->id}",
                    'priority' => 2
                ]);
            }
        }

        return $results;
    }

    /**
     * Notification clôture incident
     */
    public function notifyIncidentResolved($incident): array
    {
        $message = "✅ INCIDENT RÉSOLU\n\n";
        $message .= "🔢 Référence : {$incident->reference_number}\n";
        $message .= "📍 Bureau : {$incident->votingStation->name}\n";
        $message .= "✅ Statut : Résolu\n";
        $message .= "📝 Solution : " . substr($incident->resolution_notes, 0, 100) . "...\n";
        $message .= "\n👤 Résolu par : {$incident->assignedTo->name}";
        $message .= "\n⏰ " . $incident->resolved_at->format('d/m/Y H:i');

        return $this->sendMessage($incident->reporter->phone, $message, [
            'reference_id' => "incident_resolved_{$incident->id}",
            'priority' => 1
        ]);
    }

    /**
     * Notification résultats disponibles
     */
    public function notifyResultsAvailable($election): array
    {
        $message = "🗳️ RÉSULTATS ÉLECTORAUX\n\n";
        $message .= "📊 Les résultats de l'élection sont maintenant disponibles :\n\n";
        $message .= "🏆 {$election->title}\n";
        $message .= "📅 " . $election->election_date->format('d/m/Y') . "\n";
        $message .= "📈 Taux de participation : {$election->participation_rate}%\n";
        $message .= "\n🌐 Consultez les détails sur le portail officiel";
        $message .= "\n📞 Contact : " . config('app.contact_phone');

        // Notifier tous les électeurs approuvés
        $voters = Voter::where('status', 'approved')->get();
        $results = [];

        foreach ($voters as $voter) {
            if ($voter->phone) {
                $results[] = $this->sendMessage($voter->phone, $message, [
                    'reference_id' => "results_available_{$election->id}",
                    'priority' => 1
                ]);
            }
        }

        return $results;
    }

    /**
     * Notification en masse
     */
    public function sendBulkNotification(array $phones, string $message, array $options = []): array
    {
        $results = [];
        
        foreach ($phones as $phone) {
            $results[] = $this->sendMessage($phone, $message, array_merge($options, [
                'reference_id' => ($options['reference_id'] ?? 'bulk') . '_' . uniqid(),
            ]));
            
            // Délai entre envois pour éviter le spam
            usleep(500000); // 0.5 seconde
        }

        return $results;
    }

    /**
     * Formater le numéro de téléphone
     */
    private function formatPhoneNumber(string $phone): string
    {
        // Supprimer tous les caractères non numériques
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Ajouter l'indicatif international si manquant
        if (!str_starts_with($phone, '221') && strlen($phone) === 9) {
            $phone = '221' . $phone;
        }
        
        return $phone;
    }

    /**
     * Logger les notifications
     */
    private function logNotification(array $result): void
    {
        Log::channel('elections')->info('UltraMsg Notification', [
            'success' => $result['success'],
            'phone' => $result['phone'],
            'status_code' => $result['status_code'] ?? null,
            'reference_id' => $result['data']['referenceId'] ?? null,
            'sent_at' => $result['sent_at'],
        ]);
    }

    /**
     * Obtenir les statistiques des notifications
     */
    public function getNotificationStats(): array
    {
        $cacheKey = 'ultramsg_stats_' . date('Y-m-d');
        
        return Cache::remember($cacheKey, 3600, function () {
            // Ici vous pourriez interroger une table de logs
            // Pour l'instant, retournons des stats basiques
            return [
                'sent_today' => 0,
                'success_rate' => 100,
                'failed_today' => 0,
                'pending' => 0,
            ];
        });
    }

    /**
     * Tester la connexion UltraMsg
     */
    public function testConnection(): array
    {
        try {
            $response = Http::timeout(10)
                ->get("{$this->baseUrl}/{$this->instanceId}/instance/status", [
                    'token' => $this->token
                ]);

            return [
                'success' => $response->successful(),
                'status' => $response->json()['accountStatus'] ?? 'unknown',
                'response_time' => $response->transferStats->getTransferTime(),
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
