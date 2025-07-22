<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configuration du Consulat
    |--------------------------------------------------------------------------
    |
    | Configuration spécifique à chaque installation consulaire
    |
    */

    'id' => 1, // ID fixe pour le consulat principal
    'name' => env('CONSULAT_NAME', 'Consulat du Sénégal'),
    'type' => env('CONSULAT_TYPE', 'consulat'),
    'city' => env('CONSULAT_CITY', 'Paris'),
    'country' => env('CONSULAT_COUNTRY', 'France'),
    'code' => env('CONSULAT_CODE', 'PAR'),
    'address' => env('CONSULAT_ADDRESS', '14 Avenue Robert Schuman, 92100 Boulogne-Billancourt'),
    'phone' => env('CONSULAT_PHONE', '+33 1 47 05 39 45'),
    'fax' => env('CONSULAT_FAX', ''),
    'email' => env('CONSULAT_EMAIL', 'contact@consulat-senegal-paris.fr'),
    'website' => env('CONSULAT_WEBSITE', 'https://consulat-senegal-paris.fr'),
    'consul_name' => env('CONSUL_NAME', ''),
    'consul_title' => env('CONSUL_TITLE', ''),
    'timezone' => env('CONSULAT_TIMEZONE', 'Europe/Paris'),
    'language' => env('CONSULAT_LANGUAGE', 'fr'),
    'currency' => env('CONSULAT_CURRENCY', 'EUR'),

    'info' => [
        'name' => env('CONSULAT_NAME', 'Consulat du Sénégal'),
        'city' => env('CONSULAT_CITY', 'Paris'),
        'country' => env('CONSULAT_COUNTRY', 'France'),
        'code' => env('CONSULAT_CODE', 'PAR'),
        'address' => env('CONSULAT_ADDRESS', '14 Avenue Robert Schuman, 92100 Boulogne-Billancourt'),
        'phone' => env('CONSULAT_PHONE', '+33 1 47 05 39 45'),
        'email' => env('CONSULAT_EMAIL', 'contact@consulat-senegal-paris.fr'),
        'website' => env('CONSULAT_WEBSITE', 'https://consulat-senegal-paris.fr'),
        'timezone' => env('CONSULAT_TIMEZONE', 'Europe/Paris'),
        'language' => env('CONSULAT_LANGUAGE', 'fr'),
        'currency' => env('CONSULAT_CURRENCY', 'EUR'),
    ],

    'logo' => env('CONSULAT_LOGO', '/assets/img/logosn.png'),

    'branding' => [
        'logo' => env('CONSULAT_LOGO', '/assets/img/logosn.png'),
        'favicon' => env('CONSULAT_FAVICON', '/assets/img/favicon/favicon.ico'),
        'primary_color' => env('CONSULAT_PRIMARY_COLOR', '#00A651'), // Vert du drapeau sénégalais
        'secondary_color' => env('CONSULAT_SECONDARY_COLOR', '#FEDD00'), // Jaune du drapeau sénégalais
        'accent_color' => env('CONSULAT_ACCENT_COLOR', '#E31E24'), // Rouge du drapeau sénégalais
    ],

    'services' => [
        'carte_consulaire' => env('CONSULAT_SERVICE_CARTE', true),
        'passeport' => env('CONSULAT_SERVICE_PASSEPORT', true),
        'visa' => env('CONSULAT_SERVICE_VISA', false),
        'actes_civils' => env('CONSULAT_SERVICE_ACTES', true),
        'legalisation' => env('CONSULAT_SERVICE_LEGALISATION', true),
        'assistance' => env('CONSULAT_SERVICE_ASSISTANCE', true),
    ],

    'working_hours' => [
        'monday' => env('CONSULAT_HOURS_MON', '09:00-17:00'),
        'tuesday' => env('CONSULAT_HOURS_TUE', '09:00-17:00'),
        'wednesday' => env('CONSULAT_HOURS_WED', '09:00-17:00'),
        'thursday' => env('CONSULAT_HOURS_THU', '09:00-17:00'),
        'friday' => env('CONSULAT_HOURS_FRI', '09:00-17:00'),
        'saturday' => env('CONSULAT_HOURS_SAT', 'closed'),
        'sunday' => env('CONSULAT_HOURS_SUN', 'closed'),
    ],

    'limits' => [
        'max_citizens' => env('CONSULAT_MAX_CITIZENS', 10000),
        'max_cards_per_day' => env('CONSULAT_MAX_CARDS_DAY', 50),
        'max_users' => env('CONSULAT_MAX_USERS', 20),
        'storage_limit_gb' => env('CONSULAT_STORAGE_LIMIT', 10),
    ],

    'features' => [
        'multi_language' => env('CONSULAT_FEATURE_MULTILANG', true),
        'sms_notifications' => env('CONSULAT_FEATURE_SMS', false),
        'email_notifications' => env('CONSULAT_FEATURE_EMAIL', true),
        'online_appointment' => env('CONSULAT_FEATURE_APPOINTMENT', true),
        'document_upload' => env('CONSULAT_FEATURE_UPLOAD', true),
        'payment_integration' => env('CONSULAT_FEATURE_PAYMENT', false),
    ],

    'integration' => [
        'senegal_gov_api' => env('SENEGAL_GOV_API_URL', null),
        'senegal_gov_key' => env('SENEGAL_GOV_API_KEY', null),
        'backup_server' => env('BACKUP_SERVER_URL', null),
        'support_email' => env('SUPPORT_EMAIL', 'support@senid.sn'),
        'update_server' => env('UPDATE_SERVER_URL', 'https://updates.senid.sn'),
    ],
];
