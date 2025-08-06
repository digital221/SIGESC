<?php

namespace App\Http\Controllers;

use App\Models\Observer;
use App\Models\Election;
use App\Models\VotingStation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ObserverController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view elections')->only(['index', 'show']);
        $this->middleware('permission:create elections')->only(['create', 'store']);
        $this->middleware('permission:edit elections')->only(['edit', 'update']);
        $this->middleware('permission:delete elections')->only(['destroy']);
    }

    /**
     * Display a listing of observers.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Observer::with(['election', 'votingStation', 'createdBy'])
                ->select('observers.*');

            return DataTables::of($query)
                ->addColumn('action', function ($observer) {
                    $actions = '<div class="dropdown">';
                    $actions .= '<button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">';
                    $actions .= '<i class="mdi mdi-cog-outline"></i></button>';
                    $actions .= '<div class="dropdown-menu">';
                    
                    if (auth()->user()->can('view elections')) {
                        $actions .= '<a class="dropdown-item" href="' . route('elections.observers.show', $observer->id) . '">';
                        $actions .= '<i class="mdi mdi-eye-outline me-2"></i>Voir</a>';
                    }
                    
                    if (auth()->user()->can('edit elections')) {
                        $actions .= '<a class="dropdown-item" href="' . route('elections.observers.edit', $observer->id) . '">';
                        $actions .= '<i class="mdi mdi-pencil-outline me-2"></i>Modifier</a>';
                    }
                    
                    if ($observer->status === 'pending') {
                        $actions .= '<a class="dropdown-item text-success" href="#" onclick="accreditObserver(' . $observer->id . ')">';
                        $actions .= '<i class="mdi mdi-check-circle-outline me-2"></i>Accréditer</a>';
                    }
                    
                    if ($observer->status === 'accredited') {
                        $actions .= '<a class="dropdown-item text-warning" href="#" onclick="revokeObserver(' . $observer->id . ')">';
                        $actions .= '<i class="mdi mdi-close-circle-outline me-2"></i>Révoquer</a>';
                    }
                    
                    $actions .= '</div></div>';
                    return $actions;
                })
                ->addColumn('status_badge', function ($observer) {
                    $statusColors = [
                        'pending' => 'warning',
                        'accredited' => 'success',
                        'revoked' => 'danger',
                        'suspended' => 'secondary'
                    ];
                    $color = $statusColors[$observer->status] ?? 'secondary';
                    return '<span class="badge bg-' . $color . '">' . ucfirst($observer->status) . '</span>';
                })
                ->addColumn('organization_info', function ($observer) {
                    return '<div class="d-flex flex-column">';
                    return '<span class="fw-medium">' . $observer->organization_name . '</span>';
                    return '<small class="text-muted">' . $observer->organization_type . '</small>';
                    return '</div>';
                })
                ->rawColumns(['action', 'status_badge', 'organization_info'])
                ->make(true);
        }

        $stats = [
            'total' => Observer::count(),
            'pending' => Observer::where('status', 'pending')->count(),
            'accredited' => Observer::where('status', 'accredited')->count(),
            'revoked' => Observer::where('status', 'revoked')->count(),
        ];

        return view('elections.observers.index', compact('stats'));
    }

    /**
     * Show the form for creating a new observer.
     */
    public function create()
    {
        $elections = Election::where('status', '!=', 'completed')->get();
        $votingStations = VotingStation::all();
        return view('elections.observers.create', compact('elections', 'votingStations'));
    }

    /**
     * Store a newly created observer.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'election_id' => 'required|exists:elections,id',
            'voting_station_id' => 'nullable|exists:voting_stations,id',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:observers,email',
            'phone' => 'required|string|max:20',
            'organization_name' => 'required|string|max:255',
            'organization_type' => 'required|in:ngo,media,political_party,international,government,civil_society',
            'position' => 'required|string|max:100',
            'experience_years' => 'nullable|integer|min:0',
            'languages' => 'nullable|array',
            'languages.*' => 'string|max:50',
            'special_needs' => 'nullable|string',
            'id_document_type' => 'required|in:passport,national_id,driving_license',
            'id_document_number' => 'required|string|max:50',
            'id_document_expiry' => 'required|date|after:today',
            'photo' => 'nullable|image|max:2048',
            'cv_document' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'recommendation_letter' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['status'] = 'pending';
        $validated['application_date'] = now();

        // Generate observer badge number
        $validated['badge_number'] = $this->generateBadgeNumber();

        // Handle file uploads
        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('observers/photos', 'public');
        }

        if ($request->hasFile('cv_document')) {
            $validated['cv_document_path'] = $request->file('cv_document')->store('observers/documents', 'public');
        }

        if ($request->hasFile('recommendation_letter')) {
            $validated['recommendation_letter_path'] = $request->file('recommendation_letter')->store('observers/documents', 'public');
        }

        // Convert languages array to JSON
        if (isset($validated['languages'])) {
            $validated['languages'] = json_encode($validated['languages']);
        }

        $observer = Observer::create($validated);

        return redirect()->route('elections.observers.index')
            ->with('success', 'Observateur enregistré avec succès.');
    }

    /**
     * Display the specified observer.
     */
    public function show(Observer $observer)
    {
        $observer->load(['election', 'votingStation', 'createdBy']);
        return view('elections.observers.show', compact('observer'));
    }

    /**
     * Show the form for editing the observer.
     */
    public function edit(Observer $observer)
    {
        $elections = Election::where('status', '!=', 'completed')->get();
        $votingStations = VotingStation::all();
        return view('elections.observers.edit', compact('observer', 'elections', 'votingStations'));
    }

    /**
     * Update the specified observer.
     */
    public function update(Request $request, Observer $observer)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:observers,email,' . $observer->id,
            'phone' => 'required|string|max:20',
            'organization_name' => 'required|string|max:255',
            'organization_type' => 'required|in:ngo,media,political_party,international,government,civil_society',
            'position' => 'required|string|max:100',
            'experience_years' => 'nullable|integer|min:0',
            'languages' => 'nullable|array',
            'languages.*' => 'string|max:50',
            'special_needs' => 'nullable|string',
            'voting_station_id' => 'nullable|exists:voting_stations,id',
        ]);

        // Convert languages array to JSON
        if (isset($validated['languages'])) {
            $validated['languages'] = json_encode($validated['languages']);
        }

        $observer->update($validated);

        return redirect()->route('elections.observers.index')
            ->with('success', 'Observateur mis à jour avec succès.');
    }

    /**
     * Remove the specified observer.
     */
    public function destroy(Observer $observer)
    {
        $observer->delete();

        return redirect()->route('elections.observers.index')
            ->with('success', 'Observateur supprimé avec succès.');
    }

    /**
     * Accredit an observer.
     */
    public function accredit(Request $request, Observer $observer)
    {
        if ($observer->status !== 'pending') {
            return response()->json(['error' => 'Seuls les observateurs en attente peuvent être accrédités.'], 400);
        }

        $observer->update([
            'status' => 'accredited',
            'accredited_at' => now(),
            'accredited_by' => auth()->id()
        ]);

        return response()->json(['success' => 'Observateur accrédité avec succès.']);
    }

    /**
     * Revoke an observer's accreditation.
     */
    public function revoke(Request $request, Observer $observer)
    {
        $validated = $request->validate([
            'revocation_reason' => 'required|string|max:500'
        ]);

        $observer->update([
            'status' => 'revoked',
            'revoked_at' => now(),
            'revoked_by' => auth()->id(),
            'revocation_reason' => $validated['revocation_reason']
        ]);

        return response()->json(['success' => 'Accréditation révoquée avec succès.']);
    }

    /**
     * Dashboard for observers.
     */
    public function dashboard()
    {
        $stats = [
            'total_observers' => Observer::count(),
            'pending_observers' => Observer::where('status', 'pending')->count(),
            'accredited_observers' => Observer::where('status', 'accredited')->count(),
            'revoked_observers' => Observer::where('status', 'revoked')->count(),
        ];

        $observersByOrganization = Observer::select('organization_type', DB::raw('count(*) as count'))
            ->groupBy('organization_type')
            ->get();

        $observersByElection = Observer::with('election')
            ->select('election_id', DB::raw('count(*) as count'))
            ->groupBy('election_id')
            ->get();

        $recentObservers = Observer::with(['election', 'votingStation'])
            ->latest()
            ->limit(10)
            ->get();

        return view('elections.observers.dashboard', compact(
            'stats', 
            'observersByOrganization', 
            'observersByElection', 
            'recentObservers'
        ));
    }

    /**
     * Export observers data.
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'excel');
        $electionId = $request->get('election_id');

        $query = Observer::with(['election', 'votingStation']);

        if ($electionId) {
            $query->where('election_id', $electionId);
        }

        $observers = $query->get();

        if ($format === 'pdf') {
            // PDF export logic
            return response()->json(['message' => 'Export PDF en cours de développement']);
        }

        // Excel export logic
        return response()->json(['message' => 'Export Excel en cours de développement']);
    }

    /**
     * Get statistics for API.
     */
    public function getStats()
    {
        $stats = [
            'total_observers' => Observer::count(),
            'pending_observers' => Observer::where('status', 'pending')->count(),
            'accredited_observers' => Observer::where('status', 'accredited')->count(),
            'revoked_observers' => Observer::where('status', 'revoked')->count(),
            'suspended_observers' => Observer::where('status', 'suspended')->count(),
            'observers_today' => Observer::whereDate('application_date', today())->count(),
            'observers_this_week' => Observer::whereBetween('application_date', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'observers_by_organization' => $this->getObserversByOrganization(),
            'observers_by_election' => $this->getObserversByElection(),
            'observers_by_station' => $this->getObserversByStation(),
            'recent_applications' => $this->getRecentApplications(),
            'accreditation_metrics' => $this->getAccreditationMetrics(),
        ];

        return response()->json($stats);
    }

    /**
     * Generate badge number for observer.
     */
    private function generateBadgeNumber()
    {
        $year = date('Y');
        $count = Observer::whereYear('created_at', $year)->count() + 1;

        return sprintf('OBS-%s-%04d', $year, $count);
    }

    /**
     * Get observers by organization type.
     */
    private function getObserversByOrganization()
    {
        return Observer::selectRaw('organization_type, COUNT(*) as count')
            ->groupBy('organization_type')
            ->get()
            ->pluck('count', 'organization_type')
            ->toArray();
    }

    /**
     * Get observers by election.
     */
    private function getObserversByElection()
    {
        return Observer::with('election')
            ->selectRaw('election_id, COUNT(*) as count')
            ->groupBy('election_id')
            ->get()
            ->map(function ($observer) {
                return [
                    'election_name' => $observer->election->title,
                    'count' => $observer->count
                ];
            })
            ->toArray();
    }

    /**
     * Get observers by voting station.
     */
    private function getObserversByStation()
    {
        return Observer::with('votingStation')
            ->whereNotNull('voting_station_id')
            ->selectRaw('voting_station_id, COUNT(*) as count')
            ->groupBy('voting_station_id')
            ->get()
            ->map(function ($observer) {
                return [
                    'station_name' => $observer->votingStation->name,
                    'count' => $observer->count
                ];
            })
            ->toArray();
    }

    /**
     * Get recent applications.
     */
    private function getRecentApplications()
    {
        return Observer::with(['election', 'votingStation'])
            ->latest('application_date')
            ->limit(10)
            ->get()
            ->map(function ($observer) {
                return [
                    'id' => $observer->id,
                    'badge_number' => $observer->badge_number,
                    'full_name' => $observer->first_name . ' ' . $observer->last_name,
                    'organization_name' => $observer->organization_name,
                    'organization_type' => $observer->organization_type,
                    'status' => $observer->status,
                    'application_date' => $observer->application_date->format('Y-m-d H:i:s'),
                    'election_name' => $observer->election->title,
                    'station_name' => $observer->votingStation->name ?? null,
                ];
            })
            ->toArray();
    }

    /**
     * Get accreditation metrics.
     */
    private function getAccreditationMetrics()
    {
        $totalObservers = Observer::count();
        $accreditedObservers = Observer::where('status', 'accredited')->count();
        $pendingObservers = Observer::where('status', 'pending')->count();
        $revokedObservers = Observer::where('status', 'revoked')->count();

        $accreditedWithTime = Observer::whereNotNull('accredited_at')->get();
        
        $averageProcessingTime = 0;
        if ($accreditedWithTime->isNotEmpty()) {
            $totalProcessingHours = $accreditedWithTime->sum(function ($observer) {
                return $observer->application_date->diffInHours($observer->accredited_at);
            });
            $averageProcessingTime = round($totalProcessingHours / $accreditedWithTime->count(), 2);
        }

        return [
            'total_observers' => $totalObservers,
            'accreditation_rate' => $totalObservers > 0 ? round(($accreditedObservers / $totalObservers) * 100, 2) : 0,
            'pending_rate' => $totalObservers > 0 ? round(($pendingObservers / $totalObservers) * 100, 2) : 0,
            'revocation_rate' => $totalObservers > 0 ? round(($revokedObservers / $totalObservers) * 100, 2) : 0,
            'average_processing_time_hours' => $averageProcessingTime,
        ];
    }
}
