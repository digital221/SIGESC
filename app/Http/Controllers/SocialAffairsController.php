<?php

namespace App\Http\Controllers;

use App\Models\SocialCase;
use App\Models\Citizen;
use App\Models\ConsularPost;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class SocialAffairsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_social_cases')->only(['index', 'show', 'dashboard']);
        $this->middleware('permission:create_social_cases')->only(['create', 'store']);
        $this->middleware('permission:edit_social_cases')->only(['edit', 'update']);
        $this->middleware('permission:delete_social_cases')->only(['destroy']);
        $this->middleware('permission:manage_social_cases')->only(['submit', 'startReview', 'approve', 'reject', 'complete']);
    }

    /**
     * Affichage de la liste des affaires sociales
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = SocialCase::with(['citizen', 'consularPost', 'assignedTo'])
                          ->orderBy('created_at', 'desc');

        // Filtres
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('case_type')) {
            $query->byType($request->case_type);
        }

        if ($request->filled('priority')) {
            $query->byPriority($request->priority);
        }

        if ($request->filled('assigned_to')) {
            $query->assignedTo($request->assigned_to);
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('consular_post_id')) {
            $query->where('consular_post_id', $request->consular_post_id);
        }

        $socialCases = $query->paginate(15);

        // Statistiques pour les cartes
        $stats = [
            'total' => SocialCase::count(),
            'pending' => SocialCase::pending()->count(),
            'urgent' => SocialCase::urgent()->count(),
            'overdue' => SocialCase::overdue()->count(),
            'completed_this_month' => SocialCase::byStatus('completed')
                                               ->whereMonth('resolution_date', now()->month)
                                               ->count(),
            'by_type' => SocialCase::select('case_type', DB::raw('count(*) as count'))
                                  ->groupBy('case_type')
                                  ->get()
                                  ->pluck('count', 'case_type'),
            'by_priority' => SocialCase::select('priority', DB::raw('count(*) as count'))
                                      ->groupBy('priority')
                                      ->get()
                                      ->pluck('count', 'priority')
        ];

        if ($request->ajax()) {
            return response()->json([
                'html' => view('content.social-affairs.partials.table', compact('socialCases'))->render(),
                'stats' => $stats
            ]);
        }

        $consularPosts = ConsularPost::all();
        $users = User::whereHas('roles', function($q) {
            $q->whereIn('name', ['admin', 'supervisor', 'employee']);
        })->get();

        return view('content.social-affairs.index', compact('socialCases', 'stats', 'consularPosts', 'users'));
    }

    /**
     * Affichage du formulaire de création
     */
    public function create(): View
    {
        $citizens = Citizen::orderBy('last_name')->get();
        $consularPosts = ConsularPost::all();
        $departments = Department::all();

        return view('content.social-affairs.create', compact('citizens', 'consularPosts', 'departments'));
    }

    /**
     * Enregistrement d'une nouvelle affaire sociale
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'citizen_id' => 'required|exists:citizens,id',
            'consular_post_id' => 'required|exists:consular_posts,id',
            'department_id' => 'nullable|exists:departments,id',
            'case_type' => 'required|in:assistance,repatriation,emergency_aid,social_support,medical_assistance,legal_aid,family_reunification,other',
            'priority' => 'required|in:low,medium,high,urgent',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'circumstances' => 'nullable|string',
            'contact_info' => 'nullable|array',
            'family_situation' => 'nullable|array',
            'amount_requested' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'assistance_details' => 'nullable|string',
            'documents_required' => 'nullable|array',
            'is_confidential' => 'boolean'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $socialCase = SocialCase::create($validator->validated());

            // Auto-assignation si pas d'assigné spécifique
            if (!$socialCase->assigned_to && $socialCase->priority === 'urgent') {
                $availableAgent = User::whereHas('roles', function($q) {
                    $q->where('name', 'supervisor');
                })->first();
                
                if ($availableAgent) {
                    $socialCase->update(['assigned_to' => $availableAgent->id]);
                }
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Affaire sociale créée avec succès',
                    'case_number' => $socialCase->case_number,
                    'redirect' => route('social-affairs.show', $socialCase)
                ]);
            }

            return redirect()->route('social-affairs.show', $socialCase)
                           ->with('success', 'Affaire sociale créée avec succès');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->ajax()) {
                return response()->json(['error' => 'Erreur lors de la création'], 500);
            }
            
            return back()->with('error', 'Erreur lors de la création')->withInput();
        }
    }

    /**
     * Affichage des détails d'une affaire sociale
     */
    public function show(SocialCase $socialCase): View
    {
        $socialCase->load(['citizen', 'consularPost', 'department', 'assignedTo', 'decidedBy']);
        
        return view('content.social-affairs.show', compact('socialCase'));
    }

    /**
     * Affichage du formulaire d'édition
     */
    public function edit(SocialCase $socialCase): View
    {
        $citizens = Citizen::orderBy('last_name')->get();
        $consularPosts = ConsularPost::all();
        $departments = Department::all();
        $users = User::whereHas('roles', function($q) {
            $q->whereIn('name', ['admin', 'supervisor', 'employee']);
        })->get();

        return view('content.social-affairs.edit', compact('socialCase', 'citizens', 'consularPosts', 'departments', 'users'));
    }

    /**
     * Mise à jour d'une affaire sociale
     */
    public function update(Request $request, SocialCase $socialCase): RedirectResponse|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'citizen_id' => 'required|exists:citizens,id',
            'consular_post_id' => 'required|exists:consular_posts,id',
            'department_id' => 'nullable|exists:departments,id',
            'assigned_to' => 'nullable|exists:users,id',
            'case_type' => 'required|in:assistance,repatriation,emergency_aid,social_support,medical_assistance,legal_aid,family_reunification,other',
            'priority' => 'required|in:low,medium,high,urgent',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'circumstances' => 'nullable|string',
            'contact_info' => 'nullable|array',
            'family_situation' => 'nullable|array',
            'amount_requested' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'assistance_details' => 'nullable|string',
            'documents_required' => 'nullable|array',
            'evaluation_notes' => 'nullable|string',
            'internal_notes' => 'nullable|string',
            'is_confidential' => 'boolean',
            'requires_follow_up' => 'boolean',
            'follow_up_date' => 'nullable|date|after:today'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        try {
            $socialCase->update($validator->validated());

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Affaire sociale mise à jour avec succès'
                ]);
            }

            return redirect()->route('social-affairs.show', $socialCase)
                           ->with('success', 'Affaire sociale mise à jour avec succès');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Erreur lors de la mise à jour'], 500);
            }
            
            return back()->with('error', 'Erreur lors de la mise à jour')->withInput();
        }
    }

    /**
     * Suppression d'une affaire sociale
     */
    public function destroy(SocialCase $socialCase): RedirectResponse|JsonResponse
    {
        try {
            $socialCase->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Affaire sociale supprimée avec succès'
                ]);
            }

            return redirect()->route('social-affairs.index')
                           ->with('success', 'Affaire sociale supprimée avec succès');

        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json(['error' => 'Erreur lors de la suppression'], 500);
            }
            
            return back()->with('error', 'Erreur lors de la suppression');
        }
    }

    /**
     * Soumission d'une affaire sociale
     */
    public function submit(Request $request, SocialCase $socialCase): JsonResponse
    {
        try {
            if ($socialCase->submit()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Affaire sociale soumise avec succès',
                    'status' => $socialCase->status_display,
                    'status_color' => $socialCase->status_color
                ]);
            }

            return response()->json(['error' => 'Impossible de soumettre cette affaire sociale'], 400);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors de la soumission'], 500);
        }
    }

    /**
     * Démarrage de l'examen d'une affaire sociale
     */
    public function startReview(Request $request, SocialCase $socialCase): JsonResponse
    {
        try {
            $reviewer = $request->filled('reviewer_id') 
                       ? User::find($request->reviewer_id) 
                       : Auth::user();

            if ($socialCase->startReview($reviewer)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Examen démarré avec succès',
                    'status' => $socialCase->status_display,
                    'status_color' => $socialCase->status_color,
                    'assigned_to' => $socialCase->assignedTo->name ?? null
                ]);
            }

            return response()->json(['error' => 'Impossible de démarrer l\'examen'], 400);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors du démarrage de l\'examen'], 500);
        }
    }

    /**
     * Approbation d'une affaire sociale
     */
    public function approve(Request $request, SocialCase $socialCase): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'amount_approved' => 'nullable|numeric|min:0',
            'approval_conditions' => 'nullable|string',
            'evaluation_notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            if ($socialCase->approve(Auth::user(), $validator->validated())) {
                return response()->json([
                    'success' => true,
                    'message' => 'Affaire sociale approuvée avec succès',
                    'status' => $socialCase->status_display,
                    'status_color' => $socialCase->status_color,
                    'decided_by' => $socialCase->decidedBy->name ?? null,
                    'decision_date' => $socialCase->decision_date?->format('d/m/Y H:i')
                ]);
            }

            return response()->json(['error' => 'Impossible d\'approuver cette affaire sociale'], 400);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors de l\'approbation'], 500);
        }
    }

    /**
     * Rejet d'une affaire sociale
     */
    public function reject(Request $request, SocialCase $socialCase): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            if ($socialCase->reject(Auth::user(), $request->rejection_reason)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Affaire sociale rejetée',
                    'status' => $socialCase->status_display,
                    'status_color' => $socialCase->status_color,
                    'decided_by' => $socialCase->decidedBy->name ?? null,
                    'decision_date' => $socialCase->decision_date?->format('d/m/Y H:i')
                ]);
            }

            return response()->json(['error' => 'Impossible de rejeter cette affaire sociale'], 400);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors du rejet'], 500);
        }
    }

    /**
     * Finalisation d'une affaire sociale
     */
    public function complete(Request $request, SocialCase $socialCase): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'action_taken' => 'required|string',
            'resolution_notes' => 'nullable|string',
            'satisfaction_rating' => 'nullable|integer|min:1|max:5',
            'feedback' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            if ($socialCase->complete($validator->validated())) {
                return response()->json([
                    'success' => true,
                    'message' => 'Affaire sociale finalisée avec succès',
                    'status' => $socialCase->status_display,
                    'status_color' => $socialCase->status_color,
                    'resolution_date' => $socialCase->resolution_date?->format('d/m/Y H:i')
                ]);
            }

            return response()->json(['error' => 'Impossible de finaliser cette affaire sociale'], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la finalisation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Annuler un cas social
     */
    public function cancel(SocialCase $socialCase): JsonResponse
    {
        try {
            $this->authorize('manage', $socialCase);
            
            $validated = request()->validate([
                'cancellation_reason' => 'required|string|max:1000'
            ]);
            
            DB::transaction(function () use ($socialCase, $validated) {
                $socialCase->cancel($validated['cancellation_reason']);
            });
            
            return response()->json([
                'success' => true,
                'message' => 'Cas annulé avec succès'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de l\'annulation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload d'un document
     */
    public function uploadDocument(SocialCase $socialCase): JsonResponse
    {
        try {
            $this->authorize('edit', $socialCase);
            
            $validated = request()->validate([
                'document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240'
            ]);
            
            $file = $validated['document'];
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('social-cases/' . $socialCase->id, $filename, 'public');
            
            // Ajouter le document à la liste existante
            $documents = $socialCase->supporting_documents ?? [];
            $documents[] = [
                'name' => $file->getClientOriginalName(),
                'path' => $path,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'uploaded_at' => now()->toISOString()
            ];
            
            $socialCase->update(['supporting_documents' => $documents]);
            
            return response()->json([
                'success' => true,
                'message' => 'Document uploadé avec succès',
                'document' => $documents[count($documents) - 1]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de l\'upload: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Supprimer un document
     */
    public function removeDocument(SocialCase $socialCase, int $index): JsonResponse
    {
        try {
            $this->authorize('edit', $socialCase);
            
            $documents = $socialCase->supporting_documents ?? [];
            
            if (!isset($documents[$index])) {
                return response()->json([
                    'success' => false,
                    'error' => 'Document non trouvé'
                ], 404);
            }
            
            // Supprimer le fichier du stockage
            if (isset($documents[$index]['path'])) {
                Storage::disk('public')->delete($documents[$index]['path']);
            }
            
            // Supprimer de la liste
            unset($documents[$index]);
            $documents = array_values($documents); // Réindexer
            
            $socialCase->update(['supporting_documents' => $documents]);
            
            return response()->json([
                'success' => true,
                'message' => 'Document supprimé avec succès'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export Excel
     */
    public function exportExcel(): Response
    {
        $this->authorize('view_social_cases');
        
        $query = SocialCase::with(['citizen', 'consularPost', 'assignedTo'])
                          ->orderBy('created_at', 'desc');
        
        // Appliquer les filtres de la requête
        $this->applyFilters($query, request());
        
        $socialCases = $query->get();
        
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="affaires_sociales_' . date('Y-m-d') . '.xlsx"'
        ];
        
        // Ici vous pouvez utiliser une librairie comme PhpSpreadsheet
        // Pour l'instant, on retourne un CSV
        $csv = "Numéro,Citoyen,Type,Statut,Priorité,Montant demandé,Créé le\n";
        
        foreach ($socialCases as $case) {
            $csv .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s\n",
                $case->case_number,
                $case->citizen->first_name . ' ' . $case->citizen->last_name,
                $case->case_type_display,
                $case->status_display,
                $case->priority_display,
                $case->amount_requested ?? 'N/A',
                $case->created_at->format('d/m/Y')
            );
        }
        
        return response($csv, 200, $headers);
    }

    /**
     * Export PDF
     */
    public function exportPdf(): Response
    {
        $this->authorize('view_social_cases');
        
        $query = SocialCase::with(['citizen', 'consularPost', 'assignedTo'])
                          ->orderBy('created_at', 'desc');
        
        // Appliquer les filtres de la requête
        $this->applyFilters($query, request());
        
        $socialCases = $query->get();
        
        // Générer le HTML pour le PDF
        $html = view('content.social-affairs.exports.pdf', compact('socialCases'))->render();
        
        // Ici vous pouvez utiliser une librairie comme DomPDF
        // Pour l'instant, on retourne le HTML
        $headers = [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="affaires_sociales_' . date('Y-m-d') . '.pdf"'
        ];
        
        return response($html, 200, $headers);
    }

    /**
     * Dashboard des affaires sociales
     */
    public function dashboard(): View
    {
        $stats = [
            'total_cases' => SocialCase::count(),
            'pending_cases' => SocialCase::pending()->count(),
            'urgent_cases' => SocialCase::urgent()->count(),
            'overdue_cases' => SocialCase::overdue()->count(),
            'completed_this_month' => SocialCase::byStatus('completed')
                                               ->whereMonth('resolution_date', now()->month)
                                               ->count(),
            'total_amount_requested' => SocialCase::sum('amount_requested'),
            'total_amount_approved' => SocialCase::whereNotNull('amount_approved')->sum('amount_approved'),
            'avg_resolution_time' => SocialCase::byStatus('completed')
                                              ->selectRaw('AVG(DATEDIFF(resolution_date, created_at)) as avg_days')
                                              ->value('avg_days') ?? 0
        ];

        // Données pour les graphiques
        $chartData = [
            'by_type' => SocialCase::select('case_type', DB::raw('count(*) as count'))
                                  ->groupBy('case_type')
                                  ->get(),
            'by_status' => SocialCase::select('status', DB::raw('count(*) as count'))
                                    ->groupBy('status')
                                    ->get(),
            'monthly_evolution' => SocialCase::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
                                            ->whereYear('created_at', now()->year)
                                            ->groupBy('month')
                                            ->orderBy('month')
                                            ->get(),
            'priority_distribution' => SocialCase::select('priority', DB::raw('count(*) as count'))
                                                 ->groupBy('priority')
                                                 ->get()
        ];

        // Affaires récentes nécessitant une attention
        $recentCases = SocialCase::with(['citizen', 'assignedTo'])
                                ->whereIn('status', ['submitted', 'under_review'])
                                ->orderBy('priority', 'desc')
                                ->orderBy('created_at', 'asc')
                                ->limit(10)
                                ->get();

        return view('content.social-affairs.dashboard', compact('stats', 'chartData', 'recentCases'));
    }

    /**
     * Filtrage par type d'affaire sociale
     */
    public function byType(Request $request, string $type): View
    {
        $socialCases = SocialCase::with(['citizen', 'consularPost', 'assignedTo'])
                                ->byType($type)
                                ->orderBy('created_at', 'desc')
                                ->paginate(15);

        $stats = [
            'total' => SocialCase::byType($type)->count(),
            'pending' => SocialCase::byType($type)->pending()->count(),
            'completed' => SocialCase::byType($type)->byStatus('completed')->count(),
            'avg_amount' => SocialCase::byType($type)->avg('amount_requested') ?? 0
        ];

        $typeDisplay = (new SocialCase(['case_type' => $type]))->case_type_display;

        return view('content.social-affairs.by-type', compact('socialCases', 'stats', 'type', 'typeDisplay'));
    }
}
