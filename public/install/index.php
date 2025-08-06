<?php
/**
 * SIGESC - Assistant d'installation
 * Ce script permet l'installation facile de l'application SIGESC sur un serveur web
 */

// Empêcher l'accès direct après l'installation
$installLockFile = __DIR__ . '/install.lock';
if (file_exists($installLockFile)) {
    header('Location: ../');
    exit;
}

// Définir les variables
$baseDir = dirname(dirname(__DIR__));
$envFile = $baseDir . '/.env';
$envExampleFile = $baseDir . '/.env.example';
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
$errors = [];
$success = false;

// Fonction pour vérifier les prérequis
function checkRequirements() {
    $requirements = [
        'php' => ['version' => '8.2.0', 'current' => PHP_VERSION],
        'extensions' => [
            'BCMath', 'Ctype', 'Fileinfo', 'JSON', 'Mbstring', 'OpenSSL', 'PDO', 'Tokenizer', 'XML'
        ],
        'writable' => [
            '/storage',
            '/bootstrap/cache',
            '/.env'
        ]
    ];

    $errors = [];
    
    // Vérifier la version PHP
    if (version_compare(PHP_VERSION, $requirements['php']['version'], '<')) {
        $errors[] = "PHP version must be at least {$requirements['php']['version']}. Current version: " . PHP_VERSION;
    }
    
    // Vérifier les extensions PHP
    foreach ($requirements['extensions'] as $extension) {
        if (!extension_loaded($extension)) {
            $errors[] = "PHP extension {$extension} is required";
        }
    }
    
    // Vérifier les permissions d'écriture
    $baseDir = dirname(dirname(__DIR__));
    foreach ($requirements['writable'] as $path) {
        $fullPath = $baseDir . $path;
        if (!file_exists($fullPath) || !is_writable($fullPath)) {
            $errors[] = "Directory or file {$path} must be writable";
        }
    }
    
    return $errors;
}

// Fonction pour installer la base de données
function installDatabase($host, $port, $database, $username, $password) {
    $errors = [];
    try {
        // Tester la connexion
        $dsn = "mysql:host={$host};port={$port}";
        $conn = new PDO($dsn, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Vérifier si la base de données existe
        $stmt = $conn->prepare("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = :dbname");
        $stmt->bindParam(':dbname', $database);
        $stmt->execute();
        
        if ($stmt->rowCount() === 0) {
            // Créer la base de données si elle n'existe pas
            $conn->exec("CREATE DATABASE `{$database}`");
        }
        
        // Se connecter à la base de données
        $conn = new PDO("mysql:host={$host};port={$port};dbname={$database}", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Importer le schéma de base de données
        $schemaFile = dirname(dirname(__DIR__)) . '/database/senid_structure.sql';
        $dataFile = dirname(dirname(__DIR__)) . '/database/senid_data.sql';
        
        if (file_exists($schemaFile) && file_exists($dataFile)) {
            // Importer le schéma
            $sql = file_get_contents($schemaFile);
            $conn->exec($sql);
            
            // Importer les données
            $sql = file_get_contents($dataFile);
            $conn->exec($sql);
        } else {
            $errors[] = "Database structure or data files not found. Please ensure the files database/senid_structure.sql and database/senid_data.sql exist.";
        }
    } catch (PDOException $e) {
        $errors[] = "Database error: " . $e->getMessage();
    }
    
    return $errors;
}

// Fonction pour mettre à jour le fichier .env
function updateEnvFile($data) {
    $baseDir = dirname(dirname(__DIR__));
    $envFile = $baseDir . '/.env';
    $envExampleFile = $baseDir . '/.env.example';
    
    // Si le fichier .env n'existe pas, copier le fichier .env.example
    if (!file_exists($envFile) && file_exists($envExampleFile)) {
        copy($envExampleFile, $envFile);
    }
    
    if (!file_exists($envFile)) {
        return false;
    }
    
    // Lire le contenu du fichier .env
    $content = file_get_contents($envFile);
    
    // Mettre à jour les valeurs
    foreach ($data as $key => $value) {
        // Échapper les caractères spéciaux dans la valeur
        $value = str_replace('"', '\"', $value);
        
        // Remplacer la ligne existante ou ajouter une nouvelle ligne
        $pattern = "/^{$key}=.*/m";
        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, "{$key}=\"{$value}\"", $content);
        } else {
            $content .= PHP_EOL . "{$key}=\"{$value}\"";
        }
    }
    
    // Écrire le contenu mis à jour dans le fichier .env
    return file_put_contents($envFile, $content) !== false;
}

// Fonction pour générer une clé d'application
function generateAppKey() {
    $baseDir = dirname(dirname(__DIR__));
    $key = bin2hex(random_bytes(16));
    $key = 'base64:' . base64_encode($key);
    
    // Mettre à jour le fichier .env avec la nouvelle clé
    return updateEnvFile(['APP_KEY' => $key]);
}

