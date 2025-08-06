<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Election;
use App\Models\VotingStation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class IncidentController extends Controller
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
     * Display a listing of incidents.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Incident::with(['election', 'votingStation', 'reportedBy', 'assignedTo'])
                ->select('incidents.*');

            return DataTables::of($query)
                ->addColumn('action', function ($incident) {
                    $actions = '<div class="dropdown">';
                    $actions .= '<button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">';
                    $actions .= '<i class="mdi mdi-cog-outline"></i></button>';
                    $actions .= '<div class="dropdown-menu">';
                    
                    if (auth()->user()->can('view elections')) {
                        $actions .= '<a class="dropdown-item" href="' . route('elections.incidents.show', $incident->id) . '">';
                        $actions .= '<i class="mdi mdi-eye-outline me-2"></i>Voir</a>';
                    }
                    
                    if (auth()->user()->can('edit elections')) {
                        $actions .= '<a class="dropdown-item" href="' . route('elections.incidents.edit', $incident->id) . '">';
                        $actions .= '<i class="mdi mdi-pencil-outline me-2"></i>Modifier</a>';
                    }
                    
                    if ($incident->status === 'open') {
                        $actions .= '<a class="dropdown-item text-success" href="#" onclick="resolveIncident(' . $incident->id . ')">';
                        $actions .= '<i class="mdi mdi-check-circle-outline me-2"></i>Résoudre</a>';
                    }
                    
                    $actions .= '</div></div>';
                    return $actions;
                })
                ->addColumn('status_badge', function ($incident) {
                    $statusColors = [
                        'open' => 'danger',
                        'in_progress' => 'warning',
                        'resolved' => 'success',
                        'closed' => 'secondary'
                    ];
                    $color = $statusColors[$incident->status] ?? 'secondary';
                    $statusText = str_replace('_', ' ', ucfirst($incident->status));
                    return '<span class="badge bg-' . $color . '">' . $statusText . '</span>';
                })
                ->addColumn('priority_badge', function ($incident) {
                    $priorityColors = [
                        'low' => 'info',
                        'medium' => 'warning',
                        'high' => 'danger',
                        'critical' => 'dark'
                    ];
                    $color = $priorityColors[$incident->priority] ?? 'secondary';
                    return '<span class="badge bg-' . $color . '">' . ucfirst($incident->priority) . '</span>';
                })
                ->addColumn('reported_by', function ($incident) {
                    if ($incident->reportedBy) {
                        return $incident->reportedBy->name;
                    }
                    return '<span class="text-muted">Anonyme</span>';
                })
                ->rawColumns(['action', 'status_badge', 'priority_badge', 'reported_by'])
                ->make(true);
        }

        $stats = [
            'total' => Incident::count(),
            'open' => Incident::where('status', 'open')->count(),
            'in_progress' => Incident::where('status', 'in_progress')->count(),
            'resolved' => Incident::where('status', 'resolved')->count(),
        ];

        return view('elections.incidents.index', compact('stats'));
    }

    /**
     * Show the form for creating a new incident.
     */
    public function create()
    {
        $elections = Election::where('status', '!=', 'completed')->get();
        $votingStations = VotingStation::all();
        return view('elections.incidents.create', compact('elections', 'votingStations'));
    }

    /**
     * Store a newly created incident.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'election_id' => 'required|exists:elections,id',
            'voting_station_id' => 'nullable|exists:voting_stations,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:technical,security,procedural,other',
            'priority' => 'required|in:low,medium,high,critical',
            'location' => 'nullable|string|max:255',
            'witnesses' => 'nullable|string',
            'evidence_files' => 'nullable|array',
            'evidence_files.*' => 'file|max:10240', // 10MB max per file
        ]);

        $validated['reported_by'] = auth()->id();
        $validated['status'] = 'open';
        $validated['reported_at'] = now();

        // Generate incident reference number
        $validated['reference_number'] = $this->generateReferenceNumber();

        $incident = Incident::create($validated);

        // Handle file uploads
        if ($request->hasFile('evidence_files')) {
            foreach ($request->file('evidence_files') as $file) {
                $path = $file->store('incidents/evidence', 'public');
                $incident->evidenceFiles()->create([
                    'filename' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                ]);
            }
        }

        return redirect()->route('elections.incidents.index')
            ->with('success', 'Incident signalé avec succès.');
    }

    /**
     * Display the specified incident.
     */
    public function show(Incident $incident)
    {
        $incident->load([
            'election', 
            'votingStation', 
            'reportedBy', 
            'assignedTo', 
            'evidenceFiles',
            'comments.user'
        ]);
        
        return view('elections.incidents.show', compact('incident'));
    }

    /**
     * Show the form for editing the incident.
     */
    public function edit(Incident $incident)
    {
        $elections = Election::where('status', '!=', 'completed')->get();
        $votingStations = VotingStation::all();
        return view('elections.incidents.edit', compact('incident', 'elections', 'votingStations'));
    }

    /**
     * Update the specified incident.
     */
    public function update(Request $request, Incident $incident)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:technical,security,procedural,other',
            'priority' => 'required|in:low,medium,high,critical',
            'status' => 'required|in:open,in_progress,resolved,closed',
            'location' => 'nullable|string|max:255',
            'witnesses' => 'nullable|string',
            'resolution_notes' => 'nullable|string',
        ]);

        if ($validated['status'] === 'resolved' && $incident->status !== 'resolved') {
            $validated['resolved_at'] = now();
            $validated['resolved_by'] = auth()->id();
        }

        if ($validated['status'] === 'closed' && $incident->status !== 'closed') {
            $validated['closed_at'] = now();
            $validated['closed_by'] = auth()->id();
        }

        $incident->update($validated);

        return redirect()->route('elections.incidents.index')
            ->with('success', 'Incident mis à jour avec succès.');
    }

    /**
     * Remove the specified incident.
     */
    public function destroy(Incident $incident)
    {
        $incident->delete();

        return redirect()->route('elections.incidents.index')
            ->with('success', 'Incident supprimé avec succès.');
    }

    /**
     * Resolve an incident.
     */
    public function resolve(Request $request, Incident $incident)
    {
        $validated = $request->validate([
            'resolution_notes' => 'required|string'
        ]);

        $incident->update([
            'status' => 'resolved',
            'resolution_notes' => $validated['resolution_notes'],
            'resolved_at' => now(),
            'resolved_by' => auth()->id()
        ]);

        return response()->json(['success' => 'Incident résolu avec succès.']);
    }

    /**
     * Get incident statistics.
     */
    public function stats(Request $request)
    {
        $electionId = $request->get('election_id');
        $stationId = $request->get('station_id');

        $query = Incident::query();

        if ($electionId) {
            $query->where('election_id', $electionId);
        }

        if ($stationId) {
            $query->where('voting_station_id', $stationId);
        }

        $stats = [
            'total_incidents' => $query->count(),
            'open_incidents' => $query->where('status', 'open')->count(),
            'in_progress_incidents' => $query->where('status', 'in_progress')->count(),
            'resolved_incidents' => $query->where('status', 'resolved')->count(),
            'incidents_by_type' => $this->getIncidentsByType($query),
            'incidents_by_priority' => $this->getIncidentsByPriority($query),
            'resolution_time_avg' => $this->getAverageResolutionTime($query),
        ];

        return response()->json($stats);
    }

    /**
     * Export incidents data.
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'excel');
        $electionId = $request->get('election_id');

        $query = Incident::with(['election', 'votingStation', 'reportedBy']);

        if ($electionId) {
            $query->where('election_id', $electionId);
        }

        $incidents = $query->get();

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
            'total_incidents' => Incident::count(),
            'open_incidents' => Incident::where('status', 'open')->count(),
            'in_progress_incidents' => Incident::where('status', 'in_progress')->count(),
            'resolved_incidents' => Incident::where('status', 'resolved')->count(),
            'closed_incidents' => Incident::where('status', 'closed')->count(),
            'incidents_today' => Incident::whereDate('reported_at', today())->count(),
            'incidents_this_week' => Incident::whereBetween('reported_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'incidents_by_type' => $this->getIncidentsByType(),
            'incidents_by_priority' => $this->getIncidentsByPriority(),
            'incidents_by_election' => $this->getIncidentsByElection(),
            'recent_incidents' => $this->getRecentIncidents(),
            'resolution_metrics' => $this->getResolutionMetrics(),
        ];

        return response()->json($stats);
    }

    /**
     * Generate reference number for incident.
     */
    private function generateReferenceNumber()
    {
        $year = date('Y');
        $month = date('m');
        $count = Incident::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->count() + 1;

        return sprintf('INC-%s-%s-%04d', $year, $month, $count);
    }

    /**
     * Get incidents by type.
     */
    private function getIncidentsByType($query = null)
    {
        if (!$query) {
            $query = Incident::query();
        }

        return $query->selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->get()
            ->pluck('count', 'type')
            ->toArray();
    }

    /**
     * Get incidents by priority.
     */
    private function getIncidentsByPriority($query = null)
    {
        if (!$query) {
            $query = Incident::query();
        }

        return $query->selectRaw('priority, COUNT(*) as count')
            ->groupBy('priority')
            ->get()
            ->pluck('count', 'priority')
            ->toArray();
    }

    /**
     * Get incidents by election.
     */
    private function getIncidentsByElection()
    {
        return Incident::with('election')
            ->selectRaw('election_id, COUNT(*) as count')
            ->groupBy('election_id')
            ->get()
            ->map(function ($incident) {
                return [
                    'election_name' => $incident->election->title,
                    'count' => $incident->count
                ];
            })
            ->toArray();
    }

    /**
     * Get recent incidents.
     */
    private function getRecentIncidents()
    {
        return Incident::with(['election', 'votingStation', 'reportedBy'])
            ->latest('reported_at')
            ->limit(10)
            ->get()
            ->map(function ($incident) {
                return [
                    'id' => $incident->id,
                    'reference_number' => $incident->reference_number,
                    'title' => $incident->title,
                    'type' => $incident->type,
                    'priority' => $incident->priority,
                    'status' => $incident->status,
                    'reported_at' => $incident->reported_at->format('Y-m-d H:i:s'),
                    'election_name' => $incident->election->title,
                    'station_name' => $incident->votingStation->name ?? null,
                ];
            })
            ->toArray();
    }

    /**
     * Get resolution metrics.
     */
    private function getResolutionMetrics()
    {
        $resolvedIncidents = Incident::whereNotNull('resolved_at')->get();
        
        if ($resolvedIncidents->isEmpty()) {
            return [
                'average_resolution_time' => 0,
                'fastest_resolution' => 0,
                'slowest_resolution' => 0,
                'resolution_rate' => 0
            ];
        }

        $resolutionTimes = $resolvedIncidents->map(function ($incident) {
            return $incident->reported_at->diffInHours($incident->resolved_at);
        });

        $totalIncidents = Incident::count();
        $resolvedCount = $resolvedIncidents->count();

        return [
            'average_resolution_time' => round($resolutionTimes->avg(), 2),
            'fastest_resolution' => $resolutionTimes->min(),
            'slowest_resolution' => $resolutionTimes->max(),
            'resolution_rate' => $totalIncidents > 0 ? round(($resolvedCount / $totalIncidents) * 100, 2) : 0
        ];
    }

    /**
     * Get average resolution time.
     */
    private function getAverageResolutionTime($query = null)
    {
        if (!$query) {
            $query = Incident::query();
        }

        $resolvedIncidents = $query->whereNotNull('resolved_at')->get();
        
        if ($resolvedIncidents->isEmpty()) {
            return 0;
        }

        $totalHours = $resolvedIncidents->sum(function ($incident) {
            return $incident->reported_at->diffInHours($incident->resolved_at);
        });

        return round($totalHours / $resolvedIncidents->count(), 2);
    }
}
