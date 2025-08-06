<?php

namespace App\Http\Controllers;

use App\Services\BirthRecordOcrService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Models\BirthRecord;
use App\Models\OcrProcessingLog;

class BirthRecordOcrController extends Controller
{
    protected $ocrService;

    public function __construct(BirthRecordOcrService $ocrService)
    {
        $this->middleware(['auth', 'permission:birth-records.create']);
        $this->ocrService = $ocrService;
    }

    /**
     * Process PDF document with OCR
     */
    public function processPdf(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'pdf_file' => 'required|file|mimes:pdf|max:10240', // 10MB max
            'confidence_threshold' => 'nullable|numeric|min:0|max:100',
            'processing_options' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation échouée',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('pdf_file');
            $options = $request->get('processing_options', []);
            
            // Add confidence threshold to options
            if ($request->has('confidence_threshold')) {
                $options['confidence_threshold'] = $request->get('confidence_threshold');
            }

            // Process the PDF
            $result = $this->ocrService->processPdfDocument($file, $options);

            // Log the processing attempt
            $this->logOcrProcessing($file, $result, $request->user());

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Échec du traitement OCR',
                    'error' => $result['error'] ?? 'Erreur inconnue'
                ], 500);
            }

            // Validate extracted data quality
            $validation = $this->ocrService->validateExtractedData($result['structured_data']);

            return response()->json([
                'success' => true,
                'message' => 'Document traité avec succès',
                'data' => [
                    'confidence' => $result['confidence'],
                    'pages_processed' => $result['pages_processed'],
                    'extraction_method' => $result['extraction_method'],
                    'structured_data' => $result['structured_data'],
                    'raw_text' => $result['raw_text'],
                    'validation' => $validation
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('OCR Processing Error: ' . $e->getMessage(), [
                'file' => $request->file('pdf_file')?->getClientOriginalName(),
                'user_id' => $request->user()?->id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du traitement du document',
                'error' => config('app.debug') ? $e->getMessage() : 'Erreur interne'
            ], 500);
        }
    }

    /**
     * Batch process multiple PDF files
     */
    public function batchProcess(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'pdf_files' => 'required|array|min:1|max:10',
            'pdf_files.*' => 'required|file|mimes:pdf|max:10240',
            'confidence_threshold' => 'nullable|numeric|min:0|max:100',
            'auto_create' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation échouée',
                'errors' => $validator->errors()
            ], 422);
        }

        $files = $request->file('pdf_files');
        $results = [];
        $successCount = 0;
        $errorCount = 0;

        foreach ($files as $index => $file) {
            try {
                $options = [
                    'confidence_threshold' => $request->get('confidence_threshold', 75)
                ];

                $result = $this->ocrService->processPdfDocument($file, $options);
                
                // Log processing
                $this->logOcrProcessing($file, $result, $request->user());

                if ($result['success']) {
                    $successCount++;
                    
                    // Auto-create birth record if requested and confidence is high
                    if ($request->get('auto_create') && $result['confidence'] >= 85) {
                        $birthRecord = $this->createBirthRecordFromOcr($result['structured_data'], $request->user());
                        $result['birth_record_id'] = $birthRecord?->id;
                    }
                } else {
                    $errorCount++;
                }

                $results[] = [
                    'file_name' => $file->getClientOriginalName(),
                    'index' => $index,
                    'result' => $result
                ];

            } catch (\Exception $e) {
                $errorCount++;
                $results[] = [
                    'file_name' => $file->getClientOriginalName(),
                    'index' => $index,
                    'result' => [
                        'success' => false,
                        'error' => $e->getMessage()
                    ]
                ];
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Traitement terminé: {$successCount} succès, {$errorCount} erreurs",
            'summary' => [
                'total_files' => count($files),
                'success_count' => $successCount,
                'error_count' => $errorCount
            ],
            'results' => $results
        ]);
    }

    /**
     * Get OCR processing history
     */
    public function getProcessingHistory(Request $request): JsonResponse
    {
        $query = OcrProcessingLog::with('user')
            ->orderBy('created_at', 'desc');

        // Filter by date range
        if ($request->has('start_date')) {
            $query->whereDate('created_at', '>=', $request->get('start_date'));
        }
        
        if ($request->has('end_date')) {
            $query->whereDate('created_at', '<=', $request->get('end_date'));
        }

        // Filter by success status
        if ($request->has('success')) {
            $query->where('success', $request->boolean('success'));
        }

        // Filter by user
        if ($request->has('user_id')) {
            $query->where('user_id', $request->get('user_id'));
        }

        $logs = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }

    /**
     * Get OCR statistics
     */
    public function getStatistics(Request $request): JsonResponse
    {
        $startDate = $request->get('start_date', now()->subDays(30));
        $endDate = $request->get('end_date', now());

        $stats = [
            'total_processed' => OcrProcessingLog::whereBetween('created_at', [$startDate, $endDate])->count(),
            'successful' => OcrProcessingLog::whereBetween('created_at', [$startDate, $endDate])->where('success', true)->count(),
            'failed' => OcrProcessingLog::whereBetween('created_at', [$startDate, $endDate])->where('success', false)->count(),
            'average_confidence' => OcrProcessingLog::whereBetween('created_at', [$startDate, $endDate])
                ->where('success', true)
                ->avg('confidence'),
            'total_pages' => OcrProcessingLog::whereBetween('created_at', [$startDate, $endDate])
                ->where('success', true)
                ->sum('pages_processed'),
        ];

        // Daily processing counts
        $dailyStats = OcrProcessingLog::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count, AVG(confidence) as avg_confidence')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Method distribution
        $methodStats = OcrProcessingLog::whereBetween('created_at', [$startDate, $endDate])
            ->where('success', true)
            ->selectRaw('extraction_method, COUNT(*) as count')
            ->groupBy('extraction_method')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => $stats,
                'daily_stats' => $dailyStats,
                'method_distribution' => $methodStats
            ]
        ]);
    }

    /**
     * Reprocess failed OCR attempts
     */
    public function reprocessFailed(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'log_ids' => 'required|array|min:1',
            'log_ids.*' => 'required|integer|exists:ocr_processing_logs,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation échouée',
                'errors' => $validator->errors()
            ], 422);
        }

        $logs = OcrProcessingLog::whereIn('id', $request->get('log_ids'))
            ->where('success', false)
            ->get();

        $results = [];
        $successCount = 0;

        foreach ($logs as $log) {
            try {
                // Check if original file still exists
                if (!$log->file_path || !file_exists($log->file_path)) {
                    $results[] = [
                        'log_id' => $log->id,
                        'success' => false,
                        'error' => 'Fichier original introuvable'
                    ];
                    continue;
                }

                // Reprocess the file
                $file = new \Illuminate\Http\UploadedFile(
                    $log->file_path,
                    $log->original_filename,
                    'application/pdf',
                    null,
                    true
                );

                $result = $this->ocrService->processPdfDocument($file);

                if ($result['success']) {
                    $successCount++;
                    
                    // Update the log
                    $log->update([
                        'success' => true,
                        'confidence' => $result['confidence'],
                        'pages_processed' => $result['pages_processed'],
                        'extraction_method' => $result['extraction_method'],
                        'extracted_data' => $result['structured_data'],
                        'raw_text' => $result['raw_text'],
                        'reprocessed_at' => now()
                    ]);
                }

                $results[] = [
                    'log_id' => $log->id,
                    'success' => $result['success'],
                    'confidence' => $result['confidence'] ?? null,
                    'error' => $result['error'] ?? null
                ];

            } catch (\Exception $e) {
                $results[] = [
                    'log_id' => $log->id,
                    'success' => false,
                    'error' => $e->getMessage()
                ];
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Retraitement terminé: {$successCount} succès sur " . count($logs) . " tentatives",
            'results' => $results
        ]);
    }

    /**
     * Log OCR processing attempt
     */
    protected function logOcrProcessing($file, array $result, $user): void
    {
        try {
            OcrProcessingLog::create([
                'user_id' => $user->id,
                'original_filename' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'file_path' => null, // Don't store file path for security
                'success' => $result['success'],
                'confidence' => $result['confidence'] ?? null,
                'pages_processed' => $result['pages_processed'] ?? null,
                'extraction_method' => $result['extraction_method'] ?? null,
                'extracted_data' => $result['success'] ? $result['structured_data'] : null,
                'raw_text' => $result['success'] ? $result['raw_text'] : null,
                'error_message' => $result['success'] ? null : ($result['error'] ?? 'Erreur inconnue'),
                'processing_time' => null // Could be added if timing is implemented
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log OCR processing: ' . $e->getMessage());
        }
    }

    /**
     * Create birth record from OCR data
     */
    protected function createBirthRecordFromOcr(array $data, $user): ?BirthRecord
    {
        try {
            // Validate minimum required data
            if (empty($data['prenom_enfant']) || empty($data['nom_enfant'])) {
                return null;
            }

            $birthRecord = BirthRecord::create([
                'annee_registre' => $data['annee_registre'] ?? date('Y'),
                'numero_registre' => $data['numero_registre'] ?? null,
                'registre_reference' => $data['registre_reference'] ?? null,
                'prenom_enfant' => $data['prenom_enfant'],
                'nom_enfant' => $data['nom_enfant'],
                'date_naissance' => $data['date_naissance'] ?? null,
                'heure_naissance' => $data['heure_naissance'] ?? null,
                'sexe' => $data['sexe'] ?? null,
                'lieu_naissance' => $data['lieu_naissance'] ?? null,
                'prenom_mere' => $data['prenom_mere'] ?? null,
                'nom_mere' => $data['nom_mere'] ?? null,
                'prenom_pere' => $data['prenom_pere'] ?? null,
                'nom_pere' => $data['nom_pere'] ?? null,
                'centre' => $data['centre'] ?? null,
                'commune' => $data['commune'] ?? null,
                'ville' => $data['ville'] ?? null,
                'region' => $data['region'] ?? null,
                'statut' => 'brouillon',
                'source' => 'ocr',
                'ajoute_par' => $user->id,
                'notes' => 'Créé automatiquement via OCR'
            ]);

            return $birthRecord;

        } catch (\Exception $e) {
            Log::error('Failed to create birth record from OCR: ' . $e->getMessage());
            return null;
        }
    }
}
