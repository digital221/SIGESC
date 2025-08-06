<?php

namespace App\Http\Controllers;

use App\Models\ConsularCertificate;
use App\Models\Citizen;
use App\Models\Department;
use App\Models\ConsularPost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ConsularCertificateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_consular_certificates')->only(['index', 'show', 'dashboard', 'byType']);
        $this->middleware('permission:create_consular_certificates')->only(['create', 'store']);
        $this->middleware('permission:edit_consular_certificates')->only(['edit', 'update']);
        $this->middleware('permission:delete_consular_certificates')->only(['destroy']);
        $this->middleware('permission:manage_consular_certificates')->only(['review', 'approve', 'reject']);
        $this->middleware('permission:manage_consular_certificates')->only(['issue', 'collect']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = ConsularCertificate::with(['citizen', 'consularPost', 'createdBy'])
                                  ->orderBy('created_at', 'desc');

        // Filtres
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('application_number', 'like', "%{$search}%")
                  ->orWhere('certificate_number', 'like', "%{$search}%")
                  ->orWhere('applicant_first_name', 'like', "%{$search}%")
                  ->orWhere('applicant_last_name', 'like', "%{$search}%")
                  ->orWhere('applicant_email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->filled('certificate_type')) {
            $query->where('certificate_type', $request->get('certificate_type'));
        }

        if ($request->filled('consular_post_id')) {
            $query->where('consular_post_id', $request->get('consular_post_id'));
        }

        if ($request->filled('is_urgent')) {
            $query->where('is_urgent', $request->boolean('is_urgent'));
        }

        $certificates = $query->paginate(15);

        // Statistiques
        $stats = $this->getIndexStats();

        if ($request->ajax()) {
            return response()->json([
                'certificates' => $certificates,
                'stats' => $stats
            ]);
        }

        $consularPosts = ConsularPost::all();

        return view('content.consular-certificates.index', compact('certificates', 'stats', 'consularPosts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $citizens = Citizen::where('is_active', true)->get();
        $consularPosts = ConsularPost::all();
        $departments = Department::all();

        return view('content.consular-certificates.create', compact('citizens', 'consularPosts', 'departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'certificate_type' => 'required|in:life_certificate,residence_certificate,celibacy_certificate,nationality_certificate,custom_certificate,non_registration_certificate,signature_certificate,medical_certificate',
            'citizen_id' => 'nullable|exists:citizens,id',
            'applicant_first_name' => 'required|string|max:255',
            'applicant_last_name' => 'required|string|max:255',
            'applicant_email' => 'nullable|email|max:255',
            'applicant_phone' => 'nullable|string|max:20',
            'applicant_birth_date' => 'nullable|date',
            'applicant_birth_place' => 'nullable|string|max:255',
            'applicant_nationality' => 'nullable|string|max:100',
            'applicant_address' => 'nullable|string',
            'purpose' => 'required|string',
            'destination_country' => 'nullable|string|max:100',
            'usage_description' => 'nullable|string',
            'is_urgent' => 'boolean',
            'needs_translation' => 'boolean',
            'delivery_method' => 'required|in:pickup,mail,courier',
            'delivery_address' => 'nullable|string',
            'applicant_signature' => 'nullable|string',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $certificate = new ConsularCertificate($request->all());
            $certificate->consular_post_id = Auth::user()->consular_post_id ?? 1;
            $certificate->department_id = Department::where('name', 'Certificats Consulaires')->first()?->id ?? 1;
            $certificate->created_by = Auth::id();
            $certificate->status = 'draft';

            // Calcul des frais
            $certificate->calculateFees();

            // Gestion des documents uploadés
            if ($request->hasFile('documents')) {
                $uploadedDocs = [];
                foreach ($request->file('documents') as $file) {
                    $path = $file->store('certificates/documents', 'public');
                    $uploadedDocs[] = [
                        'name' => $file->getClientOriginalName(),
                        'path' => $path,
                        'size' => $file->getSize(),
                        'type' => $file->getMimeType(),
                        'uploaded_at' => now()->toISOString()
                    ];
                }
                $certificate->uploaded_documents = $uploadedDocs;
            }

            $certificate->save();

            // Auto-soumission si demandé
            if ($request->boolean('submit_now') && $certificate->canBeSubmitted()) {
                $certificate->submit();
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Demande de certificat créée avec succès',
                    'certificate' => $certificate->load(['citizen', 'consularPost'])
                ]);
            }

            return redirect()->route('consular-certificates.show', $certificate)
                           ->with('success', 'Demande de certificat créée avec succès');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->ajax()) {
                return response()->json(['error' => 'Erreur lors de la création: ' . $e->getMessage()], 500);
            }
            
            return back()->with('error', 'Erreur lors de la création: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ConsularCertificate $consularCertificate): View
    {
        $consularCertificate->load([
            'citizen', 
            'consularPost', 
            'department',
            'createdBy', 
            'reviewedBy', 
            'approvedBy', 
            'issuedBy'
        ]);

        return view('content.consular-certificates.show', compact('consularCertificate'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ConsularCertificate $consularCertificate): View
    {
        if (!$consularCertificate->canBeEdited()) {
            abort(403, 'Cette demande ne peut plus être modifiée');
        }

        $citizens = Citizen::where('is_active', true)->get();
        $consularPosts = ConsularPost::all();
        $departments = Department::all();

        return view('content.consular-certificates.edit', compact('consularCertificate', 'citizens', 'consularPosts', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ConsularCertificate $consularCertificate): RedirectResponse|JsonResponse
    {
        if (!$consularCertificate->canBeEdited()) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Cette demande ne peut plus être modifiée'], 403);
            }
            return back()->with('error', 'Cette demande ne peut plus être modifiée');
        }

        $validator = Validator::make($request->all(), [
            'certificate_type' => 'required|in:life_certificate,residence_certificate,celibacy_certificate,nationality_certificate,custom_certificate,non_registration_certificate,signature_certificate,medical_certificate',
            'citizen_id' => 'nullable|exists:citizens,id',
            'applicant_first_name' => 'required|string|max:255',
            'applicant_last_name' => 'required|string|max:255',
            'applicant_email' => 'nullable|email|max:255',
            'applicant_phone' => 'nullable|string|max:20',
            'applicant_birth_date' => 'nullable|date',
            'applicant_birth_place' => 'nullable|string|max:255',
            'applicant_nationality' => 'nullable|string|max:100',
            'applicant_address' => 'nullable|string',
            'purpose' => 'required|string',
            'destination_country' => 'nullable|string|max:100',
            'usage_description' => 'nullable|string',
            'is_urgent' => 'boolean',
            'needs_translation' => 'boolean',
            'delivery_method' => 'required|in:pickup,mail,courier',
            'delivery_address' => 'nullable|string',
            'applicant_signature' => 'nullable|string',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $consularCertificate->fill($request->all());
            $consularCertificate->updated_by = Auth::id();

            // Recalcul des frais si nécessaire
            $consularCertificate->calculateFees();

            // Gestion des nouveaux documents
            if ($request->hasFile('documents')) {
                $existingDocs = $consularCertificate->uploaded_documents ?? [];
                foreach ($request->file('documents') as $file) {
                    $path = $file->store('certificates/documents', 'public');
                    $existingDocs[] = [
                        'name' => $file->getClientOriginalName(),
                        'path' => $path,
                        'size' => $file->getSize(),
                        'type' => $file->getMimeType(),
                        'uploaded_at' => now()->toISOString()
                    ];
                }
                $consularCertificate->uploaded_documents = $existingDocs;
            }

            $consularCertificate->save();

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Demande mise à jour avec succès',
                    'certificate' => $consularCertificate->load(['citizen', 'consularPost'])
                ]);
            }

            return redirect()->route('consular-certificates.show', $consularCertificate)
                           ->with('success', 'Demande mise à jour avec succès');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->ajax()) {
                return response()->json(['error' => 'Erreur lors de la mise à jour: ' . $e->getMessage()], 500);
            }
            
            return back()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ConsularCertificate $consularCertificate): RedirectResponse|JsonResponse
    {
        try {
            // Supprimer les documents associés
            if ($consularCertificate->uploaded_documents) {
                foreach ($consularCertificate->uploaded_documents as $doc) {
                    if (isset($doc['path'])) {
                        Storage::disk('public')->delete($doc['path']);
                    }
                }
            }

            $consularCertificate->delete();

            return response()->json([
                'success' => true,
                'message' => 'Demande supprimée avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Dashboard avec statistiques avancées
     */
    public function dashboard(Request $request): View|JsonResponse
    {
        $period = $request->get('period', '30'); // 7, 30, 90, 365 jours
        $startDate = now()->subDays($period);

        // Statistiques principales
        $stats = [
            'total' => ConsularCertificate::count(),
            'pending' => ConsularCertificate::pending()->count(),
            'approved' => ConsularCertificate::approved()->count(),
            'issued' => ConsularCertificate::issued()->count(),
            'collected' => ConsularCertificate::collected()->count(),
            'rejected' => ConsularCertificate::rejected()->count(),
            'urgent' => ConsularCertificate::urgent()->count(),
            'expired' => ConsularCertificate::expired()->count(),
            'total_revenue' => ConsularCertificate::where('payment_status', 'paid')->sum('total_fee'),
            'pending_revenue' => ConsularCertificate::where('payment_status', 'pending')->sum('total_fee'),
            'average_processing_days' => $this->getAverageProcessingDays(),
            'approval_rate' => $this->getApprovalRate()
        ];

        // Données pour graphiques
        $chartData = [
            'evolution' => $this->getEvolutionData($period),
            'distribution_by_type' => $this->getDistributionByType(),
            'distribution_by_status' => $this->getDistributionByStatus(),
            'monthly_revenue' => $this->getMonthlyRevenue()
        ];

        // Demandes récentes
        $recentCertificates = ConsularCertificate::with(['citizen', 'consularPost'])
                                                ->orderBy('created_at', 'desc')
                                                ->limit(10)
                                                ->get();

        if ($request->ajax()) {
            return response()->json([
                'stats' => $stats,
                'chartData' => $chartData,
                'recentCertificates' => $recentCertificates
            ]);
        }

        return view('content.consular-certificates.dashboard', compact('stats', 'chartData', 'recentCertificates'));
    }

    /**
     * Filtrer par type de certificat
     */
    public function byType(Request $request, string $type): View
    {
        $query = ConsularCertificate::with(['citizen', 'consularPost', 'createdBy'])
                                  ->where('certificate_type', $type)
                                  ->orderBy('created_at', 'desc');

        $certificates = $query->paginate(15);

        // Statistiques spécifiques au type
        $stats = [
            'total' => ConsularCertificate::where('certificate_type', $type)->count(),
            'pending' => ConsularCertificate::where('certificate_type', $type)->pending()->count(),
            'approved' => ConsularCertificate::where('certificate_type', $type)->approved()->count(),
            'issued' => ConsularCertificate::where('certificate_type', $type)->issued()->count(),
            'collected' => ConsularCertificate::where('certificate_type', $type)->collected()->count(),
            'rejected' => ConsularCertificate::where('certificate_type', $type)->rejected()->count()
        ];

        $certificateTypeLabel = (new ConsularCertificate(['certificate_type' => $type]))->certificate_type_label;

        return view('content.consular-certificates.by-type', compact('certificates', 'stats', 'type', 'certificateTypeLabel'));
    }

    // Actions workflow AJAX
    public function submit(Request $request, ConsularCertificate $consularCertificate): JsonResponse
    {
        if (!$consularCertificate->canBeSubmitted()) {
            return response()->json(['error' => 'Cette demande ne peut pas être soumise'], 400);
        }

        try {
            $consularCertificate->submit();
            
            return response()->json([
                'success' => true,
                'message' => 'Demande soumise avec succès',
                'certificate' => $consularCertificate->fresh(['citizen', 'consularPost'])
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors de la soumission: ' . $e->getMessage()], 500);
        }
    }

    public function review(Request $request, ConsularCertificate $consularCertificate): JsonResponse
    {
        $request->validate([
            'notes' => 'nullable|string'
        ]);

        try {
            $consularCertificate->review(Auth::user(), $request->get('notes'));
            
            return response()->json([
                'success' => true,
                'message' => 'Demande mise en examen',
                'certificate' => $consularCertificate->fresh(['citizen', 'consularPost', 'reviewedBy'])
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors de la mise en examen: ' . $e->getMessage()], 500);
        }
    }

    public function approve(Request $request, ConsularCertificate $consularCertificate): JsonResponse
    {
        $request->validate([
            'notes' => 'nullable|string'
        ]);

        try {
            $consularCertificate->approve(Auth::user(), $request->get('notes'));
            
            return response()->json([
                'success' => true,
                'message' => 'Demande approuvée avec succès',
                'certificate' => $consularCertificate->fresh(['citizen', 'consularPost', 'approvedBy'])
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors de l\'approbation: ' . $e->getMessage()], 500);
        }
    }

    public function reject(Request $request, ConsularCertificate $consularCertificate): JsonResponse
    {
        $request->validate([
            'reason' => 'required|string'
        ]);

        try {
            $consularCertificate->reject(Auth::user(), $request->get('reason'));
            
            return response()->json([
                'success' => true,
                'message' => 'Demande rejetée',
                'certificate' => $consularCertificate->fresh(['citizen', 'consularPost', 'reviewedBy'])
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors du rejet: ' . $e->getMessage()], 500);
        }
    }

    public function issue(Request $request, ConsularCertificate $consularCertificate): JsonResponse
    {
        if (!$consularCertificate->canBeIssued()) {
            return response()->json(['error' => 'Cette demande ne peut pas être émise'], 400);
        }

        try {
            $consularCertificate->issue(Auth::user());
            
            return response()->json([
                'success' => true,
                'message' => 'Certificat émis avec succès',
                'certificate' => $consularCertificate->fresh(['citizen', 'consularPost', 'issuedBy'])
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors de l\'émission: ' . $e->getMessage()], 500);
        }
    }

    public function collect(Request $request, ConsularCertificate $consularCertificate): JsonResponse
    {
        if (!$consularCertificate->canBeCollected()) {
            return response()->json(['error' => 'Ce certificat ne peut pas être collecté'], 400);
        }

        try {
            $consularCertificate->markAsCollected(Auth::user());
            
            return response()->json([
                'success' => true,
                'message' => 'Certificat marqué comme collecté',
                'certificate' => $consularCertificate->fresh(['citizen', 'consularPost'])
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors de la collecte: ' . $e->getMessage()], 500);
        }
    }

    // Méthodes privées pour les statistiques
    private function getIndexStats(): array
    {
        return [
            'total' => ConsularCertificate::count(),
            'pending' => ConsularCertificate::pending()->count(),
            'approved' => ConsularCertificate::approved()->count(),
            'issued' => ConsularCertificate::issued()->count(),
            'collected' => ConsularCertificate::collected()->count(),
            'rejected' => ConsularCertificate::rejected()->count(),
            'urgent' => ConsularCertificate::urgent()->count(),
            'total_revenue' => ConsularCertificate::where('payment_status', 'paid')->sum('total_fee')
        ];
    }

    private function getEvolutionData(int $days): array
    {
        $data = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = ConsularCertificate::whereDate('created_at', $date->toDateString())->count();
            $data[] = [
                'date' => $date->format('Y-m-d'),
                'count' => $count
            ];
        }
        return $data;
    }

    private function getDistributionByType(): array
    {
        return ConsularCertificate::select('certificate_type', DB::raw('count(*) as count'))
                                 ->groupBy('certificate_type')
                                 ->get()
                                 ->map(function($item) {
                                     $certificate = new ConsularCertificate(['certificate_type' => $item->certificate_type]);
                                     return [
                                         'type' => $item->certificate_type,
                                         'label' => $certificate->certificate_type_label,
                                         'count' => $item->count
                                     ];
                                 })
                                 ->toArray();
    }

    private function getDistributionByStatus(): array
    {
        return ConsularCertificate::select('status', DB::raw('count(*) as count'))
                                 ->groupBy('status')
                                 ->get()
                                 ->map(function($item) {
                                     $certificate = new ConsularCertificate(['status' => $item->status]);
                                     return [
                                         'status' => $item->status,
                                         'label' => $certificate->status_label,
                                         'count' => $item->count,
                                         'color' => $certificate->status_color
                                     ];
                                 })
                                 ->toArray();
    }

    private function getMonthlyRevenue(): array
    {
        $data = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenue = ConsularCertificate::whereYear('created_at', $date->year)
                                        ->whereMonth('created_at', $date->month)
                                        ->where('payment_status', 'paid')
                                        ->sum('total_fee');
            $data[] = [
                'month' => $date->format('Y-m'),
                'revenue' => floatval($revenue)
            ];
        }
        return $data;
    }

    private function getAverageProcessingDays(): float
    {
        $certificates = ConsularCertificate::whereNotNull('submitted_at')
                                         ->whereNotNull('issued_at')
                                         ->get();

        if ($certificates->isEmpty()) {
            return 0;
        }

        $totalDays = $certificates->sum(function($cert) {
            return Carbon::parse($cert->submitted_at)->diffInDays(Carbon::parse($cert->issued_at));
        });

        return round($totalDays / $certificates->count(), 1);
    }

    private function getApprovalRate(): float
    {
        $total = ConsularCertificate::whereIn('status', ['approved', 'issued', 'collected', 'rejected'])->count();
        
        if ($total === 0) {
            return 0;
        }

        $approved = ConsularCertificate::whereIn('status', ['approved', 'issued', 'collected'])->count();
        
        return round(($approved / $total) * 100, 1);
    }
}
