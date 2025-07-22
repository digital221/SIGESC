<?php

namespace App\Services;

use App\Models\CardTemplate;
use App\Models\ConsularCard;
use App\Models\Citizen;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
// use Intervention\Image\Facades\Image; // Désactivé temporairement

class CardDesignService
{
    protected $defaultTemplate;
    
    public function __construct()
    {
        $this->defaultTemplate = $this->getDefaultTemplate();
    }

    /**
     * Générer le design HTML pour une carte consulaire
     */
    public function generateCardDesign(ConsularCard $card, $side = 'front')
    {
        $citizen = $card->citizen;
        $template = $card->template ?? $this->defaultTemplate;
        
        if ($side === 'front') {
            return $this->generateFrontDesign($citizen, $card, $template);
        } else {
            return $this->generateBackDesign($citizen, $card, $template);
        }
    }

    /**
     * Générer le design du recto de la carte
     */
    protected function generateFrontDesign(Citizen $citizen, ConsularCard $card, $template)
    {
        $colors = $template['colors'] ?? $this->getDefaultColors();
        $fonts = $template['fonts'] ?? $this->getDefaultFonts();
        
        return view('card-templates.front', [
            'citizen' => $citizen,
            'card' => $card,
            'colors' => $colors,
            'fonts' => $fonts,
            'template' => $template
        ])->render();
    }

    /**
     * Générer le design du verso de la carte
     */
    protected function generateBackDesign(Citizen $citizen, ConsularCard $card, $template)
    {
        $colors = $template['colors'] ?? $this->getDefaultColors();
        $fonts = $template['fonts'] ?? $this->getDefaultFonts();
        
        return view('card-templates.back', [
            'citizen' => $citizen,
            'card' => $card,
            'colors' => $colors,
            'fonts' => $fonts,
            'template' => $template
        ])->render();
    }

