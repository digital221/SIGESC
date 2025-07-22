<?php

namespace App\Http\Controllers;

use App\Models\ConsularCard;
use App\Models\Printer;
use App\Models\PrintJob;
use App\Services\PrintService;
use App\Services\CardImageService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class ConsularCardPrintController extends Controller
{
    protected $printService;
    protected $cardImageService;

    public function __construct(PrintService $printService)
    {
        $this->printService = $printService;
        $this->cardImageService = new CardImageService();
        $this->middleware('auth', ['except' => ['preview']]);
    }

    /**
     * Affiche la page d'impression des cartes consulaires
     */
    public function printForm(ConsularCard $card): View|RedirectResponse
    {
        // Vérifier que la carte est disponible pour impression
        if (!$card->canBePrinted()) {
            return redirect()->back()->with('error', 'Cette carte ne peut pas être imprimée car son statut est ' . $card->status);
        }

        // Récupérer les imprimantes actives
        $printers = Printer::where('is_active', true)->get();
        $defaultPrinter = Printer::where('is_default', true)->first();

        // Récupérer les derniers travaux d'impression pour cette carte
        // Utiliser les colonnes qui existent réellement dans la table print_jobs
        $recentJobs = PrintJob::where('name', 'like', 'Carte consulaire #' . $card->id . '%')
            // Filtrer par description contenant l'ID de la carte ou par settings contenant l'ID
            // Si besoin d'un filtrage plus précis, vérifier le contenu du champ settings
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('printing.cards.print-form', compact('card', 'printers', 'defaultPrinter', 'recentJobs'));
    }

    /**
     * Traite la requête d'impression des cartes
     */
    public function print(Request $request, ConsularCard $card)
    {
        // Valider la requête
        $request->validate([
            'printer_id' => 'required|exists:printers,id',
            'print_side' => 'required|in:front,back,both',
        ]);

        // Récupérer l'imprimante sélectionnée
        $printer = Printer::findOrFail($request->printer_id);

        try {
            // Vérifier les capacités d'impression recto-verso
            $supportsDuplex = $this->printService->supportsDuplexPrinting($printer);
            
            // Si l'utilisateur demande l'impression recto-verso mais que l'imprimante ne le supporte pas
            if ($request->print_side === 'both' && !$supportsDuplex) {
                // Notifier l'utilisateur qu'il faudra imprimer en deux passes
                session()->flash('warning', 'Attention: Cette imprimante ne supporte pas l\'impression recto-verso automatique. Les côtés seront imprimés séparément.');
            }

            // Créer le travail d'impression
            $jobIds = $this->printService->printConsularCard($card, $printer, $request->print_side);

            // Log de l'opération d'impression
            activity()
                ->performedOn($card)
                ->causedBy(Auth::user())
                ->withProperties([
                    'printer' => $printer->name,
                    'print_side' => $request->print_side,
                    'job_ids' => $jobIds
                ])
                ->log('Carte consulaire envoyée à l\'impression');

            // Rediriger avec un message de succès
            return redirect()
                ->route('printing.jobs.index')
                ->with('success', 'La carte consulaire a été envoyée à l\'impression. ' . 
                    ($request->print_side === 'both' && !$supportsDuplex ? 
                    'Veuillez d\'abord imprimer le recto, puis réinsérer la carte pour imprimer le verso.' : ''));

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Erreur lors de l\'impression: ' . $e->getMessage());
        }
    }
    
    // La méthode duplexInstructions a été supprimée car les instructions sont maintenant affichées dans un modal
    
    /**
     * Envoie la carte consulaire par WhatsApp au citoyen
     */
    public function sendWhatsApp(Request $request, ConsularCard $card)
    {
        // Vérifier que la carte est disponible
        if (!$card->canBePrinted()) {
            return response()->json([
                'success' => false,
                'message' => 'Cette carte ne peut pas être envoyée car son statut est ' . $card->status
            ], 400);
        }
        
        // Vérifier que le citoyen a un numéro de téléphone
        if (!$card->citizen || !$card->citizen->phone) {
            return response()->json([
                'success' => false,
                'message' => 'Impossible d\'envoyer la carte par WhatsApp : numéro de téléphone du citoyen manquant.'
            ], 400);
        }
        
        try {
            $whatsAppService = new WhatsAppService();
            $sent = $whatsAppService->notifyCardPrinted($card->citizen, $card);
            
            if ($sent) {
                // Log de l'opération d'envoi
                activity()
                    ->performedOn($card)
                    ->causedBy(Auth::user())
                    ->withProperties([
                        'phone' => $card->citizen->phone,
                    ])
                    ->log('Carte consulaire envoyée par WhatsApp');
                    
                return response()->json([
                    'success' => true,
                    'message' => 'La carte a été envoyée avec succès par WhatsApp au citoyen.'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Échec de l\'envoi par WhatsApp. Veuillez vérifier la configuration du service.'
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi par WhatsApp: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Api pour obtenir les aperçus des cartes consulaires
     * Mode temporaire : fonctionne sans accès à la base de données
     */
    public function preview(ConsularCard $card)
    {
        try {
            // NOTE : Cette version contourne les problèmes de base de données
            // et fournit des chemins d'images directs
            
            Log::info('Mode de secours : aperçu de carte sans BDD', ['card_id' => $card->id]);
            
            // Générer des chemins d'images statiques
            $cardId = $card->id;
            $baseImagePath = '/assets/img/cards/';
            $imagesExist = false;
            
            // Vérifier si les images existent physiquement
            $frontPath = public_path($baseImagePath . $cardId . '_front.png');
            $backPath = public_path($baseImagePath . $cardId . '_back.png');
            
            if (file_exists($frontPath) && file_exists($backPath)) {
                $imagesExist = true;
                Log::info('Images d\'aperçu trouvées sur le disque', [
                    'front' => $frontPath,
                    'back' => $backPath
                ]);
            }
            
            // Si les images n'existent pas, utiliser des placeholders
            if (!$imagesExist) {
                Log::info('Images non trouvées, utilisation de placeholders');
                
                // Créer le répertoire si nécessaire
                $directory = public_path('assets/img/cards');
                if (!is_dir($directory)) {
                    mkdir($directory, 0755, true);
                    Log::info('Répertoire créé: ' . $directory);
                }
                
                // Générer des images placeholder simples
                $this->generatePlaceholderImage($frontPath, 'RECTO - Carte #' . $cardId);
                $this->generatePlaceholderImage($backPath, 'VERSO - Carte #' . $cardId);
            }
            
            // Retourner les URLs des images
            $frontUrl = $baseImagePath . $cardId . '_front.png';
            $backUrl = $baseImagePath . $cardId . '_back.png';
            
            return response()->json([
                'success' => true,
                'frontImage' => $frontUrl,
                'backImage' => $backUrl,
                'frontExists' => $imagesExist
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur générale lors de l\'accès à l\'aperçu', [
                'error' => $e->getMessage(),
                'card_id' => $card->id ?? 'inconnu'
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération des aperçus : ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Générer une image placeholder simple pour les cartes consulaires
     * Mode temporaire pour contourner les problèmes de base de données
     */
    private function generatePlaceholderImage(string $path, string $text): bool
    {
        try {
            // Créer une image de 640x400 pixels
            $width = 640;
            $height = 400;
            $image = imagecreatetruecolor($width, $height);
            
            // Couleur de fond (bleu clair)
            $bgColor = imagecolorallocate($image, 230, 240, 250);
            imagefill($image, 0, 0, $bgColor);
            
            // Bordure (bleu foncé)
            $borderColor = imagecolorallocate($image, 41, 98, 255);
            imagerectangle($image, 0, 0, $width-1, $height-1, $borderColor);
            
            // Texte (noir)
            $textColor = imagecolorallocate($image, 0, 0, 0);
            
            // Placer le texte au centre approximatif (sans utiliser imagettfbbox qui nécessite des polices TrueType)
            $fontIndex = 5; // Taille de police (1-5)
            $textX = $width/2 - (strlen($text) * imagefontwidth($fontIndex) / 2);
            $textY = $height/2 - imagefontheight($fontIndex)/2;
            
            // Ajouter le texte
            imagestring($image, $fontIndex, $textX, $textY, $text, $textColor);
            
            // Générer une image PNG
            if (!is_dir(dirname($path))) {
                mkdir(dirname($path), 0755, true);
            }
            imagepng($image, $path);
            imagedestroy($image);
            
            Log::info('Placeholder généré avec succès', ['path' => $path]);
            return true;
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de la génération du placeholder', [
                'error' => $e->getMessage(),
                'path' => $path
            ]);
            return false;
        }
    }
}
