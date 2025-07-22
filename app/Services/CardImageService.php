<?php

namespace App\Services;

use App\Models\ConsularCard;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Intervention\Image\Facades\Image;

class CardImageService
{
    /**
     * Génère les images de la carte consulaire (recto et verso)
     *
     * @param ConsularCard $card La carte consulaire
     * @return array Les chemins des images générées
     */
    public function generateCardImages(ConsularCard $card)
    {
        try {
            $imagePaths = [
                'front' => null,
                'back' => null
            ];
            
            // Créer le répertoire des cartes s'il n'existe pas
            $cardsDirectory = public_path('assets/img/cards');
            if (!File::isDirectory($cardsDirectory)) {
                File::makeDirectory($cardsDirectory, 0755, true);
            }
            
            // Chemins des fichiers images
            $frontImagePath = $cardsDirectory . '/' . $card->id . '_front.png';
            $backImagePath = $cardsDirectory . '/' . $card->id . '_back.png';
            
            // Rendu du HTML de la carte
            $html = View::make('consular-cards.print-card', [
                'consularCard' => $card,
                'side' => 'both'
            ])->render();
            
            // Utiliser wkhtmltoimage pour convertir le HTML en image
            // Cette partie dépend de l'environnement serveur et des extensions disponibles
            
            // Solution alternative: utiliser une image de base pour démonstration
            $this->createPlaceholderCardImage($card->id, 'front');
            $this->createPlaceholderCardImage($card->id, 'back');
            
            $imagePaths = [
                'front' => asset('assets/img/cards/' . $card->id . '_front.png'),
                'back' => asset('assets/img/cards/' . $card->id . '_back.png')
            ];
            
            return $imagePaths;
        } catch (\Exception $e) {
            Log::error('Erreur lors de la génération des images de carte: ' . $e->getMessage());
            return [
                'front' => null,
                'back' => null
            ];
        }
    }
    
