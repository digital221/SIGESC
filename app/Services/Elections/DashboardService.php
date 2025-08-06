<?php

namespace App\Services\Elections;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Models\Election;
use App\Models\Voter;
use App\Models\VotingStation;
use App\Models\Candidate;
use App\Models\Vote;
use App\Models\VotingResult;
use App\Models\ElectionIncident;
use App\Models\ElectionObserver;
use Carbon\Carbon;

class DashboardService
{
    /**
     * Obtenir les KPIs principaux
     */
    public function getMainKPIs(?Election $election = null): array
    {
        $cacheKey = 'election_kpis_' . ($election?->id ?? 'global');
        
        return Cache::remember($cacheKey, 300, function () use ($election) {
            if ($election) {
                return $this->getElectionKPIs($election);
            }
            
            return $this->getGlobalKPIs();
        });
    }

    /**
     * KPIs globaux (toutes élections)
     */
    private function getGlobalKPIs(): array
    {
        return [
            'total_elections' => Election::count(),
            'active_elections' => Election::where('status', 'active')->count(),
            'total_voters' => Voter::count(),
            'approved_voters' => Voter::where('status', 'approved')->count(),
            'pending_voters' => Voter::where('status', 'pending')->count(),
            'total_stations' => VotingStation::count(),
            'active_stations' => VotingStation::where('status', 'active')->count(),
            'total_candidates' => Candidate::count(),
            'active_incidents' => ElectionIncident::whereIn('status', ['open', 'investigating'])->count(),
            'total_observers' => ElectionObserver::count(),
            'accredited_observers' => ElectionObserver::where('status', 'accredited')->count(),
        ];
    }

    /**
     * KPIs spécifiques à une élection
     */
    private function getElectionKPIs(Election $election): array
    {
        $totalVoters = $election->voters()->count();
        $totalVotes = $election->votes()->count();
        $participationRate = $totalVoters > 0 ? ($totalVotes / $totalVoters) * 100 : 0;

        return [
            'election_id' => $election->id,
            'election_title' => $election->title,
            'election_status' => $election->status,
            'election_date' => $election->election_date->format('d/m/Y'),
            'days_until_election' => $election->daysUntilElection,
            'total_voters' => $totalVoters,
            'total_votes' => $totalVotes,
            'participation_rate' => round($participationRate, 2),
            'blank_votes' => $election->votes()->where('type', 'blank')->count(),
            'null_votes' => $election->votes()->where('type', 'null')->count(),
            'total_candidates' => $election->candidates()->count(),
            'active_candidates' => $election->candidates()->where('is_active', true)->count(),
            'total_stations' => $election->votingStations()->count(),
            'reporting_stations' => $election->votingResults()->where('status', 'submitted')->count(),
            'incidents_count' => $election->incidents()->count(),
            'open_incidents' => $election->incidents()->whereIn('status', ['open', 'investigating'])->count(),
        ];
    }

    /**
     * Données pour graphique de participation par heure
     */
    public function getParticipationByHour(Election $election): array
    {
        $cacheKey = "participation_by_hour_{$election->id}";
        
        return Cache::remember($cacheKey, 300, function () use ($election) {
            $votes = Vote::where('election_id', $election->id)
                ->selectRaw('HOUR(voted_at) as hour, COUNT(*) as count')
                ->groupBy('hour')
                ->orderBy('hour')
                ->get();

            $hourlyData = [];
            for ($hour = 8; $hour <= 18; $hour++) {
                $voteCount = $votes->where('hour', $hour)->first()?->count ?? 0;
                $hourlyData[] = [
                    'hour' => $hour . 'h',
                    'votes' => $voteCount,
                    'cumulative' => array_sum(array_column($hourlyData, 'votes')) + $voteCount,
                ];
            }

            return $hourlyData;
        });
    }

