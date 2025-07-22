<?php

namespace App\Services;

use UltraMsg\WhatsAppApi;
use Illuminate\Support\Facades\Log;
use App\Models\WhatsAppMessage;

class WhatsAppService
{
    protected $client;
    protected $instanceId;
    protected $token;

    public function __construct()
    {
        $this->instanceId = config('ultramsg.instance_id');
        $this->token = config('ultramsg.token');

        if ($this->instanceId && $this->token) {
            $this->client = new WhatsAppApi($this->token, $this->instanceId);
        }
    }

    /**
     * Envoyer un message WhatsApp
     */
    public function sendMessage(string $to, string $message, array $metadata = []): bool
    {
        if (!$this->isEnabled()) {
            return false;
        }

        $phoneNumber = $this->formatPhoneNumber($to);

        // Create message record
        $messageRecord = WhatsAppMessage::create([
            'to_number' => $phoneNumber,
            'message' => $message,
            'type' => 'text',
            'template' => $metadata['template'] ?? null,
            'status' => 'pending',
            'citizen_id' => $metadata['citizen_id'] ?? null,
            'consular_card_id' => $metadata['consular_card_id'] ?? null,
            'user_id' => auth()->id(),
        ]);

        try {
            $response = $this->client->sendChatMessage($phoneNumber, $message);

            if (isset($response['sent']) && $response['sent'] === 'true') {
                $messageRecord->update([
                    'status' => 'sent',
                    'message_id' => $response['id'] ?? null,
                    'response' => $response,
                ]);

                Log::info('WhatsApp message sent successfully', [
                    'to' => $phoneNumber,
                    'message_id' => $response['id'] ?? null
                ]);
                return true;
            }

            $messageRecord->update([
                'status' => 'failed',
                'response' => $response,
                'error' => $response['error'] ?? 'Unknown error',
            ]);

            Log::error('Failed to send WhatsApp message', [
                'to' => $phoneNumber,
                'response' => $response
            ]);
            return false;

        } catch (\Exception $e) {
            $messageRecord->update([
                'status' => 'failed',
                'error' => $e->getMessage(),
            ]);

            Log::error('WhatsApp service error', [
                'error' => $e->getMessage(),
                'to' => $to
            ]);
            return false;
        }
    }

    /**
     * Envoyer un message avec image
     */
    public function sendImageMessage(string $to, string $imageUrl, string $caption = '', array $metadata = []): bool
    {
        if (!$this->isEnabled()) {
            return false;
        }

        $phoneNumber = $this->formatPhoneNumber($to);

        // Create message record
        $messageRecord = WhatsAppMessage::create([
            'to_number' => $phoneNumber,
            'message' => $caption ?: '[Image]',
            'type' => 'image',
            'status' => 'pending',
            'citizen_id' => $metadata['citizen_id'] ?? null,
            'consular_card_id' => $metadata['consular_card_id'] ?? null,
            'user_id' => auth()->id(),
        ]);

        try {
            $response = $this->client->sendImageMessage($phoneNumber, $caption, $imageUrl);

            if (isset($response['sent']) && $response['sent'] === 'true') {
                $messageRecord->update([
                    'status' => 'sent',
                    'message_id' => $response['id'] ?? null,
                    'response' => $response,
                ]);

                Log::info('WhatsApp image message sent successfully', [
                    'to' => $phoneNumber,
                    'image' => $imageUrl
                ]);
                return true;
            }

            $messageRecord->update([
                'status' => 'failed',
                'response' => $response,
                'error' => $response['error'] ?? 'Unknown error',
            ]);

            return false;

        } catch (\Exception $e) {
            $messageRecord->update([
                'status' => 'failed',
                'error' => $e->getMessage(),
            ]);

            Log::error('WhatsApp image service error', [
                'error' => $e->getMessage(),
                'to' => $to
            ]);
            return false;
        }
    }