    /**
     * Crée une image de carte placeholder en cas d'échec de génération
     * Utilise des images statiques au lieu de générer des images avec Intervention\Image
     */
    private function createPlaceholderCardImage($cardId, $side)
    {
        try {
            // Créer le répertoire des cartes s'il n'existe pas
            $cardsDirectory = public_path('assets/img/cards');
            if (!file_exists($cardsDirectory)) {
                mkdir($cardsDirectory, 0755, true);
            }
            
            // Chemins source et destination pour les images statiques
            $sourcePath = public_path('assets/img/placeholders/card_' . $side . '.png');
            $destPath = public_path('assets/img/cards/' . $cardId . '_' . $side . '.png');
            
            // Vérifier si l'image source existe, sinon la créer
            if (!file_exists($sourcePath)) {
                $this->createStaticPlaceholder($side, $cardId);
            }
            
            // Copier l'image source vers la destination
            if (file_exists($sourcePath)) {
                copy($sourcePath, $destPath);
            } else {
                // Si la source n'existe toujours pas, créer un fichier vide
                file_put_contents($destPath, '');
            }
            
            return true;
        } catch (\Exception $e) {
            Log::error('Erreur lors de la création de l\'image placeholder: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Créer des fichiers statiques pour les placeholders
     * 
     * @param string $side Côté de la carte ('front' ou 'back')
     * @param int $cardId Identifiant de la carte
     * @return bool Succès de la création de l'image
     */
    private function createStaticPlaceholder($side, $cardId)
    {
        // Créer le répertoire des placeholders s'il n'existe pas
        $placeholderDir = public_path('assets/img/placeholders');
        if (!file_exists($placeholderDir)) {
            if (!mkdir($placeholderDir, 0755, true)) {
                Log::error('Impossible de créer le répertoire des placeholders: ' . $placeholderDir);
                return false;
            }
        }
        
        $filePath = $placeholderDir . '/card_' . $side . '.png';
        
        // Pour une démonstration rapide, utiliser des images GD basiques
        $width = 1012;  // 86mm à 300dpi
        $height = 638;  // 54mm à 300dpi
        
        // Créer une image vide
        $image = imagecreatetruecolor($width, $height);
        
        // Couleurs
        $white = imagecolorallocate($image, 255, 255, 255);
        $green = imagecolorallocate($image, 44, 85, 48); // #2c5530
        $red = imagecolorallocate($image, 196, 30, 58);  // #c41e3a
        $grey = imagecolorallocate($image, 240, 240, 240);
        $black = imagecolorallocate($image, 0, 0, 0);
        
        // Fond blanc
        imagefill($image, 0, 0, $white);
        
        if ($side == 'front') {
            // En-tête vert
            imagefilledrectangle($image, 0, 0, $width, 150, $green);
            
            // Texte simple
            imagestring($image, 5, $width/2 - 150, 50, 'REPUBLIQUE DU SENEGAL', $white);
            imagestring($image, 4, $width/2 - 120, 100, 'UN PEUPLE, UN BUT, UNE FOI', $white);
            
            // Cadre pour la photo
            imagefilledrectangle($image, 50, 180, 300, 500, $grey);
            imagerectangle($image, 50, 180, 300, 500, $black);
            
            // Informations personnelles
            $y = 200;
            $fields = ['Nom', 'Prenom', 'Date de naissance', 'Nationalite'];
            foreach ($fields as $field) {
                imagestring($image, 4, 350, $y, $field . ' :', $black);
                $y += 60;
            }
            
            // Numéro de carte
            imagestring($image, 4, $width-250, 50, 'CARTE CONSULAIRE', $white);
            
            // Informations de la carte
            imagestring($image, 3, $width/2 - 100, $height-35, 'Carte #' . $cardId, $black);
            
        } else { // Verso
            // En-tête rouge
            imagefilledrectangle($image, 0, 0, $width, 70, $red);
            imagestring($image, 5, $width/2 - 100, 35, 'INFORMATIONS IMPORTANTES', $white);
            
            // Bloc d'adresse
            imagefilledrectangle($image, 50, 100, $width-50, 300, $grey);
            imagerectangle($image, 50, 100, $width-50, 300, $black);
            imagestring($image, 4, $width/2 - 80, 130, 'ADRESSE DU TITULAIRE', $black);
            
            // Zone MRZ
            imagefilledrectangle($image, 50, $height-170, $width-50, $height-50, $grey);
            imagerectangle($image, 50, $height-170, $width-50, $height-50, $black);
            imagestring($image, 4, $width/2 - 40, $height-110, 'ZONE MRZ', $black);
            
            // Bande sécurité
            imagefilledrectangle($image, 0, $height-30, $width, $height, $red);
        }
        
        // Sauvegarder l'image
        $result = imagepng($image, $filePath);
        imagedestroy($image);
        
        // Vérification et journalisation
        $imageCreated = file_exists($filePath);
        Log::info('Création de l\'image placeholder ' . $side, [
            'chemin' => $filePath,
            'résultat_imagepng' => $result ? 'succès' : 'échec',
            'image_existe' => $imageCreated ? 'oui' : 'non',
            'permissions' => $imageCreated ? decoct(fileperms($filePath) & 0777) : 'N/A',
            'taille' => $imageCreated ? filesize($filePath) : 0
        ]);
        
        return $imageCreated;
    }
    
    /**
     * Vérifie si les images d'une carte existent
     */
    public function cardImagesExist(ConsularCard $card)
    {
        $frontImagePath = public_path('assets/img/cards/' . $card->id . '_front.png');
        $backImagePath = public_path('assets/img/cards/' . $card->id . '_back.png');
        
        return [
            'front' => file_exists($frontImagePath),
            'back' => file_exists($backImagePath)
        ];
    }
    
    /**
     * Obtient les URLs des images de la carte
     */
    public function getCardImageUrls(ConsularCard $card)
    {
        $imageExists = $this->cardImagesExist($card);
        
        // Générer les images si elles n'existent pas
        if (!$imageExists['front'] || !$imageExists['back']) {
            $this->generateCardImages($card);
        }
        
        return [
            'front' => asset('assets/img/cards/' . $card->id . '_front.png'),
            'back' => asset('assets/img/cards/' . $card->id . '_back.png')
        ];
    }
}
