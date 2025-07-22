<?php

return [
    // Titles
    'title' => 'Gestion des Cartes Consulaires',
    'list' => 'Liste des cartes consulaires',
    'create' => 'Nouvelle carte consulaire',
    'edit' => 'Modifier la carte',
    'show' => 'Détails de la carte',
    'print' => 'Imprimer la carte',
    'preview' => 'Aperçu de la carte',

    // Fields
    'card_number' => 'Numéro de carte',
    'card_type' => 'Type de carte',
    'issue_date' => 'Date de délivrance',
    'expiry_date' => 'Date d\'expiration',
    'validity_years' => 'Durée de validité',
    'citizen' => 'Citoyen',
    'citizen_name' => 'Nom du citoyen',
    'qr_code' => 'Code QR',
    'barcode' => 'Code-barres',
    'serial_number' => 'Numéro de série',

    // Card Types
    'standard' => 'Standard',
    'temporary' => 'Temporaire',
    'diplomatic' => 'Diplomatique',
    'service' => 'Service',
    'special' => 'Spéciale',

    // Status
    'status' => 'Statut',
    'pending' => 'En attente',
    'approved' => 'Approuvée',
    'printed' => 'Imprimée',
    'delivered' => 'Livrée',
    'rejected' => 'Rejetée',
    'cancelled' => 'Annulée',
    'expired' => 'Expirée',
    'lost' => 'Perdue',
    'stolen' => 'Volée',
    'damaged' => 'Endommagée',

    // Actions
    'actions' => 'Actions',
    'approve_card' => 'Approuver la carte',
    'reject_card' => 'Rejeter la carte',
    'print_card' => 'Imprimer la carte',
    'deliver_card' => 'Livrer la carte',
    'cancel_card' => 'Annuler la carte',
    'renew_card' => 'Renouveler la carte',
    'replace_card' => 'Remplacer la carte',
    'view_details' => 'Voir les détails',
    'download_pdf' => 'Télécharger PDF',

    // Card Sections
    'front_side' => 'Recto',
    'back_side' => 'Verso',
    'personal_info' => 'Informations personnelles',
    'security_features' => 'Éléments de sécurité',
    'validity_info' => 'Informations de validité',
    'emergency_info' => 'Informations d\'urgence',
    'medical_info' => 'Informations médicales',

    // Messages
    'created_success' => 'Carte créée avec succès.',
    'updated_success' => 'Carte mise à jour avec succès.',
    'approved_success' => 'Carte approuvée avec succès.',
    'printed_success' => 'Carte imprimée avec succès.',
    'delivered_success' => 'Carte livrée avec succès.',
    'cancelled_success' => 'Carte annulée avec succès.',
    'not_found' => 'Carte introuvable.',
    'already_exists' => 'Une carte active existe déjà pour ce citoyen.',
    'confirm_approve' => 'Êtes-vous sûr de vouloir approuver cette carte ?',
    'confirm_reject' => 'Êtes-vous sûr de vouloir rejeter cette carte ?',
    'confirm_cancel' => 'Êtes-vous sûr de vouloir annuler cette carte ?',
    'no_cards' => 'Aucune carte consulaire.',

    // Validation
    'citizen_required' => 'Veuillez sélectionner un citoyen',
    'type_required' => 'Veuillez sélectionner un type de carte',
    'validity_required' => 'Veuillez spécifier la durée de validité',
    'documents_missing' => 'Documents manquants pour ce citoyen',

    // Print
    'print_preview' => 'Aperçu avant impression',
    'print_settings' => 'Paramètres d\'impression',
    'print_quality' => 'Qualité d\'impression',
    'print_format' => 'Format d\'impression',
    'batch_print' => 'Impression par lot',

    // Other
    'validity' => 'Validité',
    'valid_until' => 'Valide jusqu\'au',
    'expires_in' => 'Expire dans',
    'expired_since' => 'Expirée depuis',
    'days' => 'jours',
    'months' => 'mois',
    'years' => 'ans',
    'automatic_creation' => 'Création automatique',
    'manual_creation' => 'Création manuelle',
    'duplicate_check' => 'Vérification des doublons',
    'security_code' => 'Code de sécurité',
    'hologram' => 'Hologramme',
    'watermark' => 'Filigrane',
    'microtext' => 'Microtexte',
    'guilloche' => 'Guilloche',
    'mrz' => 'Zone de lecture automatique (MRZ)',
];
