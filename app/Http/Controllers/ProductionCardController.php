<?php

namespace App\Http\Controllers;

use App\Models\ConsularCard;
use App\Models\CardTemplate;
use App\Services\CardDesignService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;

class ProductionCardController extends Controller
{
    protected $cardDesignService;

    public function __construct(CardDesignService $cardDesignService)
    {
        $this->cardDesignService = $cardDesignService;
        $this->middleware('auth');
    }

    /**
     * Afficher l'interface de génération des cartes de production
     */
    public function index()
    {
        $cards = ConsularCard::with(['citizen', 'template'])
            ->where('status', 'approved')
            ->orderBy('updated_at', 'desc')
            ->paginate(20);

        $templates = CardTemplate::active()->get();

        return view('production.cards.index', compact('cards', 'templates'));
    }

    /**
     * Prévisualiser une carte avec le design de production
     */
    public function preview(ConsularCard $card, $side = 'front')
    {
        try {
            $html = $this->cardDesignService->generateCardDesign($card, $side);
            
            return response($html)
                ->header('Content-Type', 'text/html');
                
        } catch (\Exception $e) {
            Log::error('Erreur génération aperçu carte production', [
                'card_id' => $card->id,
                'side' => $side,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'error' => 'Erreur lors de la génération de l\'aperçu'
            ], 500);
        }
    }

    /**
     * Générer l'image PNG haute qualité pour une carte
     */
    public function generateImage(ConsularCard $card, $side = 'front')
    {
        try {
            $imagePath = $this->cardDesignService->generateCardImage($card, $side, 300);
            
            return response()->json([
                'success' => true,
                'image_path' => $imagePath,
                'full_url' => asset($imagePath)
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur génération image carte production', [
                'card_id' => $card->id,
                'side' => $side,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la génération de l\'image'
            ], 500);
        }
    }

    /**
     * Générer toutes les images pour une carte
     */
    public function generateAllImages(ConsularCard $card)
    {
        try {
            $images = $this->cardDesignService->generateAllCardImages($card);
            
            return response()->json([
                'success' => true,
                'images' => [
                    'front' => asset($images['front']),
                    'back' => asset($images['back'])
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur génération toutes images carte', [
                'card_id' => $card->id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la génération des images'
            ], 500);
        }
    }

    /**
     * Générer les images pour plusieurs cartes en lot
     */
    public function batchGenerate(Request $request)
    {
        $request->validate([
            'card_ids' => 'required|array',
            'card_ids.*' => 'exists:consular_cards,id'
        ]);

        $results = [];
        $errors = [];

        foreach ($request->card_ids as $cardId) {
            try {
                $card = ConsularCard::findOrFail($cardId);
                $images = $this->cardDesignService->generateAllCardImages($card);
                
                $results[] = [
                    'card_id' => $cardId,
                    'card_number' => $card->card_number,
                    'citizen_name' => $card->citizen->full_name,
                    'images' => [
                        'front' => asset($images['front']),
                        'back' => asset($images['back'])
                    ]
                ];
                
            } catch (\Exception $e) {
                $errors[] = [
                    'card_id' => $cardId,
                    'error' => $e->getMessage()
                ];
            }
        }

        return response()->json([
            'success' => empty($errors),
            'generated' => count($results),
            'errors' => count($errors),
            'results' => $results,
            'error_details' => $errors
        ]);
    }

    /**
     * Interface de design personnalisé
     */
    public function designInterface(ConsularCard $card)
    {
        $templates = CardTemplate::active()->get();
        $colors = $this->cardDesignService->getDefaultColors();
        $fonts = $this->cardDesignService->getDefaultFonts();

        return view('production.cards.design', compact('card', 'templates', 'colors', 'fonts'));
    }

    /**
     * Sauvegarder un template personnalisé
     */
    public function saveTemplate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'template_type' => 'required|in:consular,diplomatic,service',
            'colors' => 'required|array',
            'fonts' => 'required|array',
            'dimensions' => 'nullable|array'
        ]);

        $template = CardTemplate::create([
            'name' => $request->name,
            'description' => $request->description,
            'template_type' => $request->template_type,
            'colors' => $request->colors,
            'fonts' => $request->fonts,
            'dimensions' => $request->dimensions ?? [
                'width' => 85.6,
                'height' => 53.98,
                'dpi' => 300
            ],
            'is_active' => true,
            'version' => '1.0',
            'created_by' => auth()->id(),
            'updated_by' => auth()->id()
        ]);

        return response()->json([
            'success' => true,
            'template' => $template,
            'message' => 'Template sauvegardé avec succès'
        ]);
    }

    /**
     * Télécharger une image de carte
     */
    public function downloadImage(ConsularCard $card, $side = 'front')
    {
        try {
            $imagePath = $this->cardDesignService->generateCardImage($card, $side, 300);
            $fullPath = public_path($imagePath);
            
            if (!file_exists($fullPath)) {
                abort(404, 'Image non trouvée');
            }
            
            $filename = "carte_{$card->card_number}_{$side}.png";
            
            return Response::download($fullPath, $filename, [
                'Content-Type' => 'image/png'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur téléchargement image carte', [
                'card_id' => $card->id,
                'side' => $side,
                'error' => $e->getMessage()
            ]);
            
            abort(500, 'Erreur lors de la génération de l\'image');
        }
    }

    /**
     * Exporter toutes les cartes approuvées
     */
    public function exportAll()
    {
        $cards = ConsularCard::with('citizen')
            ->where('status', 'approved')
            ->get();

        $exportData = [];

        foreach ($cards as $card) {
            try {
                $images = $this->cardDesignService->generateAllCardImages($card);
                
                $exportData[] = [
                    'card_number' => $card->card_number,
                    'citizen_name' => $card->citizen->full_name,
                    'front_image' => asset($images['front']),
                    'back_image' => asset($images['back']),
                    'status' => 'generated'
                ];
                
            } catch (\Exception $e) {
                $exportData[] = [
                    'card_number' => $card->card_number,
                    'citizen_name' => $card->citizen->full_name,
                    'front_image' => null,
                    'back_image' => null,
                    'status' => 'error',
                    'error' => $e->getMessage()
                ];
            }
        }

        return response()->json([
            'success' => true,
            'total_cards' => count($cards),
            'generated' => count(array_filter($exportData, fn($item) => $item['status'] === 'generated')),
            'errors' => count(array_filter($exportData, fn($item) => $item['status'] === 'error')),
            'data' => $exportData
        ]);
    }
}
