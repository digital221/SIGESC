<?php

namespace App\Http\Controllers;

use App\Models\CivilStatusRecord;
use App\Models\Citizen;
use App\Models\ConsularPost;
use App\Services\TranslationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CivilStatusController extends Controller
{
    protected TranslationService $translationService;

    public function __construct(TranslationService $translationService)
    {
        $this->middleware('auth');
        $this->translationService = $translationService;
    }

    /**
     * Display a listing of civil status records
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = CivilStatusRecord::with(['citizen', 'consularPost', 'creator', 'validator'])
            ->when($user->consular_post_id, function ($q) use ($user) {
                return $q->where('consular_post_id', $user->consular_post_id);
            });

        // Filtres
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('record_number', 'like', "%{$search}%")
                  ->orWhere('applicant_first_name', 'like', "%{$search}%")
                  ->orWhere('applicant_last_name', 'like', "%{$search}%")
                  ->orWhere('consular_card_number', 'like', "%{$search}%");
            });
        }

        $records = $query->orderBy('created_at', 'desc')->paginate(15);

        $stats = [
            'total' => CivilStatusRecord::count(),
            'pending' => CivilStatusRecord::pending()->count(),
            'births' => CivilStatusRecord::ofType('birth')->count(),
            'marriages' => CivilStatusRecord::ofType('marriage')->count(),
            'deaths' => CivilStatusRecord::ofType('death')->count(),
            'transcriptions' => CivilStatusRecord::ofType('transcription')->count(),
        ];

        return view('civil-status.index', compact('records', 'stats'));
    }

    /**
     * Show the form for creating a new civil status record (type selection)
     */
    public function create(): View
    {
        $types = [
            'birth' => [
                'name' => 'Naissance',
                'description' => 'Enregistrement d\'un acte de naissance',
                'icon' => 'mdi-baby-face',
                'color' => 'success',
                'route' => 'civil-status.births.create'
            ],
            'marriage' => [
                'name' => 'Mariage',
                'description' => 'Enregistrement d\'un acte de mariage',
                'icon' => 'mdi-heart',
                'color' => 'danger',
                'route' => 'civil-status.marriages.create'
            ],
            'death' => [
                'name' => 'Décès',
                'description' => 'Enregistrement d\'un acte de décès',
                'icon' => 'mdi-flower',
                'color' => 'dark',
                'route' => 'civil-status.deaths.create'
            ],
            'recognition' => [
                'name' => 'Reconnaissance',
                'description' => 'Reconnaissance de paternité/maternité',
                'icon' => 'mdi-account-child',
                'color' => 'info',
                'route' => 'civil-status.recognitions.create'
            ]
        ];

        return view('civil-status.select-type', compact('types'));
    }

    /**
     * Display the civil status dashboard with advanced analytics
     */
    public function dashboard(Request $request)
    {
        // Statistiques principales
        $stats = $this->getDashboardStats($request);
        
        // Données pour les graphiques
        $charts_data = $this->getChartsData($request);
        
        // Actes récents
        $recent_acts = CivilStatusRecord::with(['citizen'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Si c'est une requête AJAX, retourner JSON
        if ($request->ajax() || $request->has('ajax')) {
            return response()->json([
                'stats' => $stats,
                'charts_data' => $charts_data
            ]);
        }
        
        return view('civil-status.dashboard', compact('stats', 'charts_data', 'recent_acts'));
    }

    /**
     * Get dashboard statistics with filters
     */
    private function getDashboardStats(Request $request)
    {
        $query = CivilStatusRecord::query();
        
        // Appliquer les filtres
        $this->applyDashboardFilters($query, $request);
        
        $total = $query->count();
        $births = (clone $query)->where('type', 'birth')->count();
        $marriages = (clone $query)->where('type', 'marriage')->count();
        $deaths = (clone $query)->where('type', 'death')->count();
        $transcriptions = (clone $query)->where('type', 'transcription')->count();
        
        // Statistiques par type
        $by_type = [
            'birth' => $births,
            'marriage' => $marriages,
            'death' => $deaths,
            'transcription' => $transcriptions
        ];
        
        // Calcul du taux de croissance
        $current_month = CivilStatusRecord::whereMonth('created_at', now()->month)->count();
        $last_month = CivilStatusRecord::whereMonth('created_at', now()->subMonth()->month)->count();
        $growth_percentage = $last_month > 0 ? round((($current_month - $last_month) / $last_month) * 100, 1) : 0;
        
        // Délai moyen de traitement
        $avg_processing_time = CivilStatusRecord::whereNotNull('validated_at')
            ->selectRaw('AVG(DATEDIFF(validated_at, created_at)) as avg_days')
            ->value('avg_days') ?? 0;
        
        // Revenus totaux (simulés car colonne fee_amount n'existe pas encore)
        $total_revenue = $total * 5000; // 5000 FCFA par acte en moyenne
        
        return [
            'total' => $total,
            'births' => $births,
            'marriages' => $marriages,
            'deaths' => $deaths,
            'transcriptions' => $transcriptions,
            'by_type' => $by_type,
            'growth_percentage' => $growth_percentage,
            'avg_processing_time' => round($avg_processing_time, 1),
            'monthly_target' => 50,
            'monthly_achieved' => $current_month,
            'urgent_acts' => 0, // Simulation car colonne is_urgent n'existe pas encore
            'on_time_percentage' => 85,
            'monthly_revenue' => $current_month * 5000, // Simulation
            'last_month_revenue' => $last_month * 5000, // Simulation
            'yearly_revenue' => CivilStatusRecord::whereYear('created_at', now()->year)->count() * 5000, // Simulation
            'revenue_growth' => 12.5,
            'total_revenue' => $total_revenue
        ];
    }

    /**
     * Get charts data for dashboard
     */
    private function getChartsData(Request $request)
    {
        // Données mensuelles (12 derniers mois)
        $monthly_data = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = CivilStatusRecord::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            
            $monthly_data[] = [
                'month' => $date->format('M Y'),
                'count' => $count
            ];
        }
        
        return [
            'monthly' => $monthly_data
        ];
    }

    /**
     * Apply dashboard filters to query
     */
    private function applyDashboardFilters($query, Request $request)
    {
        if ($request->filled('period')) {
            switch ($request->period) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('created_at', now()->month);
                    break;
                case 'quarter':
                    $query->whereBetween('created_at', [now()->startOfQuarter(), now()->endOfQuarter()]);
                    break;
                case 'year':
                    $query->whereYear('created_at', now()->year);
                    break;
            }
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('record_number', 'like', "%{$search}%")
                  ->orWhere('applicant_first_name', 'like', "%{$search}%")
                  ->orWhere('applicant_last_name', 'like', "%{$search}%")
                  ->orWhere('consular_card_number', 'like', "%{$search}%");
            });
        }
    }

    /**
     * Show births records
     */
    public function births(Request $request): View
    {
        return $this->showByType('birth', $request);
    }

    /**
     * Index births records (alias for births)
     */
    public function indexBirths(Request $request): View
    {
        return $this->showByType('birth', $request);
    }

    /**
     * Show marriages records
     */
    public function marriages(Request $request): View
    {
        return $this->showByType('marriage', $request);
    }

    /**
     * Index marriages records (alias for marriages)
     */
    public function indexMarriages(Request $request): View
    {
        return $this->showByType('marriage', $request);
    }

    /**
     * Show deaths records
     */
    public function deaths(Request $request): View
    {
        return $this->showByType('death', $request);
    }

    /**
     * Index deaths records (alias for deaths)
     */
    public function indexDeaths(Request $request): View
    {
        return $this->showByType('death', $request);
    }

    /**
     * Show transcriptions records
     */
    public function transcriptions(Request $request): View
    {
        return $this->showByType('transcription', $request);
    }

    /**
     * Index transcriptions records (alias for transcriptions)
     */
    public function indexTranscriptions(Request $request): View
    {
        return $this->showByType('transcription', $request);
    }

    /**
     * Index recognitions records
     */
    public function indexRecognitions(Request $request): View
    {
        return $this->showByType('recognition', $request);
    }

    /**
     * Index corrections records
     */
    public function indexCorrections(Request $request): View
    {
        return $this->showByType('correction', $request);
    }

    /**
     * Index late declarations records
     */
    public function indexLateDeclarations(Request $request): View
    {
        return $this->showByType('late_declaration', $request);
    }

    /**
     * Index extracts records
     */
    public function indexExtracts(Request $request): View
    {
        return $this->showByType('extract', $request);
    }

    /**
     * Show records by type
     */
    private function showByType(string $type, Request $request): View
    {
        $user = Auth::user();
        $query = CivilStatusRecord::ofType($type)
            ->with(['citizen', 'consularPost', 'creator', 'validator'])
            ->when($user->consular_post_id, function ($q) use ($user) {
                return $q->where('consular_post_id', $user->consular_post_id);
            });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('record_number', 'like', "%{$search}%")
                  ->orWhere('applicant_first_name', 'like', "%{$search}%")
                  ->orWhere('applicant_last_name', 'like', "%{$search}%");
            });
        }

        $records = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('civil-status.by-type', compact('records', 'type'));
    }

    /**
     * Show the form for creating a new resource
     * DEPRECATED: Replaced by specialized methods for each civil status service
     */
    /*
    public function create(Request $request): View
    {
        $type = $request->get('type', 'birth');
        $citizens = Citizen::where('is_active', true)
            ->orderBy('first_name')
            ->get();

        $consularPosts = ConsularPost::active()->get();

        return view('civil-status.create', compact('type', 'citizens', 'consularPosts'));
    }
    */

    /**
     * Store a newly created resource in storage
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:birth,marriage,death,transcription',
            'citizen_id' => 'nullable|exists:citizens,id',
            'consular_card_number' => 'nullable|string|max:255',
            'applicant_first_name' => 'required|string|max:255',
            'applicant_last_name' => 'required|string|max:255',
            'applicant_email' => 'nullable|email|max:255',
            'applicant_phone' => 'nullable|string|max:20',
            'applicant_address' => 'nullable|string',
            'event_date' => 'required|date',
            'event_place' => 'required|string|max:255',
            'event_country' => 'required|string|max:255',
            'record_details' => 'required|array',
            'fees_amount' => 'nullable|numeric|min:0',
            'delivery_method' => 'required|in:pickup,mail,diplomatic_bag',
            'delivery_address' => 'nullable|string',
        ]);

        $user = Auth::user();
        $validated['consular_post_id'] = $user->consular_post_id ?? ConsularPost::first()->id;
        $validated['department_id'] = 2; // État Civil
        $validated['created_by'] = $user->id;
        $validated['primary_language'] = $user->getEffectiveLanguage();

        $record = CivilStatusRecord::create($validated);

        return redirect()->route('civil-status.show', $record)
            ->with('success', 'Enregistrement d\'état civil créé avec succès.');
    }

    /**
     * Display the specified resource
     */
    public function show(CivilStatusRecord $record): View
    {
        $record->load(['citizen', 'consularPost', 'creator', 'validator']);
        
        return view('civil-status.show', compact('record'));
    }

    /**
     * Show the form for editing the specified resource
     */
    public function edit(CivilStatusRecord $record): View
    {
        $citizens = Citizen::where('is_active', true)
            ->orderBy('first_name')
            ->get();

        $consularPosts = ConsularPost::active()->get();

        return view('civil-status.edit', compact('record', 'citizens', 'consularPosts'));
    }

    /**
     * Update the specified resource in storage
     */
    public function update(Request $request, CivilStatusRecord $record): RedirectResponse
    {
        $validated = $request->validate([
            'citizen_id' => 'nullable|exists:citizens,id',
            'consular_card_number' => 'nullable|string|max:255',
            'applicant_first_name' => 'required|string|max:255',
            'applicant_last_name' => 'required|string|max:255',
            'applicant_email' => 'nullable|email|max:255',
            'applicant_phone' => 'nullable|string|max:20',
            'applicant_address' => 'nullable|string',
            'event_date' => 'required|date',
            'event_place' => 'required|string|max:255',
            'event_country' => 'required|string|max:255',
            'record_details' => 'required|array',
            'fees_amount' => 'nullable|numeric|min:0',
            'delivery_method' => 'required|in:pickup,mail,diplomatic_bag',
            'delivery_address' => 'nullable|string',
        ]);

        $record->update($validated);

        return redirect()->route('civil-status.show', $record)
            ->with('success', 'Enregistrement mis à jour avec succès.');
    }

    /**
     * Approve a record (AJAX)
     */
    public function approve(Request $request, CivilStatusRecord $record): JsonResponse
    {
        try {
            $user = Auth::user();
            $notes = $request->input('notes');
            
            $record->validate($user, $notes);
            
            return response()->json([
                'success' => true,
                'message' => 'Enregistrement validé avec succès',
                'status' => $record->status_display,
                'status_color' => $record->status_color
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Register a record (AJAX)
     */
    public function register(CivilStatusRecord $record): JsonResponse
    {
        try {
            $record->register();
            
            return response()->json([
                'success' => true,
                'message' => 'Enregistrement enregistré avec succès',
                'status' => $record->status_display,
                'status_color' => $record->status_color
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Deliver a record (AJAX)
     */
    public function deliver(Request $request, CivilStatusRecord $record): JsonResponse
    {
        try {
            $deliveredTo = $request->input('delivered_to', $record->full_applicant_name);
            $record->deliver($deliveredTo);
            
            return response()->json([
                'success' => true,
                'message' => 'Enregistrement livré avec succès',
                'status' => $record->status_display,
                'status_color' => $record->status_color
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Remove the specified resource from storage
     */
    public function destroy(CivilStatusRecord $record): RedirectResponse
    {
        if ($record->status !== 'draft') {
            return back()->with('error', 'Seuls les brouillons peuvent être supprimés.');
        }

        $record->delete();

        return redirect()->route('civil-status.index')
            ->with('success', 'Enregistrement supprimé avec succès.');
    }

    // ========================================
    // MÉTHODES SPÉCIALISÉES PAR SERVICE
    // ========================================

    // 1. NAISSANCES
    public function createBirth(Request $request): View
    {
        $citizens = Citizen::active()->orderBy('first_name')->get();
        $consularPosts = ConsularPost::active()->get();
        return view('civil-status.births.create', compact('citizens', 'consularPosts'));
    }

    public function storeBirth(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'child_first_name' => 'required|string|max:255',
            'child_last_name' => 'required|string|max:255',
            'child_gender' => 'required|in:male,female',
            'birth_date' => 'required|date',
            'birth_place' => 'required|string|max:255',
            'father_first_name' => 'required|string|max:255',
            'father_last_name' => 'required|string|max:255',
            'mother_first_name' => 'required|string|max:255',
            'mother_last_name' => 'required|string|max:255',
            'delivery_method' => 'required|in:pickup,mail,diplomatic_bag',
        ]);

        $record = CivilStatusRecord::create(array_merge($validated, [
            'type' => 'birth',
            'consular_post_id' => Auth::user()->consular_post_id,
            'created_by' => Auth::id(),
            'record_details' => $validated,
        ]));

        return redirect()->route('civil-status.births.show', $record->id)
            ->with('success', 'Déclaration de naissance créée avec succès.');
    }

    public function showBirth($id): View
    {
        $record = CivilStatusRecord::where('type', 'birth')->findOrFail($id);
        return view('civil-status.births.show', compact('record'));
    }

    public function editBirth($id): View
    {
        $record = CivilStatusRecord::where('type', 'birth')->findOrFail($id);
        $citizens = Citizen::active()->orderBy('first_name')->get();
        $consularPosts = ConsularPost::active()->get();
        return view('civil-status.births.edit', compact('record', 'citizens', 'consularPosts'));
    }

    public function updateBirth(Request $request, $id): RedirectResponse
    {
        $record = CivilStatusRecord::where('type', 'birth')->findOrFail($id);
        $validated = $request->validate([
            'child_first_name' => 'required|string|max:255',
            'child_last_name' => 'required|string|max:255',
        ]);
        
        $record->update(['record_details' => array_merge($record->record_details, $validated)]);
        return redirect()->route('civil-status.births.show', $id)
            ->with('success', 'Déclaration de naissance mise à jour.');
    }

    public function destroyBirth($id): RedirectResponse
    {
        $record = CivilStatusRecord::where('type', 'birth')->findOrFail($id);
        if ($record->status !== 'draft') {
            return back()->with('error', 'Seuls les brouillons peuvent être supprimés.');
        }
        $record->delete();
        return redirect()->route('civil-status.births.index')
            ->with('success', 'Déclaration supprimée avec succès.');
    }

    public function validateBirth(Request $request, $id): JsonResponse
    {
        $record = CivilStatusRecord::where('type', 'birth')->findOrFail($id);
        try {
            $record->validate(Auth::user(), $request->input('notes'));
            return response()->json(['success' => true, 'message' => 'Naissance validée']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function registerBirth(Request $request, $id): JsonResponse
    {
        $record = CivilStatusRecord::where('type', 'birth')->findOrFail($id);
        try {
            $record->register();
            return response()->json(['success' => true, 'message' => 'Naissance enregistrée']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    // 2. MARIAGES
    public function createMarriage(Request $request): View
    {
        $citizens = Citizen::active()->orderBy('first_name')->get();
        $consularPosts = ConsularPost::active()->get();
        return view('civil-status.marriages.create', compact('citizens', 'consularPosts'));
    }

    public function storeMarriage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'spouse1_first_name' => 'required|string|max:255',
            'spouse1_last_name' => 'required|string|max:255',
            'spouse2_first_name' => 'required|string|max:255',
            'spouse2_last_name' => 'required|string|max:255',
            'marriage_date' => 'required|date',
            'marriage_place' => 'required|string|max:255',
            'delivery_method' => 'required|in:pickup,mail,diplomatic_bag',
        ]);

        $record = CivilStatusRecord::create(array_merge($validated, [
            'type' => 'marriage',
            'consular_post_id' => Auth::user()->consular_post_id,
            'created_by' => Auth::id(),
            'record_details' => $validated,
        ]));

        return redirect()->route('civil-status.marriages.show', $record->id)
            ->with('success', 'Déclaration de mariage créée avec succès.');
    }

    public function showMarriage($id): View
    {
        $record = CivilStatusRecord::where('type', 'marriage')->findOrFail($id);
        return view('civil-status.marriages.show', compact('record'));
    }

    public function editMarriage($id): View
    {
        $record = CivilStatusRecord::where('type', 'marriage')->findOrFail($id);
        $citizens = Citizen::active()->orderBy('first_name')->get();
        $consularPosts = ConsularPost::active()->get();
        return view('civil-status.marriages.edit', compact('record', 'citizens', 'consularPosts'));
    }

    public function updateMarriage(Request $request, $id): RedirectResponse
    {
        $record = CivilStatusRecord::where('type', 'marriage')->findOrFail($id);
        $validated = $request->validate([
            'spouse1_first_name' => 'required|string|max:255',
            'spouse1_last_name' => 'required|string|max:255',
        ]);
        
        $record->update(['record_details' => array_merge($record->record_details, $validated)]);
        return redirect()->route('civil-status.marriages.show', $id)
            ->with('success', 'Déclaration de mariage mise à jour.');
    }

    public function destroyMarriage($id): RedirectResponse
    {
        $record = CivilStatusRecord::where('type', 'marriage')->findOrFail($id);
        if ($record->status !== 'draft') {
            return back()->with('error', 'Seuls les brouillons peuvent être supprimés.');
        }
        $record->delete();
        return redirect()->route('civil-status.marriages.index')
            ->with('success', 'Déclaration supprimée avec succès.');
    }

    public function validateMarriage(Request $request, $id): JsonResponse
    {
        $record = CivilStatusRecord::where('type', 'marriage')->findOrFail($id);
        try {
            $record->validate(Auth::user(), $request->input('notes'));
            return response()->json(['success' => true, 'message' => 'Mariage validé']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function registerMarriage(Request $request, $id): JsonResponse
    {
        $record = CivilStatusRecord::where('type', 'marriage')->findOrFail($id);
        try {
            $record->register();
            return response()->json(['success' => true, 'message' => 'Mariage enregistré']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    // 3. DÉCÈS
    public function createDeath(Request $request): View
    {
        $citizens = Citizen::active()->orderBy('first_name')->get();
        $consularPosts = ConsularPost::active()->get();
        return view('civil-status.deaths.create', compact('citizens', 'consularPosts'));
    }

    public function storeDeath(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'deceased_first_name' => 'required|string|max:255',
            'deceased_last_name' => 'required|string|max:255',
            'death_date' => 'required|date',
            'death_place' => 'required|string|max:255',
            'declarant_name' => 'required|string|max:255',
            'delivery_method' => 'required|in:pickup,mail,diplomatic_bag',
        ]);

        $record = CivilStatusRecord::create(array_merge($validated, [
            'type' => 'death',
            'consular_post_id' => Auth::user()->consular_post_id,
            'created_by' => Auth::id(),
            'record_details' => $validated,
        ]));

        return redirect()->route('civil-status.deaths.show', $record->id)
            ->with('success', 'Déclaration de décès créée avec succès.');
    }

    public function showDeath($id): View
    {
        $record = CivilStatusRecord::where('type', 'death')->findOrFail($id);
        return view('civil-status.deaths.show', compact('record'));
    }

    public function editDeath($id): View
    {
        $record = CivilStatusRecord::where('type', 'death')->findOrFail($id);
        $citizens = Citizen::active()->orderBy('first_name')->get();
        $consularPosts = ConsularPost::active()->get();
        return view('civil-status.deaths.edit', compact('record', 'citizens', 'consularPosts'));
    }

    public function updateDeath(Request $request, $id): RedirectResponse
    {
        $record = CivilStatusRecord::where('type', 'death')->findOrFail($id);
        $validated = $request->validate([
            'deceased_first_name' => 'required|string|max:255',
            'deceased_last_name' => 'required|string|max:255',
        ]);
        
        $record->update(['record_details' => array_merge($record->record_details, $validated)]);
        return redirect()->route('civil-status.deaths.show', $id)
            ->with('success', 'Déclaration de décès mise à jour.');
    }

    public function destroyDeath($id): RedirectResponse
    {
        $record = CivilStatusRecord::where('type', 'death')->findOrFail($id);
        if ($record->status !== 'draft') {
            return back()->with('error', 'Seuls les brouillons peuvent être supprimés.');
        }
        $record->delete();
        return redirect()->route('civil-status.deaths.index')
            ->with('success', 'Déclaration supprimée avec succès.');
    }

    public function validateDeath(Request $request, $id): JsonResponse
    {
        $record = CivilStatusRecord::where('type', 'death')->findOrFail($id);
        try {
            $record->validate(Auth::user(), $request->input('notes'));
            return response()->json(['success' => true, 'message' => 'Décès validé']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function registerDeath(Request $request, $id): JsonResponse
    {
        $record = CivilStatusRecord::where('type', 'death')->findOrFail($id);
        try {
            $record->register();
            return response()->json(['success' => true, 'message' => 'Décès enregistré']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    // ========================================
    // MÉTHODES SPÉCIALISÉES PAR TYPE D'ACTE
    // ========================================

    // 4. RECONNAISSANCES
    public function recognitions(Request $request): View
    {
        return $this->showByType('recognition', $request);
    }

    public function createRecognition(Request $request): View
    {
        $citizens = Citizen::active()->orderBy('first_name')->get();
        $consularPosts = ConsularPost::active()->get();
        return view('civil-status.recognitions.create', compact('citizens', 'consularPosts'));
    }

    public function storeRecognition(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'child_first_name' => 'required|string|max:255',
            'child_last_name' => 'required|string|max:255',
            'child_birth_date' => 'required|date',
            'child_birth_place' => 'required|string|max:255',
            'recognizing_parent_name' => 'required|string|max:255',
            'recognizing_parent_id' => 'required|string|max:255',
            'delivery_method' => 'required|in:pickup,mail,diplomatic_bag',
        ]);

        $record = CivilStatusRecord::create(array_merge($validated, [
            'type' => 'recognition',
            'consular_post_id' => Auth::user()->consular_post_id,
            'created_by' => Auth::id(),
            'record_details' => $validated,
        ]));

        return redirect()->route('civil-status.recognitions.show', $record->id)
            ->with('success', 'Reconnaissance créée avec succès.');
    }

    public function showRecognition($id): View
    {
        $record = CivilStatusRecord::where('type', 'recognition')->findOrFail($id);
        return view('civil-status.recognitions.show', compact('record'));
    }

    public function editRecognition($id): View
    {
        $record = CivilStatusRecord::where('type', 'recognition')->findOrFail($id);
        $citizens = Citizen::active()->orderBy('first_name')->get();
        $consularPosts = ConsularPost::active()->get();
        return view('civil-status.recognitions.edit', compact('record', 'citizens', 'consularPosts'));
    }

    public function updateRecognition(Request $request, $id): RedirectResponse
    {
        $record = CivilStatusRecord::where('type', 'recognition')->findOrFail($id);
        $validated = $request->validate([
            'child_first_name' => 'required|string|max:255',
            'child_last_name' => 'required|string|max:255',
        ]);
        
        $record->update(['record_details' => array_merge($record->record_details, $validated)]);
        return redirect()->route('civil-status.recognitions.show', $id)
            ->with('success', 'Reconnaissance mise à jour.');
    }

    public function destroyRecognition($id): RedirectResponse
    {
        $record = CivilStatusRecord::where('type', 'recognition')->findOrFail($id);
        if ($record->status !== 'draft') {
            return back()->with('error', 'Seuls les brouillons peuvent être supprimés.');
        }
        $record->delete();
        return redirect()->route('civil-status.recognitions.index')
            ->with('success', 'Reconnaissance supprimée avec succès.');
    }

    public function validateRecognition(Request $request, $id): JsonResponse
    {
        $record = CivilStatusRecord::where('type', 'recognition')->findOrFail($id);
        try {
            $record->validate(Auth::user(), $request->input('notes'));
            return response()->json(['success' => true, 'message' => 'Reconnaissance validée']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function registerRecognition(Request $request, $id): JsonResponse
    {
        $record = CivilStatusRecord::where('type', 'recognition')->findOrFail($id);
        try {
            $record->register();
            return response()->json(['success' => true, 'message' => 'Reconnaissance enregistrée']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
