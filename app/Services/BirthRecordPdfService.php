<?php

namespace App\Services;

use App\Models\BirthRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BirthRecordPdfService
{
    protected $qrCodeSize = 100;
    protected $qrCodeMargin = 2;
    
    /**
     * Generate official birth certificate PDF with QR code
     */
    public function generateOfficialCertificate(BirthRecord $birthRecord, array $options = []): array
    {
        try {
            // Generate QR code for verification
            $qrCode = $this->generateQrCode($birthRecord);
            
            // Prepare data for PDF
            $data = $this->preparePdfData($birthRecord, $qrCode, $options);
            
            // Generate PDF
            $pdf = Pdf::loadView('pdfs.birth-certificate-official', $data);
            $pdf->setPaper('A4', 'portrait');
            $pdf->setOptions([
                'dpi' => 150,
                'defaultFont' => 'DejaVu Sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'debugKeepTemp' => false
            ]);
            
            // Generate filename
            $filename = $this->generateFilename($birthRecord, 'official');
            
            // Store PDF
            $pdfContent = $pdf->output();
            $storagePath = "birth-certificates/official/{$filename}";
            Storage::disk('private')->put($storagePath, $pdfContent);
            
            // Update birth record with PDF info
            $birthRecord->update([
                'pdf_generated_at' => now(),
                'pdf_path' => $storagePath,
                'qr_code_data' => $qrCode['data'],
                'verification_url' => $qrCode['verification_url']
            ]);
            
            return [
                'success' => true,
                'filename' => $filename,
                'path' => $storagePath,
                'size' => strlen($pdfContent),
                'qr_code' => $qrCode,
                'download_url' => route('birth-records.download-pdf', $birthRecord->id)
            ];
            
        } catch (\Exception $e) {
            \Log::error('PDF Generation Error: ' . $e->getMessage(), [
                'birth_record_id' => $birthRecord->id,
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Generate extract/copy PDF
     */
    public function generateExtract(BirthRecord $birthRecord, array $options = []): array
    {
        try {
            // Generate QR code
            $qrCode = $this->generateQrCode($birthRecord);
            
            // Prepare data
            $data = $this->preparePdfData($birthRecord, $qrCode, $options);
            $data['document_type'] = 'extract';
            $data['copy_number'] = $options['copy_number'] ?? 1;
            
            // Generate PDF
            $pdf = Pdf::loadView('pdfs.birth-certificate-extract', $data);
            $pdf->setPaper('A4', 'portrait');
            
            // Generate filename
            $filename = $this->generateFilename($birthRecord, 'extract');
            
            // Store PDF
            $pdfContent = $pdf->output();
            $storagePath = "birth-certificates/extracts/{$filename}";
            Storage::disk('private')->put($storagePath, $pdfContent);
            
            return [
                'success' => true,
                'filename' => $filename,
                'path' => $storagePath,
                'size' => strlen($pdfContent),
                'qr_code' => $qrCode,
                'download_url' => route('birth-records.download-extract', $birthRecord->id)
            ];
            
        } catch (\Exception $e) {
            \Log::error('Extract PDF Generation Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Generate QR code for birth record verification
     */
    protected function generateQrCode(BirthRecord $birthRecord): array
    {
        // Create verification URL
        $verificationUrl = route('birth-records.verify', [
            'year' => $birthRecord->annee_registre,
            'number' => str_pad($birthRecord->numero_registre, 4, '0', STR_PAD_LEFT)
        ]);
        
        // Generate QR code data
        $qrData = [
            'type' => 'birth_certificate',
            'reference' => $birthRecord->registre_reference,
            'year' => $birthRecord->annee_registre,
            'number' => $birthRecord->numero_registre,
            'child' => $birthRecord->prenom_enfant . ' ' . $birthRecord->nom_enfant,
            'date' => $birthRecord->date_naissance?->format('Y-m-d'),
            'verification_url' => $verificationUrl,
            'generated_at' => now()->toISOString(),
            'checksum' => $this->generateChecksum($birthRecord)
        ];
        
        // Generate QR code image
        $qrCodeSvg = QrCode::size($this->qrCodeSize)
            ->margin($this->qrCodeMargin)
            ->errorCorrection('H')
            ->generate($verificationUrl);
            
        // Convert SVG to base64 for embedding in PDF
        $qrCodeBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrCodeSvg);
        
        return [
            'data' => $qrData,
            'verification_url' => $verificationUrl,
            'svg' => $qrCodeSvg,
            'base64' => $qrCodeBase64
        ];
    }
    
    /**
     * Generate checksum for verification
     */
    protected function generateChecksum(BirthRecord $birthRecord): string
    {
        $data = [
            $birthRecord->registre_reference,
            $birthRecord->prenom_enfant,
            $birthRecord->nom_enfant,
            $birthRecord->date_naissance?->format('Y-m-d'),
            $birthRecord->created_at->timestamp
        ];
        
        return hash('sha256', implode('|', $data));
    }
    
    /**
     * Prepare data for PDF generation
     */
    protected function preparePdfData(BirthRecord $birthRecord, array $qrCode, array $options = []): array
    {
        return [
            'birth_record' => $birthRecord,
            'qr_code' => $qrCode,
            'generation_date' => now(),
            'generation_time' => now()->format('d/m/Y à H:i'),
            'document_number' => $this->generateDocumentNumber($birthRecord),
            'watermark' => $options['watermark'] ?? 'ORIGINAL',
            'footer_text' => $options['footer_text'] ?? 'République du Sénégal - Ministère des Affaires Étrangères',
            'logo_path' => public_path('assets/img/branding/logosn.png'),
            'seal_path' => public_path('assets/img/branding/seal.png'),
            'background_path' => public_path('assets/img/branding/certificate-bg.png'),
            'security_features' => [
                'microtext' => 'SIGESC-SN-' . str_repeat('AUTHENTIQUE-', 50),
                'border_pattern' => $this->generateSecurityBorder(),
                'reference_code' => $this->generateReferenceCode($birthRecord)
            ]
        ];
    }
    
    /**
     * Generate unique document number
     */
    protected function generateDocumentNumber(BirthRecord $birthRecord): string
    {
        return sprintf(
            'SN-%s-%04d-%s',
            $birthRecord->annee_registre,
            $birthRecord->numero_registre,
            strtoupper(Str::random(4))
        );
    }
    
    /**
     * Generate filename for PDF
     */
    protected function generateFilename(BirthRecord $birthRecord, string $type = 'official'): string
    {
        $childName = Str::slug($birthRecord->prenom_enfant . '-' . $birthRecord->nom_enfant);
        $date = now()->format('Ymd-His');
        
        return sprintf(
            'acte-naissance-%s-%s-%s-%s.pdf',
            $type,
            $childName,
            $birthRecord->registre_reference,
            $date
        );
    }
    
    /**
     * Generate security border pattern
     */
    protected function generateSecurityBorder(): string
    {
        $patterns = ['◆', '◇', '●', '○', '■', '□', '▲', '△'];
        $border = '';
        
        for ($i = 0; $i < 200; $i++) {
            $border .= $patterns[array_rand($patterns)];
        }
        
        return $border;
    }
    
    /**
     * Generate reference code for security
     */
    protected function generateReferenceCode(BirthRecord $birthRecord): string
    {
        return strtoupper(hash('crc32', $birthRecord->id . $birthRecord->created_at->timestamp));
    }
    
    /**
     * Batch generate PDFs for multiple birth records
     */
    public function batchGenerate(array $birthRecordIds, string $type = 'official', array $options = []): array
    {
        $results = [];
        $successCount = 0;
        $errorCount = 0;
        
        foreach ($birthRecordIds as $id) {
            try {
                $birthRecord = BirthRecord::findOrFail($id);
                
                if ($type === 'extract') {
                    $result = $this->generateExtract($birthRecord, $options);
                } else {
                    $result = $this->generateOfficialCertificate($birthRecord, $options);
                }
                
                if ($result['success']) {
                    $successCount++;
                } else {
                    $errorCount++;
                }
                
                $results[] = [
                    'birth_record_id' => $id,
                    'result' => $result
                ];
                
            } catch (\Exception $e) {
                $errorCount++;
                $results[] = [
                    'birth_record_id' => $id,
                    'result' => [
                        'success' => false,
                        'error' => $e->getMessage()
                    ]
                ];
            }
        }
        
        return [
            'success' => true,
            'summary' => [
                'total' => count($birthRecordIds),
                'success_count' => $successCount,
                'error_count' => $errorCount
            ],
            'results' => $results
        ];
    }
    
    /**
     * Create ZIP archive of multiple PDFs
     */
    public function createBatchArchive(array $pdfPaths, string $archiveName = null): array
    {
        try {
            $archiveName = $archiveName ?? 'actes-naissance-' . now()->format('Ymd-His') . '.zip';
            $archivePath = storage_path('app/temp/' . $archiveName);
            
            // Create temp directory if it doesn't exist
            $tempDir = dirname($archivePath);
            if (!is_dir($tempDir)) {
                mkdir($tempDir, 0755, true);
            }
            
            $zip = new \ZipArchive();
            if ($zip->open($archivePath, \ZipArchive::CREATE) !== TRUE) {
                throw new \Exception('Cannot create ZIP archive');
            }
            
            foreach ($pdfPaths as $pdfPath) {
                if (Storage::disk('private')->exists($pdfPath)) {
                    $content = Storage::disk('private')->get($pdfPath);
                    $filename = basename($pdfPath);
                    $zip->addFromString($filename, $content);
                }
            }
            
            $zip->close();
            
            return [
                'success' => true,
                'archive_path' => $archivePath,
                'archive_name' => $archiveName,
                'size' => filesize($archivePath),
                'file_count' => count($pdfPaths)
            ];
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Verify QR code data
     */
    public function verifyQrCode(string $qrData): array
    {
        try {
            $data = json_decode($qrData, true);
            
            if (!$data || !isset($data['reference'])) {
                return [
                    'valid' => false,
                    'error' => 'QR code invalide'
                ];
            }
            
            // Find birth record
            $birthRecord = BirthRecord::where('registre_reference', $data['reference'])
                ->where('statut', 'valide')
                ->first();
                
            if (!$birthRecord) {
                return [
                    'valid' => false,
                    'error' => 'Acte de naissance non trouvé ou non validé'
                ];
            }
            
            // Verify checksum
            $expectedChecksum = $this->generateChecksum($birthRecord);
            if ($data['checksum'] !== $expectedChecksum) {
                return [
                    'valid' => false,
                    'error' => 'Données corrompues ou falsifiées'
                ];
            }
            
            return [
                'valid' => true,
                'birth_record' => $birthRecord,
                'verification_date' => now()
            ];
            
        } catch (\Exception $e) {
            return [
                'valid' => false,
                'error' => 'Erreur lors de la vérification: ' . $e->getMessage()
            ];
        }
    }
}
