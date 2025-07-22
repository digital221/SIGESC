<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use App\Models\WhatsAppMessage;

class UltraMsgOptimizeCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ultramsg:optimize {--cleanup : Nettoyer les anciens messages} {--stats : Afficher les statistiques}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Optimiser la configuration et les performances UltraMsg';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Optimisation UltraMsg...');
        $this->newLine();

        // Vérifier la configuration
        $this->checkOptimalConfiguration();
        
        // Afficher les statistiques si demandé
        if ($this->option('stats')) {
            $this->showStatistics();
        }
        
        // Nettoyer les anciens messages si demandé
        if ($this->option('cleanup')) {
            $this->cleanupOldMessages();
        }
        
        // Recommandations d'optimisation
        $this->showOptimizationRecommendations();
        
        $this->newLine();
        $this->info('✅ Optimisation terminée!');
    }
    
    private function checkOptimalConfiguration()
    {
        $this->info('📋 Vérification de la configuration optimale...');
        
        $recommendations = [];
        
        // Vérifier le timeout
        $timeout = config('ultramsg.timeout', 30);
        if ($timeout < 30) {
            $recommendations[] = 'Augmenter le timeout à 30 secondes minimum';
        }
        
        // Vérifier le code pays
        $countryCode = config('ultramsg.notifications.default_country_code');
        if ($countryCode !== '+221') {
            $recommendations[] = 'Configurer le code pays Sénégal (+221)';
        }
        
        // Vérifier l'URL de base
        $baseUrl = config('ultramsg.base_url');
        if ($baseUrl !== 'https://api.ultramsg.com') {
            $recommendations[] = 'Utiliser l\'URL officielle: https://api.ultramsg.com';
        }
        
        if (empty($recommendations)) {
            $this->info('✅ Configuration optimale détectée!');
        } else {
            $this->warn('⚠️ Recommandations d\'optimisation:');
            foreach ($recommendations as $rec) {
                $this->line('  • ' . $rec);
            }
        }
    }
    
    private function showStatistics()
    {
        $this->info('📊 Statistiques des messages WhatsApp...');
        
        try {
            $totalMessages = WhatsAppMessage::count();
            $sentMessages = WhatsAppMessage::where('status', 'sent')->count();
            $failedMessages = WhatsAppMessage::where('status', 'failed')->count();
            $pendingMessages = WhatsAppMessage::where('status', 'pending')->count();
            
            $successRate = $totalMessages > 0 ? round(($sentMessages / $totalMessages) * 100, 2) : 0;
            
            $this->table(
                ['Métrique', 'Valeur'],
                [
                    ['Total des messages', number_format($totalMessages)],
                    ['Messages envoyés', number_format($sentMessages)],
                    ['Messages échoués', number_format($failedMessages)],
                    ['Messages en attente', number_format($pendingMessages)],
                    ['Taux de succès', $successRate . '%'],
                ]
            );
            
            // Messages par type de template
            $this->info('Messages par type:');
            $templateStats = WhatsAppMessage::selectRaw('template, COUNT(*) as count')
                ->whereNotNull('template')
                ->groupBy('template')
                ->get();
                
            foreach ($templateStats as $stat) {
                $this->line('  • ' . ucfirst(str_replace('_', ' ', $stat->template)) . ': ' . $stat->count);
            }
            
        } catch (\Exception $e) {
            $this->error('Erreur lors de la récupération des statistiques: ' . $e->getMessage());
        }
    }
    
    private function cleanupOldMessages()
    {
        $this->info('🧹 Nettoyage des anciens messages...');
        
        $days = $this->ask('Supprimer les messages de plus de combien de jours?', '30');
        
        if (!is_numeric($days) || $days < 1) {
            $this->error('Nombre de jours invalide.');
            return;
        }
        
        try {
            $deleted = WhatsAppMessage::where('created_at', '<', now()->subDays($days))->delete();
            
            $this->info("✅ {$deleted} messages supprimés (plus de {$days} jours).");
            
        } catch (\Exception $e) {
            $this->error('Erreur lors du nettoyage: ' . $e->getMessage());
        }
    }
    
    private function showOptimizationRecommendations()
    {
        $this->info('💡 Recommandations d\'optimisation:');
        
        $recommendations = [
            'Surveillez régulièrement le statut de votre instance',
            'Nettoyez périodiquement les anciens messages (>30 jours)',
            'Vérifiez que votre instance reste authentifiée',
            'Utilisez des templates pour les messages récurrents',
            'Configurez des alertes pour les échecs d\'envoi',
            'Testez régulièrement la connexion avec: php artisan ultramsg:test',
        ];
        
        foreach ($recommendations as $index => $rec) {
            $this->line('  ' . ($index + 1) . '. ' . $rec);
        }
        
        $this->newLine();
        $this->info('📚 Documentation officielle: https://docs.ultramsg.com/');
        $this->info('🔗 Support UltraMsg: support@ultramsg.com');
    }
}