    /**
     * Envoyer un document PDF
     */
    public function sendDocument(string $to, string $documentUrl, string $filename, string $caption = '', array $metadata = []): bool
    {
        if (!$this->isEnabled()) {
            return false;
        }

        $phoneNumber = $this->formatPhoneNumber($to);

        // Create message record
        $messageRecord = WhatsAppMessage::create([
            'to_number' => $phoneNumber,
            'message' => $caption ?: "[Document: {$filename}]",
            'type' => 'document',
            'status' => 'pending',
            'citizen_id' => $metadata['citizen_id'] ?? null,
            'consular_card_id' => $metadata['consular_card_id'] ?? null,
            'user_id' => auth()->id(),
        ]);

        try {
            $response = $this->client->sendDocumentMessage($phoneNumber, $filename, $caption, $documentUrl);

            if (isset($response['sent']) && $response['sent'] === 'true') {
                $messageRecord->update([
                    'status' => 'sent',
                    'message_id' => $response['id'] ?? null,
                    'response' => $response,
                ]);

                Log::info('WhatsApp document sent successfully', [
                    'to' => $phoneNumber,
                    'document' => $filename
                ]);
                return true;
            }

            $messageRecord->update([
                'status' => 'failed',
                'response' => $response,
                'error' => $response['error'] ?? 'Unknown error',
            ]);

            return false;

        } catch (\Exception $e) {
            $messageRecord->update([
                'status' => 'failed',
                'error' => $e->getMessage(),
            ]);

            Log::error('WhatsApp document service error', [
                'error' => $e->getMessage(),
                'to' => $to
            ]);
            return false;
        }
    }

    /**
     * Envoyer une notification basée sur un template
     */
    public function sendTemplateMessage(string $to, string $template, array $data = []): bool
    {
        $message = $this->getTemplateMessage($template, $data);

        if (!$message) {
            return false;
        }

        $metadata = [
            'template' => $template,
            'citizen_id' => $data['citizen_id'] ?? null,
            'consular_card_id' => $data['consular_card_id'] ?? null,
        ];

        return $this->sendMessage($to, $message, $metadata);
    }

    /**
     * Obtenir un message depuis un template
     */
    protected function getTemplateMessage(string $template, array $data = []): ?string
    {
        $templateContent = config("ultramsg.templates.{$template}");

        if (!$templateContent) {
            Log::error('WhatsApp template not found', ['template' => $template]);
            return null;
        }

        // Remplacer les variables dans le template
        foreach ($data as $key => $value) {
            $templateContent = str_replace("{{$key}}", $value, $templateContent);
        }

        return $templateContent;
    }

    /**
     * Formater le numéro de téléphone
     */
    protected function formatPhoneNumber(string $phone): string
    {
        // Supprimer tous les caractères non numériques
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Si le numéro ne commence pas par un code pays, ajouter le code par défaut
        if (!str_starts_with($phone, '221') && strlen($phone) <= 10) {
            $defaultCode = config('ultramsg.notifications.default_country_code', '+221');
            $phone = ltrim($defaultCode, '+') . $phone;
        }

        return $phone;
    }

    /**
     * Vérifier si le service est activé
     */
    public function isEnabled(): bool
    {
        return config('ultramsg.notifications.enabled', false)
            && !empty($this->instanceId)
            && !empty($this->token);
    }

    /**
     * Envoyer une notification de carte créée
     */
    public function notifyCardCreated($citizen, $card): bool
    {
        if (!$citizen->phone) {
            return false;
        }

        return $this->sendTemplateMessage($citizen->phone, 'card_created', [
            'card_number' => $card->card_number,
            'citizen_id' => $citizen->id,
            'consular_card_id' => $card->id,
        ]);
    }

    /**
     * Envoyer une notification de carte approuvée
     */
    public function notifyCardApproved($citizen, $card): bool
    {
        if (!$citizen->phone) {
            return false;
        }

        return $this->sendTemplateMessage($citizen->phone, 'card_approved', [
            'card_number' => $card->card_number,
            'issue_date' => $card->issue_date ? $card->issue_date->format('d/m/Y') : 'Non définie',
            'expiry_date' => $card->expiry_date ? $card->expiry_date->format('d/m/Y') : 'Non définie',
            'citizen_id' => $citizen->id,
            'consular_card_id' => $card->id,
        ]);
    }

    /**
     * Envoyer une notification de carte rejetée
     */
    public function notifyCardRejected($citizen, $card, $reason = null): bool
    {
        if (!$citizen->phone) {
            return false;
        }

        return $this->sendTemplateMessage($citizen->phone, 'card_rejected', [
            'card_number' => $card->card_number,
            'reason' => $reason ?: 'Raison non spécifiée',
            'citizen_id' => $citizen->id,
            'consular_card_id' => $card->id,
        ]);
    }

