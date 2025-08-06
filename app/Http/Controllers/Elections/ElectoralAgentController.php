<?php

namespace App\Http\Controllers\Elections;

use App\Http\Controllers\Controller;
use App\Models\Elections\ElectoralAgent;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ElectoralAgentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:manage_electoral_agents']);
    }

    public function index()
    {
        $agents = ElectoralAgent::with(['user', 'votingStation', 'trainingSessions'])
            ->latest()
            ->paginate(15);

        return view('content.elections.electoral-agents.index', compact('agents'));
    }

    public function create()
    {
        return view('content.elections.electoral-agents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:president,secretary,assessor,observer',
            'voting_station_id' => 'nullable|exists:voting_stations,id',
        ]);

        $validated['status'] = 'pending';
        $agent = ElectoralAgent::create($validated);

        return redirect()->route('elections.electoral-agents.index')
            ->with('success', 'Agent électoral enregistré avec succès.');
    }

    public function show(ElectoralAgent $agent)
    {
        $agent->load(['user', 'votingStation', 'trainingSessions']);
        return view('content.elections.electoral-agents.show', compact('agent'));
    }

    public function edit(ElectoralAgent $agent)
    {
        return view('content.elections.electoral-agents.edit', compact('agent'));
    }

    public function update(Request $request, ElectoralAgent $agent)
    {
        $validated = $request->validate([
            'role' => 'required|in:president,secretary,assessor,observer',
            'voting_station_id' => 'nullable|exists:voting_stations,id',
        ]);

        $agent->update($validated);

        return redirect()->route('elections.electoral-agents.index')
            ->with('success', 'Agent électoral mis à jour avec succès.');
    }

    public function destroy(ElectoralAgent $agent)
    {
        $agent->delete();

        return redirect()->route('elections.electoral-agents.index')
            ->with('success', 'Agent électoral supprimé avec succès.');
    }

    public function certify(ElectoralAgent $agent): JsonResponse
    {
        $agent->update([
            'status' => 'certified',
            'certified_at' => now(),
            'certified_by' => auth()->id()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Agent certifié avec succès.'
        ]);
    }

    public function assign(Request $request, ElectoralAgent $agent): JsonResponse
    {
        $validated = $request->validate([
            'voting_station_id' => 'required|exists:voting_stations,id'
        ]);

        $agent->update($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Agent assigné avec succès.'
        ]);
    }
}
