# Module Digitalisation des Actes de Naissance - SIGESC

## 📋 Vue d'ensemble

Le module de digitalisation des actes de naissance historiques est une solution complète intégrée au système SIGESC (Système Intégré de Gestion des Services Consulaires) permettant la numérisation, la validation et la génération sécurisée de certificats d'actes de naissance.

### 🎯 Objectifs

- **Digitalisation** : Conversion des actes papier en format numérique
- **OCR Avancé** : Extraction automatique des données avec Tesseract et Google Vision API
- **Validation** : Workflow de validation multi-niveaux avec traçabilité
- **Sécurité** : Génération de PDF sécurisés avec QR codes de vérification
- **Conformité** : Respect des standards légaux sénégalais

## 🚀 Fonctionnalités Principales

### ✨ Gestion des Actes
- Création manuelle d'actes de naissance
- Import et traitement OCR de documents scannés
- Workflow de validation (Brouillon → Soumis → Validé → Archivé)
- Recherche avancée et filtrage
- Historique complet des modifications

### 🔍 OCR et Traitement d'Images
- **Tesseract OCR** : Reconnaissance optique de caractères
- **Google Vision API** : OCR avancé avec IA (optionnel)
- Support des formats PDF
- Extraction structurée des données
- Validation automatique des champs extraits

### 📄 Génération de Documents
- **Certificats officiels** : PDF sécurisés avec watermark
- **Extraits d'actes** : Copies conformes numérotées
- **QR Codes** : Vérification publique intégrée
- **Sécurité** : Micro-texte, bordures sécurisées, références uniques

### 📊 Dashboard et Analytics
- Statistiques temps réel
- Graphiques interactifs (ApexCharts)
- Suivi des performances par centre
- Indicateurs de qualité OCR
- Rapports d'activité

## 🏗️ Architecture Technique

### 📁 Structure des Fichiers

```
app/
├── Http/Controllers/
│   └── BirthRecordController.php          # Contrôleur principal
├── Models/
│   ├── BirthRecord.php                    # Modèle principal
│   ├── OcrProcessingLog.php               # Logs OCR
│   └── WorkflowHistory.php                # Historique workflow
├── Services/
│   ├── BirthRecordOcrService.php          # Service OCR
│   ├── BirthRecordPdfService.php          # Service PDF
│   └── BirthRecordWorkflowService.php     # Service workflow
└── Notifications/
    ├── BirthRecordSubmitted.php           # Notifications
    ├── BirthRecordValidated.php
    └── BirthRecordRejected.php

database/migrations/
├── create_birth_records_table.php         # Table principale
├── create_ocr_processing_logs_table.php   # Logs OCR
└── create_workflow_histories_table.php    # Historique

resources/views/content/birth-records/
├── index.blade.php                        # Liste des actes
├── create.blade.php                       # Création
├── show.blade.php                         # Détails
├── edit.blade.php                         # Édition
├── dashboard.blade.php                    # Dashboard
├── search/                                # Recherche
├── ocr/                                   # Interface OCR
└── pdfs/                                  # Templates PDF

config/
└── birth-records.php                     # Configuration

tests/Feature/
└── BirthRecordIntegrationTest.php         # Tests d'intégration
```

### 🗄️ Base de Données

#### Table `birth_records`
```sql
- id (bigint, PK)
- annee_registre (year)
- numero_registre (integer)
- registre_reference (string, unique)
- prenom_enfant (string)
- nom_enfant (string)
- date_naissance (date)
- heure_naissance (time, nullable)
- sexe (enum: masculin, féminin)
- lieu_naissance (string)
- prenom_mere (string)
- nom_mere (string)
- prenom_pere (string, nullable)
- nom_pere (string, nullable)
- centre (string)
- commune (string)
- ville (string)
- region (string)
- statut (enum)
- pdf_path (string, nullable)
- pdf_generated_at (timestamp, nullable)
- qr_code_data (json, nullable)
- notes (text, nullable)
- ajoute_par (bigint, FK users)
- valide_par (bigint, FK users, nullable)
- valide_le (timestamp, nullable)
- timestamps
```

#### Table `ocr_processing_logs`
```sql
- id (bigint, PK)
- birth_record_id (bigint, FK, nullable)
- file_path (string)
- file_size (bigint)
- processing_method (enum)
- confidence_score (decimal)
- pages_processed (integer)
- processing_time (integer)
- extracted_data (json)
- raw_text (longtext)
- errors (json, nullable)
- processed_by (bigint, FK users)
- timestamps
```

## 🔧 Installation et Configuration

### 📋 Prérequis Système

```bash
# PHP Extensions requises
- php-gd (génération QR codes)
- php-imagick (traitement images)
- php-zip (archives)

# Logiciels externes
- Tesseract OCR (reconnaissance texte)
- ImageMagick (conversion PDF)
```

### 🚀 Installation Automatique

