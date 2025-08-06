<?php

namespace App\Http\Controllers;

use App\Models\Legalization;
use App\Models\Department;
use App\Models\ConsularPost;
use App\Models\User;
use App\Services\TranslationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class LegalizationController extends Controller
{
    protected TranslationService $translationService;

    /**
     * Constructor - Apply permissions middleware and inject dependencies
     */
    public function __construct(TranslationService $translationService)
    {
        $this->translationService = $translationService;
        
        // Apply permissions middleware
        $this->middleware('permission:view_legalizations')->only(['index', 'show', 'byType', 'dashboard']);
        $this->middleware('permission:create_legalizations')->only(['create', 'store']);
        $this->middleware('permission:edit_legalizations')->only(['edit', 'update']);
        $this->middleware('permission:delete_legalizations')->only(['destroy']);
        $this->middleware('permission:manage_legalizations')->only([
            'receiveDocument', 'startReview', 'startTranslation', 'readyForLegalization',
            'legalize', 'readyForCollection', 'complete', 'reject', 'cancel'
        ]);
    }

    /**
     * Display a listing of legalization applications
     */
    public function index(Request $request): View
    {
        $query = Legalization::with(['consularPost', 'department', 'creator', 'assignedUser']);

        // Apply filters
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('legalization_type')) {
            $query->byLegalizationType($request->legalization_type);
        }

        if ($request->filled('document_category')) {
            $query->byDocumentCategory($request->document_category);
        }

        if ($request->filled('consular_post_id')) {
            $query->byConsularPost($request->consular_post_id);
        }

        if ($request->filled('urgent_only')) {
            $query->urgent();
        }

        // Sort by creation date (newest first)
        $query->orderBy('created_at', 'desc');

        $legalizations = $query->paginate(15);

        // Statistics
        $stats = [
            'total' => Legalization::count(),
            'pending' => Legalization::pending()->count(),
            'completed' => Legalization::completed()->count(),
            'rejected' => Legalization::rejected()->count(),
            'urgent' => Legalization::urgent()->count()
        ];

        // Statistics by type
        $typeStats = Legalization::selectRaw('legalization_type, count(*) as count')
            ->groupBy('legalization_type')
            ->pluck('count', 'legalization_type')
            ->toArray();

        // Get filter options
        $consularPosts = ConsularPost::all();
        $departments = Department::all();

        return view('legalizations.index', compact(
            'legalizations',
            'stats',
            'typeStats',
            'consularPosts',
            'departments'
        ));
    }

    /**
     * Display the legalization dashboard with advanced analytics
     */
    public function dashboard(Request $request)
    {
        // Statistiques principales
        $stats = $this->getDashboardStats($request);
        
        // Données pour les graphiques
        $charts_data = $this->getChartsData($request);
        
        // Demandes récentes
        $recent_legalizations = Legalization::with(['consularPost'])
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
        
        return view('legalizations.dashboard', compact('stats', 'charts_data', 'recent_legalizations'));
    }

    /**
     * Get dashboard statistics with filters
     */
    private function getDashboardStats(Request $request)
    {
        $query = Legalization::query();
        
        // Appliquer les filtres
        $this->applyDashboardFilters($query, $request);
        
        $total = $query->count();
        $apostilles = (clone $query)->where('legalization_type', 'apostille')->count();
        $consular = (clone $query)->where('legalization_type', 'consular_legalization')->count();
        $authentications = (clone $query)->where('legalization_type', 'authentication')->count();
        
        // Statistiques par type
        $by_type = [
            'apostille' => $apostilles,
            'consular_legalization' => $consular,
            'authentication' => $authentications,
            'certification' => (clone $query)->where('legalization_type', 'certification')->count()
        ];
        
        // Statistiques par statut
        $draft = (clone $query)->where('status', 'draft')->count();
        $submitted = (clone $query)->where('status', 'submitted')->count();
        $document_received = (clone $query)->where('status', 'document_received')->count();
        $under_review = (clone $query)->where('status', 'under_review')->count();
        $legalized = (clone $query)->where('status', 'legalized')->count();
        $completed = (clone $query)->where('status', 'completed')->count();
        
        // Calcul du taux de croissance
        $current_month = Legalization::whereMonth('created_at', now()->month)->count();
        $last_month = Legalization::whereMonth('created_at', now()->subMonth()->month)->count();
        $growth_percentage = $last_month > 0 ? round((($current_month - $last_month) / $last_month) * 100, 1) : 0;
        
        // Délai moyen de traitement
        $avg_processing_time = Legalization::whereNotNull('completed_at')
            ->selectRaw('AVG(DATEDIFF(completed_at, created_at)) as avg_days')
            ->value('avg_days') ?? 0;
        
        // Revenus totaux
        $total_revenue = (clone $query)->sum('total_amount') ?? 0;
        
        return [
            'total' => $total,
            'apostilles' => $apostilles,
            'consular' => $consular,
            'authentications' => $authentications,
            'by_type' => $by_type,
            'draft' => $draft,
            'submitted' => $submitted,
            'document_received' => $document_received,
            'under_review' => $under_review,
            'legalized' => $legalized,
            'completed' => $completed,
            'growth_percentage' => $growth_percentage,
            'avg_processing_time' => round($avg_processing_time, 1),
            'monthly_target' => 30,
            'monthly_achieved' => $current_month,
            'urgent_requests' => (clone $query)->where('is_urgent', true)->count(),
            'on_time_percentage' => 88,
            'monthly_revenue' => Legalization::whereMonth('created_at', now()->month)->sum('total_amount') ?? 0,
            'last_month_revenue' => Legalization::whereMonth('created_at', now()->subMonth()->month)->sum('total_amount') ?? 0,
            'yearly_revenue' => Legalization::whereYear('created_at', now()->year)->sum('total_amount') ?? 0,
            'revenue_growth' => 15.2,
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
            $count = Legalization::whereYear('created_at', $date->year)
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
            $query->where('legalization_type', $request->type);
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
                  ->orWhere('document_title', 'like', "%{$search}%");
            });
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $consularPosts = ConsularPost::all();
        $departments = Department::all();
        
        return view('legalizations.create', compact('consularPosts', 'departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'legalization_type' => 'required|in:apostille,consular_legalization,authentication,certification,translation_certification',
            'document_category' => 'required|in:civil_status,educational,commercial,judicial,administrative,medical,other',
            'applicant_first_name' => 'required|string|max:255',
            'applicant_last_name' => 'required|string|max:255',
            'applicant_birth_date' => 'nullable|date|before:today',
            'applicant_birth_place' => 'nullable|string|max:255',
            'applicant_nationality' => 'nullable|string|max:255',
            'applicant_gender' => 'nullable|in:M,F',
            'applicant_id_number' => 'nullable|string|max:255',
            'applicant_passport_number' => 'nullable|string|max:255',
            'applicant_address' => 'required|string',
            'applicant_city' => 'required|string|max:255',
            'applicant_country' => 'required|string|max:255',
            'applicant_postal_code' => 'nullable|string|max:20',
            'applicant_phone' => 'required|string|max:20',
            'applicant_email' => 'required|email|max:255',
            'document_title' => 'required|string|max:255',
            'document_description' => 'nullable|string',
            'document_issuing_authority' => 'nullable|string|max:255',
            'document_issue_date' => 'nullable|date',
            'document_language' => 'required|string|max:255',
            'translation_required' => 'boolean',
            'translation_target_language' => 'nullable|required_if:translation_required,true|string|max:255',
            'number_of_copies' => 'required|integer|min:1|max:10',
            'intended_use' => 'required|string|max:255',
            'destination_country' => 'required|string|max:255',
            'additional_notes' => 'nullable|string',
            'is_urgent' => 'boolean',
            'priority_level' => 'required|in:normal,high,urgent',
            'requested_completion_date' => 'nullable|date|after:today',
            'department_id' => 'required|exists:departments,id',
            'consular_post_id' => 'required|exists:consular_posts,id',
            'base_fee' => 'nullable|numeric|min:0',
            'translation_fee' => 'nullable|numeric|min:0',
            'urgency_fee' => 'nullable|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        $data['created_by'] = Auth::id();
        $data['primary_language'] = Auth::user()->getEffectiveLanguage();
        $data['status'] = 'draft';
        
        // Calculate total amount
        $data['total_amount'] = ($data['base_fee'] ?? 0) + 
                               ($data['translation_fee'] ?? 0) + 
                               ($data['urgency_fee'] ?? 0);

        $legalization = Legalization::create($data);

        return redirect()->route('legalizations.show', $legalization)
            ->with('success', 'Demande de légalisation créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Legalization $legalization): View
    {
        $legalization->load(['consularPost', 'department', 'creator', 'assignedUser', 'reviewer', 'legalizer']);
        
        return view('legalizations.show', compact('legalization'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Legalization $legalization): View
    {
        // Only allow editing of draft and submitted applications
        if (!in_array($legalization->status, ['draft', 'submitted'])) {
            abort(403, 'Cette demande ne peut plus être modifiée.');
        }

        $consularPosts = ConsularPost::all();
        $departments = Department::all();
        
        return view('legalizations.edit', compact('legalization', 'consularPosts', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Legalization $legalization): RedirectResponse
    {
        // Only allow editing of draft and submitted applications
        if (!in_array($legalization->status, ['draft', 'submitted'])) {
            return redirect()->back()->with('error', 'Cette demande ne peut plus être modifiée.');
        }

        $validator = Validator::make($request->all(), [
            'legalization_type' => 'required|in:apostille,consular_legalization,authentication,certification,translation_certification',
            'document_category' => 'required|in:civil_status,educational,commercial,judicial,administrative,medical,other',
            'applicant_first_name' => 'required|string|max:255',
            'applicant_last_name' => 'required|string|max:255',
            'applicant_birth_date' => 'nullable|date|before:today',
            'applicant_birth_place' => 'nullable|string|max:255',
            'applicant_nationality' => 'nullable|string|max:255',
            'applicant_gender' => 'nullable|in:M,F',
            'applicant_id_number' => 'nullable|string|max:255',
            'applicant_passport_number' => 'nullable|string|max:255',
            'applicant_address' => 'required|string',
            'applicant_city' => 'required|string|max:255',
            'applicant_country' => 'required|string|max:255',
            'applicant_postal_code' => 'nullable|string|max:20',
            'applicant_phone' => 'required|string|max:20',
            'applicant_email' => 'required|email|max:255',
            'document_title' => 'required|string|max:255',
            'document_description' => 'nullable|string',
            'document_issuing_authority' => 'nullable|string|max:255',
            'document_issue_date' => 'nullable|date',
            'document_language' => 'required|string|max:255',
            'translation_required' => 'boolean',
            'translation_target_language' => 'nullable|required_if:translation_required,true|string|max:255',
            'number_of_copies' => 'required|integer|min:1|max:10',
            'intended_use' => 'required|string|max:255',
            'destination_country' => 'required|string|max:255',
            'additional_notes' => 'nullable|string',
            'is_urgent' => 'boolean',
            'priority_level' => 'required|in:normal,high,urgent',
            'requested_completion_date' => 'nullable|date|after:today',
            'base_fee' => 'nullable|numeric|min:0',
            'translation_fee' => 'nullable|numeric|min:0',
            'urgency_fee' => 'nullable|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        
        // Calculate total amount
        $data['total_amount'] = ($data['base_fee'] ?? 0) + 
                               ($data['translation_fee'] ?? 0) + 
                               ($data['urgency_fee'] ?? 0);

        $legalization->update($data);

        return redirect()->route('legalizations.show', $legalization)
            ->with('success', 'Demande de légalisation mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Legalization $legalization): RedirectResponse
    {
        // Only allow deletion of draft applications
        if ($legalization->status !== 'draft') {
            return redirect()->back()->with('error', 'Seules les demandes en brouillon peuvent être supprimées.');
        }

        $legalization->delete();

        return redirect()->route('legalizations.index')
            ->with('success', 'Demande de légalisation supprimée avec succès.');
    }

    /**
     * Filter legalizations by type
     */
    public function byType(Request $request, string $type): View
    {
        $query = Legalization::with(['consularPost', 'department', 'creator', 'assignedUser'])
            ->byLegalizationType($type);

        // Apply additional filters
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('consular_post_id')) {
            $query->byConsularPost($request->consular_post_id);
        }

        $query->orderBy('created_at', 'desc');
        $legalizations = $query->paginate(15);

        // Statistics for this type
        $stats = [
            'total' => Legalization::byLegalizationType($type)->count(),
            'pending' => Legalization::byLegalizationType($type)->pending()->count(),
            'completed' => Legalization::byLegalizationType($type)->completed()->count(),
            'rejected' => Legalization::byLegalizationType($type)->rejected()->count()
        ];

        $consularPosts = ConsularPost::all();
        $legalizationType = $type;

        return view('legalizations.by-type', compact(
            'legalizations',
            'stats',
            'consularPosts',
            'legalizationType'
        ));
    }

    // AJAX Workflow Methods

    /**
     * Submit legalization application
     */
    public function submit(Legalization $legalization): JsonResponse
    {
        if ($legalization->submit()) {
            return response()->json([
                'success' => true,
                'message' => 'Demande soumise avec succès',
                'status' => $legalization->status,
                'status_display' => $legalization->status_display,
                'status_color' => $legalization->status_color
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible de soumettre cette demande'
        ], 400);
    }

    /**
     * Receive document
     */
    public function receiveDocument(Legalization $legalization): JsonResponse
    {
        if ($legalization->receiveDocument()) {
            return response()->json([
                'success' => true,
                'message' => 'Document reçu avec succès',
                'status' => $legalization->status,
                'status_display' => $legalization->status_display,
                'status_color' => $legalization->status_color
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible de marquer le document comme reçu'
        ], 400);
    }

    /**
     * Start review process
     */
    public function startReview(Request $request, Legalization $legalization): JsonResponse
    {
        $request->validate([
            'review_notes' => 'nullable|string'
        ]);

        if ($legalization->startReview(Auth::user())) {
            if ($request->filled('review_notes')) {
                $legalization->update(['review_notes' => $request->review_notes]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Examen commencé avec succès',
                'status' => $legalization->status,
                'status_display' => $legalization->status_display,
                'status_color' => $legalization->status_color
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible de commencer l\'examen'
        ], 400);
    }

    /**
     * Start translation process
     */
    public function startTranslation(Legalization $legalization): JsonResponse
    {
        if ($legalization->startTranslation()) {
            return response()->json([
                'success' => true,
                'message' => 'Traduction commencée avec succès',
                'status' => $legalization->status,
                'status_display' => $legalization->status_display,
                'status_color' => $legalization->status_color
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible de commencer la traduction'
        ], 400);
    }

    /**
     * Mark as ready for legalization
     */
    public function readyForLegalization(Legalization $legalization): JsonResponse
    {
        if ($legalization->readyForLegalization()) {
            return response()->json([
                'success' => true,
                'message' => 'Marqué comme prêt pour légalisation',
                'status' => $legalization->status,
                'status_display' => $legalization->status_display,
                'status_color' => $legalization->status_color
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible de marquer comme prêt pour légalisation'
        ], 400);
    }

    /**
     * Legalize document
     */
    public function legalize(Request $request, Legalization $legalization): JsonResponse
    {
        $request->validate([
            'legalization_reference' => 'nullable|string|max:255'
        ]);

        if ($legalization->legalize(Auth::user(), $request->legalization_reference)) {
            return response()->json([
                'success' => true,
                'message' => 'Document légalisé avec succès',
                'status' => $legalization->status,
                'status_display' => $legalization->status_display,
                'status_color' => $legalization->status_color
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible de légaliser le document'
        ], 400);
    }

    /**
     * Mark as ready for collection
     */
    public function readyForCollection(Legalization $legalization): JsonResponse
    {
        if ($legalization->readyForCollection()) {
            return response()->json([
                'success' => true,
                'message' => 'Marqué comme prêt pour collecte',
                'status' => $legalization->status,
                'status_display' => $legalization->status_display,
                'status_color' => $legalization->status_color
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible de marquer comme prêt pour collecte'
        ], 400);
    }

    /**
     * Complete legalization process
     */
    public function complete(Legalization $legalization): JsonResponse
    {
        if ($legalization->complete()) {
            return response()->json([
                'success' => true,
                'message' => 'Processus de légalisation terminé avec succès',
                'status' => $legalization->status,
                'status_display' => $legalization->status_display,
                'status_color' => $legalization->status_color
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible de terminer le processus'
        ], 400);
    }

    /**
     * Reject legalization application
     */
    public function reject(Request $request, Legalization $legalization): JsonResponse
    {
        $request->validate([
            'rejection_reason' => 'required|string'
        ]);

        if ($legalization->reject($request->rejection_reason)) {
            return response()->json([
                'success' => true,
                'message' => 'Demande rejetée avec succès',
                'status' => $legalization->status,
                'status_display' => $legalization->status_display,
                'status_color' => $legalization->status_color
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible de rejeter cette demande'
        ], 400);
    }

    /**
     * Cancel legalization application
     */
    public function cancel(Legalization $legalization): JsonResponse
    {
        if ($legalization->cancel()) {
            return response()->json([
                'success' => true,
                'message' => 'Demande annulée avec succès',
                'status' => $legalization->status,
                'status_display' => $legalization->status_display,
                'status_color' => $legalization->status_color
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Impossible d\'annuler cette demande'
        ], 400);
    }
}
