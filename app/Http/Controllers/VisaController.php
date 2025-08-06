<?php

namespace App\Http\Controllers;

use App\Models\VisaApplication;
use App\Models\Department;
use App\Models\ConsularPost;
use App\Models\Citizen;
use App\Services\TranslationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class VisaController extends Controller
{
    protected TranslationService $translationService;

    /**
     * Constructor - Apply permissions middleware and inject dependencies
     */
    public function __construct(TranslationService $translationService)
    {
        $this->translationService = $translationService;
        
        // Apply permissions middleware
        $this->middleware('permission:view_visas')->only(['index', 'show', 'byType', 'dashboard']);
        $this->middleware('permission:create_visas')->only(['create', 'store']);
        $this->middleware('permission:edit_visas')->only(['edit', 'update']);
        $this->middleware('permission:delete_visas')->only(['destroy']);
        $this->middleware('permission:manage_visas')->only(['review', 'approve', 'reject', 'scheduleInterview', 'issue', 'collect']);
    }

    /**
     * Display a listing of visa applications
     */
    public function index(Request $request): View
    {
        $query = VisaApplication::with(['citizen', 'consularPost', 'creator', 'reviewer', 'approver'])
            ->orderBy('created_at', 'desc');

        // Filtres
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('visa_type')) {
            $query->byVisaType($request->visa_type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('application_number', 'like', "%{$search}%")
                  ->orWhere('applicant_first_name', 'like', "%{$search}%")
                  ->orWhere('applicant_last_name', 'like', "%{$search}%")
                  ->orWhere('applicant_passport_number', 'like', "%{$search}%")
                  ->orWhere('applicant_email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('consular_post_id')) {
            $query->byConsularPost($request->consular_post_id);
        }

        $applications = $query->paginate(20);

        // Statistiques
        $stats = [
            'total' => VisaApplication::count(),
            'pending' => VisaApplication::pending()->count(),
            'approved' => VisaApplication::approved()->count(),
            'rejected' => VisaApplication::rejected()->count(),
            'tourist' => VisaApplication::byVisaType('tourist')->count(),
            'business' => VisaApplication::byVisaType('business')->count(),
            'family' => VisaApplication::byVisaType('family')->count(),
            'student' => VisaApplication::byVisaType('student')->count(),
            'work' => VisaApplication::byVisaType('work')->count(),
            'this_month' => VisaApplication::whereMonth('created_at', now()->month)->count(),
        ];

        $consularPosts = ConsularPost::all();

        return view('visas.index', compact('applications', 'stats', 'consularPosts'));
    }

    /**
     * Display the visa dashboard with advanced analytics
     */
    public function dashboard(Request $request)
    {
        // Statistiques principales
        $stats = $this->getDashboardStats($request);
        
        // Données pour les graphiques
        $charts_data = $this->getChartsData($request);
        
        // Demandes récentes
        $recent_visas = VisaApplication::with(['citizen'])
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
        
        return view('visas.dashboard', compact('stats', 'charts_data', 'recent_visas'));
    }

    /**
     * Get dashboard statistics with filters
     */
    private function getDashboardStats(Request $request)
    {
        $query = VisaApplication::query();
        
        // Appliquer les filtres
        $this->applyDashboardFilters($query, $request);
        
        $total = $query->count();
        $pending = (clone $query)->where('status', 'submitted')->count();
        $approved = (clone $query)->where('status', 'approved')->count();
        $rejected = (clone $query)->where('status', 'rejected')->count();
        
        // Statistiques par type
        $by_type = [];
        $visa_types = ['tourist', 'business', 'family', 'student', 'work', 'transit', 'medical', 'diplomatic'];
        foreach ($visa_types as $type) {
            $count = (clone $query)->where('visa_type', $type)->count();
            if ($count > 0) {
                $by_type[$type] = $count;
            }
        }
        
        // Calcul du taux de croissance
        $current_month = VisaApplication::whereMonth('created_at', now()->month)->count();
        $last_month = VisaApplication::whereMonth('created_at', now()->subMonth()->month)->count();
        $growth_percentage = $last_month > 0 ? round((($current_month - $last_month) / $last_month) * 100, 1) : 0;
        
        // Délai moyen de traitement
        $avg_processing_time = VisaApplication::whereNotNull('approved_at')
            ->selectRaw('AVG(DATEDIFF(approved_at, created_at)) as avg_days')
            ->value('avg_days') ?? 0;
        
        // Revenus totaux
        $total_revenue = (clone $query)->sum('total_amount') ?? 0;
        
        return [
            'total' => $total,
            'pending' => $pending,
            'approved' => $approved,
            'rejected' => $rejected,
            'by_type' => $by_type,
            'growth_percentage' => $growth_percentage,
            'avg_processing_time' => round($avg_processing_time, 1),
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
            $count = VisaApplication::whereYear('created_at', $date->year)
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
            $query->where('visa_type', $request->type);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('application_number', 'like', "%{$search}%")
                  ->orWhere('applicant_first_name', 'like', "%{$search}%")
                  ->orWhere('applicant_last_name', 'like', "%{$search}%")
                  ->orWhere('applicant_passport_number', 'like', "%{$search}%");
            });
        }
    }

    /**
     * Show the form for creating a new visa application
     */
    public function create(Request $request): View
    {
        $visaType = $request->get('type', 'tourist');
        $citizens = Citizen::where('is_active', true)->get();
        $consularPosts = ConsularPost::all();
        
        return view('visas.create', compact('visaType', 'citizens', 'consularPosts'));
    }

    /**
     * Store a newly created visa application
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'visa_type' => 'required|in:tourist,business,family,student,work,transit,medical,diplomatic,official,other',
            'visa_category' => 'required|in:short_stay,long_stay,multiple_entry',
            'duration_days' => 'nullable|integer|min:1|max:365',
            'intended_arrival_date' => 'required|date|after:today',
            'intended_departure_date' => 'nullable|date|after:intended_arrival_date',
            
            // Informations du demandeur
            'applicant_first_name' => 'required|string|max:255',
            'applicant_last_name' => 'required|string|max:255',
            'applicant_maiden_name' => 'nullable|string|max:255',
            'applicant_birth_date' => 'required|date|before:today',
            'applicant_birth_place' => 'required|string|max:255',
            'applicant_nationality' => 'required|string|max:255',
            'applicant_gender' => 'required|in:M,F,Other',
            'applicant_passport_number' => 'required|string|max:255',
            'applicant_passport_issue_date' => 'required|date|before:today',
            'applicant_passport_expiry_date' => 'required|date|after:intended_arrival_date',
            'applicant_passport_issuing_authority' => 'required|string|max:255',
            
            // Coordonnées
            'applicant_address' => 'required|string',
            'applicant_city' => 'required|string|max:255',
            'applicant_postal_code' => 'nullable|string|max:20',
            'applicant_country' => 'required|string|max:255',
            'applicant_phone' => 'required|string|max:20',
            'applicant_email' => 'required|email|max:255',
            
            // Informations professionnelles
            'applicant_profession' => 'nullable|string|max:255',
            'applicant_employer' => 'nullable|string|max:255',
            'applicant_employer_address' => 'nullable|string',
            'applicant_employer_phone' => 'nullable|string|max:20',
            
            // Voyage
            'destination_address' => 'nullable|string',
            'travel_purpose' => 'required|string|max:500',
            'estimated_expenses' => 'nullable|numeric|min:0',
            'financial_support' => 'nullable|in:self,sponsor,employer',
            
            // Sponsor (si applicable)
            'sponsor_name' => 'nullable|string|max:255',
            'sponsor_address' => 'nullable|string',
            'sponsor_phone' => 'nullable|string|max:20',
            'sponsor_email' => 'nullable|email|max:255',
            'sponsor_relationship' => 'nullable|string|max:255',
            
            // Système
            'citizen_id' => 'nullable|exists:citizens,id',
            'consular_card_number' => 'nullable|string|max:255',
        ]);

        // Ajout des informations système
        $validated['department_id'] = 3; // Département Visas
        $validated['consular_post_id'] = $user->consular_post_id ?? ConsularPost::first()->id;
        $validated['created_by'] = $user->id;
        $validated['primary_language'] = $user->getEffectiveLanguage();
        $validated['destination_country'] = 'Sénégal';
        $validated['status'] = $request->input('status', 'draft'); // Statut par défaut
        
        $application = VisaApplication::create($validated);
        
        return redirect()->route('visas.show', $application)
            ->with('success', 'Demande de visa créée avec succès');
    }

    /**
     * Display the specified visa application
     */
    public function show(VisaApplication $visa): View
    {
        $visa->load(['citizen', 'consularPost', 'creator', 'reviewer', 'approver', 'department']);
        
        return view('visas.show', compact('visa'));
    }

    /**
     * Show the form for editing the specified visa application
     */
    public function edit(VisaApplication $visa): View
    {
        if (!in_array($visa->status, ['draft', 'additional_docs_required'])) {
            abort(403, 'Cette demande ne peut plus être modifiée');
        }
        
        $citizens = Citizen::where('is_active', true)->get();
        $consularPosts = ConsularPost::all();
        
        return view('visas.edit', compact('visa', 'citizens', 'consularPosts'));
    }

    /**
     * Update the specified visa application
     */
    public function update(Request $request, VisaApplication $visa): RedirectResponse
    {
        if (!in_array($visa->status, ['draft', 'additional_docs_required'])) {
            abort(403, 'Cette demande ne peut plus être modifiée');
        }
        
        $validated = $request->validate([
            'visa_type' => 'required|in:tourist,business,family,student,work,transit,medical,diplomatic,official,other',
            'visa_category' => 'required|in:short_stay,long_stay,multiple_entry',
            'duration_days' => 'nullable|integer|min:1|max:365',
            'intended_arrival_date' => 'required|date|after:today',
            'intended_departure_date' => 'nullable|date|after:intended_arrival_date',
            
            'applicant_first_name' => 'required|string|max:255',
            'applicant_last_name' => 'required|string|max:255',
            'applicant_maiden_name' => 'nullable|string|max:255',
            'applicant_birth_date' => 'required|date|before:today',
            'applicant_birth_place' => 'required|string|max:255',
            'applicant_nationality' => 'required|string|max:255',
            'applicant_gender' => 'required|in:M,F,Other',
            'applicant_passport_number' => 'required|string|max:255',
            'applicant_passport_issue_date' => 'required|date|before:today',
            'applicant_passport_expiry_date' => 'required|date|after:intended_arrival_date',
            'applicant_passport_issuing_authority' => 'required|string|max:255',
            
            'applicant_address' => 'required|string',
            'applicant_city' => 'required|string|max:255',
            'applicant_postal_code' => 'nullable|string|max:20',
            'applicant_country' => 'required|string|max:255',
            'applicant_phone' => 'required|string|max:20',
            'applicant_email' => 'required|email|max:255',
            
            'applicant_profession' => 'nullable|string|max:255',
            'applicant_employer' => 'nullable|string|max:255',
            'applicant_employer_address' => 'nullable|string',
            'applicant_employer_phone' => 'nullable|string|max:20',
            
            'destination_address' => 'nullable|string',
            'travel_purpose' => 'required|string|max:500',
            'estimated_expenses' => 'nullable|numeric|min:0',
            'financial_support' => 'nullable|in:self,sponsor,employer',
            
            'sponsor_name' => 'nullable|string|max:255',
            'sponsor_address' => 'nullable|string',
            'sponsor_phone' => 'nullable|string|max:20',
            'sponsor_email' => 'nullable|email|max:255',
            'sponsor_relationship' => 'nullable|string|max:255',
            
            'citizen_id' => 'nullable|exists:citizens,id',
            'consular_card_number' => 'nullable|string|max:255',
        ]);
        
        $visa->update($validated);
        
        return redirect()->route('visas.show', $visa)
            ->with('success', 'Demande de visa mise à jour avec succès');
    }

    /**
     * Remove the specified visa application
     */
    public function destroy(VisaApplication $visa): RedirectResponse
    {
        if ($visa->status !== 'draft') {
            abort(403, 'Seules les demandes en brouillon peuvent être supprimées');
        }
        
        $visa->delete();
        
        return redirect()->route('visas.index')
            ->with('success', 'Demande de visa supprimée avec succès');
    }

    /**
     * Review a visa application (AJAX)
     */
    public function review(Request $request, VisaApplication $visa): JsonResponse
    {
        try {
            $user = Auth::user();
            $notes = $request->input('notes');
            
            $visa->review($user, $notes);
            
            return response()->json([
                'success' => true,
                'message' => 'Demande mise en examen avec succès',
                'status' => $visa->status_display,
                'status_color' => $visa->status_color
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Approve a visa application (AJAX)
     */
    public function approve(Request $request, VisaApplication $visa): JsonResponse
    {
        try {
            $user = Auth::user();
            $reason = $request->input('reason');
            
            $visa->approve($user, $reason);
            
            return response()->json([
                'success' => true,
                'message' => 'Demande approuvée avec succès',
                'status' => $visa->status_display,
                'status_color' => $visa->status_color
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Reject a visa application (AJAX)
     */
    public function reject(Request $request, VisaApplication $visa): JsonResponse
    {
        try {
            $user = Auth::user();
            $reason = $request->input('reason', 'Aucune raison spécifiée');
            
            $visa->reject($user, $reason);
            
            return response()->json([
                'success' => true,
                'message' => 'Demande rejetée',
                'status' => $visa->status_display,
                'status_color' => $visa->status_color
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Schedule interview for visa application (AJAX)
     */
    public function scheduleInterview(Request $request, VisaApplication $visa): JsonResponse
    {
        try {
            $request->validate([
                'interview_date' => 'required|date|after:now',
                'notes' => 'nullable|string|max:1000'
            ]);
            
            $date = Carbon::parse($request->interview_date);
            $notes = $request->input('notes');
            
            $visa->scheduleInterview($date, $notes);
            
            return response()->json([
                'success' => true,
                'message' => 'Entretien programmé avec succès',
                'status' => $visa->status_display,
                'status_color' => $visa->status_color
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Issue visa (AJAX)
     */
    public function issue(Request $request, VisaApplication $visa): JsonResponse
    {
        try {
            $request->validate([
                'visa_number' => 'required|string|max:255',
                'visa_expiry_date' => 'required|date|after:now',
                'visa_entries' => 'required|integer|min:1|max:999'
            ]);
            
            $visaNumber = $request->visa_number;
            $expiryDate = Carbon::parse($request->visa_expiry_date);
            $entries = $request->visa_entries;
            
            $visa->issue($visaNumber, $expiryDate, $entries);
            
            return response()->json([
                'success' => true,
                'message' => 'Visa émis avec succès',
                'status' => $visa->status_display,
                'status_color' => $visa->status_color
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Collect visa (AJAX)
     */
    public function collect(Request $request, VisaApplication $visa): JsonResponse
    {
        try {
            $request->validate([
                'collected_by' => 'required|string|max:255',
                'notes' => 'nullable|string|max:1000'
            ]);
            
            $collectedBy = $request->collected_by;
            $notes = $request->input('notes');
            
            $visa->collect($collectedBy, $notes);
            
            return response()->json([
                'success' => true,
                'message' => 'Visa récupéré avec succès',
                'status' => $visa->status_display,
                'status_color' => $visa->status_color
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Show applications by visa type
     */
    public function byType(Request $request, string $type): View
    {
        $validTypes = ['tourist', 'business', 'family', 'student', 'work', 'transit', 'medical', 'diplomatic', 'official', 'other'];
        
        if (!in_array($type, $validTypes)) {
            abort(404);
        }
        
        $query = VisaApplication::byVisaType($type)
            ->with(['citizen', 'consularPost', 'creator'])
            ->orderBy('created_at', 'desc');
        
        // Filtres additionnels
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('application_number', 'like', "%{$search}%")
                  ->orWhere('applicant_first_name', 'like', "%{$search}%")
                  ->orWhere('applicant_last_name', 'like', "%{$search}%")
                  ->orWhere('applicant_passport_number', 'like', "%{$search}%");
            });
        }
        
        $applications = $query->paginate(20);
        
        return view('visas.by-type', compact('applications', 'type'));
    }
}
