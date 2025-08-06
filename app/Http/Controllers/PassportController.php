<?php

namespace App\Http\Controllers;

use App\Models\Passport;
use App\Models\Citizen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PassportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_passports')->only(['index', 'show', 'dashboard']);
        $this->middleware('permission:create_passports')->only(['create', 'store']);
        $this->middleware('permission:edit_passports')->only(['edit', 'update']);
        $this->middleware('permission:delete_passports')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Passport::with(['citizen', 'user'])
                        ->orderBy('created_at', 'desc');

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('document_type')) {
            $query->where('document_type', $request->document_type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('passport_number', 'like', "%{$search}%")
                  ->orWhere('application_number', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        if ($request->ajax()) {
            $passports = $query->paginate(10);
            return response()->json([
                'data' => $passports->items(),
                'pagination' => [
                    'current_page' => $passports->currentPage(),
                    'last_page' => $passports->lastPage(),
                    'total' => $passports->total()
                ]
            ]);
        }

        $passports = $query->paginate(15);
        $stats = $this->getStats();

        return view('passports.index', compact('passports', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $citizens = Citizen::orderBy('first_name')->get();
        return view('passports.create', compact('citizens'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'citizen_id' => 'required|exists:citizens,id',
            'document_type' => 'required|in:passport,national_id',
            'request_type' => 'required|in:new,renewal,replacement,correction',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'birth_place' => 'required|string|max:255',
            'gender' => 'required|in:M,F',
            'current_address' => 'required|string',
            'current_city' => 'required|string|max:255',
            'current_country' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'is_urgent' => 'boolean',
            'documents.*' => 'file|mimes:pdf,jpg,jpeg,png|max:10240'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $passport = new Passport($request->all());
            $passport->application_number = Passport::generateApplicationNumber();
            $passport->user_id = Auth::id();
            $passport->created_by_type = 'App\\Models\\User';
            $passport->created_by_id = Auth::id();
            
            // Calculer les frais
            $passport->calculateFees();
            
            // Gérer les documents
            if ($request->hasFile('documents')) {
                $documents = [];
                foreach ($request->file('documents') as $file) {
                    $path = $file->store('passports/documents', 'public');
                    $documents[] = [
                        'name' => $file->getClientOriginalName(),
                        'path' => $path,
                        'size' => $file->getSize(),
                        'type' => $file->getClientMimeType()
                    ];
                }
                $passport->documents = $documents;
            }
            
            $passport->save();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Demande de ' . $passport->document_type_label . ' créée avec succès.',
                    'passport' => $passport->load(['citizen', 'user'])
                ]);
            }

            return redirect()->route('passports.show', $passport)
                           ->with('success', 'Demande créée avec succès.');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la création: ' . $e->getMessage()
                ], 500);
            }

            return back()->withErrors(['error' => 'Erreur lors de la création.'])
                        ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Passport $passport)
    {
        $passport->load(['citizen', 'user', 'createdBy']);
        return view('passports.show', compact('passport'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Passport $passport)
    {
        $citizens = Citizen::orderBy('first_name')->get();
        return view('passports.edit', compact('passport', 'citizens'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Passport $passport)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'birth_place' => 'required|string|max:255',
            'gender' => 'required|in:M,F',
            'current_address' => 'required|string',
            'current_city' => 'required|string|max:255',
            'current_country' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $passport->update($request->all());
            return redirect()->route('passports.show', $passport)
                           ->with('success', 'Demande mise à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de la mise à jour.'])
                        ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Passport $passport)
    {
        try {
            // Vérifier si le passeport peut être supprimé
            if (in_array($passport->status, ['approved', 'printed', 'collected'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Impossible de supprimer un passeport déjà traité.'
                ], 400);
            }

            // Supprimer les documents associés
            if ($passport->documents) {
                foreach ($passport->documents as $document) {
                    if (Storage::exists($document)) {
                        Storage::delete($document);
                    }
                }
            }

            $passport->delete();

            return response()->json([
                'success' => true,
                'message' => 'Demande supprimée avec succès.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Dashboard avancé des passeports et cartes d'identité
     */
    public function dashboard(Request $request)
    {
        // Statistiques générales avancées
        $stats = [
            'total_applications' => Passport::count(),
            'pending_applications' => Passport::where('status', 'pending')->count(),
            'approved_applications' => Passport::where('status', 'approved')->count(),
            'rejected_applications' => Passport::where('status', 'rejected')->count(),
            'collected_applications' => Passport::where('status', 'collected')->count(),
            'urgent_applications' => Passport::where('is_urgent', true)->count(),
            'passports_count' => Passport::where('document_type', 'passport')->count(),
            'national_ids_count' => Passport::where('document_type', 'national_id')->count(),
            'total_revenue' => Passport::sum('total_amount') ?: 0,
            'monthly_revenue' => Passport::whereMonth('created_at', now()->month)
                                       ->whereYear('created_at', now()->year)
                                       ->sum('total_amount') ?: 0,
            'avg_processing_days' => $this->getAverageProcessingDays(),
            'completion_rate' => $this->getCompletionRate(),
            'urgent_pending' => Passport::where('is_urgent', true)
                                      ->where('status', 'pending')
                                      ->count(),
            'overdue_applications' => $this->getOverdueApplications()
        ];

        // Données pour les graphiques
        $chartData = [
            // Évolution mensuelle des demandes
            'monthly_evolution' => $this->getMonthlyEvolutionData(),
            // Répartition par statut
            'status_distribution' => $this->getStatusDistributionData(),
            // Répartition par type de document
            'document_type_distribution' => $this->getDocumentTypeDistributionData(),
            // Répartition par type de demande
            'request_type_distribution' => $this->getRequestTypeDistributionData(),
            // Évolution des revenus
            'revenue_evolution' => $this->getRevenueEvolutionData(),
            // Performance par agent
            'agent_performance' => $this->getAgentPerformanceData()
        ];

        // Applications récentes nécessitant une attention
        $recentApplications = Passport::with(['citizen', 'user'])
                                    ->whereIn('status', ['pending', 'under_review'])
                                    ->orderBy('is_urgent', 'desc')
                                    ->orderBy('created_at', 'asc')
                                    ->limit(10)
                                    ->get();

        // Applications urgentes
        $urgentApplications = Passport::with(['citizen', 'user'])
                                    ->where('is_urgent', true)
                                    ->whereNotIn('status', ['collected', 'rejected'])
                                    ->orderBy('created_at', 'asc')
                                    ->limit(5)
                                    ->get();

        // Applications en retard
        $overdueApplications = Passport::with(['citizen', 'user'])
                                     ->where('created_at', '<', now()->subDays(15))
                                     ->whereNotIn('status', ['collected', 'rejected'])
                                     ->orderBy('created_at', 'asc')
                                     ->limit(5)
                                     ->get();

        // Filtres appliqués
        $filters = [
            'period' => $request->get('period', 30),
            'document_type' => $request->get('document_type'),
            'status' => $request->get('status'),
            'agent_id' => $request->get('agent_id')
        ];

        // Appliquer les filtres aux données si nécessaire
        if ($request->filled('period') || $request->filled('document_type') || $request->filled('status')) {
            $filteredStats = $this->getFilteredStats($filters);
            $stats = array_merge($stats, $filteredStats);
        }

        return view('passports.dashboard', compact(
            'stats', 
            'chartData', 
            'recentApplications', 
            'urgentApplications', 
            'overdueApplications',
            'filters'
        ));
    }

    /**
     * Workflow actions
     */
    public function submit(Request $request, Passport $passport)
    {
        if ($passport->status !== 'draft') {
            return response()->json([
                'success' => false,
                'message' => 'Cette demande ne peut pas être soumise.'
            ], 400);
        }

        $passport->submit();

        return response()->json([
            'success' => true,
            'message' => 'Demande soumise avec succès.',
            'passport' => $passport->fresh()
        ]);
    }

    public function approve(Request $request, Passport $passport)
    {
        if (!in_array($passport->status, ['submitted', 'under_review'])) {
            return response()->json([
                'success' => false,
                'message' => 'Cette demande ne peut pas être approuvée.'
            ], 400);
        }

        // Générer le numéro de passeport si pas encore fait
        if (!$passport->passport_number) {
            $passport->passport_number = Passport::generatePassportNumber();
        }

        // Définir les dates d'émission et d'expiration
        $passport->issue_date = now();
        $passport->expiry_date = now()->addYears(10); // Passeport valide 10 ans

        $passport->approve(Auth::id());

        return response()->json([
            'success' => true,
            'message' => 'Demande approuvée avec succès.',
            'passport' => $passport->fresh()
        ]);
    }

    public function reject(Request $request, Passport $passport)
    {
        $request->validate([
            'reason' => 'required|string|max:1000'
        ]);

        if (!in_array($passport->status, ['submitted', 'under_review'])) {
            return response()->json([
                'success' => false,
                'message' => 'Cette demande ne peut pas être rejetée.'
            ], 400);
        }

        $passport->reject($request->reason, Auth::id());

        return response()->json([
            'success' => true,
            'message' => 'Demande rejetée.',
            'passport' => $passport->fresh()
        ]);
    }

    public function markAsPrinted(Passport $passport)
    {
        if ($passport->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Ce document ne peut pas être marqué comme imprimé.'
            ], 400);
        }

        $passport->markAsPrinted();

        return response()->json([
            'success' => true,
            'message' => 'Document marqué comme imprimé.',
            'passport' => $passport->fresh()
        ]);
    }

    public function markAsCollected(Passport $passport)
    {
        if (!in_array($passport->status, ['printed', 'ready_for_collection'])) {
            return response()->json([
                'success' => false,
                'message' => 'Ce document ne peut pas être marqué comme collecté.'
            ], 400);
        }

        $passport->markAsCollected();

        return response()->json([
            'success' => true,
            'message' => 'Document marqué comme collecté.',
            'passport' => $passport->fresh()
        ]);
    }

    /**
     * Statistiques
     */
    private function getStats()
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;
        
        return [
            'total' => Passport::count(),
            'pending' => Passport::pending()->count(),
            'approved' => Passport::approved()->count(),
            'passports' => Passport::byDocumentType('passport')->count(),
            'national_ids' => Passport::byDocumentType('national_id')->count(),
            'urgent' => Passport::urgent()->count(),
            'expired' => Passport::expired()->count(),
            'total_revenue' => Passport::sum('total_amount') ?: 0,
            'this_month' => Passport::whereMonth('created_at', $currentMonth)
                                  ->whereYear('created_at', $currentYear)
                                  ->count(),
            'monthly_revenue' => Passport::whereMonth('created_at', $currentMonth)
                                       ->whereYear('created_at', $currentYear)
                                       ->sum('total_amount') ?: 0,
            'collected' => Passport::where('status', 'collected')->count(),
            'printed' => Passport::where('status', 'printed')->count(),
            'rejected' => Passport::where('status', 'rejected')->count(),
            'avg_processing_days' => $this->getAverageProcessingDays()
        ];
    }

    private function getDetailedStats()
    {
        $stats = $this->getStats();
        
        $stats['revenue'] = Passport::sum('total_amount');
        $stats['monthly_revenue'] = Passport::whereMonth('created_at', now()->month)
                                          ->sum('total_amount');
        $stats['monthly_count'] = Passport::whereMonth('created_at', now()->month)
                                        ->count();
        
        return $stats;
    }

    /**
     * Calculer le délai moyen de traitement
     */
    private function getAverageProcessingDays()
    {
        $processedPassports = Passport::whereNotNull('approved_at')
                                    ->whereNotNull('submitted_at')
                                    ->get();

        if ($processedPassports->isEmpty()) {
            return 0;
        }

        $totalDays = $processedPassports->sum(function ($passport) {
            return $passport->submitted_at->diffInDays($passport->approved_at);
        });

        return round($totalDays / $processedPassports->count(), 1);
    }

    /**
     * Filtrer par type de document
     */
    public function byType(Request $request, $type)
    {
        if (!in_array($type, ['passport', 'national_id'])) {
            abort(404);
        }

        $query = Passport::byDocumentType($type)
                        ->with(['citizen', 'user'])
                        ->orderBy('created_at', 'desc');

        $passports = $query->paginate(15);
        $stats = $this->getStats();

        return view('passports.by-type', compact('passports', 'stats', 'type'));
    }

    /**
     * Méthodes auxiliaires pour le dashboard avancé
     */
    private function getCompletionRate()
    {
        $totalApplications = Passport::count();
        if ($totalApplications === 0) {
            return 0;
        }
        
        $completedApplications = Passport::where('status', 'collected')->count();
        return round(($completedApplications / $totalApplications) * 100, 2);
    }

    private function getOverdueApplications()
    {
        return Passport::where('created_at', '<', now()->subDays(15))
                      ->whereNotIn('status', ['collected', 'rejected'])
                      ->count();
    }

    private function getMonthlyEvolutionData()
    {
        $data = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = Passport::whereYear('created_at', $date->year)
                           ->whereMonth('created_at', $date->month)
                           ->count();
            
            $data[] = [
                'month' => $date->format('M Y'),
                'count' => $count
            ];
        }
        return $data;
    }

    private function getStatusDistributionData()
    {
        return Passport::selectRaw('status, COUNT(*) as count')
                      ->groupBy('status')
                      ->get()
                      ->map(function ($item) {
                          return [
                              'status' => ucfirst(str_replace('_', ' ', $item->status)),
                              'count' => $item->count
                          ];
                      });
    }

    private function getDocumentTypeDistributionData()
    {
        return Passport::selectRaw('document_type, COUNT(*) as count')
                      ->groupBy('document_type')
                      ->get()
                      ->map(function ($item) {
                          return [
                              'type' => $item->document_type === 'passport' ? 'Passeports' : 'Cartes d\'identité',
                              'count' => $item->count
                          ];
                      });
    }

    private function getRequestTypeDistributionData()
    {
        return Passport::selectRaw('request_type, COUNT(*) as count')
                      ->groupBy('request_type')
                      ->get()
                      ->map(function ($item) {
                          $types = [
                              'new' => 'Nouvelle demande',
                              'renewal' => 'Renouvellement',
                              'replacement' => 'Remplacement',
                              'correction' => 'Correction'
                          ];
                          return [
                              'type' => $types[$item->request_type] ?? $item->request_type,
                              'count' => $item->count
                          ];
                      });
    }

    private function getRevenueEvolutionData()
    {
        $data = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenue = Passport::whereYear('created_at', $date->year)
                             ->whereMonth('created_at', $date->month)
                             ->sum('total_amount') ?: 0;
            
            $data[] = [
                'month' => $date->format('M Y'),
                'revenue' => $revenue
            ];
        }
        return $data;
    }

    private function getAgentPerformanceData()
    {
        return Passport::selectRaw('user_id, COUNT(*) as processed_count')
                      ->with('user:id,name')
                      ->whereNotNull('user_id')
                      ->groupBy('user_id')
                      ->orderBy('processed_count', 'desc')
                      ->limit(10)
                      ->get()
                      ->map(function ($item) {
                          return [
                              'agent_name' => $item->user->name ?? 'Agent inconnu',
                              'processed_count' => $item->processed_count
                          ];
                      });
    }

    private function getFilteredStats($filters)
    {
        $query = Passport::query();
        
        if (!empty($filters['document_type'])) {
            $query->where('document_type', $filters['document_type']);
        }
        
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        
        if (!empty($filters['agent_id'])) {
            $query->where('user_id', $filters['agent_id']);
        }
        
        if (!empty($filters['period'])) {
            $query->where('created_at', '>=', now()->subDays($filters['period']));
        }
        
        return [
            'filtered_total' => $query->count(),
            'filtered_revenue' => $query->sum('total_amount') ?: 0
        ];
    }
}
