<?php

// Script de diagnostic pour la génération des aperçus de cartes consulaires

// Charger l'environnement Laravel
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ConsularCard;
use App\Services\CardImageService;
use Illuminate\Support\Facades\Log;

// En-têtes pour une sortie en texte brut
header('Content-Type: text/plain');

echo "=== Script de diagnostic pour la génération des images de cartes consulaires ===\n\n";

try {
    // 1. Récupérer une carte consulaire existante
    echo "1. Récupération d'une carte consulaire...\n";
    $card = ConsularCard::first();
    
    if (!$card) {
        throw new Exception("Aucune carte consulaire trouvée dans la base de données.");
    }
    
    echo "   - Carte #" . $card->id . " trouvée (Statut: " . $card->status . ")\n";
    echo "   - Citoyen: " . ($card->citizen ? $card->citizen->first_name . ' ' . $card->citizen->last_name : "Non associé") . "\n\n";
    
    // 2. Vérifier l'existence du dossier des images
    echo "2. Vérification du dossier des images...\n";
    $cardsDirectory = public_path('assets/img/cards');
    
    if (!is_dir($cardsDirectory)) {
        echo "   - Le dossier n'existe pas. Tentative de création...\n";
        if (mkdir($cardsDirectory, 0755, true)) {
            echo "   - Dossier créé avec succès: " . $cardsDirectory . "\n\n";
        } else {
            throw new Exception("Échec de la création du dossier: " . $cardsDirectory);
        }
    } else {
        echo "   - Le dossier existe: " . $cardsDirectory . "\n";
        echo "   - Permissions: " . decoct(fileperms($cardsDirectory) & 0777) . "\n\n";
    }
    
    // 3. Vérifier si les images de la carte existent déjà
    echo "3. Vérification de l'existence des images pour la carte #" . $card->id . "...\n";
    
    $frontImagePath = $cardsDirectory . '/' . $card->id . '_front.png';
    $backImagePath = $cardsDirectory . '/' . $card->id . '_back.png';
    
    echo "   - Image recto: " . (file_exists($frontImagePath) ? "EXISTE" : "N'EXISTE PAS") . " (" . $frontImagePath . ")\n";
    echo "   - Image verso: " . (file_exists($backImagePath) ? "EXISTE" : "N'EXISTE PAS") . " (" . $backImagePath . ")\n\n";
    
    // 4. Tester la génération des images
    echo "4. Test de la génération des images...\n";
    $cardImageService = new CardImageService();
    
    try {
        $imagePaths = $cardImageService->generateCardImages($card);
        echo "   - Génération réussie!\n";
        echo "   - URLs générées:\n";
        echo "     * Recto: " . $imagePaths['front'] . "\n";
        echo "     * Verso: " . $imagePaths['back'] . "\n\n";
    } catch (Exception $e) {
        throw new Exception("Erreur lors de la génération des images: " . $e->getMessage());
    }
    
    // 5. Vérifier à nouveau l'existence des fichiers
    echo "5. Vérification après génération...\n";
    echo "   - Image recto: " . (file_exists($frontImagePath) ? "EXISTE" : "N'EXISTE PAS") . "\n";
    echo "   - Image verso: " . (file_exists($backImagePath) ? "EXISTE" : "N'EXISTE PAS") . "\n\n";
    
    // 6. Valider les URLs d'images
    echo "6. Validation des URLs d'images...\n";
    $imageUrls = $cardImageService->getCardImageUrls($card);
    echo "   - URL recto: " . $imageUrls['front'] . "\n";
    echo "   - URL verso: " . $imageUrls['back'] . "\n\n";
    
    // 7. Vérifier l'accessibilité des URLs
    echo "7. Pour vérifier manuellement l'accessibilité des URLs:\n";
    echo "   - Ouvrez les URLs ci-dessus dans votre navigateur\n";
    echo "   - Ou exécutez curl -I [URL] pour vérifier les en-têtes de réponse\n\n";
    
    echo "=== Diagnostic terminé avec succès ===\n";
    
} catch (Exception $e) {
    echo "ERREUR: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
