<?php

namespace App\Http\Controllers\Elections;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Election;

class ElectionDashboardController extends Controller
{
    public function __construct()
    {
        // Middleware temporairement désactivé pour debug
        // $this->middleware('auth');
        // $this->middleware('permission:view_elections');
    }

    /**
     * Dashboard principal des élections
     */
    public function index(Request $request)
    {
        // Élection active ou la plus récente
        $currentElection = Election::orderBy('election_date', 'desc')->first();

        // KPIs principaux simplifiés
        $globalKPIs = [
            'total_elections' => Election::count(),
            'active_elections' => Election::where('status', 'active')->count(),
            'upcoming_elections' => Election::where('status', 'upcoming')->count(),
            'completed_elections' => Election::where('status', 'completed')->count(),
        ];

        $electionKPIs = [];
        $participationData = [];
        $resultsData = [];
        $geographicData = [];
        $timeline = [];
        $incidentsStats = [];
        $alerts = [];

        // Élections récentes
        $recentElections = Election::orderBy('election_date', 'desc')
            ->limit(5)
            ->get();

        return view('content.elections.dashboard.index', compact(
            'currentElection',
            'globalKPIs',
            'electionKPIs',
            'participationData',
            'resultsData',
            'geographicData',
            'timeline',
            'incidentsStats',
            'alerts',
            'recentElections'
        ));
    }

    /**
     * Dashboard spécifique à une élection
     */
    public function election(Election $election)
    {
        // KPIs de l'élection
        $kpis = $this->dashboardService->getMainKPIs($election);

        // Données pour graphiques
        $participationData = $this->dashboardService->getParticipationByHour($election);
        $resultsData = $this->dashboardService->getResultsByCandidate($election);
        $geographicData = $this->dashboardService->getGeographicData($election);

        // Timeline des événements
        $timeline = $this->dashboardService->getElectionTimeline($election);

        // Statistiques des incidents
        $incidentsStats = $this->dashboardService->getIncidentsStats($election);

        // Alertes spécifiques
        $alerts = $this->dashboardService->getDashboardAlerts($election);

        // Bureaux de vote avec statistiques
        $votingStations = $election->votingStations()
            ->withCount(['voters', 'votes', 'incidents'])
            ->with(['agents', 'results'])
            ->get()
            ->map(function ($station) {
                $participationRate = $station->voters_count > 0 
                    ? ($station->votes_count / $station->voters_count) * 100 
                    : 0;

                return [
                    'id' => $station->id,
                    'name' => $station->name,
                    'address' => $station->address,
                    'country' => $station->country,
                    'voters_count' => $station->voters_count,
                    'votes_count' => $station->votes_count,
                    'incidents_count' => $station->incidents_count,
                    'agents_count' => $station->agents->count(),
                    'participation_rate' => round($participationRate, 2),
                    'capacity_usage' => $station->max_capacity > 0 
                        ? round(($station->voters_count / $station->max_capacity) * 100, 2) 
                        : 0,
                    'status' => $station->status,
                    'has_results' => $station->results->isNotEmpty(),
                ];
            });

        // Candidats avec statistiques
        $candidates = $election->candidates()
            ->withCount('votes')
            ->orderBy('votes_count', 'desc')
            ->get()
            ->map(function ($candidate) use ($election) {
                $totalVotes = $election->votes()->where('type', 'regular')->count();
                $percentage = $totalVotes > 0 ? ($candidate->votes_count / $totalVotes) * 100 : 0;

                return [
                    'id' => $candidate->id,
                    'name' => $candidate->first_name . ' ' . $candidate->last_name,
                    'party' => $candidate->party,
                    'votes_count' => $candidate->votes_count,
                    'percentage' => round($percentage, 2),
                    'ballot_number' => $candidate->ballot_number,
                    'ballot_color' => $candidate->ballot_color,
                    'photo_url' => $candidate->photo_path ? asset('storage/' . $candidate->photo_path) : null,
                    'is_active' => $candidate->is_active,
                ];
            });

        return view('content.elections.dashboard.election', compact(
            'election',
            'kpis',
            'participationData',
            'resultsData',
            'geographicData',
            'timeline',
            'incidentsStats',
            'alerts',
            'votingStations',
            'candidates'
        ));
    }

    /**
     * Mode TV - Affichage public
     */
    public function tvMode(Election $election)
    {
        $data = $this->dashboardService->getTVModeData($election);

        return view('content.elections.dashboard.tv-mode', compact('election', 'data'));
    }

    /**
     * API pour mise à jour temps réel
     */
    public function realTimeData(Election $election)
    {
        $data = [
            'kpis' => $this->dashboardService->getMainKPIs($election),
            'participation' => $this->dashboardService->getParticipationByHour($election),
            'results' => $this->dashboardService->getResultsByCandidate($election),
            'geographic' => $this->dashboardService->getGeographicData($election),
            'incidents' => $this->dashboardService->getIncidentsStats($election),
            'alerts' => $this->dashboardService->getDashboardAlerts($election),
            'last_updated' => now()->format('H:i:s'),
        ];

        return response()->json($data);
    }