```bash
# Exécuter le script de déploiement
chmod +x scripts/deploy-birth-records.sh
./scripts/deploy-birth-records.sh
```

### ⚙️ Configuration Manuelle

#### 1. Variables d'environnement (.env)

```env
# Module Birth Records
BIRTH_RECORDS_ENABLED=true
BIRTH_RECORDS_OCR_ENABLED=true
BIRTH_RECORDS_PDF_ENABLED=true

# OCR Configuration
TESSERACT_PATH=/usr/bin/tesseract
OCR_CONFIDENCE_THRESHOLD=75
OCR_MAX_FILE_SIZE=10240

# Google Vision API (Optionnel)
GOOGLE_VISION_ENABLED=false
GOOGLE_VISION_KEY_FILE=path/to/service-account.json
GOOGLE_VISION_PROJECT_ID=your-project-id

# PDF Configuration
PDF_WATERMARK=ORIGINAL
PDF_QUALITY=150
PDF_SECURITY_ENABLED=true

# QR Code Configuration
QR_CODE_SIZE=100
QR_CODE_ERROR_CORRECTION=H

# Storage
BIRTH_RECORDS_STORAGE_DISK=private
```

#### 2. Migrations

```bash
php artisan migrate
```

#### 3. Permissions Spatie

```bash
php artisan db:seed --class=BirthRecordsPermissionsSeeder
```

#### 4. Répertoires de stockage

```bash
mkdir -p storage/app/private/birth-certificates/{official,extracts}
mkdir -p storage/app/temp/{birth-records,ocr}
mkdir -p storage/app/archives/birth-records
```

## 📖 Guide d'Utilisation

### 👤 Rôles et Permissions

#### Administrateur (`admin`)
- Toutes les permissions
- Gestion des paramètres OCR
- Validation en masse
- Accès aux statistiques complètes

#### Superviseur (`supervisor`)
- Validation des actes
- Génération de PDF
- Archivage
- Exports et rapports

#### Employé (`employee`)
- Création d'actes
- Modification des brouillons
- Soumission pour validation

### 🔄 Workflow Standard

1. **Création** : Saisie manuelle ou import OCR
2. **Soumission** : Envoi pour validation
3. **Révision** : Vérification par un superviseur
4. **Validation** : Approbation et génération du certificat
5. **Archivage** : Stockage sécurisé

### 🔍 Utilisation de l'OCR

#### Interface Web
1. Accéder à `/birth-records/ocr`
2. Télécharger un fichier PDF
3. Configurer les paramètres (seuil de confiance)
4. Lancer le traitement
5. Réviser les données extraites
6. Créer l'acte de naissance

#### API OCR
```javascript
// POST /birth-records/ocr/process-pdf
const formData = new FormData();
formData.append('pdf_file', file);
formData.append('confidence_threshold', 80);

fetch('/birth-records/ocr/process-pdf', {
    method: 'POST',
    body: formData,
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    }
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        // Utiliser data.structured_data pour pré-remplir le formulaire
        populateForm(data.structured_data);
    }
});
```

### 📄 Génération de PDF

#### Certificat Officiel
```php
// Contrôleur
$pdfService = app(BirthRecordPdfService::class);
$result = $pdfService->generateOfficialCertificate($birthRecord, [
    'watermark' => 'ORIGINAL',
    'include_parents' => true,
    'copy_number' => 1
]);

if ($result['success']) {
    return response()->download($result['file_path']);
}
```

#### Extrait d'Acte
```php
$result = $pdfService->generateExtract($birthRecord, [
    'copy_number' => 2,
    'purpose' => 'Administrative'
]);
```

### 🔐 Vérification Publique

#### URL de Vérification
```
https://votre-domaine.com/verify/birth-record/{année}/{numéro}
```

#### API de Vérification
```javascript
// GET /api/verify/birth-record/{year}/{number}
fetch(`/api/verify/birth-record/2023/0001`)
.then(response => response.json())
.then(data => {
    if (data.valid) {
        console.log('Acte valide:', data.birth_record);
    } else {
        console.log('Acte non trouvé ou invalide');
    }
});
```

## 🔧 API REST

### 📋 Endpoints Principaux

#### Actes de Naissance
```http
GET    /api/birth-records              # Liste paginée
POST   /api/birth-records              # Création
GET    /api/birth-records/{id}         # Détails
PUT    /api/birth-records/{id}         # Modification
DELETE /api/birth-records/{id}         # Suppression
```

#### Workflow
```http
POST   /api/birth-records/{id}/submit    # Soumettre
POST   /api/birth-records/{id}/validate  # Valider
POST   /api/birth-records/{id}/reject    # Rejeter
POST   /api/birth-records/{id}/archive   # Archiver
```

#### OCR
```http
POST   /api/birth-records/ocr/process-pdf    # Traitement OCR
GET    /api/birth-records/ocr/logs           # Logs OCR
```

