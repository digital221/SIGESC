<?php
$host = '127.0.0.1';
$port = 8889;
$dbname = 'senid';
$username = 'root';
$password = 'root';

echo "Tentative de connexion à MySQL sur $host:$port...\n";

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connexion réussie à la base de données MySQL!\n";
    
    // Test simple de requête
    $stmt = $pdo->query('SELECT COUNT(*) FROM citizens');
    $count = $stmt->fetchColumn();
    echo "Nombre de citoyens: $count\n";
} catch (PDOException $e) {
    echo "Erreur de connexion: " . $e->getMessage() . "\n";
}
