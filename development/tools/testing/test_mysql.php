<?php
// Test direct de connexion MySQL
echo "=== Test de connexion MySQL via socket ===\n";

try {
    // Tentative via socket
    $dsn = "mysql:unix_socket=/Applications/MAMP/tmp/mysql/mysql.sock;dbname=senid";
    $pdo = new PDO($dsn, 'root', 'root');
    echo "✅ Connexion via socket réussie!\n";
    
    // Test simple
    $stmt = $pdo->query("SELECT 1");
    $result = $stmt->fetchColumn();
    echo "Résultat de la requête: $result\n";
    
} catch (PDOException $e) {
    echo "❌ Erreur socket: " . $e->getMessage() . "\n";
}

echo "\n=== Test de connexion MySQL via TCP/IP ===\n";

try {
    // Tentative via TCP/IP
    $dsn = "mysql:host=127.0.0.1;port=8889;dbname=senid";
    $pdo = new PDO($dsn, 'root', 'root');
    echo "✅ Connexion TCP/IP réussie!\n";
    
    // Test simple
    $stmt = $pdo->query("SELECT 1");
    $result = $stmt->fetchColumn();
    echo "Résultat de la requête: $result\n";
    
} catch (PDOException $e) {
    echo "❌ Erreur TCP/IP: " . $e->getMessage() . "\n";
}

echo "\n=== Test de connexion MySQL via localhost ===\n";

try {
    // Tentative via localhost
    $dsn = "mysql:host=localhost;port=8889;dbname=senid";
    $pdo = new PDO($dsn, 'root', 'root');
    echo "✅ Connexion localhost réussie!\n";
    
    // Test simple
    $stmt = $pdo->query("SELECT 1");
    $result = $stmt->fetchColumn();
    echo "Résultat de la requête: $result\n";
    
} catch (PDOException $e) {
    echo "❌ Erreur localhost: " . $e->getMessage() . "\n";
}
