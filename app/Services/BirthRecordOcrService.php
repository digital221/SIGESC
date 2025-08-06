<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\Image;
use Google\Cloud\Vision\V1\Feature;
use Google\Cloud\Vision\V1\AnnotateImageRequest;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Exception;

class BirthRecordOcrService
{
    protected $tesseractPath;
    protected $googleVisionEnabled;
    protected $confidenceThreshold;
    
    public function __construct()
    {
        $this->tesseractPath = config('services.tesseract.path', '/usr/bin/tesseract');
        $this->googleVisionEnabled = config('services.google_vision.enabled', false);
        $this->confidenceThreshold = config('services.ocr.confidence_threshold', 75);
    }

    /**
     * Process PDF document and extract birth record data
     */
    public function processPdfDocument(UploadedFile $file, array $options = []): array
    {
        try {
            // Store uploaded file temporarily
            $tempPath = $this->storeTempFile($file);
            
            // Convert PDF to images
            $images = $this->convertPdfToImages($tempPath);
            
            // Process each image with OCR
            $extractedData = [];
            $allText = '';
            $totalConfidence = 0;
            $imageCount = 0;
            
            foreach ($images as $imagePath) {
                $result = $this->processImage($imagePath, $options);
                $extractedData[] = $result;
                $allText .= $result['text'] . "\n";
                $totalConfidence += $result['confidence'];
                $imageCount++;
                
                // Clean up image file
                unlink($imagePath);
            }
            
            // Clean up temp PDF
            unlink($tempPath);
            
            // Calculate average confidence
            $averageConfidence = $imageCount > 0 ? $totalConfidence / $imageCount : 0;
            
            // Extract structured data from text
            $structuredData = $this->extractBirthRecordData($allText);
            
            return [
                'success' => true,
                'confidence' => round($averageConfidence, 2),
                'raw_text' => $allText,
                'structured_data' => $structuredData,
                'pages_processed' => $imageCount,
                'extraction_method' => $this->googleVisionEnabled ? 'google_vision' : 'tesseract'
            ];
            
        } catch (Exception $e) {
            Log::error('OCR Processing Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'confidence' => 0,
                'raw_text' => '',
                'structured_data' => [],
                'pages_processed' => 0
            ];
        }
    }

    /**
     * Store uploaded file temporarily
     */
    protected function storeTempFile(UploadedFile $file): string
    {
        $tempDir = storage_path('app/temp/ocr');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        
        $tempPath = $tempDir . '/' . uniqid('ocr_') . '.pdf';
        $file->move(dirname($tempPath), basename($tempPath));
        
        return $tempPath;
    }

    /**
     * Convert PDF to images using ImageMagick
     */
    protected function convertPdfToImages(string $pdfPath): array
    {
        $tempDir = dirname($pdfPath);
        $basename = pathinfo($pdfPath, PATHINFO_FILENAME);
        $outputPattern = $tempDir . '/' . $basename . '_%d.png';
        
        // Use ImageMagick to convert PDF to PNG images
        $command = sprintf(
            'convert -density 300 -quality 100 "%s" "%s"',
            escapeshellarg($pdfPath),
            escapeshellarg($outputPattern)
        );
        
        exec($command, $output, $returnCode);
        
        if ($returnCode !== 0) {
            throw new Exception('Failed to convert PDF to images');
        }
        
        // Find generated images
        $images = glob($tempDir . '/' . $basename . '_*.png');
        
        // If only one page, ImageMagick might not add page number
        if (empty($images)) {
            $singleImage = $tempDir . '/' . $basename . '.png';
            if (file_exists($singleImage)) {
                $images = [$singleImage];
            }
        }
        
        return $images;
    }

    /**
     * Process single image with OCR
     */
    protected function processImage(string $imagePath, array $options = []): array
    {
        if ($this->googleVisionEnabled) {
            return $this->processWithGoogleVision($imagePath, $options);
        } else {
            return $this->processWithTesseract($imagePath, $options);
        }
    }

