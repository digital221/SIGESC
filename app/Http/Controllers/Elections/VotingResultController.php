<?php

namespace App\Http\Controllers\Elections;

use App\Http\Controllers\Controller;
use App\Models\Elections\VotingResult;
use App\Models\Elections\Election;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class VotingResultController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:manage_results']);
    }

    public function index()
    {
        $results = VotingResult::with(['election', 'candidate', 'votingStation'])
            ->latest()
            ->paginate(15);

        return view('content.elections.results.index', compact('results'));
    }

    public function show(Election $election)
    {
        $results = VotingResult::where('election_id', $election->id)
            ->with(['candidate', 'votingStation'])
            ->get();

        $totalVotes = $results->sum('votes_count');
        $candidateResults = $results->groupBy('candidate_id')->map(function ($group) {
            return [
                'candidate' => $group->first()->candidate,
                'total_votes' => $group->sum('votes_count'),
                'stations' => $group->count()
            ];
        });

        return view('content.elections.results.show', compact('election', 'results', 'totalVotes', 'candidateResults'));
    }

    public function consolidate(Election $election): JsonResponse
    {
        // Logique de consolidation des résultats
        $election->update(['status' => 'results_consolidated']);
        
        return response()->json([
            'success' => true,
            'message' => 'Résultats consolidés avec succès.'
        ]);
    }

    public function publish(Election $election): JsonResponse
    {
        $election->update([
            'status' => 'results_published',
            'results_published_at' => now()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Résultats publiés avec succès.'
        ]);
    }

    public function exportPdf(Election $election)
    {
        // Logique d'export PDF
        return response()->json([
            'success' => true,
            'download_url' => '/storage/exports/results_' . $election->id . '.pdf'
        ]);
    }

    public function exportExcel(Election $election)
    {
        // Logique d'export Excel
        return response()->json([
            'success' => true,
            'download_url' => '/storage/exports/results_' . $election->id . '.xlsx'
        ]);
    }
}
