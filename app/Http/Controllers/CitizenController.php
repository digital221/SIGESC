<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Services\ConsulateConfigService;
use App\Services\CountryService;
use App\Services\RegistrationNumberService;

class CitizenController extends Controller
{
    /**
     * Show the citizens dashboard
     */
    public function dashboard()
    {
        $this->authorize('view_citizens');
        
        // Statistics
        $totalCitizens = Citizen::count();
        $activeCitizens = Citizen::where('is_active', true)->count();
        $inactiveCitizens = Citizen::where('is_active', false)->count();
        $recentCitizens = Citizen::where('created_at', '>=', now()->subDays(30))->count();
        
        // Citizens with expired passports
        $expiredPassports = Citizen::where('passport_expiry', '<', now())->count();
        $expiringSoon = Citizen::whereBetween('passport_expiry', [now(), now()->addDays(90)])->count();
        
        // Recent citizens
        $latestCitizens = Citizen::latest()->limit(5)->get();
        
        // Citizens by nationality
        $citizensByCountry = Citizen::selectRaw('nationality, COUNT(*) as count')
            ->whereNotNull('nationality')
            ->where('nationality', '!=', '')
            ->groupBy('nationality')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();
        
        // Citizens by month (last 12 months)
        $citizensByMonth = Citizen::selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subYear())
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'month' => date('M Y', mktime(0, 0, 0, $item->month, 1, $item->year)),
                    'count' => $item->count
                ];
            });
        
        return view('citizens.dashboard', compact(
            'totalCitizens',
            'activeCitizens', 
            'inactiveCitizens',
            'recentCitizens',
            'expiredPassports',
            'expiringSoon',
            'latestCitizens',
            'citizensByCountry',
            'citizensByMonth'
        ));
    }

    public function index(Request $request)
    {
        $this->authorize('view_citizens');
        
        $query = Citizen::withCount('consularCards')
            ->withExists(['consularCards as hasApprovedOrPrintedCard' => function ($query) {
                $query->where('status', 'approved')->orWhere('status', 'printed');
            }]);

        // Apply search filters using SearchService
        $config = \App\Services\SearchService::getCitizensConfig();
        $query = \App\Services\SearchService::applyFilters($query, $request, $config);

        $citizens = $query->orderBy('last_name')->paginate(15);

        // Preserve search parameters in pagination links
        $citizens->appends($request->query());

        return view('citizens.index', compact('citizens'));
    }

    public function create(Request $request)
    {
        $this->authorize('create_citizens');
        // Get suggested data from query parameters (from card creation search)
        $suggestions = [];

        if ($request->has('suggested_name')) {
            $nameParts = explode(' ', $request->input('suggested_name'), 2);
            $suggestions['suggested_first_name'] = $nameParts[0] ?? '';
            $suggestions['suggested_last_name'] = $nameParts[1] ?? '';
        }

        if ($request->has('suggested_phone')) {
            $suggestions['suggested_phone'] = $request->input('suggested_phone');
        }

        if ($request->has('suggested_email')) {
            $suggestions['suggested_email'] = $request->input('suggested_email');
        }

        return view('citizens.create', compact('suggestions'));
    }

    public function store(Request $request)
    {
        $this->authorize('create_citizens');
        $validated = $request->validate([
            'consulate_id' => 'nullable|integer|min:1',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'place_of_birth' => 'required|string|max:255',
            'gender' => 'required|in:M,F',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'profession' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'photo' => 'required|image|max:2048',
            'passport_scan' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'passport_number' => 'required|string|max:20',
            'passport_expiry' => 'required|date|after:today',
            'passport_issue_place' => 'nullable|string|max:255',
            'passport_issue_date' => 'nullable|date|before:today',
            'national_id' => 'nullable|string|max:20',
            'citizen_code' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
        ]);

        // Generate registration number
        $registrationNumber = RegistrationNumberService::generate();

        // Map new form fields to existing database fields
        $citizenData = [
            'consulate_id' => $validated['consulate_id'] ?? 1, // Use form value or default to 1
            'citizen_code' => $validated['citizen_code'],
            'registration_number' => $registrationNumber,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'date_of_birth' => $validated['date_of_birth'],
            'place_of_birth' => $validated['place_of_birth'],
            'nationality' => 'Sénégalaise', // Default value
            'gender' => $validated['gender'], // Keep M or F as is
            'blood_group' => $validated['blood_group'],
            'profession' => $validated['profession'],
            'father_name' => $validated['father_name'],
            'mother_name' => $validated['mother_name'],
            'marital_status' => $validated['marital_status'],
            'address' => $validated['address'],
            'address_abroad' => $validated['city'] . ', ' . (CountryService::getCountryName($validated['country']) ?? $validated['country']) .
                ($validated['postal_code'] ? ' ' . $validated['postal_code'] : ''),
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'passport_number' => $validated['passport_number'],
            'passport_expiry' => $validated['passport_expiry'],
            'passport_issue_date' => $validated['passport_issue_date'],
            'passport_issue_place' => $validated['passport_issue_place'],
            'emergency_contact_name' => $validated['emergency_contact_name'],
            'emergency_contact_phone' => $validated['emergency_contact_phone'],
            'notes' => $validated['notes'],
        ];

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('citizens/photos', 'public');
            $citizenData['photo_path'] = $photoPath;
        }

        // Handle passport scan upload
        if ($request->hasFile('passport_scan')) {
            $scanPath = $request->file('passport_scan')->store('citizens/passport_scans', 'public');
            $citizenData['passport_scan_path'] = $scanPath;
        }

        // Generate citizen code if not provided
        if (empty($citizenData['citizen_code'])) {
            $consulateCode = ConsulateConfigService::get('code', 'SEN');
            $citizenData['citizen_code'] = 'SN' . $consulateCode .
                strtoupper(substr($citizenData['first_name'], 0, 2)) .
                strtoupper(substr($citizenData['last_name'], 0, 2)) .
                strtoupper(Str::random(4));
        }

        $citizen = Citizen::create($citizenData);

        Log::info('Citizen created', [
            'citizen_id' => $citizen->id,
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('citizens.show', $citizen)
            ->with('success', 'Citoyen créé avec succès.');
    }

    public function show(Citizen $citizen)
    {
        $citizen->load('consularCards');
        return view('citizens.show', compact('citizen'));
    }

    public function edit(Citizen $citizen)
    {
        $this->authorize('edit_citizens');
        return view('citizens.edit', compact('citizen'));
    }

    public function update(Request $request, Citizen $citizen)
    {
        $this->authorize('edit_citizens');
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'place_of_birth' => 'required|string|max:255',
            'gender' => 'required|in:M,F',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'profession' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|max:2048',
            'passport_scan' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'passport_number' => 'required|string|max:20',
            'passport_expiry' => 'required|date|after:today',
            'passport_issue_place' => 'nullable|string|max:255',
            'passport_issue_date' => 'nullable|date|before:today',
            'national_id' => 'nullable|string|max:20',
            'citizen_code' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
        ]);

        // Map form fields to database fields
        $citizenData = [
            'citizen_code' => $validated['citizen_code'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'date_of_birth' => $validated['date_of_birth'],
            'place_of_birth' => $validated['place_of_birth'],
            'nationality' => 'Sénégalaise',
            'gender' => $validated['gender'], // Keep M or F as is
            'blood_group' => $validated['blood_group'],
            'profession' => $validated['profession'],
            'father_name' => $validated['father_name'],
            'mother_name' => $validated['mother_name'],
            'marital_status' => $validated['marital_status'],
            'address' => $validated['address'],
            'address_abroad' => $validated['city'] . ', ' . (CountryService::getCountryName($validated['country']) ?? $validated['country']) .
                ($validated['postal_code'] ? ' ' . $validated['postal_code'] : ''),
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'passport_number' => $validated['passport_number'],
            'passport_expiry' => $validated['passport_expiry'],
            'passport_issue_date' => $validated['passport_issue_date'],
            'passport_issue_place' => $validated['passport_issue_place'],
            'emergency_contact_name' => $validated['emergency_contact_name'],
            'emergency_contact_phone' => $validated['emergency_contact_phone'],
            'notes' => $validated['notes'],
        ];

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($citizen->photo_path) {
                Storage::disk('public')->delete($citizen->photo_path);
            }
            $photoPath = $request->file('photo')->store('citizens/photos', 'public');
            $citizenData['photo_path'] = $photoPath;
        }

        // Handle passport scan upload
        if ($request->hasFile('passport_scan')) {
            // Delete old scan
            if ($citizen->passport_scan_path) {
                Storage::disk('public')->delete($citizen->passport_scan_path);
            }
            $scanPath = $request->file('passport_scan')->store('citizens/passport_scans', 'public');
            $citizenData['passport_scan_path'] = $scanPath;
        }

        $citizen->update($citizenData);

        Log::info('Citizen updated', [
            'citizen_id' => $citizen->id,
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('citizens.show', $citizen)
            ->with('success', 'Citoyen mis à jour avec succès.');
    }

    public function destroy(Citizen $citizen)
    {
        $this->authorize('delete_citizens');
        // Delete associated files
        if ($citizen->photo_path) {
            Storage::disk('public')->delete($citizen->photo_path);
        }

        if ($citizen->passport_scan_path) {
            Storage::disk('public')->delete($citizen->passport_scan_path);
        }

        $citizen->delete();

        Log::info('Citizen deleted', [
            'citizen_id' => $citizen->id,
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('citizens.index')
            ->with('success', 'Citoyen supprimé avec succès.');
    }

    public function search(Request $request)
    {
        try {
            $query = $request->input('q', '');

            if (strlen($query) < 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez saisir au moins 2 caractères'
                ]);
            }

            $citizens = Citizen::withCount([
                'consularCards' => function ($query) {
                    $query->whereIn('status', ['pending', 'approved', 'printed', 'delivered']);
                }
            ])
                ->where(function ($q) use ($query) {
                    $q->where('first_name', 'like', "%{$query}%")
                        ->orWhere('last_name', 'like', "%{$query}%")
                        ->orWhere('phone', 'like', "%{$query}%")
                        ->orWhere('email', 'like', "%{$query}%")
                        ->orWhere('passport_number', 'like', "%{$query}%")
                        ->orWhere('citizen_code', 'like', "%{$query}%")
                        ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$query}%"]);
                })
                ->orderBy('last_name')
                ->limit(10)
                ->get();

            $formattedCitizens = $citizens->map(function ($citizen) {
                return [
                    'id' => $citizen->id,
                    'full_name' => trim($citizen->first_name . ' ' . $citizen->last_name),
                    'citizen_code' => $citizen->citizen_code,
                    'phone' => $citizen->phone,
                    'email' => $citizen->email,
                    'passport_number' => $citizen->passport_number,
                    'identity_card_number' => null,
                    'date_of_birth' => $citizen->date_of_birth ? \Carbon\Carbon::parse($citizen->date_of_birth)->format('d/m/Y') : null,
                    'initials' => strtoupper(substr($citizen->first_name ?: 'X', 0, 1) . substr($citizen->last_name ?: 'X', 0, 1)),
                    'active_cards_count' => $citizen->consular_cards_count
                ];
            });

            return response()->json([
                'success' => true,
                'citizens' => $formattedCitizens
            ]);

        } catch (\Exception $e) {
            \Log::error('Citizens search error', [
                'error' => $e->getMessage(),
                'query' => $request->input('q')
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la recherche'
            ], 500);
        }
    }

    /**
     * Get citizen preview data for card creation
     */
    public function preview(Citizen $citizen)
    {
        $citizen->load('consularCards');

        return response()->json([
            'success' => true,
            'citizen' => [
                'id' => $citizen->id,
                'full_name' => $citizen->first_name . ' ' . $citizen->last_name,
                'citizen_code' => $citizen->citizen_code,
                'email' => $citizen->email,
                'phone' => $citizen->phone,
                'date_of_birth' => $citizen->date_of_birth ? \Carbon\Carbon::parse($citizen->date_of_birth)->format('d/m/Y') : null,
                'nationality' => $citizen->nationality,
                'photo' => $citizen->photo_path ? \Storage::url($citizen->photo_path) : null,
                'initials' => strtoupper(substr($citizen->first_name, 0, 1) . substr($citizen->last_name, 0, 1)),
                'existing_cards' => $citizen->consularCards->count(),
            ]
        ]);
    }

    /**
     * Show citizens with expired or expiring passports
     */
    public function expiredPassports()
    {
        $this->authorize('view_citizens');
        
        $expiredCitizens = Citizen::whereNotNull('passport_number')
            ->whereNotNull('passport_expiry')
            ->where('passport_expiry', '<', now())
            ->orderBy('passport_expiry', 'desc')
            ->get();

        $expiringSoon = Citizen::whereNotNull('passport_number')
            ->whereNotNull('passport_expiry')
            ->whereBetween('passport_expiry', [now(), now()->addMonths(6)])
            ->orderBy('passport_expiry', 'asc')
            ->get();

        $stats = [
            'expired' => $expiredCitizens->count(),
            'expiring_soon' => $expiringSoon->count(),
            'total' => Citizen::count(),
        ];
            
        return view('citizens.expired-passports', compact('expiredCitizens', 'expiringSoon', 'stats'));
    }

    /**
     * Toggle citizen status (active/inactive)
     */
    public function toggleStatus(Request $request, Citizen $citizen)
    {
        $this->authorize('edit_citizens');
        
        $request->validate([
            'is_active' => ['required', 'boolean']
        ]);

        $isActive = $request->boolean('is_active');
        $previousStatus = $citizen->is_active;
        
        $citizen->update(['is_active' => $isActive]);

        // Log the status change
        Log::info('Citizen status changed', [
            'citizen_id' => $citizen->id,
            'citizen_name' => $citizen->full_name,
            'previous_status' => $previousStatus,
            'new_status' => $isActive,
            'user_id' => auth()->id(),
        ]);

        // If citizen is deactivated, also deactivate their active consular cards
        if (!$isActive) {
            $citizen->consularCards()
                ->whereIn('status', ['approved', 'printed'])
                ->update(['is_active' => false]);
            
            Log::info('Citizen consular cards deactivated', [
                'citizen_id' => $citizen->id,
                'deactivated_cards' => $citizen->consularCards()->count()
            ]);
        }

        $status = $isActive ? 'activé' : 'désactivé';
        $statusClass = $isActive ? 'success' : 'warning';

        return response()->json([
            'success' => true,
            'message' => "Citoyen {$status} avec succès.",
            'status' => $isActive,
            'status_text' => $isActive ? 'Actif' : 'Inactif',
            'status_class' => $statusClass
        ]);
    }

    /**
     * Affiche l'aperçu de la carte consulaire active du citoyen
     *
     * @param Citizen $citizen Le citoyen dont on veut afficher la carte
     * @return \Illuminate\Http\JsonResponse
     */
    public function cardPreview(Citizen $citizen)
    {
        $this->authorize('view_citizens');
        
        // Récupérer la carte consulaire active du citoyen (approuvée ou imprimée)
        $card = $citizen->consularCards()
                       ->where(function($query) {
                           $query->where('status', 'approved')
                                 ->orWhere('status', 'printed');
                       })
                       ->latest()
                       ->first();
        
        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune carte active trouvée pour ce citoyen.'
            ], 404);
        }
        
        // Vérifier l'existence des images recto/verso de la carte
        $frontImagePath = public_path('assets/img/cards/' . $card->id . '_front.png');
        $backImagePath = public_path('assets/img/cards/' . $card->id . '_back.png');
        
        $frontImageExists = file_exists($frontImagePath);
        $backImageExists = file_exists($backImagePath);
        
        $frontImage = $frontImageExists ? asset('assets/img/cards/' . $card->id . '_front.png') : null;
        $backImage = $backImageExists ? asset('assets/img/cards/' . $card->id . '_back.png') : null;
        
        return response()->json([
            'success' => true,
            'frontImage' => $frontImage,
            'backImage' => $backImage,
            'frontExists' => $frontImageExists,
            'backExists' => $backImageExists,
            'card' => [
                'card_number' => $card->card_number,
                'citizen_name' => $citizen->full_name,
                'issue_date' => $card->issue_date ? $card->issue_date->format('d/m/Y') : null,
                'expiry_date' => $card->expiry_date ? $card->expiry_date->format('d/m/Y') : null,
            ]
        ]);
    }

    /**
     * API: Get citizen's consular cards for duplicate checking
     */
    public function getCards(Citizen $citizen)
    {
        try {
            $cards = $citizen->consularCards()
                ->select([
                    'id',
                    'card_number',
                    'status',
                    'created_at',
                    'issue_date',
                    'expiry_date',
                    'card_type'
                ])
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($card) {
                    return [
                        'id' => $card->id,
                        'card_number' => $card->card_number,
                        'status' => $card->status,
                        'card_type' => $card->card_type,
                        'created_at' => $card->created_at->format('d/m/Y'),
                        'issue_date' => $card->issue_date ? \Carbon\Carbon::parse($card->issue_date)->format('d/m/Y') : null,
                        'expiry_date' => $card->expiry_date ? \Carbon\Carbon::parse($card->expiry_date)->format('d/m/Y') : null,
                    ];
                });

            return response()->json([
                'success' => true,
                'cards' => $cards
            ]);

        } catch (\Exception $e) {
            \Log::error('Get citizen cards error', [
                'citizen_id' => $citizen->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des cartes'
            ], 500);
        }
    }

    /**
     * Send WhatsApp message to citizen
     */
    public function sendWhatsAppMessage(Request $request, Citizen $citizen)
    {
        $this->authorize('view_citizens');
        
        $request->validate([
            'message' => 'required|string|max:1000',
            'type' => 'required|string|in:custom,template'
        ], [
            'message.required' => 'Le message est obligatoire.',
            'message.max' => 'Le message ne peut pas dépasser 1000 caractères.',
        ]);

        if (!$citizen->phone) {
            return response()->json([
                'success' => false,
                'message' => 'Ce citoyen n\'a pas de numéro de téléphone renseigné.'
            ]);
        }

        try {
            $whatsapp = new \App\Services\WhatsAppService();

            if (!$whatsapp->isEnabled()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le service WhatsApp n\'est pas activé ou configuré.'
                ]);
            }

            $metadata = [
                'citizen_id' => $citizen->id,
                'consular_card_id' => null,
                'template' => null,
            ];

            $success = $whatsapp->sendMessage($citizen->phone, $request->message, $metadata);

            if ($success) {
                \Log::info('WhatsApp message sent to citizen', [
                    'citizen_id' => $citizen->id,
                    'phone' => $citizen->phone,
                    'user_id' => auth()->id()
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Message envoyé avec succès!'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Échec de l\'envoi du message. Vérifiez la configuration WhatsApp.'
            ]);

        } catch (\Exception $e) {
            \Log::error('WhatsApp message sending failed', [
                'error' => $e->getMessage(),
                'citizen_id' => $citizen->id,
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Send document request to citizen
     */
    public function sendDocumentRequest(Request $request, Citizen $citizen)
    {
        $this->authorize('view_citizens');
        
        $request->validate([
            'document_type' => 'required|string',
            'other_document' => 'nullable|string|max:255',
            'reason' => 'required|string|max:500',
            'deadline' => 'required|string|in:urgent,normal,flexible'
        ], [
            'document_type.required' => 'Le type de document est obligatoire.',
            'reason.required' => 'Le motif de la demande est obligatoire.',
            'reason.max' => 'Le motif ne peut pas dépasser 500 caractères.',
        ]);

        if (!$citizen->phone) {
            return response()->json([
                'success' => false,
                'message' => 'Ce citoyen n\'a pas de numéro de téléphone renseigné.'
            ]);
        }

        try {
            $whatsapp = new \App\Services\WhatsAppService();

            if (!$whatsapp->isEnabled()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le service WhatsApp n\'est pas activé ou configuré.'
                ]);
            }

            // Préparer le message de demande de document
            $documentTypes = [
                'passport_copy' => 'Copie du passeport',
                'birth_certificate' => 'Acte de naissance',
                'residence_proof' => 'Justificatif de domicile',
                'photo_identity' => 'Photo d\'identité',
                'marriage_certificate' => 'Certificat de mariage',
                'divorce_certificate' => 'Certificat de divorce',
                'other' => $request->other_document ?: 'Autre document'
            ];

            $deadlines = [
                'urgent' => 'Urgent (24h)',
                'normal' => 'Normal (3-5 jours)',
                'flexible' => 'Flexible (1-2 semaines)'
            ];

            $documentName = $documentTypes[$request->document_type] ?? $request->document_type;
            $deadlineText = $deadlines[$request->deadline] ?? $request->deadline;

            $message = "🇸🇳 *SENID - Consulat du Sénégal*\n\n";
            $message .= "📄 *Demande de document complémentaire*\n\n";
            $message .= "Bonjour {$citizen->first_name} {$citizen->last_name},\n\n";
            $message .= "Nous avons besoin du document suivant pour traiter votre dossier :\n\n";
            $message .= "📋 *Document demandé :* {$documentName}\n";
            $message .= "📝 *Motif :* {$request->reason}\n";
            $message .= "⏰ *Délai souhaité :* {$deadlineText}\n\n";
            $message .= "📱 Veuillez nous faire parvenir ce document dès que possible.\n\n";
            $message .= "Pour toute question, n'hésitez pas à nous contacter.\n\n";
            $message .= "---\n";
            $message .= "Consulat du Sénégal - Service Numérique";

            $metadata = [
                'citizen_id' => $citizen->id,
                'consular_card_id' => null,
                'template' => 'document_request',
            ];

            $success = $whatsapp->sendMessage($citizen->phone, $message, $metadata);

            if ($success) {
                \Log::info('Document request sent to citizen', [
                    'citizen_id' => $citizen->id,
                    'document_type' => $request->document_type,
                    'deadline' => $request->deadline,
                    'user_id' => auth()->id()
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Demande de document envoyée avec succès!'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Échec de l\'envoi de la demande. Vérifiez la configuration WhatsApp.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Document request sending failed', [
                'error' => $e->getMessage(),
                'citizen_id' => $citizen->id,
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Send quick message to citizen
     */
    public function sendQuickMessage(Request $request, Citizen $citizen)
    {
        $this->authorize('view_citizens');
        
        $request->validate([
            'type' => 'required|string|in:status_update,appointment_reminder,card_ready,missing_documents'
        ]);

        if (!$citizen->phone) {
            return response()->json([
                'success' => false,
                'message' => 'Ce citoyen n\'a pas de numéro de téléphone renseigné.'
            ]);
        }

        try {
            $whatsapp = new \App\Services\WhatsAppService();

            if (!$whatsapp->isEnabled()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le service WhatsApp n\'est pas activé ou configuré.'
                ]);
            }

            // Messages rapides prédéfinis
            $quickMessages = [
                'status_update' => "🇸🇳 *SENID - Mise à jour*\n\nBonjour {$citizen->first_name} {$citizen->last_name},\n\nNous vous informons que votre dossier a été mis à jour. Vous pouvez consulter l'évolution de votre demande.\n\nCordialement,\nConsulat du Sénégal",
                
                'appointment_reminder' => "🇸🇳 *SENID - Rappel de rendez-vous*\n\nBonjour {$citizen->first_name} {$citizen->last_name},\n\nCeci est un rappel concernant votre rendez-vous au consulat. Merci de vous présenter à l'heure convenue avec tous les documents requis.\n\nCordialement,\nConsulat du Sénégal",
                
                'card_ready' => "🇸🇳 *SENID - Carte prête*\n\nBonne nouvelle {$citizen->first_name} {$citizen->last_name} !\n\n✅ Votre carte consulaire est prête et disponible pour récupération au consulat.\n\nMerci de vous présenter avec une pièce d'identité.\n\nCordialement,\nConsulat du Sénégal",
                
                'missing_documents' => "🇸🇳 *SENID - Documents manquants*\n\nBonjour {$citizen->first_name} {$citizen->last_name},\n\n⚠️ Il manque certains documents pour traiter votre dossier. Merci de nous faire parvenir les pièces complémentaires dans les plus brefs délais.\n\nCordialement,\nConsulat du Sénégal"
            ];

            $message = $quickMessages[$request->type] ?? '';
            
            if (empty($message)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Type de message non reconnu.'
                ]);
            }

            $metadata = [
                'citizen_id' => $citizen->id,
                'consular_card_id' => null,
                'template' => 'quick_message_' . $request->type,
            ];

            $success = $whatsapp->sendMessage($citizen->phone, $message, $metadata);

            if ($success) {
                \Log::info('Quick message sent to citizen', [
                    'citizen_id' => $citizen->id,
                    'message_type' => $request->type,
                    'user_id' => auth()->id()
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Message rapide envoyé avec succès!'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Échec de l\'envoi du message. Vérifiez la configuration WhatsApp.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Quick message sending failed', [
                'error' => $e->getMessage(),
                'citizen_id' => $citizen->id,
                'message_type' => $request->type,
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get WhatsApp messages for citizen
     */
    public function getWhatsAppMessages(Citizen $citizen)
    {
        $this->authorize('view_citizens');

        try {
            $messages = \App\Models\WhatsAppMessage::where('citizen_id', $citizen->id)
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($message) {
                    return [
                        'id' => $message->id,
                        'message' => $message->message,
                        'status' => $message->status,
                        'created_at' => $message->created_at->format('d/m/Y H:i'),
                        'template' => $message->template
                    ];
                });

            return response()->json([
                'success' => true,
                'messages' => $messages
            ]);

        } catch (\Exception $e) {
            \Log::error('Error loading WhatsApp messages', [
                'error' => $e->getMessage(),
                'citizen_id' => $citizen->id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des messages.'
            ]);
        }
    }

    /**
     * Show WhatsApp history page for citizen
     */
    public function whatsappHistory(Citizen $citizen)
    {
        $this->authorize('view_citizens');

        $messages = \App\Models\WhatsAppMessage::where('citizen_id', $citizen->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $stats = [
            'total' => \App\Models\WhatsAppMessage::where('citizen_id', $citizen->id)->count(),
            'sent' => \App\Models\WhatsAppMessage::where('citizen_id', $citizen->id)->where('status', 'sent')->count(),
            'failed' => \App\Models\WhatsAppMessage::where('citizen_id', $citizen->id)->where('status', 'failed')->count(),
        ];

        return view('citizens.whatsapp-history', compact('citizen', 'messages', 'stats'));
    }
}
