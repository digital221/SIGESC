<?php
// Configuration de connexion à la base de données
$host = '127.0.0.1';
$port = 8889;
$dbname = 'senid';
$user = 'root';
$pass = 'root';

echo "Test de connexion MySQL avec PDO\n";
echo "Host: $host, Port: $port, Database: $dbname\n";
echo "User: $user\n\n";

try {
    // Test avec PDO (ce que Laravel utilise)
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    echo "Tentative de connexion...\n";
    $pdo = new PDO($dsn, $user, $pass, $options);
    
    // Si nous arrivons ici, la connexion a réussi
    echo "✅ Connexion réussie à MySQL!\n";
    
    // Test de requête simple
    $stmt = $pdo->query('SHOW TABLES');
    $tables = $stmt->fetchAll();
    
    echo "\nTables dans la base de données '$dbname':\n";
    foreach ($tables as $table) {
        echo "- " . $table[0] . "\n";
    }
    
    echo "\nTest de connexion terminé avec succès!\n";
    
} catch (PDOException $e) {
    // Si nous arrivons ici, la connexion a échoué
    echo "❌ Échec de la connexion: " . $e->getMessage() . "\n";
}
?>
