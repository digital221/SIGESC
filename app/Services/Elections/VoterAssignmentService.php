<?php

namespace App\Services\Elections;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Voter;
use App\Models\VotingStation;
use App\Services\Elections\GeolocationService;
use App\Services\Elections\UltraMsgService;
use Exception;

class VoterAssignmentService
{
    private GeolocationService $geolocationService;
    private UltraMsgService $ultraMsgService;

    public function __construct(
        GeolocationService $geolocationService,
        UltraMsgService $ultraMsgService
    ) {
        $this->geolocationService = $geolocationService;
        $this->ultraMsgService = $ultraMsgService;
    }

    /**
     * Assigner automatiquement tous les électeurs approuvés
     */
    public function assignAllApprovedVoters(array $options = []): array
    {
        $country = $options['country'] ?? null;
        $maxDistance = $options['max_distance'] ?? 50; // km
        $notifyVoters = $options['notify_voters'] ?? true;
        $forceReassign = $options['force_reassign'] ?? false;

        try {
            DB::beginTransaction();

            $query = Voter::where('status', 'approved');
            
            if (!$forceReassign) {
                $query->whereNull('voting_station_id');
            }
            
            if ($country) {
                $query->where('country', $country);
            }

            $voters = $query->get();
            $results = [
                'total_processed' => $voters->count(),
                'assigned' => 0,
                'failed' => 0,
                'notifications_sent' => 0,
                'errors' => [],
            ];

            foreach ($voters as $voter) {
                try {
                    $assignment = $this->assignVoterToStation($voter, $maxDistance);
                    
                    if ($assignment['success']) {
                        $results['assigned']++;
                        
                        // Envoyer notification
                        if ($notifyVoters) {
                            $notification = $this->ultraMsgService->notifyVoterAssignment($voter->fresh());
                            if ($notification['success']) {
                                $results['notifications_sent']++;
                            }
                        }
                    } else {
                        $results['failed']++;
                        $results['errors'][] = "Électeur {$voter->id}: " . $assignment['error'];
                    }

                } catch (Exception $e) {
                    $results['failed']++;
                    $results['errors'][] = "Électeur {$voter->id}: " . $e->getMessage();
                    Log::error('Voter assignment error', [
                        'voter_id' => $voter->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            DB::commit();

            Log::info('Bulk voter assignment completed', $results);

            return $results;

        } catch (Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'total_processed' => 0,
                'assigned' => 0,
                'failed' => 0,
            ];
        }
    }

    /**
     * Assigner un électeur à un bureau de vote
     */
    public function assignVoterToStation(Voter $voter, float $maxDistance = 50): array
    {
        try {
            // Vérifier si l'électeur a des coordonnées
            if (!$voter->latitude || !$voter->longitude) {
                // Tenter de géocoder l'adresse
                $geocoding = $this->geolocationService->geocodeAddress(
                    $voter->address . ', ' . $voter->city . ', ' . $voter->country
                );

                if (!$geocoding['success']) {
                    return [
                        'success' => false,
                        'error' => 'Impossible de géolocaliser l\'électeur',
                    ];
                }

                // Mettre à jour les coordonnées
                $voter->update([
                    'latitude' => $geocoding['latitude'],
                    'longitude' => $geocoding['longitude'],
                ]);
            }

            // Trouver le bureau le plus proche
            $nearestStation = $this->geolocationService->findNearestVotingStation(
                $voter->latitude,
                $voter->longitude,
                $voter->country
            );

            if (!$nearestStation) {
                return [
                    'success' => false,
                    'error' => "Aucun bureau de vote trouvé dans le pays {$voter->country}",
                ];
            }

            // Calculer la distance
            $distance = $this->geolocationService->calculateDistance(
                $voter->latitude,
                $voter->longitude,
                $nearestStation->latitude,
                $nearestStation->longitude
            );

            // Vérifier la distance maximale
            if ($distance > $maxDistance) {
                return [
                    'success' => false,
                    'error' => "Bureau le plus proche à {$distance}km (limite: {$maxDistance}km)",
                ];
            }

            // Vérifier la capacité du bureau
            if ($nearestStation->current_capacity >= $nearestStation->max_capacity) {
                // Chercher un bureau alternatif dans un rayon plus large
                $alternativeStation = $this->findAlternativeStation($voter, $maxDistance * 1.5);
                
                if (!$alternativeStation) {
                    return [
                        'success' => false,
                        'error' => "Bureau {$nearestStation->name} plein et aucune alternative trouvée",
                    ];
                }
                
                $nearestStation = $alternativeStation;
                $distance = $this->geolocationService->calculateDistance(
                    $voter->latitude,
                    $voter->longitude,
                    $nearestStation->latitude,
                    $nearestStation->longitude
                );
            }

            // Assigner l'électeur
            $voter->update([
                'voting_station_id' => $nearestStation->id,
                'distance_to_station' => round($distance, 2),
                'assigned_at' => now(),
            ]);

            return [
                'success' => true,
                'station' => $nearestStation,
                'distance' => round($distance, 2),
                'message' => "Électeur assigné au bureau {$nearestStation->name}",
            ];

        } catch (Exception $e) {
            Log::error('Single voter assignment error', [
                'voter_id' => $voter->id,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Trouver un bureau alternatif
     */
    private function findAlternativeStation(Voter $voter, float $maxDistance): ?VotingStation
    {
        $stationsInRadius = $this->geolocationService->getStationsInRadius(
            $voter->latitude,
            $voter->longitude,
            $maxDistance
        );

        foreach ($stationsInRadius as $stationData) {
            $station = $stationData['station'];
            
            if ($station->country === $voter->country && 
                $station->current_capacity < $station->max_capacity) {
                return $station;
            }
        }

        return null;
    }

    /**
     * Réassigner les électeurs d'un bureau fermé
     */
    public function reassignVotersFromClosedStation(VotingStation $closedStation): array
    {
        try {
            DB::beginTransaction();

            $voters = $closedStation->voters()->where('status', 'approved')->get();
            $results = [
                'total_voters' => $voters->count(),
                'reassigned' => 0,
                'failed' => 0,
                'errors' => [],
            ];

            foreach ($voters as $voter) {
                // Réinitialiser l'assignation
                $voter->update([
                    'voting_station_id' => null,
                    'distance_to_station' => null,
                ]);

                // Réassigner
                $assignment = $this->assignVoterToStation($voter);
                
                if ($assignment['success']) {
                    $results['reassigned']++;
                    
                    // Notifier l'électeur du changement
                    $this->ultraMsgService->notifyVoterAssignment($voter->fresh());
                } else {
                    $results['failed']++;
                    $results['errors'][] = "Électeur {$voter->id}: " . $assignment['error'];
                }
            }

            DB::commit();

            Log::info('Station closure reassignment completed', [
                'closed_station_id' => $closedStation->id,
                'results' => $results,
            ]);

            return $results;

        } catch (Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Équilibrer la charge entre les bureaux
     */
    public function balanceStationLoad(string $country = null): array
    {
        try {
            $query = VotingStation::with('voters')
                ->where('status', 'active');
                
            if ($country) {
                $query->where('country', $country);
            }

            $stations = $query->get();
            $results = [
                'stations_processed' => $stations->count(),
                'voters_moved' => 0,
                'operations' => [],
            ];

            // Identifier les bureaux surchargés et sous-chargés
            $overloadedStations = $stations->filter(function ($station) {
                return $station->voters->count() > ($station->max_capacity * 0.9);
            });

            $underloadedStations = $stations->filter(function ($station) {
                return $station->voters->count() < ($station->max_capacity * 0.6);
            });

            foreach ($overloadedStations as $overloadedStation) {
                $excessVoters = $overloadedStation->voters->count() - 
                               intval($overloadedStation->max_capacity * 0.8);

                if ($excessVoters > 0) {
                    $votersToMove = $overloadedStation->voters()
                        ->orderBy('distance_to_station', 'desc')
                        ->limit($excessVoters)
                        ->get();

                    foreach ($votersToMove as $voter) {
                        // Trouver le bureau sous-chargé le plus proche
                        $targetStation = $this->findNearestUnderloadedStation(
                            $voter,
                            $underloadedStations
                        );

                        if ($targetStation) {
                            $oldStation = $voter->votingStation->name;
                            
                            $voter->update([
                                'voting_station_id' => $targetStation->id,
                                'distance_to_station' => $this->geolocationService->calculateDistance(
                                    $voter->latitude,
                                    $voter->longitude,
                                    $targetStation->latitude,
                                    $targetStation->longitude
                                ),
                            ]);

                            $results['voters_moved']++;
                            $results['operations'][] = [
                                'voter_id' => $voter->id,
                                'from_station' => $oldStation,
                                'to_station' => $targetStation->name,
                                'reason' => 'load_balancing',
                            ];

                            // Notifier l'électeur
                            $this->ultraMsgService->notifyVoterAssignment($voter->fresh());
                        }
                    }
                }
            }

            Log::info('Station load balancing completed', $results);

            return $results;

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Trouver le bureau sous-chargé le plus proche
     */
    private function findNearestUnderloadedStation(Voter $voter, $underloadedStations): ?VotingStation
    {
        $nearestStation = null;
        $minDistance = PHP_FLOAT_MAX;

        foreach ($underloadedStations as $station) {
            if ($station->country !== $voter->country) {
                continue;
            }

            $distance = $this->geolocationService->calculateDistance(
                $voter->latitude,
                $voter->longitude,
                $station->latitude,
                $station->longitude
            );

            if ($distance < $minDistance && 
                $station->voters->count() < ($station->max_capacity * 0.8)) {
                $minDistance = $distance;
                $nearestStation = $station;
            }
        }

        return $nearestStation;
    }

    /**
     * Obtenir les statistiques d'assignation
     */
    public function getAssignmentStats(string $country = null): array
    {
        $votersQuery = Voter::where('status', 'approved');
        $stationsQuery = VotingStation::where('status', 'active');

        if ($country) {
            $votersQuery->where('country', $country);
            $stationsQuery->where('country', $country);
        }

        $totalVoters = $votersQuery->count();
        $assignedVoters = $votersQuery->whereNotNull('voting_station_id')->count();
        $unassignedVoters = $totalVoters - $assignedVoters;

        $stations = $stationsQuery->withCount('voters')->get();
        $totalCapacity = $stations->sum('max_capacity');
        $usedCapacity = $stations->sum('voters_count');

        $overloadedStations = $stations->filter(function ($station) {
            return $station->voters_count > ($station->max_capacity * 0.9);
        })->count();

        $underloadedStations = $stations->filter(function ($station) {
            return $station->voters_count < ($station->max_capacity * 0.3);
        })->count();

        return [
            'voters' => [
                'total' => $totalVoters,
                'assigned' => $assignedVoters,
                'unassigned' => $unassignedVoters,
                'assignment_rate' => $totalVoters > 0 ? round(($assignedVoters / $totalVoters) * 100, 2) : 0,
            ],
            'stations' => [
                'total' => $stations->count(),
                'total_capacity' => $totalCapacity,
                'used_capacity' => $usedCapacity,
                'capacity_usage' => $totalCapacity > 0 ? round(($usedCapacity / $totalCapacity) * 100, 2) : 0,
                'overloaded' => $overloadedStations,
                'underloaded' => $underloadedStations,
            ],
            'distribution' => $stations->map(function ($station) {
                $occupancyRate = $station->max_capacity > 0 
                    ? ($station->voters_count / $station->max_capacity) * 100 
                    : 0;

                return [
                    'station_id' => $station->id,
                    'station_name' => $station->name,
                    'country' => $station->country,
                    'capacity' => $station->max_capacity,
                    'assigned_voters' => $station->voters_count,
                    'occupancy_rate' => round($occupancyRate, 2),
                    'status' => $this->getStationLoadStatus($occupancyRate),
                ];
            })->toArray(),
        ];
    }

    /**
     * Obtenir le statut de charge d'un bureau
     */
    private function getStationLoadStatus(float $occupancyRate): string
    {
        if ($occupancyRate >= 90) return 'overloaded';
        if ($occupancyRate >= 70) return 'high';
        if ($occupancyRate >= 30) return 'normal';
        return 'underloaded';
    }

    /**
     * Importer et assigner des électeurs depuis un CSV
     */
    public function importAndAssignVoters(string $csvPath, array $options = []): array
    {
        try {
            $country = $options['country'] ?? null;
            $autoApprove = $options['auto_approve'] ?? false;
            $notifyVoters = $options['notify_voters'] ?? true;

            $csvData = array_map('str_getcsv', file($csvPath));
            $headers = array_shift($csvData);
            
            $results = [
                'total_rows' => count($csvData),
                'imported' => 0,
                'assigned' => 0,
                'failed' => 0,
                'errors' => [],
            ];

            DB::beginTransaction();

            foreach ($csvData as $index => $row) {
                try {
                    $voterData = array_combine($headers, $row);
                    
                    // Créer l'électeur
                    $voter = Voter::create([
                        'first_name' => $voterData['first_name'],
                        'last_name' => $voterData['last_name'],
                        'email' => $voterData['email'],
                        'phone' => $voterData['phone'],
                        'birth_date' => $voterData['birth_date'],
                        'birth_place' => $voterData['birth_place'] ?? null,
                        'nationality' => $voterData['nationality'] ?? 'Sénégalaise',
                        'country' => $voterData['country'] ?? $country,
                        'address' => $voterData['address'],
                        'city' => $voterData['city'],
                        'postal_code' => $voterData['postal_code'] ?? null,
                        'status' => $autoApprove ? 'approved' : 'pending',
                    ]);

                    $results['imported']++;

                    // Assigner automatiquement si approuvé
                    if ($autoApprove) {
                        $assignment = $this->assignVoterToStation($voter);
                        
                        if ($assignment['success']) {
                            $results['assigned']++;
                            
                            if ($notifyVoters) {
                                $this->ultraMsgService->notifyVoterAssignment($voter->fresh());
                            }
                        }
                    }

                } catch (Exception $e) {
                    $results['failed']++;
                    $results['errors'][] = "Ligne " . ($index + 2) . ": " . $e->getMessage();
                }
            }

            DB::commit();

            Log::info('CSV import and assignment completed', $results);

            return $results;

        } catch (Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