// Traiter les formulaires
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($step) {
        case 2:
            // Étape 2: Configuration de la base de données
            $dbHost = $_POST['db_host'] ?? '127.0.0.1';
            $dbPort = $_POST['db_port'] ?? '3306';
            $dbName = $_POST['db_name'] ?? '';
            $dbUser = $_POST['db_username'] ?? '';
            $dbPass = $_POST['db_password'] ?? '';
            
            $errors = installDatabase($dbHost, $dbPort, $dbName, $dbUser, $dbPass);
            
            if (empty($errors)) {
                // Mettre à jour le fichier .env avec les informations de la base de données
                $envData = [
                    'DB_HOST' => $dbHost,
                    'DB_PORT' => $dbPort,
                    'DB_DATABASE' => $dbName,
                    'DB_USERNAME' => $dbUser,
                    'DB_PASSWORD' => $dbPass
                ];
                
                if (updateEnvFile($envData)) {
                    // Avancer à l'étape suivante
                    $step = 3;
                } else {
                    $errors[] = "Failed to update .env file";
                }
            }
            break;
            
        case 3:
            // Étape 3: Configuration du consulat
            $consulatName = $_POST['consulat_name'] ?? '';
            $consulatCity = $_POST['consulat_city'] ?? '';
            $consulatCountry = $_POST['consulat_country'] ?? '';
            $consulatCode = $_POST['consulat_code'] ?? '';
            $consulatEmail = $_POST['consulat_email'] ?? '';
            $consulatPhone = $_POST['consulat_phone'] ?? '';
            $appUrl = $_POST['app_url'] ?? '';
            
            // Mettre à jour le fichier .env avec les informations du consulat
            $envData = [
                'APP_NAME' => "SIGESC - {$consulatName}",
                'APP_URL' => $appUrl,
                'CONSULAT_NAME' => $consulatName,
                'CONSULAT_CITY' => $consulatCity,
                'CONSULAT_COUNTRY' => $consulatCountry,
                'CONSULAT_CODE' => $consulatCode,
                'CONSULAT_EMAIL' => $consulatEmail,
                'CONSULAT_PHONE' => $consulatPhone
            ];
            
            if (updateEnvFile($envData)) {
                // Générer une clé d'application
                if (generateAppKey()) {
                    // Avancer à l'étape suivante
                    $step = 4;
                } else {
                    $errors[] = "Failed to generate application key";
                }
            } else {
                $errors[] = "Failed to update .env file";
            }
            break;
            
        case 4:
            // Étape 4: Finalisation de l'installation
            
            // Créer le fichier d'installation verrouillé
            file_put_contents($installLockFile, date('Y-m-d H:i:s'));
            
            // Rediriger vers la page de connexion
            $success = true;
            break;
    }
}

// Vérifier les prérequis lors de la première étape
if ($step === 1) {
    $errors = checkRequirements();
}

