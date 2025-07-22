<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Configuration du consulat
            'consulat_name' => 'Consulat du Sénégal',
            'consulat_type' => 'consulat',
            'consulat_city' => 'Paris',
            'consulat_country' => 'France',
            'consulat_code' => 'PAR',
            'consulat_address' => '14 Avenue Robert Schuman, 92100 Boulogne-Billancourt',
            'consulat_phone' => '+33 1 47 05 39 45',
            'consulat_fax' => '',
            'consulat_email' => 'contact@consulat-senegal-paris.fr',
            'consulat_website' => 'https://consulat-senegal-paris.fr',
            'consulat_consul_name' => '',
            'consulat_consul_title' => '',
            'consulat_logo' => '/assets/img/logosn.png',

            // Configuration de l'application
            'app_name' => 'SENID',
            'app_version' => '1.0.0',
            'app_timezone' => 'Europe/Paris',
            'app_language' => 'fr',
            'app_currency' => 'EUR',

            // Configuration email
            'mail_driver' => 'smtp',
            'mail_host' => 'smtp.gmail.com',
            'mail_port' => '587',
            'mail_username' => '',
            'mail_password' => '',
            'mail_encryption' => 'tls',
            'mail_from_address' => 'noreply@senid.sn',
            'mail_from_name' => 'SENID',

            // Configuration des notifications
            'notifications_email' => true,
            'notifications_sms' => false,
            'notifications_push' => true,

            // Configuration de sécurité
            'security_password_min_length' => 8,
            'security_password_require_uppercase' => true,
            'security_password_require_lowercase' => true,
            'security_password_require_numbers' => true,
            'security_password_require_symbols' => false,
            'security_session_timeout' => 120,
            'security_max_login_attempts' => 5,

            // Configuration de sauvegarde
            'backup_enabled' => true,
            'backup_frequency' => 'daily',
            'backup_retention_days' => 30,
            'backup_cloud_enabled' => false,
            'backup_cloud_provider' => 's3',
        ];

        foreach ($settings as $key => $value) {
            \App\Models\Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
