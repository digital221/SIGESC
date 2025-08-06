<?php

namespace App\Http\Controllers;

use App\Models\ElectoralAgent;
use App\Models\Election;
use App\Models\VotingStation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ElectoralAgentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_electoral_agents')->only(['index', 'show']);
        $this->middleware('permission:create_electoral_agents')->only(['create', 'store']);
        $this->middleware('permission:edit_electoral_agents')->only(['edit', 'update']);
        $this->middleware('permission:delete_electoral_agents')->only(['destroy']);
        $this->middleware('permission:manage_electoral_agents')->only([
            'assign', 'markPresent', 'markAbsent', 'checkOut', 'ratePerformance', 'reassign'
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ElectoralAgent::with(['user', 'election', 'votingStation'])
                              ->orderBy('created_at', 'desc');

        // Filtres
        if ($request->filled('election_id')) {
            $query->byElection($request->election_id);
        }

        if ($request->filled('voting_station_id')) {
            $query->byStation($request->voting_station_id);
        }

        if ($request->filled('role')) {
            $query->byRole($request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Pagination
        $agents = $query->paginate(15);

        // Données pour les filtres
        $elections = Election::select('id', 'name')->get();
        $votingStations = VotingStation::select('id', 'name')->get();
        $users = User::select('id', 'name', 'email')->get();

        // Statistiques rapides
        $stats = [
            'total' => ElectoralAgent::count(),
            'active' => ElectoralAgent::active()->count(),
            'present' => ElectoralAgent::present()->count(),
            'on_duty' => ElectoralAgent::onDuty()->count()
        ];

        if ($request->ajax()) {
            return response()->json([
                'html' => view('content.elections.electoral-agents.partials.table', compact('agents'))->render(),
                'pagination' => $agents->links()->render()
            ]);
        }

        return view('content.elections.electoral-agents.index', compact(
            'agents', 'elections', 'votingStations', 'users', 'stats'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $elections = Election::select('id', 'name')->where('status', '!=', 'completed')->get();
        $votingStations = VotingStation::select('id', 'name', 'election_id')->get();
        $users = User::select('id', 'name', 'email')
                    ->whereDoesntHave('electoralAgents', function($query) {
                        $query->where('status', 'assigned');
                    })
                    ->get();

        $roles = [
            'president' => 'Président de bureau',
            'secretary' => 'Secrétaire',
            'assessor' => 'Assesseur',
            'security' => 'Agent de sécurité',
            'technical' => 'Support technique',
            'observer_coordinator' => 'Coordinateur observateurs'
        ];

        return view('content.elections.electoral-agents.create', compact(
            'elections', 'votingStations', 'users', 'roles'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'election_id' => 'required|exists:elections,id',
            'voting_station_id' => 'nullable|exists:voting_stations,id',
            'role' => 'required|in:president,secretary,assessor,security,technical,observer_coordinator',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after:start_time',
            'notes' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreurs de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $agent = ElectoralAgent::create([
                'user_id' => $request->user_id,
                'election_id' => $request->election_id,
                'voting_station_id' => $request->voting_station_id,
                'role' => $request->role,
                'status' => $request->voting_station_id ? 'assigned' : 'available',
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'notes' => $request->notes,
                'assigned_at' => $request->voting_station_id ? now() : null
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Agent électoral créé avec succès',
                'agent' => $agent->load(['user', 'election', 'votingStation'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ElectoralAgent $electoralAgent)
    {
        $agent = $electoralAgent->load(['user', 'election', 'votingStation']);
        
        // Historique des activités (simulé)
        $activities = [
            [
                'action' => 'Affecté au bureau',
                'timestamp' => $agent->assigned_at,
                'details' => $agent->votingStation ? $agent->votingStation->name : 'Non affecté'
            ],
            [
                'action' => 'Présence marquée',
                'timestamp' => $agent->check_in_time,
                'details' => $agent->is_present ? 'Présent' : 'Absent'
            ]
        ];

        return view('content.elections.electoral-agents.show', compact('agent', 'activities'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ElectoralAgent $electoralAgent)
    {
        $agent = $electoralAgent->load(['user', 'election', 'votingStation']);
        
        $elections = Election::select('id', 'name')->where('status', '!=', 'completed')->get();
        $votingStations = VotingStation::select('id', 'name', 'election_id')->get();
        $users = User::select('id', 'name', 'email')->get();

        $roles = [
            'president' => 'Président de bureau',
            'secretary' => 'Secrétaire',
            'assessor' => 'Assesseur',
            'security' => 'Agent de sécurité',
            'technical' => 'Support technique',
            'observer_coordinator' => 'Coordinateur observateurs'
        ];

        return view('content.elections.electoral-agents.edit', compact(
            'agent', 'elections', 'votingStations', 'users', 'roles'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ElectoralAgent $electoralAgent)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'election_id' => 'required|exists:elections,id',
            'voting_station_id' => 'nullable|exists:voting_stations,id',
            'role' => 'required|in:president,secretary,assessor,security,technical,observer_coordinator',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after:start_time',
            'notes' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreurs de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $electoralAgent->update([
                'user_id' => $request->user_id,
                'election_id' => $request->election_id,
                'voting_station_id' => $request->voting_station_id,
                'role' => $request->role,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'notes' => $request->notes
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Agent électoral mis à jour avec succès',
                'agent' => $electoralAgent->fresh()->load(['user', 'election', 'votingStation'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ElectoralAgent $electoralAgent)
    {
        try {
            if ($electoralAgent->status === 'assigned' && $electoralAgent->is_present) {
                return response()->json([
                    'success' => false,
                    'message' => 'Impossible de supprimer un agent présent en service'
                ], 422);
            }

            $electoralAgent->delete();

            return response()->json([
                'success' => true,
                'message' => 'Agent électoral supprimé avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Affecter un agent à un bureau de vote
     */
    public function assign(Request $request, ElectoralAgent $electoralAgent)
    {
        $validator = Validator::make($request->all(), [
            'voting_station_id' => 'required|exists:voting_stations,id',
            'role' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $electoralAgent->assignToStation(
                $request->voting_station_id,
                $request->role,
                $request->start_time,
                $request->end_time
            );

            return response()->json([
                'success' => true,
                'message' => 'Agent affecté avec succès',
                'agent' => $electoralAgent->fresh()->load(['user', 'votingStation'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Marquer un agent comme présent
     */
    public function markPresent(Request $request, ElectoralAgent $electoralAgent)
    {
        try {
            $checkInTime = $request->check_in_time ? 
                          Carbon::parse($request->check_in_time) : 
                          now();

            $electoralAgent->markPresent($checkInTime);

            return response()->json([
                'success' => true,
                'message' => 'Présence marquée avec succès',
                'agent' => $electoralAgent->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Marquer un agent comme absent
     */
    public function markAbsent(Request $request, ElectoralAgent $electoralAgent)
    {
        try {
            $electoralAgent->markAbsent($request->reason);

            return response()->json([
                'success' => true,
                'message' => 'Absence marquée avec succès',
                'agent' => $electoralAgent->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Marquer la fin de service d'un agent
     */
    public function checkOut(Request $request, ElectoralAgent $electoralAgent)
    {
        try {
            $checkOutTime = $request->check_out_time ? 
                           Carbon::parse($request->check_out_time) : 
                           now();

            $electoralAgent->checkOut($checkOutTime);

            return response()->json([
                'success' => true,
                'message' => 'Fin de service enregistrée avec succès',
                'agent' => $electoralAgent->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Évaluer la performance d'un agent
     */
    public function ratePerformance(Request $request, ElectoralAgent $electoralAgent)
    {
        $validator = Validator::make($request->all(), [
            'rating' => 'required|numeric|min:1|max:5',
            'notes' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $electoralAgent->ratePerformance($request->rating, $request->notes);

            return response()->json([
                'success' => true,
                'message' => 'Évaluation enregistrée avec succès',
                'agent' => $electoralAgent->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Réaffecter un agent à un autre bureau
     */
    public function reassign(Request $request, ElectoralAgent $electoralAgent)
    {
        $validator = Validator::make($request->all(), [
            'new_station_id' => 'required|exists:voting_stations,id',
            'new_role' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $electoralAgent->reassign($request->new_station_id, $request->new_role);

            return response()->json([
                'success' => true,
                'message' => 'Agent réaffecté avec succès',
                'agent' => $electoralAgent->fresh()->load(['votingStation'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Dashboard des agents électoraux
     */
    public function dashboard(Request $request)
    {
        $electionId = $request->election_id;
        $date = $request->date ? Carbon::parse($request->date) : today();

        // Statistiques générales
        $stats = [
            'total_agents' => ElectoralAgent::when($electionId, fn($q) => $q->byElection($electionId))->count(),
            'active_agents' => ElectoralAgent::when($electionId, fn($q) => $q->byElection($electionId))->active()->count(),
            'present_agents' => ElectoralAgent::when($electionId, fn($q) => $q->byElection($electionId))->present()->count(),
            'on_duty_agents' => ElectoralAgent::when($electionId, fn($q) => $q->byElection($electionId))->onDuty()->count()
        ];

        // Statistiques de présence
        $attendanceStats = $electionId ? 
            ElectoralAgent::getAttendanceStats($electionId, $date) : 
            null;

        // Statistiques de performance
        $performanceStats = $electionId ? 
            ElectoralAgent::getPerformanceStats($electionId) : 
            null;

        // Agents par rôle
        $agentsByRole = ElectoralAgent::when($electionId, fn($q) => $q->byElection($electionId))
                                     ->selectRaw('role, count(*) as count')
                                     ->groupBy('role')
                                     ->pluck('count', 'role')
                                     ->toArray();

        // Agents par statut
        $agentsByStatus = ElectoralAgent::when($electionId, fn($q) => $q->byElection($electionId))
                                       ->selectRaw('status, count(*) as count')
                                       ->groupBy('status')
                                       ->pluck('count', 'status')
                                       ->toArray();

        // Données pour les graphiques
        $chartData = [
            'roles' => [
                'labels' => array_keys($agentsByRole),
                'data' => array_values($agentsByRole)
            ],
            'status' => [
                'labels' => array_keys($agentsByStatus),
                'data' => array_values($agentsByStatus)
            ]
        ];

        $elections = Election::select('id', 'name')->get();

        return view('content.elections.electoral-agents.dashboard', compact(
            'stats', 'attendanceStats', 'performanceStats', 'chartData', 'elections', 'electionId', 'date'
        ));
    }

    /**
     * Export des agents électoraux
     */
    public function export(Request $request)
    {
        // TODO: Implémenter l'export Excel/PDF
        return response()->json([
            'success' => false,
            'message' => 'Fonctionnalité d\'export en cours de développement'
        ]);
    }
}