    /**
     * Données pour graphiques AJAX
     */
    public function chartData(Request $request, Election $election)
    {
        $chartType = $request->get('type', 'participation');

        switch ($chartType) {
            case 'participation':
                $data = $this->dashboardService->getParticipationByHour($election);
                break;
                
            case 'results':
                $data = $this->dashboardService->getResultsByCandidate($election);
                break;
                
            case 'geographic':
                $data = $this->dashboardService->getGeographicData($election);
                break;
                
            case 'timeline':
                $data = $this->dashboardService->getElectionTimeline($election);
                break;
                
            default:
                $data = [];
        }

        return response()->json([
            'success' => true,
            'type' => $chartType,
            'data' => $data,
            'generated_at' => now()->toISOString(),
        ]);
    }

    /**
     * Statistiques par pays
     */
    public function countryStats(Election $election)
    {
        $stats = $election->votingStations()
            ->select('country')
            ->withCount(['voters', 'votes', 'incidents'])
            ->groupBy('country')
            ->get()
            ->map(function ($country) {
                $participationRate = $country->voters_count > 0 
                    ? ($country->votes_count / $country->voters_count) * 100 
                    : 0;

                return [
                    'country' => $country->country,
                    'stations_count' => $country->stations_count ?? 0,
                    'voters_count' => $country->voters_count,
                    'votes_count' => $country->votes_count,
                    'incidents_count' => $country->incidents_count,
                    'participation_rate' => round($participationRate, 2),
                ];
            })
            ->sortByDesc('votes_count')
            ->values();

        return response()->json([
            'success' => true,
            'countries' => $stats,
        ]);
    }

    /**
     * Envoyer notification de test
     */
    public function testNotification(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'message' => 'required|string|max:1000',
        ]);

        $result = $this->ultraMsgService->sendMessage(
            $request->phone,
            $request->message,
            ['reference_id' => 'dashboard_test_' . uniqid()]
        );

        return response()->json([
            'success' => $result['success'],
            'message' => $result['success'] 
                ? 'Notification envoyée avec succès' 
                : 'Erreur lors de l\'envoi: ' . ($result['error'] ?? 'Erreur inconnue'),
            'data' => $result,
        ]);
    }

    /**
     * Tester la connexion Google Maps
     */
    public function testGoogleMaps()
    {
        $result = $this->geolocationService->testConnection();

        return response()->json([
            'success' => $result['success'],
            'message' => $result['success'] 
                ? 'Connexion Google Maps OK' 
                : 'Erreur Google Maps: ' . ($result['error'] ?? 'Erreur inconnue'),
            'data' => $result,
        ]);
    }

    /**
     * Rafraîchir le cache des données
     */
    public function refreshCache(Election $election)
    {
        $this->dashboardService->clearCache($election);

        return response()->json([
            'success' => true,
            'message' => 'Cache rafraîchi avec succès',
            'timestamp' => now()->format('H:i:s'),
        ]);
    }

    /**
     * Export du dashboard en PDF
     */
    public function exportPDF(Election $election)
    {
        $data = [
            'election' => $election,
            'kpis' => $this->dashboardService->getMainKPIs($election),
            'results' => $this->dashboardService->getResultsByCandidate($election),
            'incidents' => $this->dashboardService->getIncidentsStats($election),
            'generated_at' => now()->format('d/m/Y H:i:s'),
        ];

        $pdf = \PDF::loadView('exports.elections.dashboard-pdf', $data);
        $filename = "dashboard_election_{$election->id}_" . date('Y-m-d_H-i-s') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Obtenir les alertes en temps réel
     */
    public function getAlerts(Election $election)
    {
        $alerts = $this->dashboardService->getDashboardAlerts($election);

        return response()->json([
            'success' => true,
            'alerts' => $alerts,
            'count' => count($alerts),
            'timestamp' => now()->format('H:i:s'),
        ]);
    }

    /**
     * Marquer une alerte comme lue
     */
    public function dismissAlert(Request $request)
    {
        $alertId = $request->get('alert_id');
        
        // Ici vous pourriez enregistrer que l'alerte a été lue
        // Pour l'instant, on retourne juste un succès
        
        return response()->json([
            'success' => true,
            'message' => 'Alerte marquée comme lue',
        ]);
    }

    /**
     * Statistiques de performance du système
     */
    public function systemStats()
    {
        $stats = [
            'ultramsg' => $this->ultraMsgService->getNotificationStats(),
            'google_maps' => $this->geolocationService->testConnection(),
            'database' => [
                'elections_count' => Election::count(),
                'active_elections' => Election::where('status', 'active')->count(),
                'total_voters' => \App\Models\Voter::count(),
                'total_votes' => \App\Models\Vote::count(),
            ],
            'cache' => [
                'status' => 'active', // Vous pourriez vérifier le cache ici
            ],
            'system' => [
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'memory_usage' => round(memory_get_usage(true) / 1024 / 1024, 2) . ' MB',
                'peak_memory' => round(memory_get_peak_usage(true) / 1024 / 1024, 2) . ' MB',
            ],
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats,
            'timestamp' => now()->toISOString(),
        ]);
    }
}
