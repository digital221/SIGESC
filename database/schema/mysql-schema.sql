/*M!999999\- enable the sandbox mode */ 
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `consulate_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_consulate_id_foreign` (`consulate_id`),
  CONSTRAINT `activity_logs_consulate_id_foreign` FOREIGN KEY (`consulate_id`) REFERENCES `consulates` (`id`) ON DELETE SET NULL,
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `appointments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `appointments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `appointment_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `time_slot_id` bigint(20) unsigned NOT NULL,
  `citizen_id` bigint(20) unsigned DEFAULT NULL,
  `service_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `booking_method` enum('online','phone','walk_in','agent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'online',
  `citizen_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `citizen_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `citizen_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `citizen_card_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purpose` text COLLATE utf8mb4_unicode_ci,
  `required_documents` json DEFAULT NULL,
  `special_requests` text COLLATE utf8mb4_unicode_ci,
  `estimated_fee` decimal(10,2) DEFAULT NULL,
  `status` enum('scheduled','confirmed','checked_in','in_progress','completed','no_show','cancelled','rescheduled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scheduled',
  `priority` enum('normal','urgent','vip') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `scheduled_at` timestamp NULL DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `checked_in_at` timestamp NULL DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `reminder_sent` tinyint(1) NOT NULL DEFAULT '0',
  `reminder_sent_at` timestamp NULL DEFAULT NULL,
  `confirmation_sent` tinyint(1) NOT NULL DEFAULT '0',
  `confirmation_sent_at` timestamp NULL DEFAULT NULL,
  `cancellation_reason` text COLLATE utf8mb4_unicode_ci,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `assigned_to` bigint(20) unsigned DEFAULT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `appointments_appointment_number_unique` (`appointment_number`),
  KEY `appointments_time_slot_id_foreign` (`time_slot_id`),
  KEY `appointments_citizen_id_foreign` (`citizen_id`),
  KEY `appointments_assigned_to_foreign` (`assigned_to`),
  KEY `appointments_created_by_foreign` (`created_by`),
  KEY `appointments_updated_by_foreign` (`updated_by`),
  KEY `appointments_status_scheduled_at_index` (`status`,`scheduled_at`),
  KEY `appointments_service_type_status_index` (`service_type`,`status`),
  KEY `appointments_citizen_card_number_index` (`citizen_card_number`),
  KEY `appointments_created_at_index` (`created_at`),
  CONSTRAINT `appointments_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`),
  CONSTRAINT `appointments_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE SET NULL,
  CONSTRAINT `appointments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `appointments_time_slot_id_foreign` FOREIGN KEY (`time_slot_id`) REFERENCES `time_slots` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `birth_certificates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `birth_certificates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `citizen_id` bigint(20) unsigned NOT NULL,
  `certificate_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `certificate_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'birth_certificate',
  `status` enum('draft','pending','approved','issued','rejected','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `child_first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `child_last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `birth_date` date NOT NULL,
  `birth_time` time DEFAULT NULL,
  `birth_place` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `birth_country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sénégal',
  `birth_region` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birth_department` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birth_commune` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` enum('M','F') COLLATE utf8mb4_unicode_ci NOT NULL,
  `father_first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `father_last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `father_birth_date` date DEFAULT NULL,
  `father_birth_place` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `father_nationality` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `father_profession` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `father_nin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mother_first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mother_last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mother_birth_date` date DEFAULT NULL,
  `mother_birth_place` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mother_nationality` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mother_profession` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mother_nin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `declarant_first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `declarant_last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `declarant_relationship` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `declarant_nin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `declaration_date` date DEFAULT NULL,
  `registration_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registry_office` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registrar_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registration_date` date DEFAULT NULL,
  `requested_by` bigint(20) unsigned DEFAULT NULL,
  `processed_by` bigint(20) unsigned DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `requested_at` timestamp NULL DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `issued_at` timestamp NULL DEFAULT NULL,
  `required_documents` json DEFAULT NULL,
  `submitted_documents` json DEFAULT NULL,
  `verification_notes` json DEFAULT NULL,
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `qr_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `security_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `digital_signature` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `fee_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `payment_status` enum('pending','paid','refunded','waived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `birth_certificates_certificate_number_unique` (`certificate_number`),
  UNIQUE KEY `birth_certificates_qr_code_unique` (`qr_code`),
  KEY `birth_certificates_requested_by_foreign` (`requested_by`),
  KEY `birth_certificates_processed_by_foreign` (`processed_by`),
  KEY `birth_certificates_approved_by_foreign` (`approved_by`),
  KEY `birth_certificates_citizen_id_index` (`citizen_id`),
  KEY `birth_certificates_certificate_number_index` (`certificate_number`),
  KEY `birth_certificates_status_index` (`status`),
  KEY `birth_certificates_birth_date_index` (`birth_date`),
  KEY `birth_certificates_registration_number_index` (`registration_number`),
  KEY `birth_certificates_qr_code_index` (`qr_code`),
  KEY `birth_certificates_father_nin_index` (`father_nin`),
  KEY `birth_certificates_mother_nin_index` (`mother_nin`),
  KEY `birth_certificates_declarant_nin_index` (`declarant_nin`),
  KEY `child_identity_index` (`child_first_name`,`child_last_name`,`birth_date`),
  KEY `workflow_index` (`status`,`requested_at`),
  CONSTRAINT `birth_certificates_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `birth_certificates_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE,
  CONSTRAINT `birth_certificates_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `birth_certificates_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `birth_declarations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `birth_declarations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `citizen_id` bigint(20) unsigned NOT NULL,
  `declaration_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `child_first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `child_last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `birth_date` date NOT NULL,
  `birth_place` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `birth_time` time DEFAULT NULL,
  `gender` enum('male','female') COLLATE utf8mb4_unicode_ci NOT NULL,
  `father_first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `father_last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `father_nationality` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `father_profession` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mother_first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mother_last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mother_maiden_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mother_nationality` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mother_profession` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `witnesses` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','validated','registered','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `documents` json DEFAULT NULL,
  `declared_by` bigint(20) unsigned NOT NULL,
  `validated_by` bigint(20) unsigned DEFAULT NULL,
  `declared_at` timestamp NOT NULL,
  `validated_at` timestamp NULL DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `birth_declarations_declaration_number_unique` (`declaration_number`),
  KEY `birth_declarations_declared_by_foreign` (`declared_by`),
  KEY `birth_declarations_validated_by_foreign` (`validated_by`),
  KEY `birth_declarations_citizen_id_status_index` (`citizen_id`,`status`),
  KEY `birth_declarations_declaration_number_index` (`declaration_number`),
  KEY `birth_declarations_birth_date_index` (`birth_date`),
  CONSTRAINT `birth_declarations_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE,
  CONSTRAINT `birth_declarations_declared_by_foreign` FOREIGN KEY (`declared_by`) REFERENCES `users` (`id`),
  CONSTRAINT `birth_declarations_validated_by_foreign` FOREIGN KEY (`validated_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `birth_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `birth_records` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `annee_registre` int(11) NOT NULL COMMENT 'Année du registre (ex: 2018)',
  `numero_registre` int(11) NOT NULL COMMENT 'Numéro du registre (ex: 579)',
  `numero_registre_lettres` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Numéro en lettres (ex: cinq cent soixante-dix-neuf)',
  `date_naissance` date NOT NULL COMMENT 'Date de naissance',
  `heure_naissance` time DEFAULT NULL COMMENT 'Heure de naissance',
  `lieu_naissance` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Lieu de naissance',
  `sexe` enum('masculin','feminin') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Sexe de l''enfant',
  `prenom_enfant` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Prénom(s) de l''enfant',
  `nom_enfant` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom de famille de l''enfant',
  `prenom_pere` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Prénom(s) du père',
  `nom_pere` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nom du père',
  `prenom_mere` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Prénom(s) de la mère',
  `nom_mere` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom de la mère',
  `centre` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Centre d''état civil',
  `commune` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Commune',
  `ville` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ville',
  `region` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Région',
  `extrait_date` date DEFAULT NULL COMMENT 'Date de l''extrait',
  `extrait_lieu` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Lieu de délivrance de l''extrait',
  `officier_etat_civil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nom de l''officier d''état civil',
  `scan_original_pdf` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Chemin vers le scan PDF original',
  `qr_code_verification_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'URL de vérification QR code',
  `statut_validation` enum('en_attente','valide','rejete') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en_attente' COMMENT 'Statut de validation de l''acte',
  `ajoute_par` bigint(20) unsigned NOT NULL,
  `valide_par` bigint(20) unsigned DEFAULT NULL,
  `valide_le` timestamp NULL DEFAULT NULL COMMENT 'Date de validation',
  `consular_post_id` bigint(20) unsigned DEFAULT NULL,
  `ocr_data` json DEFAULT NULL COMMENT 'Données extraites par OCR',
  `ocr_confidence` decimal(5,2) DEFAULT NULL COMMENT 'Niveau de confiance OCR (0-100)',
  `signature_electronique` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Signature électronique',
  `signature_date` timestamp NULL DEFAULT NULL COMMENT 'Date de signature électronique',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_registre_number` (`annee_registre`,`numero_registre`),
  KEY `birth_records_consular_post_id_foreign` (`consular_post_id`),
  KEY `birth_records_annee_registre_statut_validation_index` (`annee_registre`,`statut_validation`),
  KEY `birth_records_date_naissance_index` (`date_naissance`),
  KEY `birth_records_nom_enfant_prenom_enfant_index` (`nom_enfant`,`prenom_enfant`),
  KEY `birth_records_centre_commune_index` (`centre`,`commune`),
  KEY `birth_records_statut_validation_created_at_index` (`statut_validation`,`created_at`),
  KEY `birth_records_ajoute_par_index` (`ajoute_par`),
  KEY `birth_records_valide_par_index` (`valide_par`),
  CONSTRAINT `birth_records_ajoute_par_foreign` FOREIGN KEY (`ajoute_par`) REFERENCES `users` (`id`),
  CONSTRAINT `birth_records_consular_post_id_foreign` FOREIGN KEY (`consular_post_id`) REFERENCES `consular_posts` (`id`),
  CONSTRAINT `birth_records_valide_par_foreign` FOREIGN KEY (`valide_par`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `bureaux_vote`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bureaux_vote` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `commune_id` bigint(20) unsigned NOT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `electeurs_inscrits` int(11) NOT NULL DEFAULT '0',
  `statut` enum('ouvert','ferme','incident','suspendu') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ferme',
  `heure_ouverture` time NOT NULL DEFAULT '08:00:00',
  `heure_fermeture` time NOT NULL DEFAULT '18:00:00',
  `actif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bureaux_vote_code_unique` (`code`),
  KEY `bureaux_vote_commune_id_foreign` (`commune_id`),
  CONSTRAINT `bureaux_vote_commune_id_foreign` FOREIGN KEY (`commune_id`) REFERENCES `communes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `candidates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `candidates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `election_id` bigint(20) unsigned NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `party` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `biography` text COLLATE utf8mb4_unicode_ci,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_number` int(11) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `candidates_election_id_is_active_index` (`election_id`,`is_active`),
  KEY `candidates_order_number_index` (`order_number`),
  CONSTRAINT `candidates_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `card_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `card_templates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `consulate_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `front_template_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `back_template_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `front_fields` json DEFAULT NULL,
  `back_fields` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `card_templates_consulate_id_foreign` (`consulate_id`),
  CONSTRAINT `card_templates_consulate_id_foreign` FOREIGN KEY (`consulate_id`) REFERENCES `consulates` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `centres_vote_diaspora`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `centres_vote_diaspora` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ville_diaspora_id` bigint(20) unsigned NOT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `electeurs_inscrits` int(11) NOT NULL DEFAULT '0',
  `statut` enum('ouvert','ferme','incident','suspendu') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ferme',
  `heure_ouverture` time NOT NULL DEFAULT '08:00:00',
  `heure_fermeture` time NOT NULL DEFAULT '18:00:00',
  `fuseau_horaire` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'UTC',
  `actif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `centres_vote_diaspora_code_unique` (`code`),
  KEY `centres_vote_diaspora_ville_diaspora_id_foreign` (`ville_diaspora_id`),
  CONSTRAINT `centres_vote_diaspora_ville_diaspora_id_foreign` FOREIGN KEY (`ville_diaspora_id`) REFERENCES `villes_diaspora` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `certificates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `certificates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `citizen_id` bigint(20) unsigned NOT NULL,
  `certificate_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `certificate_type` enum('residence','birth','death','marriage','divorce','nationality','good_conduct','single_status','life','income','employment','student','custom') COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `urgency_level` enum('normal','urgent','emergency') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `status` enum('draft','submitted','processing','approved','issued','delivered','rejected','cancelled','expired') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `requested_by` bigint(20) unsigned NOT NULL,
  `processed_by` bigint(20) unsigned DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `issued_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `issued_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `appointment_date` timestamp NULL DEFAULT NULL,
  `fee_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `fee_paid` tinyint(1) NOT NULL DEFAULT '0',
  `payment_method` enum('cash','card','transfer','mobile','check') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_method` enum('pickup','mail','courier','email') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pickup',
  `delivery_address` text COLLATE utf8mb4_unicode_ci,
  `tracking_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verification_code` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qr_code_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `certificate_file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `template_used` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `custom_fields` json DEFAULT NULL,
  `academic_institution` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `academic_year` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scholarship_amount` decimal(10,2) DEFAULT NULL,
  `scholarship_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_registration_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `export_destination_country` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `investment_sector` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `investment_amount` decimal(15,2) DEFAULT NULL,
  `diaspora_region` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `community_role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `event_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cultural_description` text COLLATE utf8mb4_unicode_ci,
  `professional_field` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `license_authority` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `medical_exam_date` date DEFAULT NULL,
  `medical_examiner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax_period` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax_amount_paid` decimal(12,2) DEFAULT NULL,
  `customs_office` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `goods_description` text COLLATE utf8mb4_unicode_ci,
  `goods_value` decimal(12,2) DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `rejected_reason` text COLLATE utf8mb4_unicode_ci,
  `cancellation_reason` text COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `certificates_certificate_number_unique` (`certificate_number`),
  UNIQUE KEY `certificates_verification_code_unique` (`verification_code`),
  KEY `certificates_requested_by_foreign` (`requested_by`),
  KEY `certificates_processed_by_foreign` (`processed_by`),
  KEY `certificates_approved_by_foreign` (`approved_by`),
  KEY `certificates_status_created_at_index` (`status`,`created_at`),
  KEY `certificates_certificate_type_status_index` (`certificate_type`,`status`),
  KEY `certificates_urgency_level_status_index` (`urgency_level`,`status`),
  KEY `certificates_citizen_id_status_index` (`citizen_id`,`status`),
  KEY `certificates_verification_code_index` (`verification_code`),
  KEY `certificates_issued_date_index` (`issued_date`),
  KEY `certificates_expiry_date_index` (`expiry_date`),
  KEY `certificates_fee_paid_status_index` (`fee_paid`,`status`),
  KEY `certificates_delivery_method_status_index` (`delivery_method`,`status`),
  KEY `certificates_created_at_index` (`created_at`),
  KEY `certificates_updated_at_index` (`updated_at`),
  KEY `certificates_status_urgency_level_created_at_index` (`status`,`urgency_level`,`created_at`),
  KEY `certificates_certificate_type_status_created_at_index` (`certificate_type`,`status`,`created_at`),
  KEY `certificates_citizen_id_certificate_type_status_index` (`citizen_id`,`certificate_type`,`status`),
  CONSTRAINT `certificates_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `certificates_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE,
  CONSTRAINT `certificates_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `certificates_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `circonscriptions_diaspora`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `circonscriptions_diaspora` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `actif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `circonscriptions_diaspora_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `country_code` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom de la ville',
  `name_ascii` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nom ASCII',
  `admin_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Région/État/Province',
  `admin_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Code région/État',
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `population` int(11) DEFAULT NULL,
  `timezone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_capital` tinyint(1) NOT NULL DEFAULT '0',
  `is_major_city` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Ville importante',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cities_country_code_index` (`country_code`),
  KEY `cities_name_index` (`name`),
  KEY `cities_is_capital_index` (`is_capital`),
  KEY `cities_is_major_city_index` (`is_major_city`),
  KEY `cities_is_active_index` (`is_active`),
  KEY `cities_country_code_name_index` (`country_code`,`name`),
  CONSTRAINT `cities_country_code_foreign` FOREIGN KEY (`country_code`) REFERENCES `countries` (`code`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `citizen_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `citizen_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `citizen_id` bigint(20) unsigned NOT NULL,
  `action_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entity_id` bigint(20) unsigned DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `performed_by` bigint(20) unsigned NOT NULL,
  `performed_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `citizen_logs_performed_by_foreign` (`performed_by`),
  KEY `citizen_logs_citizen_id_performed_at_index` (`citizen_id`,`performed_at`),
  KEY `citizen_logs_module_action_type_index` (`module`,`action_type`),
  CONSTRAINT `citizen_logs_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE,
  CONSTRAINT `citizen_logs_performed_by_foreign` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `citizen_packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `citizen_packages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `citizen_id` bigint(20) unsigned NOT NULL,
  `service_package_id` bigint(20) unsigned NOT NULL,
  `paid_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','paid','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchased_at` date NOT NULL,
  `expires_at` date NOT NULL,
  `first_used_at` date DEFAULT NULL,
  `appointments_used` int(11) NOT NULL DEFAULT '0',
  `appointments_remaining` int(11) DEFAULT NULL,
  `status` enum('active','expired','cancelled','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `internal_notes` text COLLATE utf8mb4_unicode_ci,
  `services_used` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `citizen_packages_citizen_id_status_index` (`citizen_id`,`status`),
  KEY `citizen_packages_service_package_id_status_index` (`service_package_id`,`status`),
  KEY `citizen_packages_expires_at_status_index` (`expires_at`,`status`),
  CONSTRAINT `citizen_packages_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE,
  CONSTRAINT `citizen_packages_service_package_id_foreign` FOREIGN KEY (`service_package_id`) REFERENCES `service_packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `citizens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `citizens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `consulate_id` bigint(20) unsigned NOT NULL,
  `citizen_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_of_birth` date NOT NULL,
  `place_of_birth` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `father_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mother_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nationality` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sénégalaise',
  `profession` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_abroad` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `signature_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` enum('male','female','other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `marital_status` enum('single','married','divorced','widowed') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passport_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passport_expiry` date DEFAULT NULL,
  `emergency_contact_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emergency_contact_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `duplicate_check_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `service_history_summary` json DEFAULT NULL,
  `last_activity_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `civil_status_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `civil_status_records` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `record_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('birth','marriage','death','transcription') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('draft','submitted','validated','registered','delivered','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `citizen_id` bigint(20) unsigned DEFAULT NULL,
  `consular_card_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_address` text COLLATE utf8mb4_unicode_ci,
  `record_details` json NOT NULL,
  `event_date` date NOT NULL,
  `event_place` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sénégal',
  `attached_documents` json DEFAULT NULL,
  `required_documents` json DEFAULT NULL,
  `consular_post_id` bigint(20) unsigned NOT NULL,
  `department_id` bigint(20) unsigned NOT NULL DEFAULT '2',
  `created_by` bigint(20) unsigned NOT NULL,
  `validated_by` bigint(20) unsigned DEFAULT NULL,
  `validated_at` timestamp NULL DEFAULT NULL,
  `validation_notes` text COLLATE utf8mb4_unicode_ci,
  `fees_amount` decimal(8,2) NOT NULL DEFAULT '0.00',
  `payment_status` enum('pending','paid','exempted') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_date` timestamp NULL DEFAULT NULL,
  `payment_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_method` enum('pickup','mail','diplomatic_bag') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pickup',
  `delivery_address` text COLLATE utf8mb4_unicode_ci,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `delivered_to` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_language` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fr',
  `secondary_language` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `civil_status_records_record_number_unique` (`record_number`),
  KEY `civil_status_records_citizen_id_foreign` (`citizen_id`),
  KEY `civil_status_records_department_id_foreign` (`department_id`),
  KEY `civil_status_records_created_by_foreign` (`created_by`),
  KEY `civil_status_records_validated_by_foreign` (`validated_by`),
  KEY `civil_status_records_type_status_index` (`type`,`status`),
  KEY `civil_status_records_consular_post_id_created_at_index` (`consular_post_id`,`created_at`),
  KEY `civil_status_records_consular_card_number_index` (`consular_card_number`),
  KEY `civil_status_records_event_date_index` (`event_date`),
  CONSTRAINT `civil_status_records_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE,
  CONSTRAINT `civil_status_records_consular_post_id_foreign` FOREIGN KEY (`consular_post_id`) REFERENCES `consular_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `civil_status_records_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `civil_status_records_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`),
  CONSTRAINT `civil_status_records_validated_by_foreign` FOREIGN KEY (`validated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `communes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `communes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('commune','arrondissement') COLLATE utf8mb4_unicode_ci NOT NULL,
  `departement_id` bigint(20) unsigned NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `population` int(11) DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `communes_code_unique` (`code`),
  KEY `communes_departement_id_foreign` (`departement_id`),
  CONSTRAINT `communes_departement_id_foreign` FOREIGN KEY (`departement_id`) REFERENCES `departements` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `consular_cards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `consular_cards` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `citizen_id` bigint(20) unsigned NOT NULL,
  `consulate_id` bigint(20) unsigned NOT NULL DEFAULT '1',
  `card_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `card_type` enum('standard','premium','urgent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'standard',
  `issue_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `status` enum('pending','approved','rejected','printed','delivered','expired','revoked') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `qr_code_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `barcode_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mrz_data` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `printed_by` bigint(20) unsigned DEFAULT NULL,
  `delivered_by` bigint(20) unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `printed_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `is_renewal` tinyint(1) NOT NULL DEFAULT '0',
  `renewed_from` bigint(20) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `consular_cards_card_number_unique` (`card_number`),
  KEY `consular_cards_citizen_id_foreign` (`citizen_id`),
  KEY `consular_cards_consulate_id_foreign` (`consulate_id`),
  KEY `consular_cards_approved_by_foreign` (`approved_by`),
  KEY `consular_cards_printed_by_foreign` (`printed_by`),
  KEY `consular_cards_delivered_by_foreign` (`delivered_by`),
  KEY `consular_cards_renewed_from_foreign` (`renewed_from`),
  CONSTRAINT `consular_cards_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `consular_cards_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE,
  CONSTRAINT `consular_cards_consulate_id_foreign` FOREIGN KEY (`consulate_id`) REFERENCES `consulates` (`id`) ON DELETE CASCADE,
  CONSTRAINT `consular_cards_delivered_by_foreign` FOREIGN KEY (`delivered_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `consular_cards_printed_by_foreign` FOREIGN KEY (`printed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `consular_cards_renewed_from_foreign` FOREIGN KEY (`renewed_from`) REFERENCES `consular_cards` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `consular_certificates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `consular_certificates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `citizen_id` bigint(20) unsigned NOT NULL,
  `certificate_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `certificate_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','approved','rejected','issued','delivered') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `fee_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `payment_status` enum('pending','paid','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `issued_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `consular_certificates_certificate_number_unique` (`certificate_number`),
  KEY `consular_certificates_citizen_id_foreign` (`citizen_id`),
  CONSTRAINT `consular_certificates_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `consular_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `consular_posts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'consulat',
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_language` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fr',
  `secondary_language` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `working_hours` json DEFAULT NULL,
  `timezone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Europe/Paris',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `consular_posts_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `consulates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `consulates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stamp_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jurisdiction` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `consulates_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `countries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Code ISO 3166-1 alpha-2',
  `code_alpha3` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Code ISO 3166-1 alpha-3',
  `numeric_code` varchar(3) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Code ISO 3166-1 numérique',
  `name_fr` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom en français',
  `name_en` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nom en anglais',
  `name_local` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nom dans la langue locale',
  `capital` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Capitale',
  `currency_code` varchar(3) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Code devise ISO 4217',
  `phone_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Indicatif téléphonique',
  `continent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Continent',
  `region` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Région géographique',
  `subregion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Sous-région',
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `countries_code_unique` (`code`),
  UNIQUE KEY `countries_code_alpha3_unique` (`code_alpha3`),
  KEY `countries_code_index` (`code`),
  KEY `countries_name_fr_index` (`name_fr`),
  KEY `countries_continent_index` (`continent`),
  KEY `countries_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `departements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `departements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `region_id` bigint(20) unsigned NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `population` int(11) DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `departements_code_unique` (`code`),
  KEY `departements_region_id_foreign` (`region_id`),
  CONSTRAINT `departements_region_id_foreign` FOREIGN KEY (`region_id`) REFERENCES `regions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `departments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `color` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#696cff',
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bx-building',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `departments_slug_unique` (`slug`),
  UNIQUE KEY `departments_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `documents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `citizen_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_filename` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mime_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` int(11) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_public` tinyint(1) NOT NULL DEFAULT '0',
  `expiry_date` date DEFAULT NULL,
  `document_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `issuing_authority` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `issue_date` date DEFAULT NULL,
  `tags` json DEFAULT NULL,
  `ocr_text` text COLLATE utf8mb4_unicode_ci,
  `ocr_confidence` float DEFAULT NULL,
  `digital_signature` text COLLATE utf8mb4_unicode_ci,
  `checksum` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `access_level` enum('public','restricted','confidential','secret') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'restricted',
  `retention_period` int(11) DEFAULT NULL,
  `archive_date` date DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `documents_type_category_index` (`type`,`category`),
  KEY `documents_is_verified_access_level_index` (`is_verified`,`access_level`),
  KEY `documents_expiry_date_index` (`expiry_date`),
  KEY `documents_created_at_index` (`created_at`),
  KEY `documents_document_number_index` (`document_number`),
  KEY `documents_checksum_index` (`checksum`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `election_archives`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `election_archives` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `election_id` bigint(20) unsigned NOT NULL,
  `document_type` enum('pv','incident_report','observer_report','legal_document','other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` bigint(20) NOT NULL,
  `hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `signed_at` timestamp NULL DEFAULT NULL,
  `signature_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uploaded_by` bigint(20) unsigned NOT NULL,
  `metadata` json DEFAULT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `election_archives_uploaded_by_foreign` (`uploaded_by`),
  KEY `election_archives_election_id_document_type_index` (`election_id`,`document_type`),
  KEY `election_archives_is_public_document_type_index` (`is_public`,`document_type`),
  KEY `election_archives_hash_index` (`hash`),
  CONSTRAINT `election_archives_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `election_archives_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `election_incidents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `election_incidents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `incident_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `election_id` bigint(20) unsigned DEFAULT NULL,
  `voting_station_id` bigint(20) unsigned DEFAULT NULL,
  `type` enum('fraud','technical','security','procedural','other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `severity` enum('low','medium','high','critical') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `evidence_files` json DEFAULT NULL,
  `reported_by` bigint(20) unsigned NOT NULL,
  `status` enum('open','investigating','resolved','closed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `assigned_to` bigint(20) unsigned DEFAULT NULL,
  `resolution` text COLLATE utf8mb4_unicode_ci,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `election_incidents_incident_number_unique` (`incident_number`),
  KEY `election_incidents_election_id_foreign` (`election_id`),
  KEY `election_incidents_assigned_to_foreign` (`assigned_to`),
  KEY `election_incidents_status_severity_index` (`status`,`severity`),
  KEY `election_incidents_voting_station_id_type_index` (`voting_station_id`,`type`),
  KEY `election_incidents_reported_by_index` (`reported_by`),
  CONSTRAINT `election_incidents_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `election_incidents_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE SET NULL,
  CONSTRAINT `election_incidents_reported_by_foreign` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `election_incidents_voting_station_id_foreign` FOREIGN KEY (`voting_station_id`) REFERENCES `voting_stations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `election_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `election_notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `voter_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `type` enum('registration_confirmed','station_changed','vote_reminder','results_available','incident_alert') COLLATE utf8mb4_unicode_ci NOT NULL,
  `channel` enum('email','whatsapp','sms','system') COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `data` json DEFAULT NULL,
  `status` enum('pending','sent','delivered','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `sent_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `retry_count` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `election_notifications_voter_id_foreign` (`voter_id`),
  KEY `election_notifications_user_id_foreign` (`user_id`),
  KEY `election_notifications_status_type_index` (`status`,`type`),
  KEY `election_notifications_channel_sent_at_index` (`channel`,`sent_at`),
  KEY `election_notifications_recipient_index` (`recipient`),
  CONSTRAINT `election_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `election_notifications_voter_id_foreign` FOREIGN KEY (`voter_id`) REFERENCES `voters` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `election_observers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `election_observers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `election_id` bigint(20) unsigned NOT NULL,
  `organization` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `accreditation_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `authorized_stations` json DEFAULT NULL,
  `access_level` enum('read_only','export','full') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'read_only',
  `valid_from` date NOT NULL,
  `valid_until` date NOT NULL,
  `status` enum('pending','approved','rejected','suspended') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `election_observers_accreditation_number_unique` (`accreditation_number`),
  KEY `election_observers_user_id_foreign` (`user_id`),
  KEY `election_observers_election_id_status_index` (`election_id`,`status`),
  KEY `election_observers_valid_from_valid_until_index` (`valid_from`,`valid_until`),
  CONSTRAINT `election_observers_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `election_observers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `elections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `elections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `type` enum('presidential','legislative','local','referendum') COLLATE utf8mb4_unicode_ci NOT NULL,
  `election_date` date NOT NULL,
  `start_time` time NOT NULL DEFAULT '08:00:00',
  `end_time` time NOT NULL DEFAULT '18:00:00',
  `status` enum('draft','active','voting','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `settings` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `elections_status_election_date_index` (`status`,`election_date`),
  KEY `elections_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `electoral_agents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `electoral_agents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `voting_station_id` bigint(20) unsigned DEFAULT NULL,
  `role` enum('president','secretary','assessor','observer','security') COLLATE utf8mb4_unicode_ci NOT NULL,
  `badge_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `responsibilities` text COLLATE utf8mb4_unicode_ci,
  `schedule` json DEFAULT NULL,
  `status` enum('assigned','present','absent','replaced') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'assigned',
  `check_in_at` timestamp NULL DEFAULT NULL,
  `check_out_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `electoral_agents_user_id_foreign` (`user_id`),
  KEY `electoral_agents_voting_station_id_role_index` (`voting_station_id`,`role`),
  KEY `electoral_agents_status_index` (`status`),
  CONSTRAINT `electoral_agents_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `electoral_agents_voting_station_id_foreign` FOREIGN KEY (`voting_station_id`) REFERENCES `voting_stations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `geographic_mappings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `geographic_mappings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `table_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Table source',
  `field_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Champ source',
  `old_value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Ancienne valeur',
  `country_code` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city_id` bigint(20) unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `geographic_mappings_country_code_foreign` (`country_code`),
  KEY `geographic_mappings_city_id_foreign` (`city_id`),
  KEY `geographic_mappings_table_name_field_name_index` (`table_name`,`field_name`),
  KEY `geographic_mappings_old_value_index` (`old_value`),
  CONSTRAINT `geographic_mappings_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE SET NULL,
  CONSTRAINT `geographic_mappings_country_code_foreign` FOREIGN KEY (`country_code`) REFERENCES `countries` (`code`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `legalizations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `legalizations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `application_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `legalization_type` enum('apostille','consular_legalization','authentication','certification','translation_certification') COLLATE utf8mb4_unicode_ci NOT NULL,
  `document_category` enum('civil_status','educational','commercial','judicial','administrative','medical','other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_birth_date` date DEFAULT NULL,
  `applicant_birth_place` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_nationality` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_gender` enum('M','F') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_id_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_passport_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_postal_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `document_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `document_description` text COLLATE utf8mb4_unicode_ci,
  `document_issuing_authority` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `document_issue_date` date DEFAULT NULL,
  `document_language` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `translation_required` tinyint(1) NOT NULL DEFAULT '0',
  `translation_target_language` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `number_of_copies` int(11) NOT NULL DEFAULT '1',
  `intended_use` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `destination_country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `additional_notes` text COLLATE utf8mb4_unicode_ci,
  `status` enum('draft','submitted','document_received','under_review','translation_in_progress','ready_for_legalization','legalized','ready_for_collection','completed','rejected','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `document_received_at` timestamp NULL DEFAULT NULL,
  `review_started_at` timestamp NULL DEFAULT NULL,
  `legalized_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `review_notes` text COLLATE utf8mb4_unicode_ci,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `legalization_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `required_documents` json DEFAULT NULL,
  `submitted_documents` json DEFAULT NULL,
  `base_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `translation_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `urgency_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `payment_status` enum('pending','paid','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_date` timestamp NULL DEFAULT NULL,
  `delivery_method` enum('pickup','mail','courier') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pickup',
  `delivery_address` text COLLATE utf8mb4_unicode_ci,
  `tracking_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_date` timestamp NULL DEFAULT NULL,
  `is_urgent` tinyint(1) NOT NULL DEFAULT '0',
  `priority_level` enum('normal','high','urgent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `requested_completion_date` date DEFAULT NULL,
  `citizen_id` bigint(20) unsigned DEFAULT NULL,
  `department_id` bigint(20) unsigned NOT NULL,
  `consular_post_id` bigint(20) unsigned NOT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `assigned_to` bigint(20) unsigned DEFAULT NULL,
  `reviewed_by` bigint(20) unsigned DEFAULT NULL,
  `legalized_by` bigint(20) unsigned DEFAULT NULL,
  `primary_language` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fr',
  `metadata` json DEFAULT NULL,
  `business_license_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_activity` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `export_product_category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `import_product_category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `investment_value` decimal(15,2) DEFAULT NULL,
  `investment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax_identification_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax_authority` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statement_period_start` date DEFAULT NULL,
  `statement_period_end` date DEFAULT NULL,
  `financial_year` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `auditor_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `insurance_company` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `policy_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `property_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `property_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `landlord_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tenant_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employer_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employee_position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scholarship_institution` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scholarship_program` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `university_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `degree_program` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `research_field` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `publication_journal` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `patent_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `patent_category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trademark_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trademark_class` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cultural_event_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cultural_organization` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `legalizations_application_number_unique` (`application_number`),
  KEY `legalizations_citizen_id_foreign` (`citizen_id`),
  KEY `legalizations_department_id_foreign` (`department_id`),
  KEY `legalizations_consular_post_id_foreign` (`consular_post_id`),
  KEY `legalizations_created_by_foreign` (`created_by`),
  KEY `legalizations_assigned_to_foreign` (`assigned_to`),
  KEY `legalizations_reviewed_by_foreign` (`reviewed_by`),
  KEY `legalizations_legalized_by_foreign` (`legalized_by`),
  KEY `legalizations_status_consular_post_id_index` (`status`,`consular_post_id`),
  KEY `legalizations_legalization_type_status_index` (`legalization_type`,`status`),
  KEY `legalizations_created_at_status_index` (`created_at`,`status`),
  KEY `legalizations_applicant_email_index` (`applicant_email`),
  KEY `legalizations_application_number_index` (`application_number`),
  CONSTRAINT `legalizations_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `legalizations_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE SET NULL,
  CONSTRAINT `legalizations_consular_post_id_foreign` FOREIGN KEY (`consular_post_id`) REFERENCES `consular_posts` (`id`),
  CONSTRAINT `legalizations_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `legalizations_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`),
  CONSTRAINT `legalizations_legalized_by_foreign` FOREIGN KEY (`legalized_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `legalizations_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `login_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `login_history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `browser` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `platform` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'success',
  `is_current` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `login_history_user_id_foreign` (`user_id`),
  CONSTRAINT `login_history_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mass_notification_campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mass_notification_campaigns` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `channel` enum('whatsapp','sms','email','push') COLLATE utf8mb4_unicode_ci NOT NULL,
  `template_id` bigint(20) unsigned DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci,
  `audience_type` enum('all','by_city','by_status','by_service','custom','import') COLLATE utf8mb4_unicode_ci NOT NULL,
  `audience_filters` json DEFAULT NULL,
  `priority` enum('normale','haute','urgente') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normale',
  `scheduled_at` timestamp NULL DEFAULT NULL,
  `status` enum('draft','scheduled','sending','completed','failed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `total_recipients` int(11) NOT NULL DEFAULT '0',
  `sent_count` int(11) NOT NULL DEFAULT '0',
  `delivered_count` int(11) NOT NULL DEFAULT '0',
  `failed_count` int(11) NOT NULL DEFAULT '0',
  `estimated_cost` decimal(10,2) NOT NULL DEFAULT '0.00',
  `actual_cost` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_by` bigint(20) unsigned NOT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mass_notification_campaigns_status_scheduled_at_index` (`status`,`scheduled_at`),
  KEY `mass_notification_campaigns_created_by_created_at_index` (`created_by`,`created_at`),
  KEY `mass_notification_campaigns_channel_status_index` (`channel`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notification_queue`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification_queue` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `campaign_id` bigint(20) unsigned NOT NULL,
  `recipient_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_id` bigint(20) unsigned NOT NULL,
  `channel` enum('whatsapp','sms','email','push') COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_contact` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `variables` json DEFAULT NULL,
  `status` enum('pending','sent','delivered','failed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `priority` enum('low','normal','high','urgent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `scheduled_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `failed_at` timestamp NULL DEFAULT NULL,
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `retry_count` int(11) NOT NULL DEFAULT '0',
  `max_retries` int(11) NOT NULL DEFAULT '3',
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notification_queue_campaign_id_status_index` (`campaign_id`,`status`),
  KEY `notification_queue_status_priority_scheduled_at_index` (`status`,`priority`,`scheduled_at`),
  KEY `notification_queue_channel_status_index` (`channel`,`status`),
  KEY `notification_queue_recipient_type_recipient_id_index` (`recipient_type`,`recipient_id`),
  CONSTRAINT `notification_queue_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `mass_notification_campaigns` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notification_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification_templates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `template_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `variables` json DEFAULT NULL,
  `type` enum('whatsapp','sms','email','system') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'whatsapp',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notification_templates_template_id_unique` (`template_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `citizen_id` bigint(20) unsigned NOT NULL,
  `sent_by` bigint(20) unsigned DEFAULT NULL,
  `type` enum('email','whatsapp','sms','push','system') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'email',
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `priority` enum('low','normal','high','urgent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `status` enum('pending','scheduled','sent','failed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `scheduled_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `recipient_info` json DEFAULT NULL,
  `message_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_status` enum('pending','delivered','failed','read') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_sent_by_foreign` (`sent_by`),
  KEY `notifications_citizen_id_status_index` (`citizen_id`,`status`),
  KEY `notifications_type_status_index` (`type`,`status`),
  KEY `notifications_priority_created_at_index` (`priority`,`created_at`),
  KEY `notifications_scheduled_at_index` (`scheduled_at`),
  KEY `notifications_sent_at_index` (`sent_at`),
  CONSTRAINT `notifications_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notifications_sent_by_foreign` FOREIGN KEY (`sent_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `passports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `passports` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `citizen_id` bigint(20) unsigned NOT NULL,
  `passport_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `passport_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ordinary',
  `issue_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `issuing_authority` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `place_of_issue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','expired','lost','stolen','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `nationality` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `passports_passport_number_unique` (`passport_number`),
  KEY `passports_citizen_id_status_index` (`citizen_id`,`status`),
  KEY `passports_passport_number_status_index` (`passport_number`,`status`),
  KEY `passports_expiry_date_index` (`expiry_date`),
  CONSTRAINT `passports_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `pays_diaspora`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pays_diaspora` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code_iso` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL,
  `circonscription_diaspora_id` bigint(20) unsigned NOT NULL,
  `continent` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pays_diaspora_code_iso_unique` (`code_iso`),
  KEY `pays_diaspora_circonscription_diaspora_id_foreign` (`circonscription_diaspora_id`),
  CONSTRAINT `pays_diaspora_circonscription_diaspora_id_foreign` FOREIGN KEY (`circonscription_diaspora_id`) REFERENCES `circonscriptions_diaspora` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `polling_stations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `polling_stations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `election_id` bigint(20) unsigned NOT NULL,
  `voting_center_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` int(11) NOT NULL DEFAULT '0',
  `registered_voters_count` int(11) NOT NULL DEFAULT '0',
  `votes_cast_count` int(11) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `opening_time` datetime DEFAULT NULL,
  `closing_time` datetime DEFAULT NULL,
  `supervisor_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supervisor_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supervisor_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `equipment_status` enum('ready','setup','issues','maintenance') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'setup',
  `accessibility_features` json DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `polling_stations_code_unique` (`code`),
  KEY `polling_stations_election_id_is_active_index` (`election_id`,`is_active`),
  KEY `polling_stations_city_country_index` (`city`,`country`),
  KEY `polling_stations_equipment_status_index` (`equipment_status`),
  KEY `polling_stations_created_by_index` (`created_by`),
  KEY `polling_stations_voting_center_id_is_active_index` (`voting_center_id`,`is_active`),
  CONSTRAINT `polling_stations_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `polling_stations_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `polling_stations_voting_center_id_foreign` FOREIGN KEY (`voting_center_id`) REFERENCES `voting_centers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `print_job_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `print_job_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `print_job_id` bigint(20) unsigned NOT NULL,
  `consular_card_id` bigint(20) unsigned NOT NULL,
  `position` int(11) NOT NULL DEFAULT '0',
  `status` enum('pending','processing','completed','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `printed_at` timestamp NULL DEFAULT NULL,
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `print_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `print_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `consulate_id` bigint(20) unsigned DEFAULT NULL,
  `printer_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `total_cards` int(11) NOT NULL DEFAULT '0',
  `printed_cards` int(11) NOT NULL DEFAULT '0',
  `failed_cards` int(11) NOT NULL DEFAULT '0',
  `status` enum('pending','processing','completed','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `settings` json DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `reception_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reception_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `log_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `appointment_id` bigint(20) unsigned DEFAULT NULL,
  `citizen_id` bigint(20) unsigned DEFAULT NULL,
  `citizen_card_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `citizen_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_requested` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reception_method` enum('qr_scan','manual_entry','appointment','walk_in') COLLATE utf8mb4_unicode_ci NOT NULL,
  `arrival_time` timestamp NOT NULL,
  `service_start_time` timestamp NULL DEFAULT NULL,
  `service_end_time` timestamp NULL DEFAULT NULL,
  `waiting_time_minutes` int(11) DEFAULT NULL,
  `service_time_minutes` int(11) DEFAULT NULL,
  `reception_agent_id` bigint(20) unsigned NOT NULL,
  `service_agent_id` bigint(20) unsigned DEFAULT NULL,
  `satisfaction_rating` int(11) DEFAULT NULL,
  `feedback` text COLLATE utf8mb4_unicode_ci,
  `service_quality` enum('excellent','good','average','poor') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reception_logs_appointment_id_foreign` (`appointment_id`),
  KEY `reception_logs_citizen_id_foreign` (`citizen_id`),
  KEY `reception_logs_service_agent_id_foreign` (`service_agent_id`),
  KEY `reception_logs_log_type_arrival_time_index` (`log_type`,`arrival_time`),
  KEY `reception_logs_service_requested_created_at_index` (`service_requested`,`created_at`),
  KEY `reception_logs_reception_agent_id_created_at_index` (`reception_agent_id`,`created_at`),
  CONSTRAINT `reception_logs_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reception_logs_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reception_logs_reception_agent_id_foreign` FOREIGN KEY (`reception_agent_id`) REFERENCES `users` (`id`),
  CONSTRAINT `reception_logs_service_agent_id_foreign` FOREIGN KEY (`service_agent_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `regions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `regions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `population` int(11) DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `regions_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `schedule_exceptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `schedule_exceptions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `type` enum('holiday','closure','reduced_hours','special_event') COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `alternative_start_time` time DEFAULT NULL,
  `alternative_end_time` time DEFAULT NULL,
  `affects_all_services` tinyint(1) NOT NULL DEFAULT '1',
  `affected_services` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `schedule_exceptions_created_by_foreign` (`created_by`),
  KEY `schedule_exceptions_date_is_active_index` (`date`,`is_active`),
  CONSTRAINT `schedule_exceptions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `service_packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_packages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL,
  `original_price` decimal(10,2) DEFAULT NULL,
  `validity_days` int(11) NOT NULL DEFAULT '365',
  `validity_type` enum('creation_date','first_use') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'creation_date',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `max_appointments` int(11) DEFAULT NULL,
  `allowed_services` json DEFAULT NULL,
  `terms_conditions` text COLLATE utf8mb4_unicode_ci,
  `color` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#007bff',
  `sort_order` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_packages_is_active_sort_order_index` (`is_active`,`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `service_schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_schedules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `service_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `day_of_week` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `slot_duration_minutes` int(11) NOT NULL DEFAULT '30',
  `max_appointments_per_slot` int(11) NOT NULL DEFAULT '1',
  `buffer_time_minutes` int(11) NOT NULL DEFAULT '5',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_schedules_service_type_day_of_week_start_time_unique` (`service_type`,`day_of_week`,`start_time`),
  KEY `service_schedules_created_by_foreign` (`created_by`),
  CONSTRAINT `service_schedules_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'string',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `social_affairs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `social_affairs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `citizen_id` bigint(20) unsigned NOT NULL,
  `case_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `case_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `priority_level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `situation_details` text COLLATE utf8mb4_unicode_ci,
  `requested_assistance` text COLLATE utf8mb4_unicode_ci,
  `urgency_reason` text COLLATE utf8mb4_unicode_ci,
  `financial_situation` text COLLATE utf8mb4_unicode_ci,
  `family_situation` text COLLATE utf8mb4_unicode_ci,
  `health_situation` text COLLATE utf8mb4_unicode_ci,
  `housing_situation` text COLLATE utf8mb4_unicode_ci,
  `employment_situation` text COLLATE utf8mb4_unicode_ci,
  `legal_situation` text COLLATE utf8mb4_unicode_ci,
  `contact_person` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_relationship` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `assigned_officer_id` bigint(20) unsigned DEFAULT NULL,
  `assigned_date` date DEFAULT NULL,
  `first_contact_date` date DEFAULT NULL,
  `last_contact_date` date DEFAULT NULL,
  `next_follow_up_date` date DEFAULT NULL,
  `case_opened_by` bigint(20) unsigned DEFAULT NULL,
  `case_closed_by` bigint(20) unsigned DEFAULT NULL,
  `case_closed_date` date DEFAULT NULL,
  `closure_reason` text COLLATE utf8mb4_unicode_ci,
  `closure_notes` text COLLATE utf8mb4_unicode_ci,
  `outcome` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `satisfaction_rating` int(11) DEFAULT NULL,
  `feedback` text COLLATE utf8mb4_unicode_ci,
  `documents_provided` json DEFAULT NULL,
  `documents_requested` json DEFAULT NULL,
  `actions_taken` json DEFAULT NULL,
  `referrals_made` json DEFAULT NULL,
  `assistance_provided` json DEFAULT NULL,
  `financial_aid_amount` decimal(10,2) DEFAULT NULL,
  `financial_aid_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `financial_aid_date` date DEFAULT NULL,
  `follow_up_required` tinyint(1) NOT NULL DEFAULT '0',
  `follow_up_frequency` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `case_notes` text COLLATE utf8mb4_unicode_ci,
  `internal_notes` text COLLATE utf8mb4_unicode_ci,
  `external_partners` json DEFAULT NULL,
  `coordination_notes` text COLLATE utf8mb4_unicode_ci,
  `budget_allocated` decimal(10,2) DEFAULT NULL,
  `budget_spent` decimal(10,2) DEFAULT NULL,
  `estimated_duration` int(11) DEFAULT NULL,
  `actual_duration` int(11) DEFAULT NULL,
  `complexity_level` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `risk_assessment` text COLLATE utf8mb4_unicode_ci,
  `confidentiality_level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'internal',
  `language_preference` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cultural_considerations` text COLLATE utf8mb4_unicode_ci,
  `special_needs` json DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `social_affairs_case_number_unique` (`case_number`),
  KEY `social_affairs_case_opened_by_foreign` (`case_opened_by`),
  KEY `social_affairs_case_closed_by_foreign` (`case_closed_by`),
  KEY `social_affairs_status_created_at_index` (`status`,`created_at`),
  KEY `social_affairs_case_type_status_index` (`case_type`,`status`),
  KEY `social_affairs_priority_level_status_index` (`priority_level`,`status`),
  KEY `social_affairs_category_status_index` (`category`,`status`),
  KEY `social_affairs_assigned_officer_id_status_index` (`assigned_officer_id`,`status`),
  KEY `social_affairs_citizen_id_status_index` (`citizen_id`,`status`),
  KEY `social_affairs_case_number_index` (`case_number`),
  KEY `social_affairs_follow_up_required_next_follow_up_date_index` (`follow_up_required`,`next_follow_up_date`),
  KEY `social_affairs_confidentiality_level_index` (`confidentiality_level`),
  KEY `social_affairs_case_type_created_at_index` (`case_type`,`created_at`),
  KEY `social_affairs_priority_level_created_at_index` (`priority_level`,`created_at`),
  KEY `social_affairs_financial_aid_date_index` (`financial_aid_date`),
  KEY `social_affairs_case_closed_date_index` (`case_closed_date`),
  CONSTRAINT `social_affairs_assigned_officer_id_foreign` FOREIGN KEY (`assigned_officer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `social_affairs_case_closed_by_foreign` FOREIGN KEY (`case_closed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `social_affairs_case_opened_by_foreign` FOREIGN KEY (`case_opened_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `social_affairs_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `social_cases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `social_cases` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `citizen_id` bigint(20) unsigned NOT NULL,
  `case_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `case_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urgency_level` enum('low','normal','high','urgent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','in_progress','resolved','closed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `amount_requested` decimal(10,2) DEFAULT NULL,
  `amount_approved` decimal(10,2) DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `resolution_notes` text COLLATE utf8mb4_unicode_ci,
  `internal_notes` text COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `social_cases_case_number_unique` (`case_number`),
  KEY `social_cases_citizen_id_foreign` (`citizen_id`),
  CONSTRAINT `social_cases_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `time_slots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `time_slots` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `service_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `capacity` int(11) NOT NULL DEFAULT '1',
  `booked` int(11) NOT NULL DEFAULT '0',
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `time_slots_created_by_foreign` (`created_by`),
  KEY `time_slots_service_type_date_is_available_index` (`service_type`,`date`,`is_available`),
  KEY `time_slots_date_start_time_index` (`date`,`start_time`),
  CONSTRAINT `time_slots_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `training_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `type` enum('agent_training','voter_simulation','system_test') COLLATE utf8mb4_unicode_ci NOT NULL,
  `election_id` bigint(20) unsigned DEFAULT NULL,
  `scheduled_at` datetime NOT NULL,
  `duration_minutes` int(11) NOT NULL DEFAULT '60',
  `participants` json DEFAULT NULL,
  `status` enum('scheduled','in_progress','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scheduled',
  `materials` text COLLATE utf8mb4_unicode_ci,
  `results` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `training_sessions_election_id_foreign` (`election_id`),
  KEY `training_sessions_type_status_index` (`type`,`status`),
  KEY `training_sessions_scheduled_at_index` (`scheduled_at`),
  CONSTRAINT `training_sessions_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `villes_diaspora`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `villes_diaspora` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pays_diaspora_id` bigint(20) unsigned NOT NULL,
  `consulat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse_consulat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `villes_diaspora_code_pays_diaspora_id_unique` (`code`,`pays_diaspora_id`),
  KEY `villes_diaspora_pays_diaspora_id_foreign` (`pays_diaspora_id`),
  CONSTRAINT `villes_diaspora_pays_diaspora_id_foreign` FOREIGN KEY (`pays_diaspora_id`) REFERENCES `pays_diaspora` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `visa_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `visa_applications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `application_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `visa_type` enum('tourist','business','family','student','work','transit','medical','diplomatic','official','other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `visa_category` enum('short_stay','long_stay','multiple_entry') COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration_days` int(11) DEFAULT NULL,
  `intended_arrival_date` date NOT NULL,
  `intended_departure_date` date DEFAULT NULL,
  `applicant_first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_maiden_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_birth_date` date NOT NULL,
  `applicant_birth_place` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Non spécifié',
  `applicant_nationality` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_gender` enum('M','F','Other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_passport_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_passport_issue_date` date NOT NULL DEFAULT '2020-01-01',
  `applicant_passport_expiry_date` date NOT NULL DEFAULT '2030-12-31',
  `applicant_passport_issuing_authority` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Passport Authority',
  `applicant_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Address not specified',
  `applicant_city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_postal_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_profession` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_employer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `applicant_employer_address` text COLLATE utf8mb4_unicode_ci,
  `applicant_employer_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `destination_country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sénégal',
  `destination_address` text COLLATE utf8mb4_unicode_ci,
  `travel_purpose` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `travel_details` text COLLATE utf8mb4_unicode_ci,
  `estimated_expenses` decimal(10,2) DEFAULT NULL,
  `financial_support` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sponsor_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sponsor_address` text COLLATE utf8mb4_unicode_ci,
  `sponsor_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sponsor_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sponsor_relationship` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `required_documents` json DEFAULT NULL,
  `submitted_documents` json DEFAULT NULL,
  `document_paths` json DEFAULT NULL,
  `status` enum('draft','submitted','under_review','additional_docs_required','interview_scheduled','approved','rejected','issued','collected','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `status_notes` text COLLATE utf8mb4_unicode_ci,
  `interview_date` datetime DEFAULT NULL,
  `interview_notes` text COLLATE utf8mb4_unicode_ci,
  `decision` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `decision_reason` text COLLATE utf8mb4_unicode_ci,
  `visa_issue_date` date DEFAULT NULL,
  `visa_expiry_date` date DEFAULT NULL,
  `visa_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `visa_entries` int(11) DEFAULT NULL,
  `application_fee` decimal(8,2) NOT NULL DEFAULT '0.00',
  `processing_fee` decimal(8,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(8,2) NOT NULL DEFAULT '0.00',
  `payment_status` enum('pending','partial','paid','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_date` datetime DEFAULT NULL,
  `delivery_method` enum('pickup','mail','courier') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pickup',
  `delivery_address` text COLLATE utf8mb4_unicode_ci,
  `delivered_at` datetime DEFAULT NULL,
  `delivered_to` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_notes` text COLLATE utf8mb4_unicode_ci,
  `consular_card_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `citizen_id` bigint(20) unsigned DEFAULT NULL,
  `department_id` bigint(20) unsigned NOT NULL,
  `consular_post_id` bigint(20) unsigned NOT NULL,
  `created_by` bigint(20) unsigned NOT NULL,
  `reviewed_by` bigint(20) unsigned DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `primary_language` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fr',
  `secondary_language` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `visa_applications_application_number_unique` (`application_number`),
  KEY `visa_applications_citizen_id_foreign` (`citizen_id`),
  KEY `visa_applications_department_id_foreign` (`department_id`),
  KEY `visa_applications_created_by_foreign` (`created_by`),
  KEY `visa_applications_reviewed_by_foreign` (`reviewed_by`),
  KEY `visa_applications_approved_by_foreign` (`approved_by`),
  KEY `visa_applications_status_created_at_index` (`status`,`created_at`),
  KEY `visa_applications_visa_type_status_index` (`visa_type`,`status`),
  KEY `visa_applications_consular_post_id_status_index` (`consular_post_id`,`status`),
  KEY `visa_applications_applicant_passport_number_index` (`applicant_passport_number`),
  KEY `visa_applications_application_number_index` (`application_number`),
  CONSTRAINT `visa_applications_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  CONSTRAINT `visa_applications_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE SET NULL,
  CONSTRAINT `visa_applications_consular_post_id_foreign` FOREIGN KEY (`consular_post_id`) REFERENCES `consular_posts` (`id`),
  CONSTRAINT `visa_applications_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `visa_applications_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`),
  CONSTRAINT `visa_applications_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `visa_applications_enhanced`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `visa_applications_enhanced` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `citizen_id` bigint(20) unsigned NOT NULL,
  `visa_application_id` bigint(20) unsigned NOT NULL,
  `application_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `priority_level` enum('normal','urgent','emergency') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `additional_documents` json DEFAULT NULL,
  `processing_notes` json DEFAULT NULL,
  `interview_details` json DEFAULT NULL,
  `security_checks` json DEFAULT NULL,
  `medical_requirements` json DEFAULT NULL,
  `financial_verification` json DEFAULT NULL,
  `sponsor_verification` json DEFAULT NULL,
  `travel_history` json DEFAULT NULL,
  `background_check` json DEFAULT NULL,
  `risk_assessment` enum('low','medium','high') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'low',
  `special_conditions` text COLLATE utf8mb4_unicode_ci,
  `consular_notes` text COLLATE utf8mb4_unicode_ci,
  `requires_interview` tinyint(1) NOT NULL DEFAULT '0',
  `requires_medical_exam` tinyint(1) NOT NULL DEFAULT '0',
  `requires_police_clearance` tinyint(1) NOT NULL DEFAULT '0',
  `enhanced_at` timestamp NULL DEFAULT NULL,
  `enhanced_by` bigint(20) unsigned DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `visa_applications_enhanced_visa_application_id_foreign` (`visa_application_id`),
  KEY `visa_applications_enhanced_enhanced_by_foreign` (`enhanced_by`),
  KEY `visa_applications_enhanced_citizen_id_priority_level_index` (`citizen_id`,`priority_level`),
  CONSTRAINT `visa_applications_enhanced_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE,
  CONSTRAINT `visa_applications_enhanced_enhanced_by_foreign` FOREIGN KEY (`enhanced_by`) REFERENCES `users` (`id`),
  CONSTRAINT `visa_applications_enhanced_visa_application_id_foreign` FOREIGN KEY (`visa_application_id`) REFERENCES `visa_applications` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `visas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `visas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `processed_by` bigint(20) unsigned DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `visa_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `visa_type` enum('touristique','affaires','transit','travail','etude','familial','medical','diplomatique','officiel') COLLATE utf8mb4_unicode_ci NOT NULL,
  `visa_category` enum('simple','multiple') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'simple',
  `urgency_level` enum('normal','urgent','tres_urgent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `applicant_first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_nationality` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_passport_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_passport_expiry` date NOT NULL,
  `applicant_birth_date` date NOT NULL,
  `applicant_birth_place` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `applicant_profession` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose_of_visit` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `intended_entry_date` date NOT NULL,
  `intended_duration` int(11) NOT NULL,
  `accommodation_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sponsor_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sponsor_address` text COLLATE utf8mb4_unicode_ci,
  `sponsor_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sponsor_relationship` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('brouillon','en_attente','en_cours','approuve','rejete','emis','expire','annule') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'brouillon',
  `issue_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `validity_type` enum('jours','mois','annees') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `number_of_entries` int(11) DEFAULT NULL,
  `entry_points` json DEFAULT NULL,
  `fee_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `payment_status` enum('en_attente','paye','rembourse') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en_attente',
  `documents_provided` json DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `internal_notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `visas_visa_number_unique` (`visa_number`),
  KEY `visas_processed_by_foreign` (`processed_by`),
  KEY `visas_approved_by_foreign` (`approved_by`),
  KEY `visas_status_urgency_level_index` (`status`,`urgency_level`),
  KEY `visas_visa_type_applicant_nationality_index` (`visa_type`,`applicant_nationality`),
  KEY `visas_applicant_passport_number_index` (`applicant_passport_number`),
  KEY `visas_created_at_index` (`created_at`),
  KEY `visas_expiry_date_index` (`expiry_date`),
  CONSTRAINT `visas_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `visas_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `vote_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `vote_results` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `election_id` bigint(20) unsigned NOT NULL,
  `polling_station_id` bigint(20) unsigned NOT NULL,
  `voting_center_id` bigint(20) unsigned DEFAULT NULL,
  `candidate_id` bigint(20) unsigned NOT NULL,
  `votes_count` int(11) NOT NULL DEFAULT '0',
  `percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `registered_voters` int(11) NOT NULL DEFAULT '0',
  `total_votes_cast` int(11) NOT NULL DEFAULT '0',
  `valid_votes` int(11) NOT NULL DEFAULT '0',
  `invalid_votes` int(11) NOT NULL DEFAULT '0',
  `blank_votes` int(11) NOT NULL DEFAULT '0',
  `turnout_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `opening_time` datetime DEFAULT NULL,
  `closing_time` datetime DEFAULT NULL,
  `incidents_reported` tinyint(1) NOT NULL DEFAULT '0',
  `incident_details` text COLLATE utf8mb4_unicode_ci,
  `supervisor_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supervisor_signature` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observers_present` tinyint(1) NOT NULL DEFAULT '0',
  `observer_names` json DEFAULT NULL,
  `verification_status` enum('pending','verified','rejected','under_review') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vote_results_candidate_id_foreign` (`candidate_id`),
  KEY `vote_results_verified_by_foreign` (`verified_by`),
  KEY `vote_results_created_by_foreign` (`created_by`),
  KEY `vote_results_updated_by_foreign` (`updated_by`),
  KEY `vote_results_election_id_polling_station_id_index` (`election_id`,`polling_station_id`),
  KEY `vote_results_election_id_candidate_id_index` (`election_id`,`candidate_id`),
  KEY `vote_results_election_id_voting_center_id_index` (`election_id`,`voting_center_id`),
  KEY `vote_results_verification_status_index` (`verification_status`),
  KEY `vote_results_incidents_reported_index` (`incidents_reported`),
  KEY `vote_results_observers_present_index` (`observers_present`),
  KEY `vote_results_created_at_index` (`created_at`),
  KEY `vote_results_election_id_verification_status_created_at_index` (`election_id`,`verification_status`,`created_at`),
  KEY `vote_results_polling_station_id_candidate_id_index` (`polling_station_id`,`candidate_id`),
  KEY `vote_results_voting_center_id_candidate_id_index` (`voting_center_id`,`candidate_id`),
  CONSTRAINT `vote_results_candidate_id_foreign` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE,
  CONSTRAINT `vote_results_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `vote_results_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `vote_results_polling_station_id_foreign` FOREIGN KEY (`polling_station_id`) REFERENCES `polling_stations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `vote_results_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `vote_results_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `vote_results_voting_center_id_foreign` FOREIGN KEY (`voting_center_id`) REFERENCES `voting_centers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `voter_registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `voter_registrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `election_id` bigint(20) unsigned NOT NULL,
  `citizen_id` bigint(20) unsigned NOT NULL,
  `polling_station_id` bigint(20) unsigned DEFAULT NULL,
  `voter_number` int(11) NOT NULL,
  `registration_date` datetime NOT NULL,
  `status` enum('pending','approved','rejected','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `verification_status` enum('pending','verified','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `verification_date` datetime DEFAULT NULL,
  `verification_notes` text COLLATE utf8mb4_unicode_ci,
  `has_voted` tinyint(1) NOT NULL DEFAULT '0',
  `vote_date` datetime DEFAULT NULL,
  `proxy_voter_id` bigint(20) unsigned DEFAULT NULL,
  `proxy_document_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_proxy_vote` tinyint(1) NOT NULL DEFAULT '0',
  `registered_by` bigint(20) unsigned NOT NULL,
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `voter_registrations_election_id_citizen_id_unique` (`election_id`,`citizen_id`),
  KEY `voter_registrations_citizen_id_foreign` (`citizen_id`),
  KEY `voter_registrations_proxy_voter_id_foreign` (`proxy_voter_id`),
  KEY `voter_registrations_verified_by_foreign` (`verified_by`),
  KEY `voter_registrations_election_id_citizen_id_index` (`election_id`,`citizen_id`),
  KEY `voter_registrations_election_id_status_index` (`election_id`,`status`),
  KEY `voter_registrations_election_id_verification_status_index` (`election_id`,`verification_status`),
  KEY `voter_registrations_polling_station_id_has_voted_index` (`polling_station_id`,`has_voted`),
  KEY `voter_registrations_voter_number_index` (`voter_number`),
  KEY `voter_registrations_registered_by_index` (`registered_by`),
  CONSTRAINT `voter_registrations_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE CASCADE,
  CONSTRAINT `voter_registrations_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `voter_registrations_polling_station_id_foreign` FOREIGN KEY (`polling_station_id`) REFERENCES `polling_stations` (`id`),
  CONSTRAINT `voter_registrations_proxy_voter_id_foreign` FOREIGN KEY (`proxy_voter_id`) REFERENCES `citizens` (`id`),
  CONSTRAINT `voter_registrations_registered_by_foreign` FOREIGN KEY (`registered_by`) REFERENCES `users` (`id`),
  CONSTRAINT `voter_registrations_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `voters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `voters` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `voter_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `citizen_id` bigint(20) unsigned DEFAULT NULL,
  `nin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_cni` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_recepisse` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `consular_card_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sexe` enum('masculin','feminin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `birth_date` date NOT NULL,
  `birth_place` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lieu_naissance_commune` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lieu_naissance_departement` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nationality` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sénégalaise',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profession` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pays_diaspora_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ville_diaspora` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `circonscription_diaspora_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `centre_vote_nom` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `centre_vote_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bureau_vote_nom` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bureau_vote_numero` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_liste_electorale` int(11) DEFAULT NULL,
  `region_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `region_nom` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `departement_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `departement_nom` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commune_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commune_nom` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quartier` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `id_document_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_inscription` timestamp NULL DEFAULT NULL,
  `observations` text COLLATE utf8mb4_unicode_ci,
  `est_doublon_potentiel` tinyint(1) NOT NULL DEFAULT '0',
  `doublons_detectes` json DEFAULT NULL,
  `est_valide` tinyint(1) NOT NULL DEFAULT '0',
  `voting_station_id` bigint(20) unsigned DEFAULT NULL,
  `assignment_method` enum('automatic','manual') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'automatic',
  `status` enum('pending','approved','rejected','suspended') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `statut` enum('actif','suspendu','radie','decede','deplace') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'actif',
  `zone_electorale` enum('senegal','etranger') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'senegal',
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `valide_par` bigint(20) unsigned DEFAULT NULL,
  `valide_le` timestamp NULL DEFAULT NULL,
  `motif_rejet` text COLLATE utf8mb4_unicode_ci,
  `cree_par` bigint(20) unsigned DEFAULT NULL,
  `modifie_par` bigint(20) unsigned DEFAULT NULL,
  `derniere_modification` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `voters_voter_number_unique` (`voter_number`),
  KEY `voters_citizen_id_foreign` (`citizen_id`),
  KEY `voters_voting_station_id_foreign` (`voting_station_id`),
  KEY `voters_approved_by_foreign` (`approved_by`),
  KEY `voters_status_voting_station_id_index` (`status`,`voting_station_id`),
  KEY `voters_country_city_index` (`country`,`city`),
  KEY `voters_nin_consular_card_number_index` (`nin`,`consular_card_number`),
  KEY `voters_latitude_longitude_index` (`latitude`,`longitude`),
  KEY `voters_valide_par_foreign` (`valide_par`),
  KEY `voters_cree_par_foreign` (`cree_par`),
  KEY `voters_modifie_par_foreign` (`modifie_par`),
  KEY `voters_voter_number_index` (`voter_number`),
  KEY `voters_numero_cni_index` (`numero_cni`),
  KEY `voters_numero_recepisse_index` (`numero_recepisse`),
  KEY `voters_region_code_departement_code_commune_code_index` (`region_code`,`departement_code`,`commune_code`),
  KEY `voters_pays_diaspora_code_ville_diaspora_index` (`pays_diaspora_code`,`ville_diaspora`),
  KEY `voters_centre_vote_code_bureau_vote_numero_index` (`centre_vote_code`,`bureau_vote_numero`),
  KEY `voters_statut_zone_electorale_index` (`statut`,`zone_electorale`),
  KEY `voters_est_valide_est_doublon_potentiel_index` (`est_valide`,`est_doublon_potentiel`),
  KEY `voters_first_name_last_name_birth_date_index` (`first_name`,`last_name`,`birth_date`),
  KEY `voters_voter_number_idx` (`voter_number`),
  KEY `voters_numero_cni_idx` (`numero_cni`),
  KEY `voters_numero_recepisse_idx` (`numero_recepisse`),
  KEY `voters_region_dept_commune_idx` (`region_code`,`departement_code`,`commune_code`),
  KEY `voters_pays_ville_diaspora_idx` (`pays_diaspora_code`,`ville_diaspora`),
  KEY `voters_centre_bureau_idx` (`centre_vote_code`,`bureau_vote_numero`),
  KEY `voters_statut_zone_idx` (`statut`,`zone_electorale`),
  KEY `voters_valide_doublon_idx` (`est_valide`,`est_doublon_potentiel`),
  KEY `voters_nom_prenom_naissance_idx` (`first_name`,`last_name`,`birth_date`),
  CONSTRAINT `voters_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `voters_citizen_id_foreign` FOREIGN KEY (`citizen_id`) REFERENCES `citizens` (`id`) ON DELETE SET NULL,
  CONSTRAINT `voters_cree_par_foreign` FOREIGN KEY (`cree_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `voters_modifie_par_foreign` FOREIGN KEY (`modifie_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `voters_valide_par_foreign` FOREIGN KEY (`valide_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `voters_voting_station_id_foreign` FOREIGN KEY (`voting_station_id`) REFERENCES `voting_stations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `voters_affectations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `voters_affectations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `voter_id` bigint(20) unsigned NOT NULL,
  `ancien_centre_vote` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ancien_bureau_vote` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nouveau_centre_vote` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nouveau_bureau_vote` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `motif_changement` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `statut` enum('demande','approuve','rejete') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'demande',
  `demande_par` bigint(20) unsigned NOT NULL,
  `traite_par` bigint(20) unsigned DEFAULT NULL,
  `traite_le` timestamp NULL DEFAULT NULL,
  `commentaire_traitement` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `voters_affectations_traite_par_foreign` (`traite_par`),
  KEY `voters_affectations_voter_id_statut_index` (`voter_id`,`statut`),
  KEY `voters_affectations_demande_par_created_at_index` (`demande_par`,`created_at`),
  CONSTRAINT `voters_affectations_demande_par_foreign` FOREIGN KEY (`demande_par`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `voters_affectations_traite_par_foreign` FOREIGN KEY (`traite_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `voters_affectations_voter_id_foreign` FOREIGN KEY (`voter_id`) REFERENCES `voters` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `voters_doublons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `voters_doublons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `voter_principal_id` bigint(20) unsigned NOT NULL,
  `voter_doublon_id` bigint(20) unsigned NOT NULL,
  `type_doublon` enum('nom_prenom','cni','recepisse','adresse','telephone') COLLATE utf8mb4_unicode_ci NOT NULL,
  `score_similarite` decimal(5,2) NOT NULL DEFAULT '0.00',
  `details_comparaison` json DEFAULT NULL,
  `statut` enum('detecte','confirme','resolu','ignore') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'detecte',
  `resolution` text COLLATE utf8mb4_unicode_ci,
  `resolu_par` bigint(20) unsigned DEFAULT NULL,
  `resolu_le` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `voters_doublons_voter_principal_id_voter_doublon_id_unique` (`voter_principal_id`,`voter_doublon_id`),
  KEY `voters_doublons_voter_doublon_id_foreign` (`voter_doublon_id`),
  KEY `voters_doublons_resolu_par_foreign` (`resolu_par`),
  KEY `voters_doublons_voter_principal_id_statut_index` (`voter_principal_id`,`statut`),
  KEY `voters_doublons_type_doublon_score_similarite_index` (`type_doublon`,`score_similarite`),
  CONSTRAINT `voters_doublons_resolu_par_foreign` FOREIGN KEY (`resolu_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `voters_doublons_voter_doublon_id_foreign` FOREIGN KEY (`voter_doublon_id`) REFERENCES `voters` (`id`) ON DELETE CASCADE,
  CONSTRAINT `voters_doublons_voter_principal_id_foreign` FOREIGN KEY (`voter_principal_id`) REFERENCES `voters` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `voters_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `voters_history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `voter_id` bigint(20) unsigned NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `donnees_avant` json DEFAULT NULL,
  `donnees_apres` json DEFAULT NULL,
  `champs_modifies` json DEFAULT NULL,
  `motif` text COLLATE utf8mb4_unicode_ci,
  `effectue_par` bigint(20) unsigned NOT NULL,
  `adresse_ip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `voters_history_voter_id_action_index` (`voter_id`,`action`),
  KEY `voters_history_effectue_par_created_at_index` (`effectue_par`,`created_at`),
  CONSTRAINT `voters_history_effectue_par_foreign` FOREIGN KEY (`effectue_par`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `voters_history_voter_id_foreign` FOREIGN KEY (`voter_id`) REFERENCES `voters` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `voters_reclamations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `voters_reclamations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `voter_id` bigint(20) unsigned NOT NULL,
  `type_reclamation` enum('inscription_refusee','donnees_incorrectes','bureau_incorrect','radiation_contestee','doublon_signale','autre') COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `pieces_jointes` json DEFAULT NULL,
  `priorite` enum('basse','normale','haute','urgente') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normale',
  `statut` enum('ouverte','en_cours','resolue','fermee') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ouverte',
  `resolution` text COLLATE utf8mb4_unicode_ci,
  `deposee_par` bigint(20) unsigned NOT NULL,
  `assignee_a` bigint(20) unsigned DEFAULT NULL,
  `resolue_par` bigint(20) unsigned DEFAULT NULL,
  `resolue_le` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `voters_reclamations_deposee_par_foreign` (`deposee_par`),
  KEY `voters_reclamations_resolue_par_foreign` (`resolue_par`),
  KEY `voters_reclamations_voter_id_statut_index` (`voter_id`,`statut`),
  KEY `voters_reclamations_type_reclamation_priorite_index` (`type_reclamation`,`priorite`),
  KEY `voters_reclamations_assignee_a_statut_index` (`assignee_a`,`statut`),
  CONSTRAINT `voters_reclamations_assignee_a_foreign` FOREIGN KEY (`assignee_a`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `voters_reclamations_deposee_par_foreign` FOREIGN KEY (`deposee_par`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `voters_reclamations_resolue_par_foreign` FOREIGN KEY (`resolue_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `voters_reclamations_voter_id_foreign` FOREIGN KEY (`voter_id`) REFERENCES `voters` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `votes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `votes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `election_id` bigint(20) unsigned NOT NULL,
  `voter_id` bigint(20) unsigned NOT NULL,
  `voting_station_id` bigint(20) unsigned NOT NULL,
  `candidate_id` bigint(20) unsigned DEFAULT NULL,
  `vote_type` enum('valid','blank','null') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'valid',
  `voted_at` timestamp NOT NULL,
  `signature_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recorded_by` bigint(20) unsigned NOT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `votes_election_id_voter_id_unique` (`election_id`,`voter_id`),
  KEY `votes_voter_id_foreign` (`voter_id`),
  KEY `votes_recorded_by_foreign` (`recorded_by`),
  KEY `votes_voting_station_id_voted_at_index` (`voting_station_id`,`voted_at`),
  KEY `votes_candidate_id_vote_type_index` (`candidate_id`,`vote_type`),
  CONSTRAINT `votes_candidate_id_foreign` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE SET NULL,
  CONSTRAINT `votes_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `votes_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `votes_voter_id_foreign` FOREIGN KEY (`voter_id`) REFERENCES `voters` (`id`) ON DELETE CASCADE,
  CONSTRAINT `votes_voting_station_id_foreign` FOREIGN KEY (`voting_station_id`) REFERENCES `voting_stations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `voting_centers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `voting_centers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `election_id` bigint(20) unsigned NOT NULL,
  `name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sénégal',
  `region` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `district` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_capacity` int(11) NOT NULL DEFAULT '0',
  `total_registered_voters` int(11) NOT NULL DEFAULT '0',
  `total_votes_cast` int(11) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `opening_time` time DEFAULT NULL,
  `closing_time` time DEFAULT NULL,
  `center_manager_name` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `center_manager_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `center_manager_email` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `security_level` enum('low','medium','high','maximum') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `accessibility_features` json DEFAULT NULL,
  `parking_available` tinyint(1) NOT NULL DEFAULT '0',
  `public_transport_access` tinyint(1) NOT NULL DEFAULT '0',
  `facilities` json DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `voting_centers_code_unique` (`code`),
  KEY `voting_centers_created_by_foreign` (`created_by`),
  KEY `voting_centers_election_id_is_active_index` (`election_id`,`is_active`),
  KEY `voting_centers_city_region_index` (`city`,`region`),
  KEY `voting_centers_security_level_index` (`security_level`),
  KEY `voting_centers_total_capacity_total_registered_voters_index` (`total_capacity`,`total_registered_voters`),
  KEY `voting_centers_created_at_index` (`created_at`),
  CONSTRAINT `voting_centers_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `voting_centers_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `voting_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `voting_results` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `election_id` bigint(20) unsigned NOT NULL,
  `voting_station_id` bigint(20) unsigned NOT NULL,
  `registered_voters` int(11) NOT NULL DEFAULT '0',
  `total_votes` int(11) NOT NULL DEFAULT '0',
  `valid_votes` int(11) NOT NULL DEFAULT '0',
  `blank_votes` int(11) NOT NULL DEFAULT '0',
  `null_votes` int(11) NOT NULL DEFAULT '0',
  `participation_rate` decimal(5,2) NOT NULL DEFAULT '0.00',
  `candidate_results` json DEFAULT NULL,
  `pv_document_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','submitted','validated','contested') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `submitted_by` bigint(20) unsigned DEFAULT NULL,
  `validated_at` timestamp NULL DEFAULT NULL,
  `validated_by` bigint(20) unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `voting_results_election_id_voting_station_id_unique` (`election_id`,`voting_station_id`),
  KEY `voting_results_voting_station_id_foreign` (`voting_station_id`),
  KEY `voting_results_submitted_by_foreign` (`submitted_by`),
  KEY `voting_results_validated_by_foreign` (`validated_by`),
  KEY `voting_results_status_submitted_at_index` (`status`,`submitted_at`),
  CONSTRAINT `voting_results_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `elections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `voting_results_submitted_by_foreign` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `voting_results_validated_by_foreign` FOREIGN KEY (`validated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `voting_results_voting_station_id_foreign` FOREIGN KEY (`voting_station_id`) REFERENCES `voting_stations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `voting_stations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `voting_stations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `capacity` int(11) NOT NULL DEFAULT '500',
  `consular_post_id` bigint(20) unsigned DEFAULT NULL,
  `equipment` json DEFAULT NULL,
  `instructions` text COLLATE utf8mb4_unicode_ci,
  `status` enum('active','inactive','maintenance') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `is_accessible` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `voting_stations_code_unique` (`code`),
  KEY `voting_stations_country_city_index` (`country`,`city`),
  KEY `voting_stations_latitude_longitude_index` (`latitude`,`longitude`),
  KEY `voting_stations_consular_post_id_index` (`consular_post_id`),
  CONSTRAINT `voting_stations_consular_post_id_foreign` FOREIGN KEY (`consular_post_id`) REFERENCES `consular_posts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `voting_venues`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `voting_venues` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `venue_type` enum('centre_culturel','salle_municipale','ecole','maison_associations','centre_social','maison_citoyennete','centro_civico','sala_comunitaria','centre_civic','centro_sociale','sala_comunale','casa_municipio','community_center','university_hall','cultural_center','centre_communautaire','community_hall','community_centre','civic_centre') COLLATE utf8mb4_unicode_ci NOT NULL,
  `venue_description` text COLLATE utf8mb4_unicode_ci,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `google_place_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `accessibility_features` json DEFAULT NULL,
  `contact_person` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `opening_hours` json DEFAULT NULL,
  `parking_info` text COLLATE utf8mb4_unicode_ci,
  `public_transport_info` text COLLATE utf8mb4_unicode_ci,
  `status` enum('active','inactive','maintenance') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `is_accessible` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `voting_venues_code_unique` (`code`),
  KEY `voting_venues_country_city_index` (`country`,`city`),
  KEY `voting_venues_venue_type_index` (`venue_type`),
  KEY `voting_venues_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

/*M!999999\- enable the sandbox mode */ 
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'2014_10_12_000000_create_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2,'2014_10_12_100000_create_password_reset_tokens_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3,'2019_08_19_000000_create_failed_jobs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4,'2019_12_14_000001_create_personal_access_tokens_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5,'2024_01_15_000001_create_geographic_hierarchy_tables',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6,'2024_01_15_000001_create_global_geographic_system',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7,'2025_05_26_204803_create_permission_tables',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8,'2025_08_01_000001_create_settings_table',3);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9,'2025_05_26_180827_create_consulates_table',4);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10,'2025_05_26_180835_create_consular_cards_table',5);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11,'2025_08_01_999999_add_is_active_to_users_table',6);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12,'2025_07_22_195817_create_consular_posts_table',7);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13,'2025_07_22_195800_create_departments_table',8);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (14,'2025_08_01_182856_create_notification_templates_table',9);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15,'2025_08_01_000002_create_mass_notification_tables',10);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16,'2025_07_22_220516_create_visa_applications_table',11);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (17,'2025_07_23_035633_create_elections_tables',12);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (18,'2025_07_28_021138_create_voting_venues_table',13);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (19,'2025_07_26_035207_add_soft_deletes_to_elections_tables',14);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (20,'2025_05_26_180949_create_activity_logs_table',15);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (21,'2025_07_31_033810_create_notifications_table_clean',16);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (22,'2025_07_22_200652_create_civil_status_records_table',17);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (23,'2024_01_15_000004_enhance_voters_table_senegal',18);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (24,'2024_01_15_000005_smart_enhance_voters_table',18);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (25,'2024_01_15_000006_create_geographic_tables',18);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (26,'2025_07_22_223134_create_legalizations_table',19);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (27,'2025_06_10_190907_create_login_history_table',20);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (28,'2025_07_23_224459_create_birth_records_table',21);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (29,'2024_01_30_000005_create_birth_certificates_table',22);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (30,'2025_05_26_181112_create_card_templates_table',23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (31,'2025_07_23_131904_create_appointments_tables',24);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (32,'2025_01_28_000001_create_service_packages_table',25);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (33,'2025_01_28_000002_create_citizen_packages_table',26);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (34,'2025_08_02_133556_create_consular_certificates_table',27);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (35,'2025_08_02_133600_create_social_cases_table',28);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (36,'2025_08_02_134700_create_citizen_logs_table',29);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (37,'2025_08_02_134900_create_passports_table',30);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (38,'2025_08_02_135400_create_birth_declarations_table',31);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (39,'2014_10_12_100000_create_password_resets_table',32);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (40,'2025_08_04_140555_enhance_documents_table_for_ged',33);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (41,'2025_08_05_034800_create_voting_centers_table',34);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (42,'2025_08_04_170727_create_polling_stations_table',35);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (43,'2025_08_05_034900_add_voting_center_to_polling_stations',36);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (44,'2025_08_04_170747_create_voter_registrations_table',37);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (45,'2025_08_05_035000_create_vote_results_table',38);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (46,'2025_08_04_070055_create_visas_table',39);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (47,'2025_08_05_160000_create_legalizations_table',40);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (48,'2025_08_05_190000_create_social_affairs_table',41);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (49,'2025_08_05_170000_create_certificates_table',42);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (50,'2025_08_05_200000_add_senid_types_to_certificates_table',43);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (51,'2025_08_05_200100_add_senid_types_to_legalizations_table',44);
