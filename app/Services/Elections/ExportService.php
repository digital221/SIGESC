<?php

namespace App\Services\Elections;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use App\Models\Election;
use App\Models\Voter;
use App\Models\VotingStation;
use App\Models\Candidate;
use App\Models\ElectionIncident;
use App\Models\VotingResult;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;

class ExportService
{
    /**
     * Exporter les électeurs
     */
    public function exportVoters(array $filters = [], string $format = 'csv'): array
    {
        try {
            $query = Voter::with(['votingStation', 'consularPost']);

            // Appliquer les filtres
            if (!empty($filters['status'])) {
                $query->where('status', $filters['status']);
            }
            
            if (!empty($filters['country'])) {
                $query->where('country', $filters['country']);
            }
            
            if (!empty($filters['voting_station_id'])) {
                $query->where('voting_station_id', $filters['voting_station_id']);
            }

            if (!empty($filters['date_from'])) {
                $query->where('created_at', '>=', $filters['date_from']);
            }

            if (!empty($filters['date_to'])) {
                $query->where('created_at', '<=', $filters['date_to']);
            }

            $voters = $query->get();

            switch ($format) {
                case 'csv':
                    return $this->exportVotersCSV($voters);
                case 'pdf':
                    return $this->exportVotersPDF($voters, $filters);
                case 'json':
                    return $this->exportVotersJSON($voters);
                case 'xml':
                    return $this->exportVotersXML($voters);
                default:
                    throw new Exception("Format d'export non supporté: {$format}");
            }

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Exporter les résultats électoraux
     */
    public function exportResults(Election $election, string $format = 'pdf'): array
    {
        try {
            $results = $election->getResultsSummary();
            
            switch ($format) {
                case 'csv':
                    return $this->exportResultsCSV($election, $results);
                case 'pdf':
                    return $this->exportResultsPDF($election, $results);
                case 'json':
                    return $this->exportResultsJSON($election, $results);
                case 'xml':
                    return $this->exportResultsXML($election, $results);
                default:
                    throw new Exception("Format d'export non supporté: {$format}");
            }

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Exporter les incidents
     */
    public function exportIncidents(array $filters = [], string $format = 'csv'): array
    {
        try {
            $query = ElectionIncident::with(['election', 'votingStation', 'reporter', 'assignedTo']);

            // Appliquer les filtres
            if (!empty($filters['election_id'])) {
                $query->where('election_id', $filters['election_id']);
            }
            
            if (!empty($filters['status'])) {
                $query->where('status', $filters['status']);
            }
            
            if (!empty($filters['severity'])) {
                $query->where('severity', $filters['severity']);
            }

            if (!empty($filters['date_from'])) {
                $query->where('created_at', '>=', $filters['date_from']);
            }

            if (!empty($filters['date_to'])) {
                $query->where('created_at', '<=', $filters['date_to']);
            }

            $incidents = $query->get();

            switch ($format) {
                case 'csv':
                    return $this->exportIncidentsCSV($incidents);
                case 'pdf':
                    return $this->exportIncidentsPDF($incidents, $filters);
                case 'json':
                    return $this->exportIncidentsJSON($incidents);
                case 'xml':
                    return $this->exportIncidentsXML($incidents);
                default:
                    throw new Exception("Format d'export non supporté: {$format}");
            }

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Export CSV des électeurs
     */
    private function exportVotersCSV(Collection $voters): array
    {
        $filename = 'electeurs_' . date('Y-m-d_H-i-s') . '.csv';
        $filepath = 'exports/elections/' . $filename;

        $headers = [
            'ID',
            'Prénom',
            'Nom',
            'Email',
            'Téléphone',
            'Date de naissance',
            'Lieu de naissance',
            'Nationalité',
            'Pays de résidence',
            'Adresse',
            'Ville',
            'Code postal',
            'Statut',
            'Bureau de vote',
            'Distance (km)',
            'Date d\'inscription',
            'Date de validation',
            'Validé par',
        ];

        $csvData = [];
        $csvData[] = $headers;

        foreach ($voters as $voter) {
            $csvData[] = [
                $voter->id,
                $voter->first_name,
                $voter->last_name,
                $voter->email,
                $voter->phone,
                $voter->birth_date?->format('d/m/Y'),
                $voter->birth_place,
                $voter->nationality,
                $voter->country,
                $voter->address,
                $voter->city,
                $voter->postal_code,
                ucfirst($voter->status),
                $voter->votingStation?->name ?? 'Non assigné',
                $voter->distance_to_station ? round($voter->distance_to_station, 2) : '',
                $voter->created_at->format('d/m/Y H:i'),
                $voter->approved_at?->format('d/m/Y H:i'),
                $voter->approvedBy?->name ?? '',
            ];
        }

        // Créer le fichier CSV
        $csvContent = '';
        foreach ($csvData as $row) {
            $csvContent .= '"' . implode('","', $row) . '"' . "\n";
        }

        Storage::put($filepath, $csvContent);

        return [
            'success' => true,
            'filename' => $filename,
            'filepath' => $filepath,
            'url' => Storage::url($filepath),
            'count' => $voters->count(),
            'size' => Storage::size($filepath),
        ];
    }

    /**
     * Export PDF des électeurs
     */
    private function exportVotersPDF(Collection $voters, array $filters): array
    {
        $filename = 'electeurs_' . date('Y-m-d_H-i-s') . '.pdf';
        $filepath = 'exports/elections/' . $filename;

        $data = [
            'title' => 'Liste des Électeurs',
            'subtitle' => 'Élections Consulaires - ' . date('d/m/Y'),
            'voters' => $voters,
            'filters' => $filters,
            'stats' => [
                'total' => $voters->count(),
                'approved' => $voters->where('status', 'approved')->count(),
                'pending' => $voters->where('status', 'pending')->count(),
                'rejected' => $voters->where('status', 'rejected')->count(),
            ],
            'generated_at' => now()->format('d/m/Y H:i:s'),
        ];

        $pdf = Pdf::loadView('exports.elections.voters-pdf', $data);
        $pdf->setPaper('A4', 'landscape');
        
        Storage::put($filepath, $pdf->output());

        return [
            'success' => true,
            'filename' => $filename,
            'filepath' => $filepath,
            'url' => Storage::url($filepath),
            'count' => $voters->count(),
            'size' => Storage::size($filepath),
        ];
    }

    /**
     * Export JSON des électeurs
     */
    private function exportVotersJSON(Collection $voters): array
    {
        $filename = 'electeurs_' . date('Y-m-d_H-i-s') . '.json';
        $filepath = 'exports/elections/' . $filename;

        $data = [
            'export_info' => [
                'type' => 'voters',
                'generated_at' => now()->toISOString(),
                'total_records' => $voters->count(),
                'version' => '1.0',
            ],
            'voters' => $voters->map(function ($voter) {
                return [
                    'id' => $voter->id,
                    'first_name' => $voter->first_name,
                    'last_name' => $voter->last_name,
                    'email' => $voter->email,
                    'phone' => $voter->phone,
                    'birth_date' => $voter->birth_date?->toDateString(),
                    'birth_place' => $voter->birth_place,
                    'nationality' => $voter->nationality,
                    'country' => $voter->country,
                    'address' => $voter->address,
                    'city' => $voter->city,
                    'postal_code' => $voter->postal_code,
                    'status' => $voter->status,
                    'voting_station' => [
                        'id' => $voter->votingStation?->id,
                        'name' => $voter->votingStation?->name,
                        'address' => $voter->votingStation?->address,
                    ],
                    'distance_to_station' => $voter->distance_to_station,
                    'created_at' => $voter->created_at->toISOString(),
                    'approved_at' => $voter->approved_at?->toISOString(),
                ];
            })->toArray(),
        ];

        Storage::put($filepath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return [
            'success' => true,
            'filename' => $filename,
            'filepath' => $filepath,
            'url' => Storage::url($filepath),
            'count' => $voters->count(),
            'size' => Storage::size($filepath),
        ];
    }

    /**
     * Export XML des électeurs
     */
    private function exportVotersXML(Collection $voters): array
    {
        $filename = 'electeurs_' . date('Y-m-d_H-i-s') . '.xml';
        $filepath = 'exports/elections/' . $filename;

        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><voters_export></voters_export>');
        
        $xml->addChild('export_info');
        $xml->export_info->addChild('type', 'voters');
        $xml->export_info->addChild('generated_at', now()->toISOString());
        $xml->export_info->addChild('total_records', $voters->count());
        $xml->export_info->addChild('version', '1.0');

        $votersNode = $xml->addChild('voters');

        foreach ($voters as $voter) {
            $voterNode = $votersNode->addChild('voter');
            $voterNode->addChild('id', $voter->id);
            $voterNode->addChild('first_name', htmlspecialchars($voter->first_name));
            $voterNode->addChild('last_name', htmlspecialchars($voter->last_name));
            $voterNode->addChild('email', htmlspecialchars($voter->email));
            $voterNode->addChild('phone', $voter->phone);
            $voterNode->addChild('birth_date', $voter->birth_date?->toDateString());
            $voterNode->addChild('birth_place', htmlspecialchars($voter->birth_place ?? ''));
            $voterNode->addChild('nationality', $voter->nationality);
            $voterNode->addChild('country', $voter->country);
            $voterNode->addChild('address', htmlspecialchars($voter->address ?? ''));
            $voterNode->addChild('city', htmlspecialchars($voter->city ?? ''));
            $voterNode->addChild('postal_code', $voter->postal_code);
            $voterNode->addChild('status', $voter->status);
            
            $stationNode = $voterNode->addChild('voting_station');
            $stationNode->addChild('id', $voter->votingStation?->id);
            $stationNode->addChild('name', htmlspecialchars($voter->votingStation?->name ?? ''));
            $stationNode->addChild('address', htmlspecialchars($voter->votingStation?->address ?? ''));
            
            $voterNode->addChild('distance_to_station', $voter->distance_to_station);
            $voterNode->addChild('created_at', $voter->created_at->toISOString());
            $voterNode->addChild('approved_at', $voter->approved_at?->toISOString());
        }

        Storage::put($filepath, $xml->asXML());

        return [
            'success' => true,
            'filename' => $filename,
            'filepath' => $filepath,
            'url' => Storage::url($filepath),
            'count' => $voters->count(),
            'size' => Storage::size($filepath),
        ];
    }

    /**
     * Export PDF des résultats
     */
    private function exportResultsPDF(Election $election, array $results): array
    {
        $filename = 'resultats_' . $election->id . '_' . date('Y-m-d_H-i-s') . '.pdf';
        $filepath = 'exports/elections/' . $filename;

        $data = [
            'election' => $election,
            'results' => $results,
            'title' => 'Résultats Électoraux Officiels',
            'subtitle' => $election->title,
            'generated_at' => now()->format('d/m/Y H:i:s'),
        ];

        $pdf = Pdf::loadView('exports.elections.results-pdf', $data);
        $pdf->setPaper('A4', 'portrait');
        
        Storage::put($filepath, $pdf->output());

        return [
            'success' => true,
            'filename' => $filename,
            'filepath' => $filepath,
            'url' => Storage::url($filepath),
            'election_id' => $election->id,
            'size' => Storage::size($filepath),
        ];
    }

    /**
     * Export CSV des résultats
     */
    private function exportResultsCSV(Election $election, array $results): array
    {
        $filename = 'resultats_' . $election->id . '_' . date('Y-m-d_H-i-s') . '.csv';
        $filepath = 'exports/elections/' . $filename;

        $csvData = [];
        
        // En-têtes générales
        $csvData[] = ['RÉSULTATS ÉLECTORAUX OFFICIELS'];
        $csvData[] = ['Élection', $election->title];
        $csvData[] = ['Date', $election->election_date->format('d/m/Y')];
        $csvData[] = ['Type', ucfirst($election->type)];
        $csvData[] = [''];

        // Statistiques générales
        $csvData[] = ['STATISTIQUES GÉNÉRALES'];
        $csvData[] = ['Électeurs inscrits', $results['total_registered']];
        $csvData[] = ['Votes exprimés', $results['total_votes']];
        $csvData[] = ['Taux de participation', $results['participation_rate'] . '%'];
        $csvData[] = ['Bulletins blancs', $results['blank_votes']];
        $csvData[] = ['Bulletins nuls', $results['null_votes']];
        $csvData[] = [''];

        // Résultats par candidat
        $csvData[] = ['RÉSULTATS PAR CANDIDAT'];
        $csvData[] = ['Rang', 'Candidat', 'Parti', 'Voix', 'Pourcentage'];

        foreach ($results['candidate_results'] as $index => $result) {
            $csvData[] = [
                $index + 1,
                $result['candidate']->first_name . ' ' . $result['candidate']->last_name,
                $result['candidate']->party ?? 'Indépendant',
                $result['votes'],
                number_format($result['percentage'], 2) . '%',
            ];
        }

        // Créer le fichier CSV
        $csvContent = '';
        foreach ($csvData as $row) {
            $csvContent .= '"' . implode('","', $row) . '"' . "\n";
        }

        Storage::put($filepath, $csvContent);

        return [
            'success' => true,
            'filename' => $filename,
            'filepath' => $filepath,
            'url' => Storage::url($filepath),
            'election_id' => $election->id,
            'size' => Storage::size($filepath),
        ];
    }

    /**
     * Export JSON des résultats
     */
    private function exportResultsJSON(Election $election, array $results): array
    {
        $filename = 'resultats_' . $election->id . '_' . date('Y-m-d_H-i-s') . '.json';
        $filepath = 'exports/elections/' . $filename;

        $data = [
            'export_info' => [
                'type' => 'election_results',
                'generated_at' => now()->toISOString(),
                'election_id' => $election->id,
                'version' => '1.0',
            ],
            'election' => [
                'id' => $election->id,
                'title' => $election->title,
                'type' => $election->type,
                'date' => $election->election_date->toDateString(),
                'status' => $election->status,
            ],
            'results' => $results,
        ];

        Storage::put($filepath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return [
            'success' => true,
            'filename' => $filename,
            'filepath' => $filepath,
            'url' => Storage::url($filepath),
            'election_id' => $election->id,
            'size' => Storage::size($filepath),
        ];
    }

    /**
     * Export XML des résultats
     */
    private function exportResultsXML(Election $election, array $results): array
    {
        $filename = 'resultats_' . $election->id . '_' . date('Y-m-d_H-i-s') . '.xml';
        $filepath = 'exports/elections/' . $filename;

        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><election_results></election_results>');
        
        // Informations d'export
        $xml->addChild('export_info');
        $xml->export_info->addChild('type', 'election_results');
        $xml->export_info->addChild('generated_at', now()->toISOString());
        $xml->export_info->addChild('election_id', $election->id);
        $xml->export_info->addChild('version', '1.0');

        // Informations de l'élection
        $electionNode = $xml->addChild('election');
        $electionNode->addChild('id', $election->id);
        $electionNode->addChild('title', htmlspecialchars($election->title));
        $electionNode->addChild('type', $election->type);
        $electionNode->addChild('date', $election->election_date->toDateString());
        $electionNode->addChild('status', $election->status);

        // Résultats
        $resultsNode = $xml->addChild('results');
        $resultsNode->addChild('total_registered', $results['total_registered']);
        $resultsNode->addChild('total_votes', $results['total_votes']);
        $resultsNode->addChild('participation_rate', $results['participation_rate']);
        $resultsNode->addChild('blank_votes', $results['blank_votes']);
        $resultsNode->addChild('null_votes', $results['null_votes']);

        // Résultats par candidat
        $candidatesNode = $resultsNode->addChild('candidates');
        foreach ($results['candidate_results'] as $result) {
            $candidateNode = $candidatesNode->addChild('candidate');
            $candidateNode->addChild('id', $result['candidate']->id);
            $candidateNode->addChild('name', htmlspecialchars($result['candidate']->first_name . ' ' . $result['candidate']->last_name));
            $candidateNode->addChild('party', htmlspecialchars($result['candidate']->party ?? 'Indépendant'));
            $candidateNode->addChild('votes', $result['votes']);
            $candidateNode->addChild('percentage', $result['percentage']);
        }

        Storage::put($filepath, $xml->asXML());

        return [
            'success' => true,
            'filename' => $filename,
            'filepath' => $filepath,
            'url' => Storage::url($filepath),
            'election_id' => $election->id,
            'size' => Storage::size($filepath),
        ];
    }

    /**
     * Export CSV des incidents
     */
    private function exportIncidentsCSV(Collection $incidents): array
    {
        $filename = 'incidents_' . date('Y-m-d_H-i-s') . '.csv';
        $filepath = 'exports/elections/' . $filename;

        $headers = [
            'ID',
            'Référence',
            'Élection',
            'Bureau de vote',
            'Type',
            'Sévérité',
            'Statut',
            'Description',
            'Signalé par',
            'Assigné à',
            'Date signalement',
            'Date résolution',
            'Temps de résolution (h)',
        ];

        $csvData = [];
        $csvData[] = $headers;

        foreach ($incidents as $incident) {
            $resolutionTime = '';
            if ($incident->resolved_at && $incident->created_at) {
                $resolutionTime = $incident->created_at->diffInHours($incident->resolved_at);
            }

            $csvData[] = [
                $incident->id,
                $incident->reference_number,
                $incident->election?->title ?? '',
                $incident->votingStation?->name ?? '',
                ucfirst($incident->type),
                ucfirst($incident->severity),
                ucfirst($incident->status),
                substr($incident->description, 0, 100) . '...',
                $incident->reporter?->name ?? '',
                $incident->assignedTo?->name ?? '',
                $incident->created_at->format('d/m/Y H:i'),
                $incident->resolved_at?->format('d/m/Y H:i') ?? '',
                $resolutionTime,
            ];
        }

        // Créer le fichier CSV
        $csvContent = '';
        foreach ($csvData as $row) {
            $csvContent .= '"' . implode('","', $row) . '"' . "\n";
        }

        Storage::put($filepath, $csvContent);

        return [
            'success' => true,
            'filename' => $filename,
            'filepath' => $filepath,
            'url' => Storage::url($filepath),
            'count' => $incidents->count(),
            'size' => Storage::size($filepath),
        ];
    }

    /**
     * Nettoyer les anciens exports
     */
    public function cleanupOldExports(int $daysOld = 30): array
    {
        $cutoffDate = now()->subDays($daysOld);
        $exportPath = 'exports/elections/';
        
        $files = Storage::files($exportPath);
        $deletedCount = 0;
        $deletedSize = 0;

        foreach ($files as $file) {
            $lastModified = Storage::lastModified($file);
            
            if ($lastModified < $cutoffDate->timestamp) {
                $deletedSize += Storage::size($file);
                Storage::delete($file);
                $deletedCount++;
            }
        }

        return [
            'deleted_files' => $deletedCount,
            'freed_space' => $this->formatBytes($deletedSize),
            'cutoff_date' => $cutoffDate->format('d/m/Y'),
        ];
    }

    /**
     * Formater la taille en octets
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