// Définir le titre de la page en fonction de l'étape
$titles = [
    1 => 'Vérification des prérequis',
    2 => 'Configuration de la base de données',
    3 => 'Configuration du consulat',
    4 => 'Installation terminée'
];
$title = $titles[$step] ?? 'Installation de SIGESC';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation de SIGESC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .senid-installer {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        .senid-header {
            background-color: #00A651;
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
            text-align: center;
        }
        .senid-flag {
            display: inline-block;
            margin-right: 10px;
            font-size: 24px;
        }
        .steps {
            display: flex;
            justify-content: space-around;
            background-color: #f1f1f1;
            padding: 15px 0;
        }
        .step-item {
            text-align: center;
            position: relative;
        }
        .step-item.active .step-number {
            background-color: #00A651;
            color: white;
        }
        .step-number {
            display: inline-block;
            width: 30px;
            height: 30px;
            background-color: #ddd;
            border-radius: 50%;
            line-height: 30px;
            margin-bottom: 5px;
        }
        .senid-content {
            padding: 30px;
        }
        .btn-senid {
            background-color: #00A651;
            border: none;
            color: white;
        }
        .btn-senid:hover {
            background-color: #008c44;
            color: white;
        }
    </style>
</head>
<body>
    <div class="senid-installer">
        <div class="senid-header">
            <h1><span class="senid-flag">🇸🇳</span> Installation de SIGESC</h1>
            <p>Système de gestion des cartes d'identité consulaires</p>
        </div>
        
        <div class="steps">
            <div class="step-item <?= $step === 1 ? 'active' : '' ?>">
                <div class="step-number">1</div>
                <div>Prérequis</div>
            </div>
            <div class="step-item <?= $step === 2 ? 'active' : '' ?>">
                <div class="step-number">2</div>
                <div>Base de données</div>
            </div>
            <div class="step-item <?= $step === 3 ? 'active' : '' ?>">
                <div class="step-number">3</div>
                <div>Consulat</div>
            </div>
            <div class="step-item <?= $step === 4 ? 'active' : '' ?>">
                <div class="step-number">4</div>
                <div>Terminé</div>
            </div>
        </div>
        
        <div class="senid-content">
            <h2 class="mb-4"><?= $title ?></h2>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <h4>Installation réussie!</h4>
                    <p>L'application SIGESC a été installée avec succès. Vous pouvez maintenant vous connecter.</p>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header">
                        Identifiants par défaut
                    </div>
                    <div class="card-body">
                        <p><strong>Email:</strong> admin@senid.sn</p>
                        <p><strong>Mot de passe:</strong> password</p>
                        <p class="text-danger">Important: Changez ce mot de passe immédiatement après la connexion!</p>
                    </div>
                </div>
                
                <div class="text-center">
                    <a href="../" class="btn btn-senid btn-lg">Aller à l'application</a>
                </div>
            <?php elseif ($step === 1): ?>
                <!-- Étape 1: Prérequis -->
                <?php if (empty($errors)): ?>
                    <div class="alert alert-success">
                        <h4>Tous les prérequis sont satisfaits!</h4>
                        <p>Votre serveur répond à toutes les exigences pour l'installation de SIGESC.</p>
                    </div>
                <?php endif; ?>
                
                <form method="get" action="">
                    <input type="hidden" name="step" value="2">
                    <button type="submit" class="btn btn-senid">Continuer</button>
                </form>
            <?php elseif ($step === 2): ?>
                <!-- Étape 2: Configuration de la base de données -->
                <form method="post" action="?step=2">
                    <div class="mb-3">
                        <label for="db_host" class="form-label">Hôte MySQL</label>
                        <input type="text" class="form-control" id="db_host" name="db_host" value="127.0.0.1" required>
                    </div>
                    <div class="mb-3">
                        <label for="db_port" class="form-label">Port MySQL</label>
                        <input type="text" class="form-control" id="db_port" name="db_port" value="3306" required>
                    </div>
                    <div class="mb-3">
                        <label for="db_name" class="form-label">Nom de la base de données</label>
                        <input type="text" class="form-control" id="db_name" name="db_name" value="senid" required>
                    </div>
                    <div class="mb-3">
                        <label for="db_username" class="form-label">Nom d'utilisateur MySQL</label>
                        <input type="text" class="form-control" id="db_username" name="db_username" required>
                    </div>
                    <div class="mb-3">
                        <label for="db_password" class="form-label">Mot de passe MySQL</label>
                        <input type="password" class="form-control" id="db_password" name="db_password">
                    </div>
                    <button type="submit" class="btn btn-senid">Continuer</button>
                </form>
            <?php elseif ($step === 3): ?>
                <!-- Étape 3: Configuration du consulat -->
                <form method="post" action="?step=3">
                    <div class="mb-3">
                        <label for="app_url" class="form-label">URL de l'application</label>
                        <input type="text" class="form-control" id="app_url" name="app_url" value="<?= 'http://' . $_SERVER['HTTP_HOST'] . dirname(dirname($_SERVER['REQUEST_URI'])) ?>" required>
                        <div class="form-text">L'URL complète de votre application (ex: https://consulat-senegal-paris.fr)</div>
                    </div>
                    <div class="mb-3">
                        <label for="consulat_name" class="form-label">Nom du consulat</label>
                        <input type="text" class="form-control" id="consulat_name" name="consulat_name" required>
                        <div class="form-text">Ex: Consulat Général du Sénégal à Paris</div>
                    </div>
                    <div class="mb-3">
                        <label for="consulat_city" class="form-label">Ville</label>
                        <input type="text" class="form-control" id="consulat_city" name="consulat_city" required>
                    </div>
                    <div class="mb-3">
                        <label for="consulat_country" class="form-label">Pays</label>
                        <input type="text" class="form-control" id="consulat_country" name="consulat_country" required>
                    </div>
                    <div class="mb-3">
                        <label for="consulat_code" class="form-label">Code du consulat</label>
                        <input type="text" class="form-control" id="consulat_code" name="consulat_code" placeholder="PAR" required>
                        <div class="form-text">Code à 3 lettres identifiant le consulat (ex: PAR pour Paris)</div>
                    </div>
                    <div class="mb-3">
                        <label for="consulat_email" class="form-label">Email du consulat</label>
                        <input type="email" class="form-control" id="consulat_email" name="consulat_email" required>
                    </div>
                    <div class="mb-3">
                        <label for="consulat_phone" class="form-label">Téléphone du consulat</label>
                        <input type="text" class="form-control" id="consulat_phone" name="consulat_phone" required>
                    </div>
                    <button type="submit" class="btn btn-senid">Installer</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
