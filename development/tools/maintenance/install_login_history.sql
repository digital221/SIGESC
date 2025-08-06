-- Script SQL pour l'installation du système d'historique des connexions pour SENID

-- Vérifier si la table login_history existe déjà et la supprimer si c'est le cas
DROP TABLE IF EXISTS `login_history`;

-- Créer la table login_history
CREATE TABLE `login_history` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` VARCHAR(255) NULL,
    `device_type` VARCHAR(255) NULL,
    `browser` VARCHAR(255) NULL,
    `platform` VARCHAR(255) NULL,
    `location` VARCHAR(255) NULL,
    `status` VARCHAR(255) DEFAULT 'success',
    `is_current` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Créer des exemples d'historique pour l'utilisateur admin
INSERT INTO `login_history` (
    `user_id`, 
    `ip_address`, 
    `user_agent`, 
    `device_type`, 
    `browser`, 
    `platform`, 
    `location`, 
    `status`, 
    `is_current`, 
    `created_at`, 
    `updated_at`
) VALUES (
    (SELECT `id` FROM `users` WHERE `email` = 'admin@senid.local' LIMIT 1),
    '127.0.0.1',
    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko)',
    'desktop',
    'Safari',
    'macOS',
    'Dakar, SN',
    'success',
    1,
    NOW(),
    NOW()
);

-- Ajouter une session terminée (plus ancienne)
INSERT INTO `login_history` (
    `user_id`, 
    `ip_address`, 
    `user_agent`, 
    `device_type`, 
    `browser`, 
    `platform`, 
    `location`, 
    `status`, 
    `is_current`, 
    `created_at`, 
    `updated_at`
) VALUES (
    (SELECT `id` FROM `users` WHERE `email` = 'admin@senid.local' LIMIT 1),
    '192.168.1.1',
    'Mozilla/5.0 (iPhone; CPU iPhone OS 15_0 like Mac OS X)',
    'mobile',
    'Safari Mobile',
    'iOS',
    'Paris, FR',
    'logout',
    0,
    DATE_SUB(NOW(), INTERVAL 1 DAY),
    DATE_SUB(NOW(), INTERVAL 1 DAY)
);

-- Ajouter un exemple de tentative de connexion échouée
INSERT INTO `login_history` (
    `user_id`, 
    `ip_address`, 
    `user_agent`, 
    `device_type`, 
    `browser`, 
    `platform`, 
    `location`, 
    `status`, 
    `is_current`, 
    `created_at`, 
    `updated_at`
) VALUES (
    (SELECT `id` FROM `users` WHERE `email` = 'admin@senid.local' LIMIT 1),
    '203.0.113.1',
    'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
    'desktop',
    'Chrome',
    'Windows',
    'New York, US',
    'failed',
    0,
    DATE_SUB(NOW(), INTERVAL 2 DAY),
    DATE_SUB(NOW(), INTERVAL 2 DAY)
);