    /**
     * Process image with Google Vision API
     */
    protected function processWithGoogleVision(string $imagePath, array $options = []): array
    {
        try {
            $client = new ImageAnnotatorClient([
                'keyFilePath' => config('services.google_vision.key_file')
            ]);
            
            $image = new Image();
            $image->setContent(file_get_contents($imagePath));
            
            $feature = new Feature();
            $feature->setType(Feature\Type::TEXT_DETECTION);
            
            $request = new AnnotateImageRequest();
            $request->setImage($image);
            $request->setFeatures([$feature]);
            
            $response = $client->batchAnnotateImages([$request]);
            $annotations = $response->getResponses()[0];
            
            if ($annotations->hasError()) {
                throw new Exception($annotations->getError()->getMessage());
            }
            
            $textAnnotation = $annotations->getTextAnnotations()[0] ?? null;
            $text = $textAnnotation ? $textAnnotation->getDescription() : '';
            
            // Calculate confidence from bounding box data
            $confidence = $this->calculateGoogleVisionConfidence($annotations);
            
            return [
                'text' => $text,
                'confidence' => $confidence,
                'method' => 'google_vision'
            ];
            
        } catch (Exception $e) {
            Log::error('Google Vision OCR Error: ' . $e->getMessage());
            
            // Fallback to Tesseract
            return $this->processWithTesseract($imagePath, $options);
        }
    }

