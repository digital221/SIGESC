<?php

namespace App\Http\Controllers;

use App\Models\ConsularCard;
use App\Models\Citizen;
use Illuminate\Http\Request;
use App\Services\ConsulateConfigService;
use App\Services\QRCodeService;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Services\SignatureService;
use App\Services\ConsulSignatureService;
use App\Models\Consulate;
use App\Http\Requests\UpdateConsularCardRequest;

class ConsularCardController extends Controller
{
    public function index(Request $request)
    {
        $query = ConsularCard::query()
            ->with(['citizen', 'consulate'])
            ->latest();

        // Filtrage par statut
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filtrage par consulat
        if ($request->has('consulate') && $request->consulate !== '') {
            $query->where('consulate_id', $request->consulate);
        }

        $cards = $query->paginate(10);
        $consulates = Consulate::all();

        return view('cards.index', compact('cards', 'consulates'));
    }

    /**
     * Get cards data for DataTables AJAX
     */
    public function getCardsData(Request $request)
    {
        try {
            // Debug information for authentication issues
            if (!auth()->check()) {
                \Log::warning('DataTables Ajax - User not authenticated', [
                    'headers' => $request->headers->all(),
                    'cookies' => $request->cookies->all(),
                    'session_id' => $request->session()->getId(),
                    'request_data' => $request->all()
                ]);

                return response()->json([
                    'draw' => intval($request->draw ?? 1),
                    'recordsTotal' => 0,
                    'recordsFiltered' => 0,
                    'data' => [],
                    'error' => 'Session expirée. Veuillez actualiser la page et vous reconnecter.'
                ], 401);
            }

            $query = ConsularCard::with(['citizen']);

            // Apply search
            if ($request->has('search') && !empty($request->search['value'])) {
                $searchValue = $request->search['value'];
                $query->where(function ($q) use ($searchValue) {
                    $q->whereHas('citizen', function ($citizenQuery) use ($searchValue) {
                        $citizenQuery->where('first_name', 'like', "%{$searchValue}%")
                            ->orWhere('last_name', 'like', "%{$searchValue}%")
                            ->orWhere('citizen_code', 'like', "%{$searchValue}%");
                    })
                        ->orWhere('card_number', 'like', "%{$searchValue}%")
                        ->orWhere('status', 'like', "%{$searchValue}%")
                        ->orWhere('card_type', 'like', "%{$searchValue}%");
                });
            }

            // Apply status filter
            if ($request->has('status_filter') && $request->status_filter !== 'all') {
                $query->where('status', $request->status_filter);
            }

            // Get total count before pagination
            $totalRecords = ConsularCard::count();
            $filteredRecords = $query->count();

            // Apply ordering
            if ($request->has('order') && isset($request->order[0])) {
                $columns = ['citizen', 'card_type', 'card_number', 'status', 'created_at', 'valid_until', 'actions'];
                $orderColumn = $columns[$request->order[0]['column']] ?? 'created_at';
                $orderDirection = $request->order[0]['dir'] ?? 'desc';

                if ($orderColumn === 'citizen') {
                    $query->join('citizens', 'consular_cards.citizen_id', '=', 'citizens.id')
                        ->orderBy('citizens.last_name', $orderDirection)
                        ->select('consular_cards.*');
                } else {
                    $query->orderBy($orderColumn, $orderDirection);
                }
            } else {
                $query->orderBy('created_at', 'desc');
            }

            // Apply pagination
            $start = intval($request->start ?? 0);
            $length = intval($request->length ?? 10);
            $cards = $query->skip($start)->take($length)->get();

            // Format data for DataTables
            $data = $cards->map(function ($card) {
                // Safety check for citizen relationship
                if (!$card->citizen) {
                    return [
                        'citizen' => [
                            'name' => 'Citoyen supprimé',
                            'code' => 'N/A',
                            'initials' => 'XX'
                        ],
                        'card_type' => $card->card_type ?? 'Standard',
                        'card_number' => $card->card_number ?? 'Non attribué',
                        'status' => $card->status,
                        'created_at' => $card->created_at->format('d/m/Y'),
                        'created_at_human' => $card->created_at->diffForHumans(),
                        'valid_until' => $card->expiry_date ? \Carbon\Carbon::parse($card->expiry_date)->format('d/m/Y') : null,
                        'valid_until_status' => $card->expiry_date ?
                            (\Carbon\Carbon::parse($card->expiry_date)->isPast() ? 'expired' : 'valid') : 'undefined',
                        'id' => $card->id
                    ];
                }

                return [
                    'citizen' => [
                        'name' => trim($card->citizen->first_name . ' ' . $card->citizen->last_name),
                        'code' => $card->citizen->citizen_code,
                        'initials' => strtoupper(substr($card->citizen->first_name ?? 'X', 0, 1) . substr($card->citizen->last_name ?? 'X', 0, 1))
                    ],
                    'card_type' => $card->card_type ?? 'Standard',
                    'card_number' => $card->card_number ?? 'Non attribué',
                    'status' => $card->status,
                    'created_at' => $card->created_at->format('d/m/Y'),
                    'created_at_human' => $card->created_at->diffForHumans(),
                    'valid_until' => $card->expiry_date ? \Carbon\Carbon::parse($card->expiry_date)->format('d/m/Y') : null,
                    'valid_until_status' => $card->expiry_date ?
                        (\Carbon\Carbon::parse($card->expiry_date)->isPast() ? 'expired' : 'valid') : 'undefined',
                    'id' => $card->id
                ];
            });

            // Log successful request for debugging
            \Log::info('DataTables Ajax - Successful request', [
                'user_id' => auth()->id(),
                'total_records' => $totalRecords,
                'filtered_records' => $filteredRecords,
                'returned_records' => $data->count()
            ]);

            return response()->json([
                'draw' => intval($request->draw ?? 1),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            \Log::error('DataTables Ajax Error in getCardsData', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all(),
                'user_authenticated' => auth()->check(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'draw' => intval($request->draw ?? 1),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => 'Erreur lors du chargement des données: ' . $e->getMessage()
            ], 500);
        }
    }

    public function create()
    {
        $citizens = Citizen::orderBy('last_name')->get();

        return view('consular-cards.create', compact('citizens'));
    }

    public function createAutomatic(Request $request)
    {
        // Validate the request
        try {
            $validated = $request->validate([
                'citizen_id' => 'required|exists:citizens,id',
                'notes' => 'nullable|string',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error in createAutomatic', [
                'errors' => $e->errors(),
                'user_id' => auth()->id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation: ' . implode(', ', array_map(function($errors) {
                    return implode(', ', $errors);
                }, $e->errors()))
            ], 422);
        }

