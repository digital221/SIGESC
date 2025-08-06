<?php

namespace App\Services;

use App\Models\BirthRecord;
use App\Models\User;
use App\Models\WorkflowHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use App\Notifications\BirthRecordStatusChanged;
use Carbon\Carbon;

class BirthRecordWorkflowService
{
    /**
     * Available workflow statuses
     */
    const STATUSES = [
        'brouillon' => 'Brouillon',
        'soumis' => 'Soumis pour validation',
        'en_revision' => 'En cours de révision',
        'valide' => 'Validé',
        'rejete' => 'Rejeté',
        'archive' => 'Archivé',
        'supprime' => 'Supprimé'
    ];

    /**
     * Workflow transitions
     */
    const TRANSITIONS = [
        'brouillon' => ['soumis', 'supprime'],
        'soumis' => ['en_revision', 'valide', 'rejete', 'brouillon'],
        'en_revision' => ['valide', 'rejete', 'brouillon'],
        'valide' => ['archive', 'en_revision'],
        'rejete' => ['brouillon', 'supprime'],
        'archive' => ['valide'],
        'supprime' => []
    ];

    /**
     * Required permissions for each transition
     */
    const PERMISSIONS = [
        'soumis' => 'birth-records.submit',
        'en_revision' => 'birth-records.review',
        'valide' => 'birth-records.validate',
        'rejete' => 'birth-records.validate',
        'archive' => 'birth-records.archive',
        'supprime' => 'birth-records.delete'
    ];

