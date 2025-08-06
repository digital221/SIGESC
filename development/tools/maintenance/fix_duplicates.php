<?php

/**
 * Script pour corriger les méthodes dupliquées dans le SettingController
 */

$controllerPath = __DIR__ . '/app/Http/Controllers/SettingController.php';
$content = file_get_contents($controllerPath);

if ($content === false) {
    die("Impossible de lire le fichier SettingController.php\n");
}

echo "Lecture du fichier SettingController.php réussie.\n";

// Liste des méthodes connues comme étant dupliquées
$duplicatedMethods = [
    'public function email(',
    'public function security(',
    'public function notifications(',
    'public function cards(',
    'public function backup('
];

// Faire une sauvegarde du fichier original
$backupPath = $controllerPath . '.bak';
if (file_put_contents($backupPath, $content) === false) {
    die("Impossible de créer une sauvegarde du fichier SettingController.php\n");
}

echo "Sauvegarde créée: " . $backupPath . "\n";

// Remplacer les doublons par des commentaires
$updatedContent = $content;
$pattern = '/\/\*\*\s+\*\s+Show\s+.*?\s+configuration\s+page\s+\*\/\s+(public\s+function\s+(email|security|notifications|cards|backup)\(\)(?:\s*:\s*View)?\s*\{(?:[^{}]*+|(?R))*+\})/s';

// Rechercher les doublons et les remplacer
preg_match_all($pattern, $content, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);

if (count($matches) > 0) {
    echo "Méthodes trouvées : " . count($matches) . "\n";

    // Tableau pour stocker les noms des méthodes déjà vues
    $seenMethods = [];
    $replacements = [];

    foreach ($matches as $match) {
        $fullMatch = $match[0][0];
        $fullMatchOffset = $match[0][1];
        $methodName = $match[2][0];
        
        if (isset($seenMethods[$methodName])) {
            // C'est un doublon, on le remplace par un commentaire
            $replacements[] = [
                'start' => $fullMatchOffset,
                'length' => strlen($fullMatch),
                'replacement' => "\n  // La méthode $methodName() est déjà déclarée plus haut dans ce contrôleur\n"
            ];
            echo "Doublon trouvé et marqué pour remplacement : $methodName\n";
        } else {
            $seenMethods[$methodName] = true;
            echo "Première occurrence de la méthode : $methodName\n";
        }
    }

    // Appliquer les remplacements du dernier au premier pour ne pas perturber les offsets
    usort($replacements, function($a, $b) {
        return $b['start'] - $a['start'];
    });

    foreach ($replacements as $replacement) {
        $updatedContent = substr_replace(
            $updatedContent,
            $replacement['replacement'],
            $replacement['start'],
            $replacement['length']
        );
    }

    // Enregistrer le fichier mis à jour
    if (file_put_contents($controllerPath, $updatedContent) === false) {
        die("Impossible d'enregistrer le fichier mis à jour\n");
    }

    echo "Corrections appliquées avec succès. " . count($replacements) . " doublons corrigés.\n";
} else {
    echo "Aucune méthode dupliquée trouvée.\n";
}

echo "Terminé.\n";
