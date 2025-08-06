<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Birth Records Module Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration options for the Birth Records digitalization module
    | of the SIGESC system.
    |
    */

    'enabled' => env('BIRTH_RECORDS_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | OCR Configuration
    |--------------------------------------------------------------------------
    */

    'ocr' => [
        'enabled' => env('BIRTH_RECORDS_OCR_ENABLED', true),
        'tesseract_path' => env('TESSERACT_PATH', '/usr/bin/tesseract'),
        'confidence_threshold' => env('OCR_CONFIDENCE_THRESHOLD', 75),
        'max_file_size' => env('OCR_MAX_FILE_SIZE', 10240), // KB
        'supported_formats' => ['pdf'],
        'languages' => ['fra', 'eng'],
        'timeout' => env('OCR_TIMEOUT', 300), // seconds
        
        // Google Vision API (optional)
        'google_vision' => [
            'enabled' => env('GOOGLE_VISION_ENABLED', false),
            'key_file' => env('GOOGLE_VISION_KEY_FILE'),
            'project_id' => env('GOOGLE_VISION_PROJECT_ID'),
        ],
        
        // Processing options
        'batch_size' => env('OCR_BATCH_SIZE', 10),
        'retry_attempts' => env('OCR_RETRY_ATTEMPTS', 3),
        'cleanup_temp_files' => env('OCR_CLEANUP_TEMP', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | PDF Generation Configuration
    |--------------------------------------------------------------------------
    */

    'pdf' => [
        'enabled' => env('BIRTH_RECORDS_PDF_ENABLED', true),
        'watermark' => env('PDF_WATERMARK', 'ORIGINAL'),
        'quality' => env('PDF_QUALITY', 150),
        'security_enabled' => env('PDF_SECURITY_ENABLED', true),
        
        // Paths
        'logo_path' => public_path('assets/img/branding/logosn.png'),
        'seal_path' => public_path('assets/img/branding/seal.png'),
        'background_path' => public_path('assets/img/branding/certificate-bg.png'),
        
        // Templates
        'templates' => [
            'official' => 'pdfs.birth-certificate-official',
            'extract' => 'pdfs.birth-certificate-extract',
        ],
        
        // Security features
        'security' => [
            'microtext_enabled' => true,
            'border_pattern_enabled' => true,
            'reference_code_enabled' => true,
            'checksum_enabled' => true,
        ],
        
        // Batch processing
        'batch_limit' => env('PDF_BATCH_LIMIT', 50),
        'archive_format' => 'zip',
        'cleanup_archives_after' => 24, // hours
    ],

    /*
    |--------------------------------------------------------------------------
    | QR Code Configuration
    |--------------------------------------------------------------------------
    */

    'qr_code' => [
        'size' => env('QR_CODE_SIZE', 100),
        'margin' => env('QR_CODE_MARGIN', 2),
        'error_correction' => env('QR_CODE_ERROR_CORRECTION', 'H'),
        'format' => 'svg',
        'encoding' => 'UTF-8',
        
        // Verification
        'verification_url_base' => env('APP_URL') . '/verify/birth-record',
        'expiry_hours' => env('QR_CODE_EXPIRY_HOURS', null), // null = never expires
    ],

    /*
    |--------------------------------------------------------------------------
    | Storage Configuration
    |--------------------------------------------------------------------------
    */

    'storage' => [
        'disk' => env('BIRTH_RECORDS_STORAGE_DISK', 'private'),
        'paths' => [
            'certificates' => 'birth-certificates',
            'official' => 'birth-certificates/official',
            'extracts' => 'birth-certificates/extracts',
            'temp' => env('BIRTH_RECORDS_TEMP_PATH', 'temp/birth-records'),
            'archives' => env('BIRTH_RECORDS_ARCHIVE_PATH', 'archives/birth-records'),
            'ocr_temp' => 'temp/ocr',
        ],
        
        // File retention
        'retention' => [
            'temp_files' => 24, // hours
            'archives' => 30, // days
            'logs' => 90, // days
        ],
        
        // Cleanup schedule
        'cleanup' => [
            'enabled' => true,
            'schedule' => 'daily',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Workflow Configuration
    |--------------------------------------------------------------------------
    */

    'workflow' => [
        'statuses' => [
            'brouillon' => 'Brouillon',
            'soumis' => 'Soumis pour validation',
            'en_revision' => 'En cours de révision',
            'valide' => 'Validé',
            'rejete' => 'Rejeté',
            'archive' => 'Archivé',
            'supprime' => 'Supprimé'
        ],
        
        'transitions' => [
            'brouillon' => ['soumis', 'supprime'],
            'soumis' => ['en_revision', 'valide', 'rejete', 'brouillon'],
            'en_revision' => ['valide', 'rejete', 'brouillon'],
            'valide' => ['archive', 'en_revision'],
            'rejete' => ['brouillon', 'supprime'],
            'archive' => ['valide'],
            'supprime' => []
        ],
        
        'permissions' => [
            'soumis' => 'birth-records.submit',
            'en_revision' => 'birth-records.review',
            'valide' => 'birth-records.validate',
            'rejete' => 'birth-records.validate',
            'archive' => 'birth-records.archive',
            'supprime' => 'birth-records.delete'
        ],
        
        // Auto-actions
        'auto_generate_pdf' => true,
        'auto_send_notifications' => true,
        'auto_archive_after_days' => env('BIRTH_RECORDS_AUTO_ARCHIVE_DAYS', null),
    ],

    /*
    |--------------------------------------------------------------------------
    | Validation Rules
    |--------------------------------------------------------------------------
    */

    'validation' => [
        'required_fields' => [
            'prenom_enfant',
            'nom_enfant',
            'date_naissance',
            'sexe',
            'lieu_naissance',
            'prenom_mere',
            'nom_mere'
        ],
        
        'optional_fields' => [
            'heure_naissance',
            'prenom_pere',
            'nom_pere',
            'centre',
            'commune',
            'ville',
            'region'
        ],
        
        // Field validation rules
        'rules' => [
            'prenom_enfant' => 'required|string|max:100',
            'nom_enfant' => 'required|string|max:100',
            'date_naissance' => 'required|date|before:today',
            'sexe' => 'required|in:masculin,féminin',
            'lieu_naissance' => 'required|string|max:200',
            'prenom_mere' => 'required|string|max:100',
            'nom_mere' => 'required|string|max:100',
            'prenom_pere' => 'nullable|string|max:100',
            'nom_pere' => 'nullable|string|max:100',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Reference Generation
    |--------------------------------------------------------------------------
    */

    'reference' => [
        'format' => 'ACT-{year}-{number}',
        'number_padding' => 4,
        'certificate_format' => 'CERT-{year}{month}-{sequence}',
        'sequence_padding' => 4,
    ],

    /*
    |--------------------------------------------------------------------------
    | Notifications Configuration
    |--------------------------------------------------------------------------
    */

    'notifications' => [
        'enabled' => env('BIRTH_RECORDS_NOTIFICATIONS_ENABLED', true),
        'channels' => ['mail', 'database'],
        
        'events' => [
            'submitted' => true,
            'validated' => true,
            'rejected' => true,
            'archived' => true,
        ],
        
        // Email templates
        'mail_templates' => [
            'submitted' => 'emails.birth-records.submitted',
            'validated' => 'emails.birth-records.validated',
            'rejected' => 'emails.birth-records.rejected',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | API Configuration
    |--------------------------------------------------------------------------
    */

    'api' => [
        'enabled' => env('BIRTH_RECORDS_API_ENABLED', true),
        'rate_limit' => env('BIRTH_RECORDS_API_RATE_LIMIT', '60,1'),
        'authentication' => 'sanctum',
        
        'endpoints' => [
            'public_verification' => true,
            'statistics' => true,
            'ocr_processing' => false, // Admin only
            'pdf_generation' => false, // Admin only
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Dashboard Configuration
    |--------------------------------------------------------------------------
    */

    'dashboard' => [
        'refresh_interval' => 30, // seconds
        'chart_colors' => [
            'primary' => '#696cff',
            'success' => '#71dd37',
            'warning' => '#ffab00',
            'danger' => '#ff3e1d',
            'info' => '#03c3ec',
            'secondary' => '#8592a3'
        ],
        
        'statistics' => [
            'cache_duration' => 300, // seconds
            'real_time_updates' => true,
        ],
        
        'charts' => [
            'monthly_evolution' => true,
            'status_distribution' => true,
            'gender_distribution' => true,
            'centers_performance' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Configuration
    |--------------------------------------------------------------------------
    */

    'security' => [
        'public_verification' => [
            'rate_limit' => '10,1', // 10 requests per minute
            'require_captcha' => env('BIRTH_RECORDS_CAPTCHA_ENABLED', false),
            'log_attempts' => true,
            'block_suspicious_ips' => true,
        ],
        
        'file_upload' => [
            'max_size' => 10240, // KB
            'allowed_types' => ['pdf'],
            'scan_for_malware' => env('BIRTH_RECORDS_MALWARE_SCAN', false),
        ],
        
        'data_protection' => [
            'encrypt_sensitive_fields' => true,
            'anonymize_exports' => false,
            'audit_access' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Configuration
    |--------------------------------------------------------------------------
    */

    'performance' => [
        'cache' => [
            'statistics' => 300, // seconds
            'dashboard_data' => 60, // seconds
            'verification_results' => 3600, // seconds
        ],
        
        'pagination' => [
            'default_per_page' => 25,
            'max_per_page' => 100,
        ],
        
        'background_processing' => [
            'ocr_queue' => 'ocr',
            'pdf_queue' => 'pdf',
            'notification_queue' => 'notifications',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Localization
    |--------------------------------------------------------------------------
    */

    'localization' => [
        'default_locale' => 'fr',
        'supported_locales' => ['fr', 'en'],
        'date_format' => 'd/m/Y',
        'datetime_format' => 'd/m/Y H:i',
        'timezone' => 'Africa/Dakar',
    ],

    /*
    |--------------------------------------------------------------------------
    | Integration Configuration
    |--------------------------------------------------------------------------
    */

    'integrations' => [
        'external_apis' => [
            'enabled' => false,
            'timeout' => 30,
            'retry_attempts' => 3,
        ],
        
        'webhooks' => [
            'enabled' => env('BIRTH_RECORDS_WEBHOOKS_ENABLED', false),
            'secret' => env('BIRTH_RECORDS_WEBHOOK_SECRET'),
            'timeout' => 10,
        ],
    ],

];