    /**
     * Générer une image PNG de haute qualité pour la carte
     * Version simplifiée qui génère une image placeholder
     */
    public function generateCardImage(ConsularCard $card, $side = 'front', $dpi = 300)
    {
        try {
            // Pour l'instant, on génère une image placeholder simple
            $filename = "{$card->id}_{$side}.png";
            $path = "assets/img/cards/{$filename}";
            $fullPath = public_path($path);
            
            // Créer le répertoire si nécessaire
            $directory = dirname($fullPath);
            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            
            // Générer une image placeholder avec GD (plus simple)
            $this->generatePlaceholderImage($fullPath, $card, $side);
            
            Log::info("Image placeholder de carte générée", [
                'card_id' => $card->id,
                'side' => $side,
                'path' => $path
            ]);
            
            return $path;
            
        } catch (\Exception $e) {
            Log::error("Erreur génération image carte", [
                'card_id' => $card->id,
                'side' => $side,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }

    /**
     * Générer une image placeholder avec GD
     */
    protected function generatePlaceholderImage($fullPath, ConsularCard $card, $side)
    {
        // Dimensions de la carte (300 DPI)
        $width = 1012; // 85.6mm * 300 DPI / 25.4mm
        $height = 638; // 53.98mm * 300 DPI / 25.4mm
        
        // Créer l'image
        $image = imagecreate($width, $height);
        
        // Couleurs
        $white = imagecolorallocate($image, 255, 255, 255);
        $blue = imagecolorallocate($image, 30, 58, 138);
        $red = imagecolorallocate($image, 220, 38, 38);
        $gold = imagecolorallocate($image, 245, 158, 11);
        $gray = imagecolorallocate($image, 107, 114, 128);
        
        // Fond blanc
        imagefill($image, 0, 0, $white);
        
        // Bordure
        imagerectangle($image, 0, 0, $width-1, $height-1, $blue);
        
        if ($side === 'front') {
            // En-tête bleu
            imagefilledrectangle($image, 0, 0, $width, 120, $blue);
            
            // Titre (simulé avec des rectangles)
            $titleY = 40;
            imagestring($image, 5, $width/2 - 100, $titleY, 'REPUBLIQUE DU SENEGAL', $white);
            imagestring($image, 4, $width/2 - 80, $titleY + 30, 'CARTE CONSULAIRE', $white);
            
            // Zone photo
            imagerectangle($image, 50, 150, 250, 350, $gray);
            imagestring($image, 3, 120, 240, 'PHOTO', $gray);
            
            // Informations
            $y = 170;
            $citizen = $card->citizen;
            imagestring($image, 2, 270, $y, 'Nom: ' . strtoupper($citizen->last_name), $blue);
            imagestring($image, 2, 270, $y + 25, 'Prenom: ' . $citizen->first_name, $blue);
            imagestring($image, 2, 270, $y + 50, 'Ne(e) le: ' . ($citizen->date_of_birth ? $citizen->date_of_birth->format('d/m/Y') : 'N/A'), $blue);
            imagestring($image, 2, 270, $y + 75, 'Nationalite: Senegalaise', $blue);
            imagestring($image, 2, 270, $y + 100, 'N° Carte: ' . $card->card_number, $red);
            
            // QR Code placeholder
            imagefilledrectangle($image, $width - 150, $height - 150, $width - 50, $height - 50, $gray);
            imagestring($image, 2, $width - 120, $height - 110, 'QR CODE', $white);
            
        } else {
            // Verso - Bande de sécurité
            imagefilledrectangle($image, 0, 0, $width, 50, $gold);
            
            // Titre
            imagestring($image, 4, $width/2 - 120, 80, 'INFORMATIONS CONSULAIRES', $blue);
            
            // Informations consulat
            $y = 130;
            imagestring($image, 2, 50, $y, 'Consulat General du Senegal', $blue);
            imagestring($image, 2, 50, $y + 20, 'Adresse: [Adresse du consulat]', $gray);
            imagestring($image, 2, 50, $y + 40, 'Telephone: [Numero de telephone]', $gray);
            imagestring($image, 2, 50, $y + 60, 'Email: [Email du consulat]', $gray);
            
            // Services
            imagestring($image, 3, 50, $y + 100, 'SERVICES DISPONIBLES:', $blue);
            imagestring($image, 2, 70, $y + 125, '• Legalisation de documents', $gray);
            imagestring($image, 2, 70, $y + 145, '• Certificats consulaires', $gray);
            imagestring($image, 2, 70, $y + 165, '• Assistance aux ressortissants', $gray);
            
            // Signature
            imagerectangle($image, $width - 200, $height - 150, $width - 50, $height - 50, $gray);
            imagestring($image, 2, $width - 150, $height - 110, 'SIGNATURE', $gray);
            imagestring($image, 2, $width - 140, $height - 90, '& CACHET', $gray);
            
            // Numéro de série
            imagestring($image, 1, 50, $height - 30, 'N° Serie: SN' . str_pad($card->id, 6, '0', STR_PAD_LEFT), $gray);
            imagestring($image, 1, $width/2 - 100, $height - 15, 'Document securise - Reproduction interdite', $red);
        }
        
        // Sauvegarder
        imagepng($image, $fullPath);
        imagedestroy($image);
    }



    /**
     * Obtenir le template par défaut
     */
    protected function getDefaultTemplate()
    {
        return [
            'name' => 'Template Consulaire Standard',
            'colors' => $this->getDefaultColors(),
            'fonts' => $this->getDefaultFonts(),
            'dimensions' => $this->getDefaultDimensions()
        ];
    }

    /**
     * Couleurs par défaut
     */
    protected function getDefaultColors()
    {
        return [
            'primary' => '#1e3a8a',
            'secondary' => '#dc2626',
            'accent' => '#f59e0b',
            'text' => '#1f2937',
            'background' => '#ffffff',
            'border' => '#e5e7eb'
        ];
    }

    /**
     * Polices par défaut
     */
    protected function getDefaultFonts()
    {
        return [
            'primary' => ['family' => 'Inter', 'weight' => '600', 'size' => '14px'],
            'secondary' => ['family' => 'Inter', 'weight' => '400', 'size' => '12px'],
            'title' => ['family' => 'Inter', 'weight' => '700', 'size' => '16px'],
            'small' => ['family' => 'Inter', 'weight' => '400', 'size' => '10px']
        ];
    }

    /**
     * Dimensions par défaut
     */
    protected function getDefaultDimensions()
    {
        return [
            'width' => 85.6,
            'height' => 53.98,
            'dpi' => 300,
            'bleed' => 2
        ];
    }

    /**
     * Générer toutes les images pour une carte
     */
    public function generateAllCardImages(ConsularCard $card)
    {
        $frontPath = $this->generateCardImage($card, 'front');
        $backPath = $this->generateCardImage($card, 'back');
        
        return [
            'front' => $frontPath,
            'back' => $backPath
        ];
    }
}