    /**
     * Données pour graphique des résultats par candidat
     */
    public function getResultsByCandidate(Election $election): array
    {
        $cacheKey = "results_by_candidate_{$election->id}";
        
        return Cache::remember($cacheKey, 300, function () use ($election) {
            $results = DB::table('votes')
                ->join('candidates', 'votes.candidate_id', '=', 'candidates.id')
                ->where('votes.election_id', $election->id)
                ->where('votes.type', 'regular')
                ->select(
                    'candidates.id',
                    'candidates.first_name',
                    'candidates.last_name',
                    'candidates.party',
                    'candidates.ballot_color',
                    DB::raw('COUNT(*) as votes')
                )
                ->groupBy('candidates.id', 'candidates.first_name', 'candidates.last_name', 'candidates.party', 'candidates.ballot_color')
                ->orderBy('votes', 'desc')
                ->get();

            $totalVotes = $results->sum('votes');
            
            return $results->map(function ($result) use ($totalVotes) {
                $percentage = $totalVotes > 0 ? ($result->votes / $totalVotes) * 100 : 0;
                
                return [
                    'candidate_id' => $result->id,
                    'name' => $result->first_name . ' ' . $result->last_name,
                    'party' => $result->party ?? 'Indépendant',
                    'votes' => $result->votes,
                    'percentage' => round($percentage, 2),
                    'color' => $result->ballot_color ?? $this->generateColor($result->id),
                ];
            })->toArray();
        });
    }

