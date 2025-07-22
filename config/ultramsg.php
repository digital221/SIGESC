<?php

return [
    /*
    |--------------------------------------------------------------------------
    | UltraMsg WhatsApp Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration pour l'intégration WhatsApp via UltraMsg
    |
    */

    'instance_id' => env('ULTRAMSG_INSTANCE_ID', ''),
    'token' => env('ULTRAMSG_TOKEN', ''),
    'base_url' => env('ULTRAMSG_BASE_URL', 'https://api.ultramsg.com'),
    
    /*
    |--------------------------------------------------------------------------
    | API Settings (selon documentation officielle UltraMsg)
    |--------------------------------------------------------------------------
    */
    
    'timeout' => env('ULTRAMSG_TIMEOUT', 30), // Timeout en secondes
    'priority' => env('ULTRAMSG_PRIORITY', 1), // Priorité des messages (1-5)
    'debug_mode' => filter_var(env('ULTRAMSG_DEBUG_MODE', 'false'), FILTER_VALIDATE_BOOLEAN), // Mode debug

    /*
    |--------------------------------------------------------------------------
    | Notification Settings
    |--------------------------------------------------------------------------
    */

    'notifications' => [
        'enabled' => filter_var(env('ULTRAMSG_NOTIFICATIONS_ENABLED', 'false'), FILTER_VALIDATE_BOOLEAN),
        'default_country_code' => env('ULTRAMSG_DEFAULT_COUNTRY_CODE', '+221'), // Sénégal
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Test Settings
    |--------------------------------------------------------------------------
    */
    
    'test_phone_number' => env('ULTRAMSG_TEST_PHONE_NUMBER', ''), // Numéro pour les tests

    /*
    |--------------------------------------------------------------------------
    | Message Templates
    |--------------------------------------------------------------------------
    */

    'templates' => [
        'card_created' => "🇸🇳 *SENID - Consulat du Sénégal*\n\n✅ Votre carte consulaire a été créée avec succès!\n\n📋 *Détails:*\n• Numéro: {card_number}\n• Statut: En attente d'approbation\n\nVous recevrez une notification dès que votre carte sera approuvée.",

        'card_approved' => "🇸🇳 *SENID - Consulat du Sénégal*\n\n🎉 Bonne nouvelle! Votre carte consulaire a été approuvée.\n\n📋 *Détails:*\n• Numéro: {card_number}\n• Date d'émission: {issue_date}\n• Date d'expiration: {expiry_date}\n\nVotre carte est maintenant prête pour l'impression.",

        'card_printed' => "🇸🇳 *SENID - Consulat du Sénégal*\n\n🖨️ Votre carte consulaire a été imprimée!\n\n📋 *Détails:*\n• Numéro: {card_number}\n\nVous pouvez venir la récupérer au consulat.",

        'card_delivered' => "🇸🇳 *SENID - Consulat du Sénégal*\n\n✅ Votre carte consulaire vous a été remise.\n\n📋 *Détails:*\n• Numéro: {card_number}\n• Date de remise: {delivery_date}\n\nMerci de votre confiance!",

        'card_rejected' => "🇸🇳 *SENID - Consulat du Sénégal*\n\n❌ Votre demande de carte consulaire a été rejetée.\n\n📋 *Détails:*\n• Numéro: {card_number}\n• Raison: {reason}\n\nVeuillez contacter le consulat pour plus d'informations.",

        'card_validated' => "🇸🇳 *SENID - Consulat du Sénégal*\n\n✅ Votre carte consulaire a été validée par le superviseur.\n\n📋 *Détails:*\n• Numéro: {card_number}\n\nElle est maintenant en attente d'approbation finale.",

        'card_submitted' => "🇸🇳 *SENID - Consulat du Sénégal*\n\n📤 Votre carte consulaire a été soumise pour validation.\n\n📋 *Détails:*\n• Numéro: {card_number}\n\nVous recevrez une notification dès qu'elle sera traitée.",

        'card_expiring' => "🇸🇳 *SENID - Consulat du Sénégal*\n\n⚠️ *Rappel:* Votre carte consulaire expire bientôt.\n\n📋 *Détails:*\n• Numéro: {card_number}\n• Date d'expiration: {expiry_date}\n\nPensez à la renouveler.",

        'card_expired' => "🇸🇳 *SENID - Consulat du Sénégal*\n\n⚠️ Votre carte consulaire a expiré.\n\n📋 *Détails:*\n• Numéro: {card_number}\n• Date d'expiration: {expiry_date}\n\nVeuillez procéder au renouvellement.",

        'card_cancelled' => "🇸🇳 *SENID - Consulat du Sénégal*\n\n❌ Votre carte consulaire a été annulée.\n\n📋 *Détails:*\n• Numéro: {card_number}\n• Raison: {reason}\n\nContactez le consulat pour plus d'informations.",

        'card_renewed' => "🇸🇳 *SENID - Consulat du Sénégal*\n\n🔄 Votre carte consulaire a été renouvelée.\n\n📋 *Détails:*\n• Ancien numéro: {old_card_number}\n• Nouveau numéro: {card_number}\n\nVotre nouvelle carte est en cours de traitement.",

        'passport_expiring' => "🇸🇳 *SENID - Consulat du Sénégal*\n\n⚠️ *Attention:* Votre passeport expire bientôt.\n\n📋 *Détails:*\n• Numéro de passeport: {passport_number}\n• Date d'expiration: {expiry_date}\n\nVeuillez prendre rendez-vous pour le renouvellement.",
    ],
];
