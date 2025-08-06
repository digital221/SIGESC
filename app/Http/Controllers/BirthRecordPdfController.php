<?php

namespace App\Http\Controllers;

use App\Services\BirthRecordPdfService;
use App\Models\BirthRecord;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BirthRecordPdfController extends Controller
{
    protected $pdfService;

    public function __construct(BirthRecordPdfService $pdfService)
    {
        $this->middleware(['auth', 'permission:birth-records.pdf']);
        $this->pdfService = $pdfService;
    }

    /**
     * Generate official birth certificate PDF
     */
    public function generateOfficial(Request $request, BirthRecord $birthRecord): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'watermark' => 'nullable|string|max:20',
                'footer_text' => 'nullable|string|max:200',
                'include_parents' => 'nullable|boolean',
                'include_location' => 'nullable|boolean'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation échouée',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Check if birth record is validated
            if ($birthRecord->statut !== 'valide') {
                return response()->json([
                    'success' => false,
                    'message' => 'Seuls les actes validés peuvent générer un certificat officiel'
                ], 400);
            }

            $options = [
                'watermark' => $request->get('watermark', 'ORIGINAL'),
                'footer_text' => $request->get('footer_text'),
                'include_parents' => $request->boolean('include_parents', true),
                'include_location' => $request->boolean('include_location', true)
            ];

            $result = $this->pdfService->generateOfficialCertificate($birthRecord, $options);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la génération du PDF',
                    'error' => $result['error']
                ], 500);
            }

            // Log the generation
            Log::info('Official birth certificate generated', [
                'birth_record_id' => $birthRecord->id,
                'user_id' => auth()->id(),
                'filename' => $result['filename']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Certificat officiel généré avec succès',
                'data' => [
                    'filename' => $result['filename'],
                    'size' => $result['size'],
                    'download_url' => $result['download_url'],
                    'qr_verification_url' => $result['qr_code']['verification_url']
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('PDF Generation Error: ' . $e->getMessage(), [
                'birth_record_id' => $birthRecord->id,
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération du certificat',
                'error' => config('app.debug') ? $e->getMessage() : 'Erreur interne'
            ], 500);
        }
    }

    /**
     * Generate extract/copy PDF
     */
    public function generateExtract(Request $request, BirthRecord $birthRecord): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'copy_number' => 'nullable|integer|min:1|max:10',
                'purpose' => 'nullable|string|max:100'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation échouée',
                    'errors' => $validator->errors()
                ], 422);
            }

            $options = [
                'copy_number' => $request->get('copy_number', 1),
                'purpose' => $request->get('purpose'),
                'watermark' => 'EXTRAIT'
            ];

            $result = $this->pdfService->generateExtract($birthRecord, $options);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la génération de l\'extrait',
                    'error' => $result['error']
                ], 500);
            }

            // Log the generation
            Log::info('Birth certificate extract generated', [
                'birth_record_id' => $birthRecord->id,
                'user_id' => auth()->id(),
                'copy_number' => $options['copy_number']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Extrait généré avec succès',
                'data' => [
                    'filename' => $result['filename'],
                    'size' => $result['size'],
                    'download_url' => $result['download_url'],
                    'copy_number' => $options['copy_number']
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Extract PDF Generation Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération de l\'extrait',
                'error' => config('app.debug') ? $e->getMessage() : 'Erreur interne'
            ], 500);
        }
    }

    /**
     * Batch generate PDFs for multiple birth records
     */
    public function batchGenerate(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'birth_record_ids' => 'required|array|min:1|max:50',
                'birth_record_ids.*' => 'required|integer|exists:birth_records,id',
                'type' => 'required|in:official,extract',
                'create_archive' => 'nullable|boolean',
                'archive_name' => 'nullable|string|max:100'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation échouée',
                    'errors' => $validator->errors()
                ], 422);
            }

            $birthRecordIds = $request->get('birth_record_ids');
            $type = $request->get('type');
            $createArchive = $request->boolean('create_archive', false);

            // Check permissions for all records
            $birthRecords = BirthRecord::whereIn('id', $birthRecordIds)->get();
            
            if ($type === 'official') {
                $invalidRecords = $birthRecords->where('statut', '!=', 'valide');
                if ($invalidRecords->count() > 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Certains actes ne sont pas validés et ne peuvent générer de certificat officiel',
                        'invalid_records' => $invalidRecords->pluck('id')
                    ], 400);
                }
            }

            $result = $this->pdfService->batchGenerate($birthRecordIds, $type);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la génération en lot',
                    'error' => $result['error'] ?? 'Erreur inconnue'
                ], 500);
            }

            $response = [
                'success' => true,
                'message' => "Génération terminée: {$result['summary']['success_count']} succès, {$result['summary']['error_count']} erreurs",
                'summary' => $result['summary'],
                'results' => $result['results']
            ];

            // Create archive if requested
            if ($createArchive && $result['summary']['success_count'] > 0) {
                $successfulPaths = collect($result['results'])
                    ->where('result.success', true)
                    ->pluck('result.path')
                    ->toArray();

                if (!empty($successfulPaths)) {
                    $archiveName = $request->get('archive_name') ?: 'actes-naissance-' . now()->format('Ymd-His') . '.zip';
                    $archiveResult = $this->pdfService->createBatchArchive($successfulPaths, $archiveName);
                    
                    if ($archiveResult['success']) {
                        $response['archive'] = [
                            'name' => $archiveResult['archive_name'],
                            'size' => $archiveResult['size'],
                            'file_count' => $archiveResult['file_count'],
                            'download_url' => route('birth-records.pdf.download-batch', ['archiveId' => basename($archiveResult['archive_path'], '.zip')])
                        ];
                    }
                }
            }

            return response()->json($response);

        } catch (\Exception $e) {
            Log::error('Batch PDF Generation Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération en lot',
                'error' => config('app.debug') ? $e->getMessage() : 'Erreur interne'
            ], 500);
        }
    }

    /**
     * Download PDF file
     */
    public function download(BirthRecord $birthRecord): Response
    {
        try {
            if (!$birthRecord->pdf_path || !Storage::disk('private')->exists($birthRecord->pdf_path)) {
                abort(404, 'Fichier PDF non trouvé');
            }

            $filename = basename($birthRecord->pdf_path);
            $content = Storage::disk('private')->get($birthRecord->pdf_path);

            // Log the download
            Log::info('Birth certificate PDF downloaded', [
                'birth_record_id' => $birthRecord->id,
                'user_id' => auth()->id(),
                'filename' => $filename
            ]);

            return response($content)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');

        } catch (\Exception $e) {
            Log::error('PDF Download Error: ' . $e->getMessage());
            abort(500, 'Erreur lors du téléchargement');
        }
    }

    /**
     * Preview PDF in browser
     */
    public function preview(BirthRecord $birthRecord): Response
    {
        try {
            if (!$birthRecord->pdf_path || !Storage::disk('private')->exists($birthRecord->pdf_path)) {
                abort(404, 'Fichier PDF non trouvé');
            }

            $content = Storage::disk('private')->get($birthRecord->pdf_path);

            return response($content)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline')
                ->header('Cache-Control', 'private, max-age=3600');

        } catch (\Exception $e) {
            Log::error('PDF Preview Error: ' . $e->getMessage());
            abort(500, 'Erreur lors de l\'aperçu');
        }
    }

    /**
     * Download batch archive
     */
    public function downloadBatch(Request $request, string $archiveId): StreamedResponse
    {
        try {
            $archivePath = storage_path('app/temp/' . $archiveId . '.zip');

            if (!file_exists($archivePath)) {
                abort(404, 'Archive non trouvée');
            }

            // Log the download
            Log::info('Batch archive downloaded', [
                'archive_id' => $archiveId,
                'user_id' => auth()->id()
            ]);

            return response()->streamDownload(function () use ($archivePath) {
                echo file_get_contents($archivePath);
            }, $archiveId . '.zip', [
                'Content-Type' => 'application/zip',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]);

        } catch (\Exception $e) {
            Log::error('Batch Archive Download Error: ' . $e->getMessage());
            abort(500, 'Erreur lors du téléchargement de l\'archive');
        }
    }

    /**
     * Get PDF generation statistics
     */
    public function getStatistics(Request $request): JsonResponse
    {
        try {
            $startDate = $request->get('start_date', now()->subDays(30));
            $endDate = $request->get('end_date', now());

            $stats = [
                'total_generated' => BirthRecord::whereBetween('pdf_generated_at', [$startDate, $endDate])->count(),
                'official_certificates' => BirthRecord::whereBetween('pdf_generated_at', [$startDate, $endDate])
                    ->where('statut', 'valide')
                    ->count(),
                'extracts' => BirthRecord::whereBetween('pdf_generated_at', [$startDate, $endDate])
                    ->whereNotNull('pdf_path')
                    ->count(),
                'total_downloads' => 0, // Would need separate tracking
                'average_generation_time' => 0, // Would need timing implementation
            ];

            // Daily generation counts
            $dailyStats = BirthRecord::whereBetween('pdf_generated_at', [$startDate, $endDate])
                ->selectRaw('DATE(pdf_generated_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'summary' => $stats,
                    'daily_stats' => $dailyStats
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('PDF Statistics Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques',
                'error' => config('app.debug') ? $e->getMessage() : 'Erreur interne'
            ], 500);
        }
    }

    /**
     * Handle PDF generation webhook (for async processing)
     */
    public function handlePdfWebhook(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'birth_record_id' => 'required|integer|exists:birth_records,id',
                'status' => 'required|in:success,failed',
                'pdf_path' => 'nullable|string',
                'error_message' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $birthRecord = BirthRecord::find($request->get('birth_record_id'));
            
            if ($request->get('status') === 'success') {
                $birthRecord->update([
                    'pdf_generated_at' => now(),
                    'pdf_path' => $request->get('pdf_path')
                ]);
            } else {
                Log::error('PDF Generation Failed via Webhook', [
                    'birth_record_id' => $birthRecord->id,
                    'error' => $request->get('error_message')
                ]);
            }

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            Log::error('PDF Webhook Error: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

    /**
     * Test PDF generation (development only)
     */
    public function testPdf(Request $request): JsonResponse
    {
        if (!app()->environment(['local', 'testing', 'staging'])) {
            abort(403, 'Not available in production');
        }

        try {
            // Create a test birth record
            $testRecord = BirthRecord::factory()->create([
                'statut' => 'valide',
                'prenom_enfant' => 'Test',
                'nom_enfant' => 'EXEMPLE',
                'date_naissance' => now()->subYears(1),
                'sexe' => 'masculin',
                'lieu_naissance' => 'Dakar',
                'prenom_mere' => 'Marie',
                'nom_mere' => 'EXEMPLE',
                'prenom_pere' => 'Jean',
                'nom_pere' => 'EXEMPLE'
            ]);

            $result = $this->pdfService->generateOfficialCertificate($testRecord, [
                'watermark' => 'TEST'
            ]);

            // Clean up test record
            $testRecord->delete();

            return response()->json([
                'success' => $result['success'],
                'message' => $result['success'] ? 'Test PDF généré avec succès' : 'Erreur lors du test',
                'data' => $result
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
