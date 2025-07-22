<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultSettings = [
            // Informations du consulat
            'consulat_name' => 'Consulat du Sénégal',
            'consulat_type' => 'consulat',
            'consulat_city' => 'Paris',
            'consulat_country' => 'France',
            'consulat_address' => '14 Avenue Robert Schuman, 92100 Boulogne-Billancourt',
            'consulat_phone' => '+33 1 47 05 39 45',
            'consulat_fax' => '+33 1 47 05 81 90',
            'consulat_email' => 'contact@consulat-senegal-paris.fr',
            'consulat_website' => 'https://consulat-senegal-paris.fr',
            'consulat_consul_name' => 'M. Amadou DIALLO',
            'consulat_consul_title' => 'Consul Général',
            'consulat_logo' => '/assets/img/logosn.png',

            // Paramètres généraux de l'application
            'app_name' => 'SENID',
            'app_description' => 'Système de gestion des cartes d\'identité consulaires sénégalaises',
            'default_language' => 'fr',
            'default_timezone' => 'Europe/Paris',
            'date_format' => 'd/m/Y',
            'currency' => 'EUR',

            // Configuration email
            'mail_driver' => 'smtp',
            'mail_host' => 'smtp.gmail.com',
            'mail_port' => '587',
            'mail_encryption' => 'tls',
            'mail_username' => '',
            'mail_password' => '',
            'mail_from_address' => 'noreply@senid.sn',
            'mail_from_name' => 'SENID',

            // Paramètres de sécurité
            'min_password_length' => '8',
            'require_uppercase' => '1',
            'require_lowercase' => '1',
            'require_numbers' => '1',
            'require_symbols' => '0',
            'session_lifetime' => '120',
            'max_login_attempts' => '5',
            'force_https' => '1',
            'enable_2fa' => '0',

            // Paramètres de notification
            'notify_new_citizen' => '1',
            'notify_card_approved' => '1',
            'notify_card_rejected' => '1',
            'notify_system_alerts' => '1',

            // Paramètres de sauvegarde
            'enable_auto_backup' => '1',
            'backup_frequency' => 'daily',
            'backup_retention' => '30',

            // Paramètres des cartes consulaires
            'card_validity_years' => '10',
            'card_expiry_warning_days' => '90',
            'card_renewal_period_days' => '180',
            'auto_calculate_expiry' => '1',
            'enable_expiry_notifications' => '1',
            'allow_expired_card_renewal' => '0',
        ];

        foreach ($defaultSettings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
