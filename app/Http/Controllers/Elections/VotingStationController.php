<?php

namespace App\Http\Controllers\Elections;

use App\Http\Controllers\Controller;
use App\Models\Elections\VotingStation;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class VotingStationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:manage_voting_stations']);
    }

    public function index()
    {
        $stations = VotingStation::with(['election', 'voters'])
            ->paginate(15);

        return view('content.elections.voting-stations.index', compact('stations'));
    }

    public function create()
    {
        return view('content.elections.voting-stations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $station = VotingStation::create($validated);

        return redirect()->route('elections.voting-stations.index')
            ->with('success', 'Bureau de vote créé avec succès.');
    }

    public function show(VotingStation $station)
    {
        $station->load(['election', 'voters', 'incidents']);
        return view('content.elections.voting-stations.show', compact('station'));
    }

    public function edit(VotingStation $station)
    {
        return view('content.elections.voting-stations.edit', compact('station'));
    }

    public function update(Request $request, VotingStation $station)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $station->update($validated);

        return redirect()->route('elections.voting-stations.index')
            ->with('success', 'Bureau de vote mis à jour avec succès.');
    }

    public function destroy(VotingStation $station)
    {
        $station->delete();

        return redirect()->route('elections.voting-stations.index')
            ->with('success', 'Bureau de vote supprimé avec succès.');
    }

    public function activate(VotingStation $station): JsonResponse
    {
        $station->update(['status' => 'active']);
        
        return response()->json([
            'success' => true,
            'message' => 'Bureau de vote activé avec succès.'
        ]);
    }

    public function deactivate(VotingStation $station): JsonResponse
    {
        $station->update(['status' => 'inactive']);
        
        return response()->json([
            'success' => true,
            'message' => 'Bureau de vote désactivé avec succès.'
        ]);
    }

    public function showMap(VotingStation $station)
    {
        return view('content.elections.voting-stations.map', compact('station'));
    }

    public function mapAll()
    {
        $stations = VotingStation::where('status', 'active')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        return view('content.elections.voting-stations.map-all', compact('stations'));
    }
}
