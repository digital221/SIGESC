<?php

namespace App\Services\Elections;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Models\VotingStation;
use App\Models\Voter;
use Exception;

class GeolocationService
{
    private $apiKey;
    private $baseUrl = 'https://maps.googleapis.com/maps/api';

    public function __construct()
    {
        $this->apiKey = config('services.google_maps.api_key');
    }

    /**
     * Géocoder une adresse
     */
    public function geocodeAddress(string $address): array
    {
        try {
            $cacheKey = 'geocode_' . md5($address);
            
            return Cache::remember($cacheKey, 86400, function () use ($address) {
                $response = Http::get("{$this->baseUrl}/geocode/json", [
                    'address' => $address,
                    'key' => $this->apiKey,
                    'language' => 'fr',
                ]);

                $data = $response->json();

                if ($data['status'] === 'OK' && !empty($data['results'])) {
                    $result = $data['results'][0];
                    
                    return [
                        'success' => true,
                        'latitude' => $result['geometry']['location']['lat'],
                        'longitude' => $result['geometry']['location']['lng'],
                        'formatted_address' => $result['formatted_address'],
                        'place_id' => $result['place_id'],
                        'address_components' => $this->parseAddressComponents($result['address_components']),
                    ];
                }

                return [
                    'success' => false,
                    'error' => $data['status'] ?? 'Unknown error',
                ];
            });

        } catch (Exception $e) {
            Log::error('Geocoding Error: ' . $e->getMessage(), ['address' => $address]);
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Calculer la distance entre deux points
     */
    public function calculateDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371; // Rayon de la Terre en km

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Trouver le bureau de vote le plus proche
     */
    public function findNearestVotingStation(float $voterLat, float $voterLng, ?string $country = null): ?VotingStation
    {
        $query = VotingStation::active()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        if ($country) {
            $query->where('country', $country);
        }

        $stations = $query->get();
        $nearestStation = null;
        $minDistance = PHP_FLOAT_MAX;

        foreach ($stations as $station) {
            $distance = $this->calculateDistance(
                $voterLat,
                $voterLng,
                $station->latitude,
                $station->longitude
            );

            if ($distance < $minDistance) {
                $minDistance = $distance;
                $nearestStation = $station;
            }
        }

        return $nearestStation;
    }

    /**
     * Assigner automatiquement les électeurs aux bureaux
     */
    public function assignVotersToStations(?string $country = null): array
    {
        $query = Voter::where('status', 'approved')
            ->whereNull('voting_station_id')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        if ($country) {
            $query->where('country', $country);
        }

        $voters = $query->get();
        $assigned = 0;
        $errors = [];

        foreach ($voters as $voter) {
            try {
                $nearestStation = $this->findNearestVotingStation(
                    $voter->latitude,
                    $voter->longitude,
                    $voter->country
                );

                if ($nearestStation) {
                    // Vérifier la capacité
                    if ($nearestStation->current_capacity < $nearestStation->max_capacity) {
                        $voter->update([
                            'voting_station_id' => $nearestStation->id,
                            'distance_to_station' => $this->calculateDistance(
                                $voter->latitude,
                                $voter->longitude,
                                $nearestStation->latitude,
                                $nearestStation->longitude
                            ),
                        ]);

                        $assigned++;
                    } else {
                        $errors[] = "Bureau {$nearestStation->name} plein pour électeur {$voter->id}";
                    }
                } else {
                    $errors[] = "Aucun bureau trouvé pour électeur {$voter->id} en {$voter->country}";
                }

            } catch (Exception $e) {
                $errors[] = "Erreur électeur {$voter->id}: " . $e->getMessage();
            }
        }

        return [
            'assigned' => $assigned,
            'errors' => $errors,
            'total_processed' => $voters->count(),
        ];
    }

    /**
     * Obtenir les bureaux dans un rayon donné
     */
    public function getStationsInRadius(float $centerLat, float $centerLng, float $radiusKm): array
    {
        $stations = VotingStation::active()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $stationsInRadius = [];

        foreach ($stations as $station) {
            $distance = $this->calculateDistance(
                $centerLat,
                $centerLng,
                $station->latitude,
                $station->longitude
            );

            if ($distance <= $radiusKm) {
                $stationsInRadius[] = [
                    'station' => $station,
                    'distance' => round($distance, 2),
                ];
            }
        }

        // Trier par distance
        usort($stationsInRadius, function ($a, $b) {
            return $a['distance'] <=> $b['distance'];
        });

        return $stationsInRadius;
    }

    /**
     * Générer les données pour Google Maps
     */
    public function generateMapData(?string $country = null): array
    {
        $query = VotingStation::active()
            ->with(['voters', 'agents'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        if ($country) {
            $query->where('country', $country);
        }

        $stations = $query->get();
        $mapData = [];

        foreach ($stations as $station) {
            $mapData[] = [
                'id' => $station->id,
                'name' => $station->name,
                'address' => $station->address,
                'latitude' => (float) $station->latitude,
                'longitude' => (float) $station->longitude,
                'phone' => $station->phone,
                'capacity' => $station->max_capacity,
                'current_voters' => $station->voters->count(),
                'agents_count' => $station->agents->count(),
                'accessibility' => $station->accessibility_features,
                'equipment' => $station->equipment,
                'status' => $station->status,
                'marker_color' => $this->getMarkerColor($station),
                'info_window' => $this->generateInfoWindow($station),
            ];
        }

        return [
            'stations' => $mapData,
            'center' => $this->calculateMapCenter($stations),
            'bounds' => $this->calculateMapBounds($stations),
        ];
    }

    /**
     * Calculer le centre de la carte
     */
    private function calculateMapCenter($stations): array
    {
        if ($stations->isEmpty()) {
            return ['lat' => 14.6937, 'lng' => -17.4441]; // Dakar par défaut
        }

        $totalLat = $stations->sum('latitude');
        $totalLng = $stations->sum('longitude');
        $count = $stations->count();

        return [
            'lat' => $totalLat / $count,
            'lng' => $totalLng / $count,
        ];
    }

    /**
     * Calculer les limites de la carte
     */
    private function calculateMapBounds($stations): array
    {
        if ($stations->isEmpty()) {
            return [
                'north' => 14.7937,
                'south' => 14.5937,
                'east' => -17.3441,
                'west' => -17.5441,
            ];
        }

        return [
            'north' => $stations->max('latitude'),
            'south' => $stations->min('latitude'),
            'east' => $stations->max('longitude'),
            'west' => $stations->min('longitude'),
        ];
    }

    /**
     * Obtenir la couleur du marqueur selon le statut
     */
    private function getMarkerColor(VotingStation $station): string
    {
        $occupancyRate = $station->max_capacity > 0 
            ? ($station->voters->count() / $station->max_capacity) * 100 
            : 0;

        if ($station->status !== 'active') {
            return 'gray';
        } elseif ($occupancyRate >= 90) {
            return 'red';
        } elseif ($occupancyRate >= 70) {
            return 'orange';
        } else {
            return 'green';
        }
    }

    /**
     * Générer le contenu de la fenêtre d'information
     */
    private function generateInfoWindow(VotingStation $station): string
    {
        $html = "<div class='station-info'>";
        $html .= "<h5>{$station->name}</h5>";
        $html .= "<p><i class='mdi mdi-map-marker'></i> {$station->address}</p>";
        
        if ($station->phone) {
            $html .= "<p><i class='mdi mdi-phone'></i> {$station->phone}</p>";
        }
        
        $html .= "<p><i class='mdi mdi-account-group'></i> ";
        $html .= "{$station->voters->count()}/{$station->max_capacity} électeurs</p>";
        
        if ($station->agents->count() > 0) {
            $html .= "<p><i class='mdi mdi-badge-account'></i> ";
            $html .= "{$station->agents->count()} agents affectés</p>";
        }
        
        if ($station->accessibility_features) {
            $html .= "<p><i class='mdi mdi-wheelchair-accessibility'></i> Accessible PMR</p>";
        }
        
        $html .= "<div class='mt-2'>";
        $html .= "<a href='/voting-stations/{$station->id}' class='btn btn-sm btn-primary'>";
        $html .= "<i class='mdi mdi-eye'></i> Voir détails</a>";
        $html .= "</div>";
        $html .= "</div>";

        return $html;
    }

    /**
     * Parser les composants d'adresse Google
     */
    private function parseAddressComponents(array $components): array
    {
        $parsed = [
            'street_number' => '',
            'route' => '',
            'locality' => '',
            'administrative_area_level_1' => '',
            'country' => '',
            'postal_code' => '',
        ];

        foreach ($components as $component) {
            $type = $component['types'][0] ?? '';
            if (array_key_exists($type, $parsed)) {
                $parsed[$type] = $component['long_name'];
            }
        }

        return $parsed;
    }

    /**
     * Obtenir l'itinéraire entre deux points
     */
    public function getDirections(float $originLat, float $originLng, float $destLat, float $destLng): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/directions/json", [
                'origin' => "{$originLat},{$originLng}",
                'destination' => "{$destLat},{$destLng}",
                'key' => $this->apiKey,
                'language' => 'fr',
                'mode' => 'driving',
            ]);

            $data = $response->json();

            if ($data['status'] === 'OK' && !empty($data['routes'])) {
                $route = $data['routes'][0];
                $leg = $route['legs'][0];

                return [
                    'success' => true,
                    'distance' => $leg['distance']['text'],
                    'duration' => $leg['duration']['text'],
                    'distance_value' => $leg['distance']['value'], // en mètres
                    'duration_value' => $leg['duration']['value'], // en secondes
                    'polyline' => $route['overview_polyline']['points'],
                    'steps' => array_map(function ($step) {
                        return [
                            'instruction' => strip_tags($step['html_instructions']),
                            'distance' => $step['distance']['text'],
                            'duration' => $step['duration']['text'],
                        ];
                    }, $leg['steps']),
                ];
            }

            return [
                'success' => false,
                'error' => $data['status'] ?? 'Unknown error',
            ];

        } catch (Exception $e) {
            Log::error('Directions Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Tester la connexion à l'API Google Maps
     */
    public function testConnection(): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/geocode/json", [
                'address' => 'Dakar, Sénégal',
                'key' => $this->apiKey,
            ]);

            $data = $response->json();

            return [
                'success' => $data['status'] === 'OK',
                'status' => $data['status'],
                'quota_remaining' => $response->header('X-Android-Received-Millis') ? 'Available' : 'Unknown',
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