    /**
     * Envoyer une notification de carte validée
     */
    public function notifyCardValidated($citizen, $card): bool
    {
        if (!$citizen->phone) {
            return false;
        }

        return $this->sendTemplateMessage($citizen->phone, 'card_validated', [
            'card_number' => $card->card_number,
            'citizen_id' => $citizen->id,
            'consular_card_id' => $card->id,
        ]);
    }

    /**
     * Envoyer une notification de carte soumise
     */
    public function notifyCardSubmitted($citizen, $card): bool
    {
        if (!$citizen->phone) {
            return false;
        }

        return $this->sendTemplateMessage($citizen->phone, 'card_submitted', [
            'card_number' => $card->card_number,
            'citizen_id' => $citizen->id,
            'consular_card_id' => $card->id,
        ]);
    }

    /**
     * Envoyer une notification de carte expirée
     */
    public function notifyCardExpired($citizen, $card): bool
    {
        if (!$citizen->phone) {
            return false;
        }

        return $this->sendTemplateMessage($citizen->phone, 'card_expired', [
            'card_number' => $card->card_number,
            'expiry_date' => $card->expiry_date ? $card->expiry_date->format('d/m/Y') : 'Non définie',
            'citizen_id' => $citizen->id,
            'consular_card_id' => $card->id,
        ]);
    }

    /**
     * Envoyer une notification de carte annulée
     */
    public function notifyCardCancelled($citizen, $card, $reason = null): bool
    {
        if (!$citizen->phone) {
            return false;
        }

        return $this->sendTemplateMessage($citizen->phone, 'card_cancelled', [
            'card_number' => $card->card_number,
            'reason' => $reason ?: 'Raison non spécifiée',
            'citizen_id' => $citizen->id,
            'consular_card_id' => $card->id,
        ]);
    }

    /**
     * Envoyer une notification de carte renouvelée
     */
    public function notifyCardRenewed($citizen, $card, $oldCardNumber = null): bool
    {
        if (!$citizen->phone) {
            return false;
        }

        return $this->sendTemplateMessage($citizen->phone, 'card_renewed', [
            'card_number' => $card->card_number,
            'old_card_number' => $oldCardNumber ?: 'Ancien numéro',
            'citizen_id' => $citizen->id,
            'consular_card_id' => $card->id,
        ]);
    }

    /**
     * Envoyer une notification de carte imprimée
     */
    public function notifyCardPrinted($citizen, $card): bool
    {
        if (!$citizen->phone) {
            return false;
        }

        return $this->sendTemplateMessage($citizen->phone, 'card_printed', [
            'card_number' => $card->card_number,
            'citizen_id' => $citizen->id,
            'consular_card_id' => $card->id,
        ]);
    }

    /**
     * Envoyer une notification de carte livrée
     */
    public function notifyCardDelivered($citizen, $card): bool
    {
        if (!$citizen->phone) {
            return false;
        }

        return $this->sendTemplateMessage($citizen->phone, 'card_delivered', [
            'card_number' => $card->card_number,
            'delivery_date' => now()->format('d/m/Y'),
            'citizen_id' => $citizen->id,
            'consular_card_id' => $card->id,
        ]);
    }

    /**
     * Envoyer un rappel d'expiration de carte
     */
    public function notifyCardExpiring($citizen, $card): bool
    {
        if (!$citizen->phone) {
            return false;
        }

        return $this->sendTemplateMessage($citizen->phone, 'card_expiring', [
            'card_number' => $card->card_number,
            'expiry_date' => $card->expiry_date->format('d/m/Y'),
            'citizen_id' => $citizen->id,
            'consular_card_id' => $card->id,
        ]);
    }

    /**
     * Envoyer un rappel d'expiration de passeport
     */
    public function notifyPassportExpiring($citizen): bool
    {
        if (!$citizen->phone) {
            return false;
        }

        return $this->sendTemplateMessage($citizen->phone, 'passport_expiring', [
            'passport_number' => $citizen->passport_number,
            'expiry_date' => $citizen->passport_expiry_date->format('d/m/Y'),
            'citizen_id' => $citizen->id,
        ]);
    }
}