#### PDF
```http
POST   /api/birth-records/{id}/pdf/official  # Certificat officiel
POST   /api/birth-records/{id}/pdf/extract   # Extrait
GET    /api/birth-records/{id}/pdf/download  # Téléchargement
```

#### Statistiques
```http
GET    /api/birth-records/statistics         # Stats générales
GET    /api/birth-records/statistics/monthly # Stats mensuelles
GET    /api/birth-records/statistics/centers # Stats par centre
```

### 🔑 Authentification API

```http
Authorization: Bearer {token}
Content-Type: application/json
Accept: application/json
```

## 🧪 Tests

### 🏃‍♂️ Exécution des Tests

```bash
# Tests complets
php artisan test --testsuite=Feature --filter=BirthRecord

# Test spécifique
php artisan test tests/Feature/BirthRecordIntegrationTest.php

# Tests avec couverture
php artisan test --coverage
```

### 📊 Couverture de Tests

- **Workflow complet** : Création → Validation → PDF → Vérification
- **OCR Processing** : Tesseract et Google Vision
- **Génération PDF** : Certificats et extraits
- **Permissions** : Contrôle d'accès par rôle
- **API** : Tous les endpoints REST
- **Performance** : Tests de charge

## 🚀 Déploiement en Production

### 📋 Checklist de Déploiement

- [ ] Serveur configuré (PHP 8.1+, extensions requises)
- [ ] Tesseract OCR installé avec langues française et anglaise
- [ ] ImageMagick configuré
- [ ] Base de données migrée
- [ ] Permissions Spatie créées
- [ ] Répertoires de stockage configurés
- [ ] Variables d'environnement définies
- [ ] Logos officiels ajoutés
- [ ] Tests d'intégration passés
- [ ] Sauvegarde automatique configurée

### 🔒 Sécurité en Production

```bash
# Permissions fichiers
find storage -type f -exec chmod 644 {} \;
find storage -type d -exec chmod 755 {} \;

# Configuration serveur web
# Apache: php_value upload_max_filesize 10M
# Nginx: client_max_body_size 10M;

# HTTPS obligatoire pour la vérification publique
# Certificat SSL valide requis
```

### 📈 Monitoring

```bash
# Logs à surveiller
tail -f storage/logs/laravel.log
tail -f storage/logs/ocr-processing.log
tail -f storage/logs/pdf-generation.log

# Métriques importantes
- Temps de traitement OCR
- Taux de succès validation
- Utilisation stockage
- Performance API
```

## 🔧 Maintenance

### 🧹 Nettoyage Automatique

```bash
# Cron job quotidien
0 2 * * * cd /path/to/project && php artisan birth-records:cleanup

# Nettoyage manuel
php artisan birth-records:cleanup --temp-files
php artisan birth-records:cleanup --old-archives
php artisan birth-records:cleanup --logs
```

### 📊 Optimisation

```bash
# Cache des configurations
php artisan config:cache

# Optimisation des requêtes
php artisan route:cache
php artisan view:cache

# Index base de données
# Vérifier les index sur les colonnes fréquemment utilisées
```

## 🆘 Dépannage

### ❌ Problèmes Courants

#### OCR ne fonctionne pas
```bash
# Vérifier Tesseract
tesseract --version
tesseract --list-langs

# Tester manuellement
echo "Test OCR" | tesseract stdin stdout
```

#### Génération PDF échoue
```bash
# Vérifier ImageMagick
convert -version

# Permissions répertoires
ls -la storage/app/private/birth-certificates/
```

#### Erreurs de permissions
```bash
# Réassigner les permissions
php artisan permission:cache-reset
php artisan db:seed --class=BirthRecordsPermissionsSeeder
```

### 📞 Support

- **Documentation** : `/docs/birth-records/`
- **Logs** : `storage/logs/`
- **Tests** : `php artisan test`
- **Configuration** : `config/birth-records.php`

## 🔄 Mises à Jour

### 📦 Versioning

- **v1.0.0** : Version initiale complète
- **v1.1.0** : Améliorations OCR et performance
- **v1.2.0** : Nouvelles fonctionnalités API

### 🚀 Procédure de Mise à Jour

```bash
# Sauvegarde
php artisan backup:run

# Mise à jour code
git pull origin main

# Migrations
php artisan migrate

# Cache
php artisan config:cache
php artisan route:cache

# Tests
php artisan test
```

---

## 📝 Changelog

### v1.0.0 (2025-01-23)
- ✨ Module complet de digitalisation des actes de naissance
- 🔍 OCR avancé avec Tesseract et Google Vision API
- 📄 Génération PDF sécurisée avec QR codes
- 🔄 Workflow de validation multi-niveaux
- 📊 Dashboard analytics avec ApexCharts
- 🔐 Système de permissions granulaire
- 🧪 Suite de tests complète
- 📚 Documentation exhaustive

---

**Développé pour SIGESC - Système Intégré de Gestion des Services Consulaires**  
*République du Sénégal - Ministère des Affaires Étrangères*