    /**
     * Process image with Tesseract OCR
     */
    protected function processWithTesseract(string $imagePath, array $options = []): array
    {
        try {
            $ocr = new TesseractOCR($imagePath);
            $ocr->executable($this->tesseractPath);
            $ocr->lang('fra'); // French language
            $ocr->configFile('hocr'); // Get confidence data
            
            // Set additional options
            if (isset($options['psm'])) {
                $ocr->psm($options['psm']);
            } else {
                $ocr->psm(6); // Uniform block of text
            }
            
            $text = $ocr->run();
            
            // Get confidence data
            $hocrOutput = $ocr->hocr();
            $confidence = $this->calculateTesseractConfidence($hocrOutput);
            
            return [
                'text' => $text,
                'confidence' => $confidence,
                'method' => 'tesseract'
            ];
            
        } catch (Exception $e) {
            Log::error('Tesseract OCR Error: ' . $e->getMessage());
            
            return [
                'text' => '',
                'confidence' => 0,
                'method' => 'tesseract',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Calculate confidence from Google Vision response
     */
    protected function calculateGoogleVisionConfidence($annotations): float
    {
        $textAnnotations = $annotations->getTextAnnotations();
        if (count($textAnnotations) <= 1) {
            return 85.0; // Default confidence for Google Vision
        }
        
        $totalConfidence = 0;
        $wordCount = 0;
        
        // Skip first annotation (full text) and process individual words
        for ($i = 1; $i < count($textAnnotations); $i++) {
            $annotation = $textAnnotations[$i];
            // Google Vision doesn't provide direct confidence, estimate based on text quality
            $confidence = $this->estimateTextQuality($annotation->getDescription());
            $totalConfidence += $confidence;
            $wordCount++;
        }
        
        return $wordCount > 0 ? $totalConfidence / $wordCount : 85.0;
    }

    /**
     * Calculate confidence from Tesseract HOCR output
     */
    protected function calculateTesseractConfidence(string $hocrOutput): float
    {
        preg_match_all('/x_wconf (\d+)/', $hocrOutput, $matches);
        
        if (empty($matches[1])) {
            return 70.0; // Default confidence
        }
        
        $confidences = array_map('intval', $matches[1]);
        return array_sum($confidences) / count($confidences);
    }

    /**
     * Estimate text quality for Google Vision
     */
    protected function estimateTextQuality(string $text): float
    {
        $length = strlen($text);
        $alphaCount = preg_match_all('/[a-zA-ZÀ-ÿ]/', $text);
        $digitCount = preg_match_all('/\d/', $text);
        $specialCount = preg_match_all('/[^\w\s]/', $text);
        
        if ($length === 0) return 0;
        
        $alphaRatio = $alphaCount / $length;
        $digitRatio = $digitCount / $length;
        $specialRatio = $specialCount / $length;
        
        // Higher confidence for text with good alpha/digit ratio
        $baseConfidence = 70;
        $baseConfidence += ($alphaRatio * 20);
        $baseConfidence += ($digitRatio * 10);
        $baseConfidence -= ($specialRatio * 15);
        
        return max(0, min(100, $baseConfidence));
    }

    /**
     * Extract structured birth record data from raw text
     */
    protected function extractBirthRecordData(string $text): array
    {
        $data = [
            'annee_registre' => null,
            'numero_registre' => null,
            'registre_reference' => null,
            'prenom_enfant' => null,
            'nom_enfant' => null,
            'date_naissance' => null,
            'heure_naissance' => null,
            'sexe' => null,
            'lieu_naissance' => null,
            'prenom_mere' => null,
            'nom_mere' => null,
            'prenom_pere' => null,
            'nom_pere' => null,
            'centre' => null,
            'commune' => null,
            'ville' => null,
            'region' => null
        ];

        // Clean and normalize text
        $text = $this->normalizeText($text);
        
        // Extract year (4 digits, likely between 1900-2030)
        if (preg_match('/\b(19\d{2}|20[0-3]\d)\b/', $text, $matches)) {
            $data['annee_registre'] = $matches[1];
        }
        
        // Extract registry number (various patterns)
        if (preg_match('/(?:n°|numéro|num)[:\s]*(\d+)/i', $text, $matches)) {
            $data['numero_registre'] = $matches[1];
        }
        
        // Extract dates (DD/MM/YYYY or DD-MM-YYYY)
        if (preg_match('/\b(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})\b/', $text, $matches)) {
            $data['date_naissance'] = sprintf('%04d-%02d-%02d', $matches[3], $matches[2], $matches[1]);
        }
        
        // Extract time (HH:MM)
        if (preg_match('/\b(\d{1,2})[h:](\d{2})\b/', $text, $matches)) {
            $data['heure_naissance'] = sprintf('%02d:%02d', $matches[1], $matches[2]);
        }
        
        // Extract gender
        if (preg_match('/\b(masculin|féminin|garçon|fille|m|f)\b/i', $text, $matches)) {
            $gender = strtolower($matches[1]);
            if (in_array($gender, ['masculin', 'garçon', 'm'])) {
                $data['sexe'] = 'masculin';
            } elseif (in_array($gender, ['féminin', 'fille', 'f'])) {
                $data['sexe'] = 'féminin';
            }
        }
        
        // Extract names using common patterns
        $this->extractNames($text, $data);
        
        // Extract locations
        $this->extractLocations($text, $data);
        
        return array_filter($data, function($value) {
            return $value !== null && $value !== '';
        });
    }

    /**
     * Extract names from text
     */
    protected function extractNames(string $text, array &$data): void
    {
        // Common patterns for names in French birth certificates
        $patterns = [
            'child_name' => '/(?:enfant|né|nommé)[:\s]+([A-ZÀ-Ÿ][a-zà-ÿ]+(?:\s+[A-ZÀ-Ÿ][a-zà-ÿ]+)*)/i',
            'mother_name' => '/(?:mère|de)[:\s]+([A-ZÀ-Ÿ][a-zà-ÿ]+(?:\s+[A-ZÀ-Ÿ][a-zà-ÿ]+)*)/i',
            'father_name' => '/(?:père|et de)[:\s]+([A-ZÀ-Ÿ][a-zà-ÿ]+(?:\s+[A-ZÀ-Ÿ][a-zà-ÿ]+)*)/i'
        ];
        
        foreach ($patterns as $type => $pattern) {
            if (preg_match($pattern, $text, $matches)) {
                $fullName = trim($matches[1]);
                $nameParts = explode(' ', $fullName);
                
                if ($type === 'child_name') {
                    $data['prenom_enfant'] = $nameParts[0];
                    if (count($nameParts) > 1) {
                        $data['nom_enfant'] = implode(' ', array_slice($nameParts, 1));
                    }
                } elseif ($type === 'mother_name') {
                    $data['prenom_mere'] = $nameParts[0];
                    if (count($nameParts) > 1) {
                        $data['nom_mere'] = implode(' ', array_slice($nameParts, 1));
                    }
                } elseif ($type === 'father_name') {
                    $data['prenom_pere'] = $nameParts[0];
                    if (count($nameParts) > 1) {
                        $data['nom_pere'] = implode(' ', array_slice($nameParts, 1));
                    }
                }
            }
        }
    }

    /**
     * Extract location information
     */
    protected function extractLocations(string $text, array &$data): void
    {
        // Common Senegalese regions and cities
        $regions = ['Dakar', 'Thiès', 'Saint-Louis', 'Diourbel', 'Louga', 'Fatick', 'Kaolack', 'Kolda', 'Ziguinchor', 'Tambacounda', 'Kaffrine', 'Kédougou', 'Matam', 'Sédhiou'];
        $cities = ['Dakar', 'Pikine', 'Guédiawaye', 'Rufisque', 'Thiès', 'Kaolack', 'Saint-Louis', 'Ziguinchor', 'Diourbel', 'Louga'];
        
        // Extract region
        foreach ($regions as $region) {
            if (stripos($text, $region) !== false) {
                $data['region'] = $region;
                break;
            }
        }
        
        // Extract city
        foreach ($cities as $city) {
            if (stripos($text, $city) !== false) {
                $data['ville'] = $city;
                break;
            }
        }
        
        // Extract birth place pattern
        if (preg_match('/(?:né|naissance)[:\s]+(?:à|au|en)[:\s]+([A-ZÀ-Ÿ][a-zà-ÿ]+(?:\s+[A-ZÀ-Ÿ][a-zà-ÿ]+)*)/i', $text, $matches)) {
            $data['lieu_naissance'] = trim($matches[1]);
        }
    }

    /**
     * Normalize text for better extraction
     */
    protected function normalizeText(string $text): string
    {
        // Remove extra whitespace
        $text = preg_replace('/\s+/', ' ', $text);
        
        // Fix common OCR errors
        $replacements = [
            'O' => '0', // Common OCR confusion
            'l' => '1', // In numeric contexts
            'S' => '5', // In numeric contexts
        ];
        
        // Apply replacements carefully (only in numeric contexts)
        $text = preg_replace_callback('/\b\d*[Ol]\d*\b/', function($matches) {
            return str_replace(['O', 'l'], ['0', '1'], $matches[0]);
        }, $text);
        
        return trim($text);
    }

    /**
     * Validate extracted data quality
     */
    public function validateExtractedData(array $data): array
    {
        $validation = [
            'score' => 0,
            'issues' => [],
            'suggestions' => []
        ];
        
        $maxScore = 100;
        $currentScore = 0;
        
        // Check required fields
        $requiredFields = ['prenom_enfant', 'nom_enfant', 'date_naissance'];
        foreach ($requiredFields as $field) {
            if (!empty($data[$field])) {
                $currentScore += 20;
            } else {
                $validation['issues'][] = "Champ requis manquant: {$field}";
            }
        }
        
        // Check date format
        if (!empty($data['date_naissance'])) {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['date_naissance'])) {
                $validation['issues'][] = "Format de date invalide";
                $validation['suggestions'][] = "Vérifiez le format de la date (YYYY-MM-DD)";
            } else {
                $currentScore += 10;
            }
        }
        
        // Check names format
        foreach (['prenom_enfant', 'nom_enfant', 'prenom_mere', 'nom_mere', 'prenom_pere', 'nom_pere'] as $field) {
            if (!empty($data[$field])) {
                if (preg_match('/^[A-ZÀ-Ÿ][a-zà-ÿ\s\-\']+$/', $data[$field])) {
                    $currentScore += 5;
                } else {
                    $validation['issues'][] = "Format de nom suspect: {$field}";
                }
            }
        }
        
        $validation['score'] = min(100, ($currentScore / $maxScore) * 100);
        
        return $validation;
    }
}