    /**
     * Données pour carte géographique
     */
    public function getGeographicData(Election $election): array
    {
        $cacheKey = "geographic_data_{$election->id}";
        
        return Cache::remember($cacheKey, 600, function () use ($election) {
            $stationsData = VotingStation::with(['voters', 'votes' => function ($query) use ($election) {
                $query->where('election_id', $election->id);
            }])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function ($station) {
                $totalVoters = $station->voters->count();
                $totalVotes = $station->votes->count();
                $participationRate = $totalVoters > 0 ? ($totalVotes / $totalVoters) * 100 : 0;

                return [
                    'id' => $station->id,
                    'name' => $station->name,
                    'address' => $station->address,
                    'country' => $station->country,
                    'latitude' => (float) $station->latitude,
                    'longitude' => (float) $station->longitude,
                    'total_voters' => $totalVoters,
                    'total_votes' => $totalVotes,
                    'participation_rate' => round($participationRate, 2),
                    'marker_size' => $this->calculateMarkerSize($totalVotes),
                    'marker_color' => $this->getParticipationColor($participationRate),
                ];
            });

            return [
                'stations' => $stationsData->toArray(),
                'center' => $this->calculateMapCenter($stationsData),
                'stats_by_country' => $this->getStatsByCountry($stationsData),
            ];
        });
    }

    /**
     * Statistiques par pays
     */
    private function getStatsByCountry($stationsData): array
    {
        return $stationsData->groupBy('country')
            ->map(function ($stations, $country) {
                return [
                    'country' => $country,
                    'stations_count' => $stations->count(),
                    'total_voters' => $stations->sum('total_voters'),
                    'total_votes' => $stations->sum('total_votes'),
                    'participation_rate' => $stations->avg('participation_rate'),
                ];
            })
            ->sortByDesc('total_votes')
            ->values()
            ->toArray();
    }

    /**
     * Timeline des événements électoraux
     */
    public function getElectionTimeline(Election $election): array
    {
        $cacheKey = "election_timeline_{$election->id}";
        
        return Cache::remember($cacheKey, 300, function () use ($election) {
            $events = [];

            // Création de l'élection
            $events[] = [
                'type' => 'election_created',
                'title' => 'Élection créée',
                'description' => "L'élection '{$election->title}' a été créée",
                'timestamp' => $election->created_at,
                'icon' => 'mdi-calendar-plus',
                'color' => 'primary',
            ];

            // Activation
            if ($election->status !== 'draft') {
                $events[] = [
                    'type' => 'election_activated',
                    'title' => 'Élection activée',
                    'description' => 'L\'élection a été activée et les inscriptions sont ouvertes',
                    'timestamp' => $election->updated_at,
                    'icon' => 'mdi-check-circle',
                    'color' => 'success',
                ];
            }

            // Incidents majeurs
            $majorIncidents = $election->incidents()
                ->where('severity', 'high')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            foreach ($majorIncidents as $incident) {
                $events[] = [
                    'type' => 'incident',
                    'title' => 'Incident signalé',
                    'description' => "Incident de type '{$incident->type}' au bureau {$incident->votingStation->name}",
                    'timestamp' => $incident->created_at,
                    'icon' => 'mdi-alert-circle',
                    'color' => 'warning',
                ];
            }

            // Votes par tranches horaires
            if ($election->status === 'voting' || $election->status === 'completed') {
                $hourlyVotes = $this->getParticipationByHour($election);
                
                foreach ($hourlyVotes as $hourData) {
                    if ($hourData['votes'] > 0) {
                        $events[] = [
                            'type' => 'votes_cast',
                            'title' => "Votes à {$hourData['hour']}",
                            'description' => "{$hourData['votes']} votes enregistrés",
                            'timestamp' => $election->election_date->setHour((int) $hourData['hour']),
                            'icon' => 'mdi-vote',
                            'color' => 'info',
                        ];
                    }
                }
            }

            // Trier par timestamp
            usort($events, function ($a, $b) {
                return $a['timestamp'] <=> $b['timestamp'];
            });

            return array_map(function ($event) {
                $event['timestamp_formatted'] = $event['timestamp']->format('d/m/Y H:i');
                $event['time_ago'] = $event['timestamp']->diffForHumans();
                return $event;
            }, $events);
        });
    }

    /**
     * Statistiques des incidents
     */
    public function getIncidentsStats(?Election $election = null): array
    {
        $cacheKey = 'incidents_stats_' . ($election?->id ?? 'global');
        
        return Cache::remember($cacheKey, 300, function () use ($election) {
            $query = ElectionIncident::query();
            
            if ($election) {
                $query->where('election_id', $election->id);
            }

            $incidents = $query->get();

            return [
                'total' => $incidents->count(),
                'by_status' => [
                    'open' => $incidents->where('status', 'open')->count(),
                    'investigating' => $incidents->where('status', 'investigating')->count(),
                    'resolved' => $incidents->where('status', 'resolved')->count(),
                    'closed' => $incidents->where('status', 'closed')->count(),
                ],
                'by_severity' => [
                    'low' => $incidents->where('severity', 'low')->count(),
                    'medium' => $incidents->where('severity', 'medium')->count(),
                    'high' => $incidents->where('severity', 'high')->count(),
                    'critical' => $incidents->where('severity', 'critical')->count(),
                ],
                'by_type' => $incidents->groupBy('type')->map->count()->toArray(),
                'avg_resolution_time' => $this->calculateAvgResolutionTime($incidents->where('status', 'resolved')),
                'recent_incidents' => $incidents->sortByDesc('created_at')->take(5)->values(),
            ];
        });
    }

    /**
     * Données pour le mode TV
     */
    public function getTVModeData(Election $election): array
    {
        return [
            'election' => [
                'title' => $election->title,
                'date' => $election->election_date->format('d/m/Y'),
                'status' => $election->status,
                'status_display' => $election->statusDisplay,
            ],
            'participation' => [
                'total_voters' => $election->voters()->count(),
                'total_votes' => $election->votes()->count(),
                'rate' => $election->participation_rate,
                'last_updated' => now()->format('H:i:s'),
            ],
            'results' => $this->getResultsByCandidate($election),
            'stations_reporting' => [
                'total' => $election->votingStations()->count(),
                'reporting' => $election->votingResults()->where('status', 'submitted')->count(),
            ],
            'timeline' => $this->getParticipationByHour($election),
            'incidents' => [
                'total' => $election->incidents()->count(),
                'open' => $election->incidents()->whereIn('status', ['open', 'investigating'])->count(),
            ],
        ];
    }

    /**
     * Calculer le temps moyen de résolution
     */
    private function calculateAvgResolutionTime($resolvedIncidents): ?float
    {
        if ($resolvedIncidents->isEmpty()) {
            return null;
        }

        $totalHours = $resolvedIncidents->sum(function ($incident) {
            return $incident->created_at->diffInHours($incident->resolved_at);
        });

        return round($totalHours / $resolvedIncidents->count(), 2);
    }

    /**
     * Calculer la taille du marqueur selon le nombre de votes
     */
    private function calculateMarkerSize(int $votes): string
    {
        if ($votes < 10) return 'small';
        if ($votes < 50) return 'medium';
        if ($votes < 100) return 'large';
        return 'extra-large';
    }

    /**
     * Couleur selon le taux de participation
     */
    private function getParticipationColor(float $rate): string
    {
        if ($rate < 30) return '#f44336'; // Rouge
        if ($rate < 50) return '#ff9800'; // Orange
        if ($rate < 70) return '#ffeb3b'; // Jaune
        return '#4caf50'; // Vert
    }

    /**
     * Calculer le centre de la carte
     */
    private function calculateMapCenter($stations): array
    {
        if ($stations->isEmpty()) {
            return ['lat' => 14.6937, 'lng' => -17.4441]; // Dakar par défaut
        }

        return [
            'lat' => $stations->avg('latitude'),
            'lng' => $stations->avg('longitude'),
        ];
    }

    /**
     * Générer une couleur pour un candidat
     */
    private function generateColor(int $id): string
    {
        $colors = [
            '#1f77b4', '#ff7f0e', '#2ca02c', '#d62728', '#9467bd',
            '#8c564b', '#e377c2', '#7f7f7f', '#bcbd22', '#17becf'
        ];
        
        return $colors[$id % count($colors)];
    }

    /**
     * Nettoyer le cache des données
     */
    public function clearCache(?Election $election = null): void
    {
        if ($election) {
            $keys = [
                "election_kpis_{$election->id}",
                "participation_by_hour_{$election->id}",
                "results_by_candidate_{$election->id}",
                "geographic_data_{$election->id}",
                "election_timeline_{$election->id}",
                "incidents_stats_{$election->id}",
            ];
        } else {
            $keys = [
                'election_kpis_global',
                'incidents_stats_global',
            ];
        }

        foreach ($keys as $key) {
            Cache::forget($key);
        }
    }

    /**
     * Obtenir les alertes du dashboard
     */
    public function getDashboardAlerts(?Election $election = null): array
    {
        $alerts = [];

        if ($election) {
            // Vérifier les incidents critiques
            $criticalIncidents = $election->incidents()
                ->where('severity', 'critical')
                ->where('status', 'open')
                ->count();

            if ($criticalIncidents > 0) {
                $alerts[] = [
                    'type' => 'danger',
                    'title' => 'Incidents critiques',
                    'message' => "{$criticalIncidents} incident(s) critique(s) en cours",
                    'action_url' => route('election_incidents.index', ['severity' => 'critical']),
                    'action_text' => 'Voir les incidents',
                ];
            }

            // Vérifier les bureaux sans agents
            $stationsWithoutAgents = $election->votingStations()
                ->whereDoesntHave('agents')
                ->count();

            if ($stationsWithoutAgents > 0) {
                $alerts[] = [
                    'type' => 'warning',
                    'title' => 'Bureaux sans agents',
                    'message' => "{$stationsWithoutAgents} bureau(x) sans agents affectés",
                    'action_url' => route('voting-stations.index'),
                    'action_text' => 'Affecter des agents',
                ];
            }

            // Vérifier la participation faible
            if ($election->status === 'voting' && $election->participation_rate < 20) {
                $alerts[] = [
                    'type' => 'info',
                    'title' => 'Participation faible',
                    'message' => "Taux de participation actuel : {$election->participation_rate}%",
                    'action_url' => route('elections.dashboard', $election),
                    'action_text' => 'Voir détails',
                ];
            }
        }

        return $alerts;
    }
}
