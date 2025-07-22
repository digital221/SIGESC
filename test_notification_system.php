<?php

/**
 * Script de test pour le système de notifications des cartes consulaires
 * 
 * Ce script valide l'intégration complète du système de notifications
 * dans le workflow des cartes consulaires SENID.
 * 
 * Usage: php test_notification_system.php
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

class NotificationSystemTester
{
    private $results = [];
    private $errors = [];

    public function run()
    {
        echo "🔔 VALIDATION DU SYSTÈME DE NOTIFICATIONS SENID\n";
        echo "=" . str_repeat("=", 50) . "\n\n";

        $this->testEventClass();
        $this->testNotificationClass();
        $this->testNotificationService();
        $this->testModelIntegration();
        $this->testControllerIntegration();
        $this->testDatabaseNotifications();
        $this->testWhatsAppIntegration();

        $this->displayResults();
    }

    private function testEventClass()
    {
        echo "📡 Test de la classe Event ConsularCardStatusChanged...\n";
        
        try {
            // Vérifier que la classe existe
            if (!class_exists('App\\Events\\ConsularCardStatusChanged')) {
                throw new Exception("Classe ConsularCardStatusChanged non trouvée");
            }

            // Vérifier les propriétés requises
            $reflection = new ReflectionClass('App\\Events\\ConsularCardStatusChanged');
            $properties = ['consularCard', 'previousStatus', 'newStatus', 'user', 'comment'];
            
            foreach ($properties as $property) {
                if (!$reflection->hasProperty($property)) {
                    throw new Exception("Propriété '$property' manquante dans ConsularCardStatusChanged");
                }
            }

            // Vérifier les méthodes requises
            $methods = ['broadcastOn', 'broadcastWith'];
            foreach ($methods as $method) {
                if (!$reflection->hasMethod($method)) {
                    throw new Exception("Méthode '$method' manquante dans ConsularCardStatusChanged");
                }
            }

            $this->results[] = "✅ Event ConsularCardStatusChanged - Structure correcte";
            
        } catch (Exception $e) {
            $this->errors[] = "❌ Event ConsularCardStatusChanged - " . $e->getMessage();
        }
    }

    private function testNotificationClass()
    {
        echo "📧 Test de la classe Notification ConsularCardNotification...\n";
        
        try {
            // Vérifier que la classe existe
            if (!class_exists('App\\Notifications\\ConsularCardNotification')) {
                throw new Exception("Classe ConsularCardNotification non trouvée");
            }

            $reflection = new ReflectionClass('App\\Notifications\\ConsularCardNotification');
            
            // Vérifier les méthodes requises
            $methods = ['via', 'toDatabase', 'toMail', 'shouldSendWhatsApp'];
            foreach ($methods as $method) {
                if (!$reflection->hasMethod($method)) {
                    throw new Exception("Méthode '$method' manquante dans ConsularCardNotification");
                }
            }

            $this->results[] = "✅ Notification ConsularCardNotification - Structure correcte";
            
        } catch (Exception $e) {
            $this->errors[] = "❌ Notification ConsularCardNotification - " . $e->getMessage();
        }
    }

    private function testNotificationService()
    {
        echo "🔧 Test du service ConsularCardNotificationService...\n";
        
        try {
            // Vérifier que la classe existe
            if (!class_exists('App\\Services\\ConsularCardNotificationService')) {
                throw new Exception("Classe ConsularCardNotificationService non trouvée");
            }

            $reflection = new ReflectionClass('App\\Services\\ConsularCardNotificationService');
            
            // Vérifier les méthodes requises
            $methods = [
                'notifyCardCreated',
                'notifyCardSubmitted', 
                'notifyCardValidated',
                'notifyCardApproved',
                'notifyCardRejected',
                'notifyCardPrinted',
                'notifyCardDelivered',
                'getRecipients',
                'sendWhatsAppNotifications'
            ];
            
            foreach ($methods as $method) {
                if (!$reflection->hasMethod($method)) {
                    throw new Exception("Méthode '$method' manquante dans ConsularCardNotificationService");
                }
            }

            $this->results[] = "✅ Service ConsularCardNotificationService - Structure correcte";
            
        } catch (Exception $e) {
            $this->errors[] = "❌ Service ConsularCardNotificationService - " . $e->getMessage();
        }
    }

    private function testModelIntegration()
    {
        echo "🏗️ Test de l'intégration dans le modèle ConsularCard...\n";
        
        try {
            $modelPath = __DIR__ . '/app/Models/ConsularCard.php';
            if (!file_exists($modelPath)) {
                throw new Exception("Fichier ConsularCard.php non trouvé");
            }

            $content = file_get_contents($modelPath);
            
            // Vérifier l'intégration du service dans les méthodes
            $methods = ['submit', 'validate', 'approve', 'reject'];
            foreach ($methods as $method) {
                if (!preg_match("/ConsularCardNotificationService.*notify.*{$method}/i", $content)) {
                    throw new Exception("Intégration manquante dans la méthode '$method'");
                }
            }

            $this->results[] = "✅ Modèle ConsularCard - Intégration des notifications correcte";
            
        } catch (Exception $e) {
            $this->errors[] = "❌ Modèle ConsularCard - " . $e->getMessage();
        }
    }

    private function testControllerIntegration()
    {
        echo "🎮 Test de l'intégration dans ConsularCardController...\n";
        
        try {
            $controllerPath = __DIR__ . '/app/Http/Controllers/ConsularCardController.php';
            if (!file_exists($controllerPath)) {
                throw new Exception("Fichier ConsularCardController.php non trouvé");
            }

            $content = file_get_contents($controllerPath);
            
            // Vérifier l'intégration du service dans les méthodes
            $methods = ['store', 'print', 'deliver'];
            foreach ($methods as $method) {
                if (!preg_match("/ConsularCardNotificationService.*notify/", $content)) {
                    throw new Exception("Intégration manquante dans la méthode '$method'");
                }
            }

            $this->results[] = "✅ Controller ConsularCardController - Intégration des notifications correcte";
            
        } catch (Exception $e) {
            $this->errors[] = "❌ Controller ConsularCardController - " . $e->getMessage();
        }
    }

    private function testDatabaseNotifications()
    {
        echo "💾 Test de la table des notifications...\n";
        
        try {
            // Vérifier que la table notifications existe
            $tableExists = \DB::select("SHOW TABLES LIKE 'notifications'");
            if (empty($tableExists)) {
                throw new Exception("Table 'notifications' non trouvée");
            }

            // Vérifier la structure de la table
            $columns = \DB::select("DESCRIBE notifications");
            $requiredColumns = ['id', 'type', 'notifiable_type', 'notifiable_id', 'data', 'read_at', 'created_at'];
            
            $existingColumns = array_column($columns, 'Field');
            foreach ($requiredColumns as $column) {
                if (!in_array($column, $existingColumns)) {
                    throw new Exception("Colonne '$column' manquante dans la table notifications");
                }
            }

            $this->results[] = "✅ Table notifications - Structure correcte";
            
        } catch (Exception $e) {
            $this->errors[] = "❌ Table notifications - " . $e->getMessage();
        }
    }

    private function testWhatsAppIntegration()
    {
        echo "📱 Test de l'intégration WhatsApp...\n";
        
        try {
            // Vérifier la configuration WhatsApp
            $ultraMsgToken = config('services.ultramsg.token');
            $ultraMsgInstance = config('services.ultramsg.instance_id');
            
            if (empty($ultraMsgToken) || empty($ultraMsgInstance)) {
                throw new Exception("Configuration UltraMsg manquante dans config/services.php");
            }

            // Vérifier que le service WhatsApp existe
            if (!class_exists('App\\Services\\WhatsAppService')) {
                throw new Exception("Classe WhatsAppService non trouvée");
            }

            $this->results[] = "✅ Intégration WhatsApp - Configuration correcte";
            
        } catch (Exception $e) {
            $this->errors[] = "❌ Intégration WhatsApp - " . $e->getMessage();
        }
    }

    private function displayResults()
    {
        echo "\n" . str_repeat("=", 60) . "\n";
        echo "📊 RÉSULTATS DU TEST\n";
        echo str_repeat("=", 60) . "\n\n";

        // Afficher les succès
        if (!empty($this->results)) {
            echo "✅ SUCCÈS (" . count($this->results) . "):\n";
            foreach ($this->results as $result) {
                echo "   $result\n";
            }
            echo "\n";
        }

        // Afficher les erreurs
        if (!empty($this->errors)) {
            echo "❌ ERREURS (" . count($this->errors) . "):\n";
            foreach ($this->errors as $error) {
                echo "   $error\n";
            }
            echo "\n";
        }

        // Score final
        $total = count($this->results) + count($this->errors);
        $score = $total > 0 ? round((count($this->results) / $total) * 100) : 0;
        
        echo "🎯 SCORE GLOBAL: $score% (" . count($this->results) . "/$total)\n";
        
        if ($score >= 90) {
            echo "🎉 EXCELLENT! Le système de notifications est prêt pour la production.\n";
        } elseif ($score >= 70) {
            echo "👍 BON! Quelques ajustements mineurs nécessaires.\n";
        } else {
            echo "⚠️  ATTENTION! Des corrections importantes sont nécessaires.\n";
        }

        echo "\n" . str_repeat("=", 60) . "\n";
    }
}

// Exécuter les tests
try {
    $tester = new NotificationSystemTester();
    $tester->run();
} catch (Exception $e) {
    echo "❌ ERREUR CRITIQUE: " . $e->getMessage() . "\n";
    exit(1);
}