    /**
     * Submit birth record for validation
     */
    public function submitForValidation(BirthRecord $birthRecord, User $user, array $options = []): array
    {
        try {
            // Validate current status
            if (!$this->canTransition($birthRecord, 'soumis')) {
                return [
                    'success' => false,
                    'message' => 'Impossible de soumettre cet acte dans son état actuel'
                ];
            }

            // Check required fields
            $validation = $this->validateRequiredFields($birthRecord);
            if (!$validation['valid']) {
                return [
                    'success' => false,
                    'message' => 'Champs requis manquants',
                    'missing_fields' => $validation['missing_fields']
                ];
            }

            DB::beginTransaction();

            // Update status
            $birthRecord->update([
                'statut' => 'soumis',
                'soumis_le' => now(),
                'soumis_par' => $user->id,
                'notes_soumission' => $options['notes'] ?? null
            ]);

            // Log workflow history
            $this->logWorkflowHistory($birthRecord, 'soumis', $user, [
                'notes' => $options['notes'] ?? null,
                'previous_status' => $birthRecord->getOriginal('statut')
            ]);

            // Notify validators
            $this->notifyValidators($birthRecord, 'submitted');

            DB::commit();

            Log::info('Birth record submitted for validation', [
                'birth_record_id' => $birthRecord->id,
                'user_id' => $user->id
            ]);

            return [
                'success' => true,
                'message' => 'Acte soumis pour validation avec succès',
                'new_status' => 'soumis'
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Submission error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Erreur lors de la soumission',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Start review process
     */
    public function startReview(BirthRecord $birthRecord, User $reviewer, array $options = []): array
    {
        try {
            if (!$this->canTransition($birthRecord, 'en_revision')) {
                return [
                    'success' => false,
                    'message' => 'Impossible de commencer la révision'
                ];
            }

            DB::beginTransaction();

            $birthRecord->update([
                'statut' => 'en_revision',
                'revision_commencee_le' => now(),
                'revision_par' => $reviewer->id,
                'notes_revision' => $options['notes'] ?? null
            ]);

            $this->logWorkflowHistory($birthRecord, 'en_revision', $reviewer, [
                'notes' => $options['notes'] ?? null,
                'estimated_completion' => $options['estimated_completion'] ?? null
            ]);

            // Notify submitter
            if ($birthRecord->soumisePar) {
                $birthRecord->soumisePar->notify(new BirthRecordStatusChanged($birthRecord, 'en_revision'));
            }

            DB::commit();

            return [
                'success' => true,
                'message' => 'Révision commencée avec succès',
                'new_status' => 'en_revision'
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Review start error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Erreur lors du démarrage de la révision',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Validate birth record
     */
    public function validate(BirthRecord $birthRecord, User $validator, array $options = []): array
    {
        try {
            if (!$this->canTransition($birthRecord, 'valide')) {
                return [
                    'success' => false,
                    'message' => 'Impossible de valider cet acte'
                ];
            }

            DB::beginTransaction();

            // Generate reference if not exists
            if (!$birthRecord->registre_reference) {
                $birthRecord->registre_reference = $this->generateReference($birthRecord);
            }

            $birthRecord->update([
                'statut' => 'valide',
                'valide_le' => now(),
                'valide_par' => $validator->id,
                'notes_validation' => $options['notes'] ?? null,
                'certificat_numero' => $options['certificat_numero'] ?? $this->generateCertificateNumber($birthRecord)
            ]);

            $this->logWorkflowHistory($birthRecord, 'valide', $validator, [
                'notes' => $options['notes'] ?? null,
                'certificat_numero' => $birthRecord->certificat_numero
            ]);

            // Generate QR code and PDF if requested
            if ($options['generate_pdf'] ?? true) {
                $this->generateOfficialDocuments($birthRecord);
            }

            // Notify relevant parties
            $this->notifyValidation($birthRecord, $validator);

            DB::commit();

            Log::info('Birth record validated', [
                'birth_record_id' => $birthRecord->id,
                'validator_id' => $validator->id,
                'reference' => $birthRecord->registre_reference
            ]);

            return [
                'success' => true,
                'message' => 'Acte validé avec succès',
                'new_status' => 'valide',
                'reference' => $birthRecord->registre_reference,
                'certificat_numero' => $birthRecord->certificat_numero
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Validation error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Erreur lors de la validation',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Reject birth record
     */
    public function reject(BirthRecord $birthRecord, User $validator, array $options = []): array
    {
        try {
            if (!$this->canTransition($birthRecord, 'rejete')) {
                return [
                    'success' => false,
                    'message' => 'Impossible de rejeter cet acte'
                ];
            }

            if (empty($options['reason'])) {
                return [
                    'success' => false,
                    'message' => 'Une raison de rejet est requise'
                ];
            }

            DB::beginTransaction();

            $birthRecord->update([
                'statut' => 'rejete',
                'rejete_le' => now(),
                'rejete_par' => $validator->id,
                'raison_rejet' => $options['reason'],
                'notes_rejet' => $options['notes'] ?? null
            ]);

            $this->logWorkflowHistory($birthRecord, 'rejete', $validator, [
                'reason' => $options['reason'],
                'notes' => $options['notes'] ?? null,
                'corrections_required' => $options['corrections_required'] ?? []
            ]);

            // Notify submitter
            if ($birthRecord->soumisePar) {
                $birthRecord->soumisePar->notify(new BirthRecordStatusChanged($birthRecord, 'rejete'));
            }

            DB::commit();

            Log::info('Birth record rejected', [
                'birth_record_id' => $birthRecord->id,
                'validator_id' => $validator->id,
                'reason' => $options['reason']
            ]);

            return [
                'success' => true,
                'message' => 'Acte rejeté avec succès',
                'new_status' => 'rejete'
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Rejection error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Erreur lors du rejet',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Archive birth record
     */
    public function archive(BirthRecord $birthRecord, User $user, array $options = []): array
    {
        try {
            if (!$this->canTransition($birthRecord, 'archive')) {
                return [
                    'success' => false,
                    'message' => 'Impossible d\'archiver cet acte'
                ];
            }

            DB::beginTransaction();

            $birthRecord->update([
                'statut' => 'archive',
                'archive_le' => now(),
                'archive_par' => $user->id,
                'raison_archivage' => $options['reason'] ?? null,
                'notes_archivage' => $options['notes'] ?? null
            ]);

            $this->logWorkflowHistory($birthRecord, 'archive', $user, [
                'reason' => $options['reason'] ?? null,
                'notes' => $options['notes'] ?? null,
                'retention_period' => $options['retention_period'] ?? null
            ]);

            DB::commit();

            Log::info('Birth record archived', [
                'birth_record_id' => $birthRecord->id,
                'user_id' => $user->id
            ]);

            return [
                'success' => true,
                'message' => 'Acte archivé avec succès',
                'new_status' => 'archive'
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Archive error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Erreur lors de l\'archivage',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Restore from archive
     */
    public function restore(BirthRecord $birthRecord, User $user, array $options = []): array
    {
        try {
            if ($birthRecord->statut !== 'archive') {
                return [
                    'success' => false,
                    'message' => 'Seuls les actes archivés peuvent être restaurés'
                ];
            }

            DB::beginTransaction();

            $birthRecord->update([
                'statut' => 'valide',
                'restaure_le' => now(),
                'restaure_par' => $user->id,
                'notes_restauration' => $options['notes'] ?? null
            ]);

            $this->logWorkflowHistory($birthRecord, 'valide', $user, [
                'action' => 'restore',
                'notes' => $options['notes'] ?? null,
                'previous_status' => 'archive'
            ]);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Acte restauré avec succès',
                'new_status' => 'valide'
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Restore error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Erreur lors de la restauration',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Bulk validate multiple records
     */
    public function bulkValidate(array $birthRecordIds, User $validator, array $options = []): array
    {
        $results = [];
        $successCount = 0;
        $errorCount = 0;

        foreach ($birthRecordIds as $id) {
            try {
                $birthRecord = BirthRecord::find($id);
                if (!$birthRecord) {
                    $results[] = [
                        'id' => $id,
                        'success' => false,
                        'message' => 'Acte non trouvé'
                    ];
                    $errorCount++;
                    continue;
                }

                $result = $this->validate($birthRecord, $validator, $options);
                $results[] = [
                    'id' => $id,
                    'success' => $result['success'],
                    'message' => $result['message'],
                    'reference' => $result['reference'] ?? null
                ];

                if ($result['success']) {
                    $successCount++;
                } else {
                    $errorCount++;
                }

            } catch (\Exception $e) {
                $results[] = [
                    'id' => $id,
                    'success' => false,
                    'message' => 'Erreur: ' . $e->getMessage()
                ];
                $errorCount++;
            }
        }

        return [
            'success' => true,
            'message' => "Validation terminée: {$successCount} succès, {$errorCount} erreurs",
            'summary' => [
                'total' => count($birthRecordIds),
                'success_count' => $successCount,
                'error_count' => $errorCount
            ],
            'results' => $results
        ];
    }

    /**
     * Check if transition is allowed
     */
    protected function canTransition(BirthRecord $birthRecord, string $newStatus): bool
    {
        $currentStatus = $birthRecord->statut;
        return in_array($newStatus, self::TRANSITIONS[$currentStatus] ?? []);
    }

    /**
     * Validate required fields
     */
    protected function validateRequiredFields(BirthRecord $birthRecord): array
    {
        $requiredFields = [
            'prenom_enfant' => 'Prénom de l\'enfant',
            'nom_enfant' => 'Nom de l\'enfant',
            'date_naissance' => 'Date de naissance',
            'sexe' => 'Sexe',
            'lieu_naissance' => 'Lieu de naissance',
            'prenom_mere' => 'Prénom de la mère',
            'nom_mere' => 'Nom de la mère'
        ];

        $missingFields = [];
        foreach ($requiredFields as $field => $label) {
            if (empty($birthRecord->$field)) {
                $missingFields[] = $label;
            }
        }

        return [
            'valid' => empty($missingFields),
            'missing_fields' => $missingFields
        ];
    }

    /**
     * Generate reference number
     */
    protected function generateReference(BirthRecord $birthRecord): string
    {
        $year = $birthRecord->annee_registre ?? date('Y');
        $sequence = str_pad($birthRecord->numero_registre ?? 1, 4, '0', STR_PAD_LEFT);
        
        return "ACT-{$year}-{$sequence}";
    }

    /**
     * Generate certificate number
     */
    protected function generateCertificateNumber(BirthRecord $birthRecord): string
    {
        $year = date('Y');
        $month = date('m');
        $sequence = BirthRecord::where('statut', 'valide')
            ->whereYear('valide_le', $year)
            ->whereMonth('valide_le', $month)
            ->count() + 1;

        return "CERT-{$year}{$month}-" . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Log workflow history
     */
    protected function logWorkflowHistory(BirthRecord $birthRecord, string $status, User $user, array $metadata = []): void
    {
        WorkflowHistory::create([
            'birth_record_id' => $birthRecord->id,
            'user_id' => $user->id,
            'status' => $status,
            'previous_status' => $birthRecord->getOriginal('statut'),
            'metadata' => $metadata,
            'created_at' => now()
        ]);
    }

    /**
     * Notify validators
     */
    protected function notifyValidators(BirthRecord $birthRecord, string $event): void
    {
        $validators = User::permission('birth-records.validate')->get();
        
        foreach ($validators as $validator) {
            $validator->notify(new BirthRecordStatusChanged($birthRecord, $event));
        }
    }

    /**
     * Notify validation completion
     */
    protected function notifyValidation(BirthRecord $birthRecord, User $validator): void
    {
        // Notify submitter
        if ($birthRecord->soumisePar) {
            $birthRecord->soumisePar->notify(new BirthRecordStatusChanged($birthRecord, 'validated'));
        }

        // Notify supervisors
        $supervisors = User::role('supervisor')->get();
        foreach ($supervisors as $supervisor) {
            $supervisor->notify(new BirthRecordStatusChanged($birthRecord, 'validated'));
        }
    }

    /**
     * Generate official documents
     */
    protected function generateOfficialDocuments(BirthRecord $birthRecord): void
    {
        try {
            $pdfService = app(BirthRecordPdfService::class);
            $pdfService->generateOfficialCertificate($birthRecord);
        } catch (\Exception $e) {
            Log::error('Failed to generate official documents: ' . $e->getMessage());
        }
    }

    /**
     * Get workflow statistics
     */
    public function getWorkflowStatistics(array $options = []): array
    {
        $startDate = $options['start_date'] ?? now()->subDays(30);
        $endDate = $options['end_date'] ?? now();

        return [
            'status_distribution' => BirthRecord::selectRaw('statut, COUNT(*) as count')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('statut')
                ->get(),
            
            'daily_submissions' => BirthRecord::selectRaw('DATE(soumis_le) as date, COUNT(*) as count')
                ->whereBetween('soumis_le', [$startDate, $endDate])
                ->whereNotNull('soumis_le')
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            
            'daily_validations' => BirthRecord::selectRaw('DATE(valide_le) as date, COUNT(*) as count')
                ->whereBetween('valide_le', [$startDate, $endDate])
                ->whereNotNull('valide_le')
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            
            'average_processing_time' => $this->calculateAverageProcessingTime($startDate, $endDate),
            
            'validator_performance' => $this->getValidatorPerformance($startDate, $endDate)
        ];
    }

    /**
     * Calculate average processing time
     */
    protected function calculateAverageProcessingTime(Carbon $startDate, Carbon $endDate): array
    {
        $records = BirthRecord::whereBetween('valide_le', [$startDate, $endDate])
            ->whereNotNull('soumis_le')
            ->whereNotNull('valide_le')
            ->get();

        if ($records->isEmpty()) {
            return ['average_hours' => 0, 'average_days' => 0];
        }

        $totalHours = $records->sum(function ($record) {
            return $record->soumis_le->diffInHours($record->valide_le);
        });

        $averageHours = $totalHours / $records->count();

        return [
            'average_hours' => round($averageHours, 2),
            'average_days' => round($averageHours / 24, 2)
        ];
    }

    /**
     * Get validator performance
     */
    protected function getValidatorPerformance(Carbon $startDate, Carbon $endDate): array
    {
        return BirthRecord::selectRaw('valide_par, COUNT(*) as validated_count, users.name')
            ->join('users', 'birth_records.valide_par', '=', 'users.id')
            ->whereBetween('valide_le', [$startDate, $endDate])
            ->whereNotNull('valide_par')
            ->groupBy('valide_par', 'users.name')
            ->orderBy('validated_count', 'desc')
            ->get()
            ->toArray();
    }
}