        try {
            // Get the citizen
            $citizen = Citizen::findOrFail($request->citizen_id);
            
            // Check for existing active cards
            $existingActiveCards = $citizen->consularCards()
                ->whereIn('status', ['pending', 'approved', 'printed', 'delivered'])
                ->count();

            $notes = $request->notes;
            
            // Add a note if there are already active cards
            if ($existingActiveCards > 0) {
                // Log the duplicate attempt
                Log::warning('Attempt to create duplicate card via automatic method', [
                    'citizen_id' => $citizen->id,
                    'existing_cards' => $existingActiveCards,
                    'user_id' => auth()->id(),
                ]);

                // Append warning to notes
                $notes = ($notes ? $notes . "\n\n" : '') .
                    "⚠️ ATTENTION: Ce citoyen possède déjà {$existingActiveCards} carte(s) consulaire(s) active(s). " .
                    "Création automatique autorisée par l'utilisateur " . auth()->user()->name . " le " . now()->format('d/m/Y à H:i');
            }

            // Create card data
            $cardData = [
                'citizen_id' => $citizen->id,
                'card_type' => 'standard', // Default type
                'status' => 'pending',
                'notes' => $notes,
                'is_renewal' => false,
            ];

            // Générer un numéro de carte consulaire unique
            $consulateCode = ConsulateConfigService::getCode();
            $year = now()->format('Y');
            
            // Journalisation du début de la procédure
            Log::info('Génération automatique d\'un nouveau numéro de carte consulaire', [
                'citizen_id' => $citizen->id,
                'consulate_code' => $consulateCode,
                'year' => $year,
            ]);

            try {
                // Récupérer la dernière carte avec une numérotation similaire, incluant les cartes supprimées
                $lastCard = ConsularCard::where('card_number', 'like', $consulateCode . '/%/' . $year)
                    ->withTrashed() // Inclure les cartes supprimées pour éviter les doublons
                    ->orderByRaw('CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(card_number, "/", 2), "/", -1) AS UNSIGNED) DESC')
                    ->first();

                // Déterminer le prochain numéro séquentiel
                $sequenceNumber = 1;
                if ($lastCard) {
                    $parts = explode('/', $lastCard->card_number);
                    if (count($parts) >= 2) {
                        $lastSequence = intval($parts[1]);
                        $sequenceNumber = $lastSequence + 1;
                        
                        Log::debug('Dernière carte trouvée', [
                            'last_card_number' => $lastCard->card_number,
                            'last_sequence' => $lastSequence,
                            'next_sequence' => $sequenceNumber
                        ]);
                    }
                } else {
                    Log::debug('Aucune carte existante avec le format attendu', [
                        'format' => $consulateCode . '/%/' . $year
                    ]);
                }

                // Formater le numéro séquentiel et créer le numéro de carte
                $formattedSequence = str_pad($sequenceNumber, 5, '0', STR_PAD_LEFT);
                $cardNumber = $consulateCode . '/' . $formattedSequence . '/' . $year;

                // Vérifier s'il existe déjà une carte avec ce numéro (y compris les soft deleted)
                $exists = ConsularCard::withTrashed()->where('card_number', $cardNumber)->exists();
                $attempts = 0;
                $maxAttempts = 1000; // Éviter une boucle infinie
                
                // Si la carte existe déjà, incrémenter jusqu'à trouver un numéro unique
                while ($exists && $attempts < $maxAttempts) {
                    $sequenceNumber++;
                    $formattedSequence = str_pad($sequenceNumber, 5, '0', STR_PAD_LEFT);
                    $cardNumber = $consulateCode . '/' . $formattedSequence . '/' . $year;
                    $exists = ConsularCard::withTrashed()->where('card_number', $cardNumber)->exists();
                    $attempts++;
                    
                    if ($attempts % 10 == 0) {
                        Log::warning('Plusieurs tentatives pour trouver un numéro unique', [
                            'attempts' => $attempts,
                            'current_sequence' => $sequenceNumber
                        ]);
                    }
                }
                
                if ($attempts >= $maxAttempts) {
                    Log::error('Impossible de générer un numéro de carte unique après plusieurs tentatives', [
                        'max_attempts' => $maxAttempts
                    ]);
                    throw new \Exception('Impossible de générer un numéro de carte unique après plusieurs tentatives.');
                }

                Log::info('Numéro de carte automatique généré avec succès', [
                    'card_number' => $cardNumber,
                    'sequence' => $sequenceNumber,
                    'attempts' => $attempts
                ]);

                $cardData['card_number'] = $cardNumber;
                
            } catch (\Exception $e) {
                Log::error('Erreur lors de la génération automatique du numéro de carte', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                
                // Utilisation d'un format de secours avec timestamp pour assurer l'unicité
                $timestamp = now()->timestamp;
                $cardData['card_number'] = $consulateCode . '/' . str_pad($timestamp % 100000, 5, '0', STR_PAD_LEFT) . '/' . $year;
                
                Log::info('Numéro de secours généré', ['card_number' => $cardData['card_number']]);
            }

            // Set issue date to today
            $cardData['issue_date'] = now()->toDateString();
            
            // Calculate expiry date
            $cardData['expiry_date'] = CardValidityService::calculateExpiryDate()->toDateString();
            
            // Add consulate ID
            $cardData['consulate_id'] = config('consulat.id', 1);

            // Generate QR code and barcode paths (will be generated on approval)
            $cardData['qr_code_path'] = 'cards/qr/' . Str::random(40) . '.png';
            $cardData['barcode_path'] = 'cards/barcode/' . Str::random(40) . '.png';
            
            // Generate MRZ data
            try {
                Log::info('Tentative de génération des données MRZ pour la carte', [
                    'citizen_id' => $citizen->id,
                    'citizen_name' => $citizen->first_name . ' ' . $citizen->last_name,
                    'address' => $citizen->address ?? 'non définie',
                    'country' => $citizen->country ?? 'non défini',
                ]);
                
                $cardData['mrz_data'] = $this->generateMRZ($cardData);
                
                // Vérifier si le MRZ est valide
                if (empty($cardData['mrz_data']) || $cardData['mrz_data'] === 'P<SEN000000000000000000000000000000000') {
                    Log::warning('MRZ généré invalide ou par défaut', [
                        'mrz_data' => $cardData['mrz_data'],
                        'citizen_id' => $citizen->id
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Erreur lors de la génération des données MRZ', [
                    'error' => $e->getMessage(),
                    'citizen_id' => $citizen->id,
                    'trace' => $e->getTraceAsString()
                ]);
                
                // Utiliser une valeur par défaut pour éviter l'échec complet
                $cardData['mrz_data'] = 'P<SEN' . str_pad($citizen->id, 9, '0', STR_PAD_LEFT) . str_pad(now()->timestamp, 10, '0', STR_PAD_LEFT) . '000000000000';
            }

            // Generate signature
            $tempCard = new ConsularCard($cardData);
            $cardData['signature_path'] = SignatureService::generateCardSignature($tempCard);

            // Create the card
            $card = ConsularCard::create($cardData);

            // Update citizen's registration number
            $citizen->registration_number = $card->card_number;
            $citizen->save();

            // Log creation
            Log::info('Consular card created automatically', [
                'card_id' => $card->id,
                'card_number' => $card->card_number,
                'citizen_id' => $citizen->id,
                'citizen_name' => $citizen->first_name . ' ' . $citizen->last_name,
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Carte consulaire créée avec succès',
                'card_number' => $card->card_number,
                'redirect_url' => route('consular-cards.show', $card)
            ]);

        } catch (\Exception $e) {
            Log::error('Error creating consular card automatically', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
                'citizen_id' => $request->citizen_id ?? null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la carte: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'citizen_id' => 'required|exists:citizens,id',
            'card_type' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        // Check for existing active cards (additional server-side validation)
        $citizen = \App\Models\Citizen::findOrFail($validated['citizen_id']);
        $existingActiveCards = $citizen->consularCards()
            ->whereIn('status', ['pending', 'approved', 'printed', 'delivered'])
            ->count();

        if ($existingActiveCards > 0) {
            // Log the attempt for audit
            Log::warning('Attempt to create duplicate card', [
                'citizen_id' => $citizen->id,
                'existing_cards' => $existingActiveCards,
                'user_id' => auth()->id(),
            ]);

            // Allow creation but add a note about duplicates
            $validated['notes'] = ($validated['notes'] ? $validated['notes'] . "\n\n" : '') .
                "⚠️ ATTENTION: Ce citoyen possède déjà {$existingActiveCards} carte(s) consulaire(s) active(s). " .
                "Création autorisée par l'utilisateur " . auth()->user()->name . " le " . now()->format('d/m/Y à H:i');
        }
        
        // Générer un numéro de carte consulaire unique
        $consulateCode = ConsulateConfigService::getCode();
        $year = now()->format('Y');
        
        // Journalisation du début de la procédure
        Log::info('Génération d\'un nouveau numéro de carte consulaire', [
            'citizen_id' => $citizen->id,
            'consulate_code' => $consulateCode,
            'year' => $year,
        ]);

        try {
            // Récupérer la dernière carte avec une numérotation similaire, incluant les cartes supprimées
            $lastCard = ConsularCard::where('card_number', 'like', $consulateCode . '/%/' . $year)
                ->withTrashed() // Inclure les cartes supprimées pour éviter les doublons
                ->orderByRaw('CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(card_number, "/", 2), "/", -1) AS UNSIGNED) DESC')
                ->first();

            // Déterminer le prochain numéro séquentiel
            $sequenceNumber = 1;
            if ($lastCard) {
                $parts = explode('/', $lastCard->card_number);
                if (count($parts) >= 2) {
                    $lastSequence = intval($parts[1]);
                    $sequenceNumber = $lastSequence + 1;
                    
                    Log::debug('Dernière carte trouvée', [
                        'last_card_number' => $lastCard->card_number,
                        'last_sequence' => $lastSequence,
                        'next_sequence' => $sequenceNumber
                    ]);
                }
            } else {
                Log::debug('Aucune carte existante avec le format attendu', [
                    'format' => $consulateCode . '/%/' . $year
                ]);
            }

            // Formater le numéro séquentiel et créer le numéro de carte
            $formattedSequence = str_pad($sequenceNumber, 5, '0', STR_PAD_LEFT);
            $cardNumber = $consulateCode . '/' . $formattedSequence . '/' . $year;

            // Vérifier s'il existe déjà une carte avec ce numéro (y compris les soft deleted)
            $exists = ConsularCard::withTrashed()->where('card_number', $cardNumber)->exists();
            $attempts = 0;
            $maxAttempts = 1000; // Éviter une boucle infinie
            
            // Si la carte existe déjà, incrémenter jusqu'à trouver un numéro unique
            while ($exists && $attempts < $maxAttempts) {
                $sequenceNumber++;
                $formattedSequence = str_pad($sequenceNumber, 5, '0', STR_PAD_LEFT);
                $cardNumber = $consulateCode . '/' . $formattedSequence . '/' . $year;
                $exists = ConsularCard::withTrashed()->where('card_number', $cardNumber)->exists();
                $attempts++;
                
                if ($attempts % 10 == 0) {
                    Log::warning('Plusieurs tentatives pour trouver un numéro unique', [
                        'attempts' => $attempts,
                        'current_sequence' => $sequenceNumber
                    ]);
                }
            }
            
            if ($attempts >= $maxAttempts) {
                Log::error('Impossible de générer un numéro de carte unique après plusieurs tentatives', [
                    'max_attempts' => $maxAttempts
                ]);
                throw new \Exception('Impossible de générer un numéro de carte unique. Veuillez contacter l\'administrateur.');
            }

            Log::info('Numéro de carte généré avec succès', [
                'card_number' => $cardNumber,
                'sequence' => $sequenceNumber,
                'attempts' => $attempts
            ]);

            $validated['card_number'] = $cardNumber;
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de la génération du numéro de carte', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Utilisation d'un format de secours avec timestamp pour assurer l'unicité
            $timestamp = now()->timestamp;
            $validated['card_number'] = $consulateCode . '/' . str_pad($timestamp % 100000, 5, '0', STR_PAD_LEFT) . '/' . $year;
        }


        // Set issue_date to today and calculate expiry_date automatically
        $validated['issue_date'] = now()->toDateString();

        // Calculate expiry date using unified settings (no more card types)
        $validated['expiry_date'] = \App\Services\CardValidityService::calculateExpiryDate()->toDateString();

        // Generate signature
        $validated['signature_path'] = SignatureService::generateCardSignature(new ConsularCard($validated));

        // Add consulate_id (required by the table)
        $validated['consulate_id'] = config('consulat.id', 1); // Get consulate ID from config

        // Generate QR code and barcode paths (will be generated when approved)
        $validated['qr_code_path'] = 'cards/qr/' . Str::random(40) . '.png';
        $validated['barcode_path'] = 'cards/barcode/' . Str::random(40) . '.png';
        $validated['mrz_data'] = $this->generateMRZ($validated);

        $card = ConsularCard::create($validated);

        // Synchroniser le numéro d'enregistrement du citoyen
        $citizen->registration_number = $card->card_number;
        $citizen->save();

        Log::info('Consular card created', [
            'card_id' => $card->id,
            'citizen_id' => $citizen->id,
            'user_id' => auth()->id(),
        ]);

        // Send WhatsApp notification
        try {
            $whatsapp = new WhatsAppService();
            $whatsapp->notifyCardCreated($card->citizen, $card);
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp notification', [
                'error' => $e->getMessage(),
                'card_id' => $card->id
            ]);
        }

        // Envoyer les notifications de création
        try {
            app(\App\Services\ConsularCardNotificationService::class)
                ->notifyCardCreated($card, auth()->user());
        } catch (\Exception $e) {
            Log::error('Failed to send card creation notifications', [
                'error' => $e->getMessage(),
                'card_id' => $card->id
            ]);
        }

        return redirect()
            ->route('consular-cards.show', $card)
            ->with('success', 'Carte consulaire créée avec succès.');
    }

    public function show(ConsularCard $consularCard)
    {
        try {
            // Journaliser l'accès à la carte
            Log::info('Accès à la carte consulaire', [
                'card_id' => $consularCard->id,
                'user_id' => auth()->id(),
                'card_number' => $consularCard->card_number
            ]);
            
            // Charger les relations avec eager loading
            $consularCard->load(['citizen', 'validationHistory.user']);
            
            // Déboguer le chargement de l'objet
            Log::debug('Détails de la carte consulaire', [
                'card' => $consularCard->toArray(),
                'citizen' => $consularCard->citizen ? $consularCard->citizen->toArray() : null
            ]);
            
            // Assurer que le citoyen est bien chargé
            if (!$consularCard->citizen) {
                Log::error('Citoyen non trouvé pour la carte consulaire', ['card_id' => $consularCard->id]);
                return redirect()->route('consular-cards.index')
                    ->with('error', 'Citoyen non trouvé pour cette carte consulaire');
            }
            
            return view('consular-cards.show', compact('consularCard'));
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'affichage de la carte consulaire', [
                'card_id' => $consularCard->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('consular-cards.index')
                ->with('error', 'Erreur lors du chargement de la carte: ' . $e->getMessage());
        }
    }

    /**
     * Get card details as JSON for AJAX requests
     */
    public function getDetails(ConsularCard $consularCard)
    {
        try {
            $consularCard->load(['citizen']);

            return response()->json([
                'success' => true,
                'card_number' => $consularCard->card_number ?? 'Non attribué',
                'card_type' => $consularCard->card_type ?? 'Standard',
                'status' => $consularCard->status,
                'issue_date' => $consularCard->issue_date ? \Carbon\Carbon::parse($consularCard->issue_date)->format('d/m/Y') : null,
                'expiry_date' => $consularCard->expiry_date ? \Carbon\Carbon::parse($consularCard->expiry_date)->format('d/m/Y') : null,
                'valid_until' => $consularCard->expiry_date ? \Carbon\Carbon::parse($consularCard->expiry_date)->format('d/m/Y') : null,
                'notes' => $consularCard->notes,
                'citizen' => [
                    'first_name' => $consularCard->citizen->first_name,
                    'last_name' => $consularCard->citizen->last_name,
                    'citizen_code' => $consularCard->citizen->citizen_code,
                    'email' => $consularCard->citizen->email,
                    'phone' => $consularCard->citizen->phone,
                    'date_of_birth' => $consularCard->citizen->date_of_birth ? \Carbon\Carbon::parse($consularCard->citizen->date_of_birth)->format('d/m/Y') : null,
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error getting card details', [
                'card_id' => $consularCard->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des détails'
            ], 500);
        }
    }

    private function generateMRZ($data)
    {
        // Sécurisation des données pour éviter les erreurs
        try {
            $citizenId = isset($data['citizen_id']) ? $data['citizen_id'] : 0;
            $cardNumber = isset($data['card_number']) ? str_replace(['/', '-'], '', $data['card_number']) : '';
            
            // Gestion sécurisée des dates
            $issueDate = 'ymd';
            if (!empty($data['issue_date'])) {
                try {
                    $issueDate = date('ymd', strtotime($data['issue_date']));
                } catch (\Exception $e) {
                    \Log::warning('Invalid issue_date for MRZ generation', ['date' => $data['issue_date']]);
                }
            }
            
            $expiryDate = 'ymd';
            if (!empty($data['expiry_date'])) {
                try {
                    $expiryDate = date('ymd', strtotime($data['expiry_date']));
                } catch (\Exception $e) {
                    \Log::warning('Invalid expiry_date for MRZ generation', ['date' => $data['expiry_date']]);
                }
            }
            
            // Generate Machine Readable Zone data
            $mrz = sprintf(
                'P<SEN%s%s%s%s%s',
                str_pad($citizenId, 9, '0', STR_PAD_LEFT),
                str_pad($cardNumber, 10, '0', STR_PAD_LEFT),
                $issueDate,
                $expiryDate,
                str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT)
            );
            return $mrz;
        } catch (\Exception $e) {
            \Log::error('Failed to generate MRZ data', [
                'error' => $e->getMessage(),
                'data' => $data
            ]);
            
            // Retourner une valeur par défaut en cas d'erreur
            return 'P<SEN000000000000000000000000000000000';
        }
    }

    /**
     * Show pending cards
     */
    public function pending()
    {
        $cards = ConsularCard::with(['citizen'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        // Statistics
        $stats = [
            'total' => ConsularCard::count(),
            'pending' => ConsularCard::where('status', 'pending')->count(),
            'approved' => ConsularCard::where('status', 'approved')->count(),
            'delivered' => ConsularCard::where('status', 'delivered')->count(),
            'today' => ConsularCard::whereDate('created_at', today())->count(),
        ];

        return view('consular-cards.pending', compact('cards', 'stats'));
    }

    /**
     * Show print queue
     */
    public function printQueue()
    {
        $cards = ConsularCard::with(['citizen'])
            ->whereIn('status', ['approved', 'printed'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Statistics
        $stats = [
            'total' => ConsularCard::count(),
            'pending' => ConsularCard::where('status', 'pending')->count(),
            'approved' => ConsularCard::where('status', 'approved')->count(),
            'delivered' => ConsularCard::where('status', 'delivered')->count(),
            'today' => ConsularCard::whereDate('created_at', today())->count(),
        ];

        return view('consular-cards.print-queue', compact('cards', 'stats'));
    }

    /**
     * Approve a card
     */
    public function approve(ConsularCard $card)
    {
        try {
            $card->approve(auth()->user());
            
            // Recharger la carte pour obtenir les données les plus récentes
            $card->refresh();
            
            return response()->json([
                'success' => true,
                'message' => 'Carte consulaire approuvée avec succès.',
                'card' => [
                    'id' => $card->id,
                    'status' => $card->status,
                    'card_type' => $card->card_type,
                    'expiry_date' => $card->expiry_date,
                    'notes' => $card->notes,
                    'rejection_reason' => $card->rejection_reason,
                    'updated_at' => $card->updated_at->format('Y-m-d H:i:s')
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Reject a card
     */
    public function reject(Request $request, ConsularCard $card)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        try {
            // Utiliser la méthode du modèle qui déclenche automatiquement les notifications
            $card->reject(auth()->user(), $validated['reason']);
            
            // Recharger la carte pour obtenir les données les plus récentes
            $card->refresh();
            
            return response()->json([
                'success' => true,
                'message' => 'Carte rejetée avec succès',
                'card' => [
                    'id' => $card->id,
                    'status' => $card->status,
                    'card_type' => $card->card_type,
                    'expiry_date' => $card->expiry_date,
                    'notes' => $card->notes,
                    'rejection_reason' => $card->rejection_reason,
                    'updated_at' => $card->updated_at->format('Y-m-d H:i:s')
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Print a card
     */
    public function print(ConsularCard $card)
    {
        if (!in_array($card->status, ['approved', 'ready_to_print'])) {
            return response()->json([
                'success' => false,
                'message' => 'Seules les cartes approuvées peuvent être imprimées'
            ], 400);
        }

        // Marquer la carte comme imprimée
        $card->update([
            'status' => 'printed',
            'printed_by' => auth()->id(),
            'printed_at' => now()
        ]);

        // Envoyer les notifications d'impression
        try {
            app(\App\Services\ConsularCardNotificationService::class)
                ->notifyCardPrinted($card, auth()->user());
        } catch (\Exception $e) {
            Log::error('Failed to send card printing notifications', [
                'error' => $e->getMessage(),
                'card_id' => $card->id
            ]);
        }

        // Au lieu d'imprimer directement, rediriger vers l'interface d'impression recto-verso
        return redirect()->route('printing.cards.print-form', ['card' => $card->id]);
    }

    /**
     * Mark card as delivered
     */
    public function deliver(ConsularCard $card)
    {
        if (!in_array($card->status, ['printed', 'approved'])) {
            return response()->json([
                'success' => false,
                'message' => 'Seules les cartes imprimées peuvent être marquées comme livrées'
            ], 400);
        }

        $card->update([
            'status' => 'delivered',
            'delivered_by' => auth()->id(),
            'delivered_at' => now(),
        ]);

        Log::info('Consular card delivered', [
            'card_id' => $card->id,
            'user_id' => auth()->id(),
        ]);

        // Envoyer les notifications de livraison
        try {
            app(\App\Services\ConsularCardNotificationService::class)
                ->notifyCardDelivered($card, auth()->user());
        } catch (\Exception $e) {
            Log::error('Failed to send card delivery notifications', [
                'error' => $e->getMessage(),
                'card_id' => $card->id
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Carte marquée comme livrée'
        ]);
    }

    /**
     * Edit a card
     */
    public function edit(ConsularCard $consularCard)
    {
        $citizens = Citizen::orderBy('last_name')->get();
        return view('consular-cards.edit', compact('consularCard', 'citizens'));
    }

    /**
     * Update a card
     */
    public function update(Request $request, ConsularCard $consularCard)
    {
        // 🔍 DEBUG: Log détaillé de la requête
        Log::info('=== DÉBUT UPDATE CONSULAR CARD ===', [
            'card_id' => $consularCard->id,
            'user_id' => auth()->id(),
            'request_data' => $request->all(),
            'request_headers' => [
                'Accept' => $request->header('Accept'),
                'X-Requested-With' => $request->header('X-Requested-With'),
                'Content-Type' => $request->header('Content-Type')
            ],
            'is_ajax' => $request->ajax(),
            'expects_json' => $request->expectsJson(),
            'wants_json' => $request->wantsJson()
        ]);
        
        try {
            // Validation manuelle avec les mêmes règles que UpdateConsularCardRequest
            Log::info('🔍 DEBUG: Début validation');
            $validated = $request->validate([
            'citizen_id' => 'sometimes|exists:citizens,id',
            'card_type' => 'sometimes|string',
            'status' => 'sometimes|in:draft,pending,submitted,validated,approved,rejected,printed,delivered,expired,cancelled,renewed',
            'rejection_reason' => 'required_if:status,rejected|nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
            'recalculate_expiry' => 'nullable|boolean',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:issue_date',
        ]);

        // Récupérer le citoyen
        $citizen = $consularCard->citizen;

        // Recalculate expiry date if explicitly requested
        if (isset($validated['recalculate_expiry']) && $validated['recalculate_expiry']) {
            $issueDate = $consularCard->issue_date ? \Carbon\Carbon::parse($consularCard->issue_date) : now();
            $validated['expiry_date'] = \App\Services\CardValidityService::calculateExpiryDate(null, $issueDate)->toDateString();
        }

        // Ne régénérer le numéro de carte que si elle n'en a pas ou si explicitement demandé
        if (empty($consularCard->card_number) || (isset($validated['regenerate_card_number']) && $validated['regenerate_card_number'])) {
            // Générer un nouveau numéro de carte unique
            $consulateCode = ConsulateConfigService::get('code', 'CGPAR');
            $year = date('Y', strtotime($consularCard->created_at));
            
            // Utiliser un numéro séquentiel unique basé sur l'ID de la carte
            $sequenceNumber = str_pad($consularCard->id, 5, '0', STR_PAD_LEFT);
            $newCardNumber = sprintf('%s/%s/%s', $consulateCode, $sequenceNumber, $year);
            
            // Vérifier que le numéro n'existe pas déjà (sauf pour cette carte)
            $existingCard = ConsularCard::where('card_number', $newCardNumber)
                ->where('id', '!=', $consularCard->id)
                ->first();
            
            if (!$existingCard) {
                $validated['card_number'] = $newCardNumber;
            } else {
                // Si le numéro existe déjà (très rare), ajouter un suffixe
                if (empty($consularCard->card_number)) {
                    $suffix = 1;
                    do {
                        $newCardNumber = sprintf('%s/%s/%s-%02d', $consulateCode, $sequenceNumber, $year, $suffix);
                        $existingCard = ConsularCard::where('card_number', $newCardNumber)
                            ->where('id', '!=', $consularCard->id)
                            ->first();
                        $suffix++;
                    } while ($existingCard && $suffix < 100);
                    
                    $validated['card_number'] = $newCardNumber;
                }
                // Sinon, garder le numéro existant (ne pas le changer)
            }
        }
        // Sinon, garder le numéro de carte existant

        // Capturer l'ancien statut pour détecter les changements
        $oldStatus = $consularCard->status;
        
        // Update the card
        $consularCard->update($validated);
        
        // Détecter si le statut a changé et déclencher les notifications appropriées
        if (isset($validated['status']) && $validated['status'] !== $oldStatus) {
            try {
                $notificationService = app(\App\Services\ConsularCardNotificationService::class);
                $user = auth()->user();
                $comment = $validated['reason'] ?? null;
                
                // Utiliser les méthodes spécifiques du modèle si disponibles
                // 🔍 DEBUG: Log du changement de statut
                Log::info('🔄 DEBUG: Tentative changement de statut', [
                    'card_id' => $consularCard->id,
                    'old_status' => $oldStatus,
                    'new_status' => $validated['status'],
                    'user_id' => $user->id
                ]);
                
                try {
                    switch ($validated['status']) {
                        case 'approved':
                            if (method_exists($consularCard, 'approve')) {
                                Log::info('🔍 DEBUG: Utilisation méthode approve() du modèle');
                                // Ne pas réinitialiser - utiliser le statut actuel
                                $consularCard->approve($user, $comment);
                            } else {
                                Log::info('🔍 DEBUG: Utilisation service de notifications pour approve');
                                $notificationService->notifyStatusChange($consularCard, 'approved', $user, $comment, $oldStatus, 'approved');
                            }
                            break;
                            
                        case 'rejected':
                            if (method_exists($consularCard, 'reject')) {
                                Log::info('🔍 DEBUG: Utilisation méthode reject() du modèle');
                                // Pour reject, on a besoin de la raison
                                $reason = $validated['rejection_reason'] ?? $comment ?? 'Aucune raison spécifiée';
                                $consularCard->reject($user, $reason);
                            } else {
                                Log::info('🔍 DEBUG: Utilisation service de notifications pour reject');
                                $notificationService->notifyStatusChange($consularCard, 'rejected', $user, $comment, $oldStatus, 'rejected');
                            }
                            break;
                            
                        case 'validated':
                        case 'supervisor_validated': // Accepter les deux variantes
                            if (method_exists($consularCard, 'validate')) {
                                Log::info('🔍 DEBUG: Utilisation méthode validate() du modèle');
                                // Vérifier si le statut actuel permet la validation
                                if ($consularCard->status === 'submitted') {
                                    $consularCard->validate($user, $comment);
                                } else {
                                    // Si pas en statut 'submitted', changer d'abord
                                    Log::info('🔍 DEBUG: Changement vers submitted avant validation');
                                    $consularCard->update(['status' => 'submitted']);
                                    $consularCard->validate($user, $comment);
                                }
                            } else {
                                Log::info('🔍 DEBUG: Utilisation service de notifications pour validate');
                                $notificationService->notifyStatusChange($consularCard, 'validated', $user, $comment, $oldStatus, 'validated');
                            }
                            break;
                            
                        case 'submitted':
                            if (method_exists($consularCard, 'submit')) {
                                Log::info('🔍 DEBUG: Utilisation méthode submit() du modèle');
                                // Vérifier si le statut actuel permet la soumission
                                if (in_array($consularCard->status, ['draft', 'pending'])) {
                                    $consularCard->submit($user, $comment);
                                } else {
                                    // Si pas en statut approprié, changer d'abord
                                    Log::info('🔍 DEBUG: Changement vers draft avant soumission');
                                    $consularCard->update(['status' => 'draft']);
                                    $consularCard->submit($user, $comment);
                                }
                            } else {
                                Log::info('🔍 DEBUG: Utilisation service de notifications pour submit');
                                $notificationService->notifyStatusChange($consularCard, 'submitted', $user, $comment, $oldStatus, 'submitted');
                            }
                            break;
                            
                        default:
                            // Pour les autres statuts, mise à jour directe
                            Log::info('🔍 DEBUG: Changement de statut direct', ['status' => $validated['status']]);
                            $consularCard->update(['status' => $validated['status']]);
                            
                            // Puis notifications
                            $action = $this->getActionFromStatus($validated['status']);
                            $notificationService->notifyStatusChange($consularCard, $action, $user, $comment, $oldStatus, $validated['status']);
                            break;
                    }
                    
                    Log::info('✅ DEBUG: Changement de statut réussi', [
                        'card_id' => $consularCard->id,
                        'final_status' => $consularCard->fresh()->status
                    ]);
                    
                } catch (\Exception $statusException) {
                    Log::error('❌ DEBUG: Erreur lors du changement de statut', [
                        'card_id' => $consularCard->id,
                        'error' => $statusException->getMessage(),
                        'old_status' => $oldStatus,
                        'target_status' => $validated['status']
                    ]);
                    
                    // En cas d'erreur avec les méthodes du modèle, faire une mise à jour directe
                    Log::info('🔄 DEBUG: Fallback - mise à jour directe du statut');
                    $consularCard->update(['status' => $validated['status']]);
                    
                    // Puis notifications
                    $action = $this->getActionFromStatus($validated['status']);
                    $notificationService->notifyStatusChange($consularCard, $action, $user, $comment, $oldStatus, $validated['status']);
                }
                
                Log::info('Status change notification sent', [
                    'card_id' => $consularCard->id,
                    'old_status' => $oldStatus,
                    'new_status' => $validated['status'],
                    'user_id' => $user->id
                ]);
                
            } catch (\Exception $e) {
                Log::error('Failed to send status change notifications', [
                    'error' => $e->getMessage(),
                    'card_id' => $consularCard->id,
                    'old_status' => $oldStatus,
                    'new_status' => $validated['status']
                ]);
            }
        }

        // Synchroniser le numéro d'enregistrement du citoyen seulement si le numéro de carte a changé
        if (isset($validated['card_number']) && $validated['card_number'] !== $citizen->registration_number) {
            $citizen->registration_number = $validated['card_number'];
            $citizen->save();
        }

        // Log the update
        Log::info('Consular card updated', [
            'card_id' => $consularCard->id,
            'user_id' => auth()->id(),
            'changes' => $validated,
            'status_changed' => isset($validated['status']) && $validated['status'] !== $oldStatus
        ]);

        // Retourner JSON si c'est une requête AJAX, sinon rediriger
        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            // Recharger la carte pour obtenir les données les plus récentes
            $consularCard->refresh();
            
            Log::info('✅ DEBUG: Retour JSON avec succès', [
                'card_id' => $consularCard->id,
                'final_status' => $consularCard->status,
                'status_changed' => isset($validated['status']) && $validated['status'] !== $oldStatus
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Carte mise à jour avec succès',
                'status_changed' => isset($validated['status']) && $validated['status'] !== $oldStatus,
                'old_status' => $oldStatus,
                'card' => [
                    'id' => $consularCard->id,
                    'status' => $consularCard->status,
                    'card_type' => $consularCard->card_type,
                    'expiry_date' => $consularCard->expiry_date,
                    'notes' => $consularCard->notes,
                    'rejection_reason' => $consularCard->rejection_reason,
                    'updated_at' => $consularCard->updated_at->format('Y-m-d H:i:s')
                ]
            ]);
        }

        Log::info('✅ DEBUG: Redirection avec succès', ['card_id' => $consularCard->id]);
        
        return redirect()
            ->route('consular-cards.show', $consularCard)
            ->with('success', 'Carte mise à jour avec succès');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('❌ DEBUG: Erreur de validation', [
                'card_id' => $consularCard->id,
                'errors' => $e->errors(),
                'message' => $e->getMessage()
            ]);
            
            if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur de validation',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return redirect()->back()->withErrors($e->errors())->withInput();
            
        } catch (\Exception $e) {
            Log::error('❌ DEBUG: Erreur générale dans update', [
                'card_id' => $consularCard->id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }
    
    /**
     * Mapper un statut vers une action pour les notifications
     */
    private function getActionFromStatus(string $status): string
    {
        $statusActionMap = [
            'draft' => 'created',
            'pending' => 'submitted',
            'validated' => 'validated',
            'approved' => 'approved',
            'rejected' => 'rejected',
            'printed' => 'printed',
            'delivered' => 'delivered',
            'expired' => 'expired',
            'cancelled' => 'cancelled',
            'renewed' => 'renewed',
        ];
        
        return $statusActionMap[$status] ?? $status;
    }

    /**
     * Delete a card completely from database and remove associated files
     */
    public function destroy(ConsularCard $consularCard)
    {
        try {
            // Mémoriser les chemins des fichiers avant suppression
            $files = [
                $consularCard->qr_code_path,
                $consularCard->barcode_path,
                $consularCard->signature_path,
                $consularCard->photo_path,
            ];
            
            $cardId = $consularCard->id;
            
            // Supprimer définitivement de la base de données (forceDelete si soft delete est activé)
            // Essayer les deux méthodes pour s'assurer que la carte est bien supprimée
            if (method_exists($consularCard, 'forceDelete')) {
                $consularCard->forceDelete();
            } else {
                $consularCard->delete();
            }
            
            // Supprimer définitivement avec une requête SQL directe pour s'assurer
            // que la carte est réellement supprimée (même si soft delete est activé)
            \DB::statement("DELETE FROM consular_cards WHERE id = ?;", [$cardId]);
            
            // Suppression des fichiers associés du stockage
            foreach ($files as $file) {
                if ($file && \Storage::disk('public')->exists($file)) {
                    try {
                        \Storage::disk('public')->delete($file);
                    } catch (\Exception $e) {
                        Log::warning('Impossible de supprimer le fichier: ' . $file, [
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            }
            
            Log::info('Consular card deleted completely', [
                'card_id' => $cardId,
                'user_id' => auth()->id(),
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Carte supprimée complètement avec succès'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to delete consular card', [
                'card_id' => $consularCard->id,
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la carte: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Print card view for physical printing
     */
    public function printCard(ConsularCard $consularCard)
    {
        $consularCard->load(['citizen']);

        // Ensure QR code directories exist
        QRCodeService::ensureDirectories();

        // Générer le QR code si manquant ou fichier absent
        if (!$consularCard->qr_code_path || !\Storage::disk('public')->exists($consularCard->qr_code_path)) {
            try {
                $qrCodePath = QRCodeService::generateForConsularCard($consularCard);
                $consularCard->update(['qr_code_path' => $qrCodePath]);
            } catch (\Exception $e) {
                \Log::error('Failed to generate QR code for consular card', [
                    'card_id' => $consularCard->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
        
        // Rediriger vers la nouvelle interface d'impression recto-verso avec gestion duplex
        return redirect()->route('printing.cards.print-form', ['card' => $consularCard->id]);
    }

    // Cette méthode a été remplacée par la nouvelle version de createAutomatic au-dessus

    /**
     * View card by card number (for QR code URL)
     */
    public function viewByCardNumber($card_number)
    {
        $consularCard = ConsularCard::where('card_number', $card_number)
            ->with(['citizen', 'approvedBy', 'printedBy', 'deliveredBy'])
            ->firstOrFail();

        return view('consular-cards.show', compact('consularCard'));
    }
    /**
     * Soumettre une carte consulaire
     */
    public function submit(ConsularCard $consularCard)
    {
        try {
            $consularCard->submit();
            
            if (request()->expectsJson()) {
                // Recharger la carte pour obtenir les données les plus récentes
                $consularCard->refresh();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Carte soumise avec succès',
                    'card' => [
                        'id' => $consularCard->id,
                        'status' => $consularCard->status,
                        'card_type' => $consularCard->card_type,
                        'expiry_date' => $consularCard->expiry_date,
                        'notes' => $consularCard->notes,
                        'rejection_reason' => $consularCard->rejection_reason,
                        'updated_at' => $consularCard->updated_at->format('Y-m-d H:i:s')
                    ]
                ]);
            }
            
            return redirect()->back()->with('success', 'Carte soumise avec succès');
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la soumission de la carte', [
                'card_id' => $consularCard->id,
                'error' => $e->getMessage()
            ]);
            
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la soumission'
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Erreur lors de la soumission');
        }
    }

    /**
     * Valider une carte consulaire
     */
    public function validateCard(ConsularCard $consularCard)
    {
        try {
            $consularCard->validate();
            
            if (request()->expectsJson()) {
                // Recharger la carte pour obtenir les données les plus récentes
                $consularCard->refresh();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Carte validée avec succès',
                    'card' => [
                        'id' => $consularCard->id,
                        'status' => $consularCard->status,
                        'card_type' => $consularCard->card_type,
                        'expiry_date' => $consularCard->expiry_date,
                        'notes' => $consularCard->notes,
                        'rejection_reason' => $consularCard->rejection_reason,
                        'updated_at' => $consularCard->updated_at->format('Y-m-d H:i:s')
                    ]
                ]);
            }
            
            return redirect()->back()->with('success', 'Carte validée avec succès');
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la validation de la carte', [
                'card_id' => $consularCard->id,
                'error' => $e->getMessage()
            ]);
            
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la validation'
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Erreur lors de la validation');
        }
    }

    /**
     * Dashboard avancé pour les cartes consulaires
     */
    public function dashboard(Request $request)
    {
        if ($request->ajax()) {
            return $this->getDashboardDataJson($request);
        }

        // Obtenir les données du dashboard
        $dashboardData = $this->getDashboardDataArray($request);
        $stats = $dashboardData['stats'];
        $charts = $dashboardData['charts'];
        $recentCards = $dashboardData['recentCards'];

        return view('consular-cards.dashboard', compact('stats', 'charts', 'recentCards'));
    }

    /**
     * Obtenir les données du dashboard comme tableau (pour les vues)
     */
    private function getDashboardDataArray(Request $request)
    {
        $query = ConsularCard::query()->with(['citizen']);
        
        // Appliquer les filtres
        $this->applyDashboardFilters($query, $request);
        
        // Statistiques
        $stats = $this->getDashboardStats($query);
        
        // Données pour les graphiques
        $charts = $this->getDashboardChartData($query);
        
        // Cartes récentes
        $recentCards = $this->getRecentCards($query);
        
        return [
            'stats' => $stats,
            'charts' => $charts,
            'recentCards' => $recentCards
        ];
    }

    /**
     * Obtenir les données du dashboard comme JSON (pour AJAX)
     */
    private function getDashboardDataJson(Request $request)
    {
        $data = $this->getDashboardDataArray($request);
        
        return response()->json([
            'stats' => $data['stats'],
            'chartData' => $data['charts'],
            'recentCards' => $data['recentCards']
        ]);
    }

    /**
     * Appliquer les filtres du dashboard
     */
    private function applyDashboardFilters($query, Request $request)
    {
        // Filtre par période
        if ($request->filled('period')) {
            $period = $request->period;
            switch ($period) {
                case '7d':
                    $query->where('created_at', '>=', now()->subDays(7));
                    break;
                case '30d':
                    $query->where('created_at', '>=', now()->subDays(30));
                    break;
                case '90d':
                    $query->where('created_at', '>=', now()->subDays(90));
                    break;
                case '1y':
                    $query->where('created_at', '>=', now()->subYear());
                    break;
            }
        }
        
        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filtre par type de carte
        if ($request->filled('card_type')) {
            $query->where('card_type', $request->card_type);
        }
        
        // Filtre par recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('card_number', 'like', "%{$search}%")
                  ->orWhereHas('citizen', function($citizenQuery) use ($search) {
                      $citizenQuery->where('first_name', 'like', "%{$search}%")
                                   ->orWhere('last_name', 'like', "%{$search}%")
                                   ->orWhere('citizen_code', 'like', "%{$search}%");
                  });
            });
        }
    }

    /**
     * Obtenir les statistiques du dashboard
     */
    private function getDashboardStats($query)
    {
        $baseQuery = clone $query;
        
        return [
            'total' => $baseQuery->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'active' => (clone $baseQuery)->where('status', 'active')->count(),
            'expired' => (clone $baseQuery)->where('valid_until', '<', now())->count(),
            'thisMonth' => (clone $baseQuery)->whereMonth('created_at', now()->month)
                                            ->whereYear('created_at', now()->year)
                                            ->count(),
            'avgProcessingTime' => $this->getAverageProcessingTime($baseQuery),
            'revenue' => $this->getTotalRevenue($baseQuery)
        ];
    }

    /**
     * Obtenir les données des graphiques
     */
    private function getDashboardChartData($query)
    {
        return [
            'monthlyIssuance' => $this->getMonthlyIssuanceData($query),
            'statusDistribution' => $this->getStatusDistributionData($query),
            'typeDistribution' => $this->getTypeDistributionData($query)
        ];
    }

    /**
     * Obtenir les données d'émission mensuelle
     */
    private function getMonthlyIssuanceData($query)
    {
        $data = (clone $query)
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return [
            'categories' => $data->pluck('month')->toArray(),
            'series' => $data->pluck('count')->toArray()
        ];
    }

    /**
     * Obtenir la distribution par statut
     */
    private function getStatusDistributionData($query)
    {
        $data = (clone $query)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        return [
            'labels' => $data->pluck('status')->toArray(),
            'series' => $data->pluck('count')->toArray()
        ];
    }

    /**
     * Obtenir la distribution par type
     */
    private function getTypeDistributionData($query)
    {
        $data = (clone $query)
            ->selectRaw('card_type, COUNT(*) as count')
            ->groupBy('card_type')
            ->get();

        return [
            'labels' => $data->pluck('card_type')->toArray(),
            'series' => $data->pluck('count')->toArray()
        ];
    }

    /**
     * Obtenir les cartes récentes
     */
    private function getRecentCards($query)
    {
        return (clone $query)
            ->with(['citizen'])
            ->latest()
            ->limit(10)
            ->get()
            ->map(function($card) {
                return [
                    'id' => $card->id,
                    'card_number' => $card->card_number,
                    'citizen_name' => $card->citizen->first_name . ' ' . $card->citizen->last_name,
                    'card_type' => $card->card_type,
                    'status' => $card->status,
                    'created_at' => $card->created_at->format('d/m/Y H:i'),
                    'valid_until' => $card->valid_until ? $card->valid_until->format('d/m/Y') : null
                ];
            });
    }

    /**
     * Obtenir le temps de traitement moyen
     */
    private function getAverageProcessingTime($query)
    {
        $cards = (clone $query)
            ->whereNotNull('approved_at')
            ->whereNotNull('created_at')
            ->get(['created_at', 'approved_at']);

        if ($cards->isEmpty()) {
            return 0;
        }

        $totalDays = $cards->sum(function($card) {
            return $card->created_at->diffInDays($card->approved_at);
        });

        return round($totalDays / $cards->count(), 1);
    }

    /**
     * Obtenir le revenu total
     */
    private function getTotalRevenue($query)
    {
        // Supposons que chaque carte a un coût fixe
        $cardFee = 25; // 25€ par carte
        $totalCards = (clone $query)->where('status', '!=', 'draft')->count();
        
        return $totalCards * $cardFee;
    }

}
