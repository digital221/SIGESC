<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use UltraMsg\WhatsAppApi;
use App\Services\WhatsAppService;

class UltraMsgTestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ultramsg:test {--send-test : Envoyer un message de test}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tester la configuration UltraMsg selon la documentation officielle';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Test de la configuration UltraMsg...');
        $this->newLine();

        // Vérifier la configuration
        $this->checkConfiguration();
        
        // Tester la connexion
        $this->testConnection();
        
        // Envoyer un message de test si demandé
        if ($this->option('send-test')) {
            $this->sendTestMessage();
        }
        
        $this->newLine();
        $this->info('✅ Test terminé!');
    }
    
    private function checkConfiguration()
    {
        $this->info('📋 Vérification de la configuration...');
        
        $instanceId = config('ultramsg.instance_id');
        $token = config('ultramsg.token');
        $baseUrl = config('ultramsg.base_url');
        $enabled = config('ultramsg.notifications.enabled');
        
        $this->table(
            ['Paramètre', 'Valeur', 'Statut'],
            [
                ['Instance ID', $instanceId ?: 'Non configuré', $instanceId ? '✅' : '❌'],
                ['Token', $token ? str_repeat('*', 8) : 'Non configuré', $token ? '✅' : '❌'],
                ['Base URL', $baseUrl, $baseUrl === 'https://api.ultramsg.com' ? '✅' : '⚠️'],
                ['Notifications', $enabled ? 'Activées' : 'Désactivées', $enabled ? '✅' : '❌'],
                ['Code pays', config('ultramsg.notifications.default_country_code'), '✅'],
            ]
        );
        
        if (!$instanceId || !$token) {
            $this->error('❌ Configuration incomplète!');
            $this->warn('Configurez ULTRAMSG_INSTANCE_ID et ULTRAMSG_TOKEN dans votre fichier .env');
            return false;
        }
        
        $this->info('✅ Configuration complète!');
        return true;
    }
    
    private function testConnection()
    {
        $this->info('🔗 Test de connexion à l\'API UltraMsg...');
        
        try {
            $client = new WhatsAppApi(
                config('ultramsg.token'),
                config('ultramsg.instance_id')
            );
            
            $response = $client->getInstanceStatus();
            
            if (isset($response['status']['accountStatus']['status'])) {
                $status = $response['status']['accountStatus']['status'];
                
                $this->table(
                    ['Propriété', 'Valeur'],
                    [
                        ['Statut de l\'instance', $status],
                        ['Instance ID', config('ultramsg.instance_id')],
                        ['Connecté', $status === 'authenticated' ? '✅ Oui' : '❌ Non'],
                    ]
                );
                
                if ($status === 'authenticated') {
                    $this->info('✅ Instance WhatsApp connectée et authentifiée!');
                } else {
                    $this->warn('⚠️ Instance non authentifiée. Scannez le QR code.');
                }
            } else {
                $this->error('❌ Impossible de récupérer le statut de l\'instance');
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Erreur de connexion: ' . $e->getMessage());
        }
    }
    
    private function sendTestMessage()
    {
        $this->info('📱 Envoi d\'un message de test...');
        
        $phone = $this->ask('Entrez le numéro de téléphone (format: +221XXXXXXXXX)');
        
        if (!$phone) {
            $this->warn('Aucun numéro fourni, test d\'envoi annulé.');
            return;
        }
        
        try {
            $whatsappService = new WhatsAppService();
            
            $message = "🇸🇳 *SENID - Test de Configuration*\n\n✅ Votre configuration UltraMsg fonctionne correctement!\n\n📅 Test effectué le: " . now()->format('d/m/Y à H:i');
            
            $result = $whatsappService->sendMessage($phone, $message);
            
            if ($result) {
                $this->info('✅ Message de test envoyé avec succès!');
            } else {
                $this->error('❌ Échec de l\'envoi du message de test');
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Erreur lors de l\'envoi: ' . $e->getMessage());
        }
    }
}
