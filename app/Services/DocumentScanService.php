<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Intervention\Image\Facades\Image;

class DocumentScanService
{
    /**
     * Process and optimize a scanned document
     */
    public function processDocument(UploadedFile $file, string $type = 'passport', int $citizenId = null): array
    {
        try {
            // Validate file
            $this->validateFile($file);

            // Generate unique filename
            $filename = $this->generateFilename($file, $type, $citizenId);

            // Determine storage path
            $storagePath = $this->getStoragePath($type);

            // Process based on file type
            if ($this->isImage($file)) {
                $processedPath = $this->processImage($file, $storagePath, $filename);
            } else {
                $processedPath = $this->processPDF($file, $storagePath, $filename);
            }

            // Generate thumbnail for preview
            $thumbnailPath = $this->generateThumbnail($processedPath, $type);

            Log::info('Document processed successfully', [
                'original_name' => $file->getClientOriginalName(),
                'processed_path' => $processedPath,
                'thumbnail_path' => $thumbnailPath,
                'type' => $type,
                'citizen_id' => $citizenId
            ]);

            return [
                'success' => true,
                'path' => $processedPath,
                'thumbnail' => $thumbnailPath,
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType()
            ];

        } catch (\Exception $e) {
            Log::error('Document processing failed', [
                'error' => $e->getMessage(),
                'file' => $file->getClientOriginalName(),
                'type' => $type
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Validate uploaded file
     */
    private function validateFile(UploadedFile $file): void
    {
        // Check file size (5MB max)
        if ($file->getSize() > 5 * 1024 * 1024) {
            throw new \Exception('Le fichier ne doit pas dépasser 5MB');
        }

        // Check file type
        $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new \Exception('Format de fichier non supporté. Utilisez JPG, PNG ou PDF.');
        }

        // Check if file is corrupted
        if (!$file->isValid()) {
            throw new \Exception('Le fichier est corrompu ou invalide');
        }
    }

    /**
     * Generate unique filename
     */
    private function generateFilename(UploadedFile $file, string $type, int $citizenId = null): string
    {
        $extension = $file->getClientOriginalExtension();
        $timestamp = now()->format('Y-m-d_H-i-s');
        $citizenPrefix = $citizenId ? "citizen_{$citizenId}_" : '';

        return "{$citizenPrefix}{$type}_scan_{$timestamp}.{$extension}";
    }

    /**
     * Get storage path based on document type
     */
    private function getStoragePath(string $type): string
    {
        $paths = [
            'passport' => 'citizens/passport_scans',
            'birth_certificate' => 'citizens/birth_certificates',
            'proof_of_address' => 'citizens/proof_of_address',
            'cni' => 'citizens/cni_scans',
            'other' => 'citizens/documents'
        ];

        return $paths[$type] ?? $paths['other'];
    }

    /**
     * Check if file is an image
     */
    private function isImage(UploadedFile $file): bool
    {
        return in_array($file->getMimeType(), ['image/jpeg', 'image/jpg', 'image/png']);
    }

    /**
     * Process image file with optimization
     */
    private function processImage(UploadedFile $file, string $storagePath, string $filename): string
    {
        // Create optimized image
        $image = Image::make($file);

        // Auto-orient based on EXIF data
        $image->orientate();

        // Optimize for document scanning
        $this->optimizeDocumentImage($image);

        // Resize if too large (max 2048px width)
        if ($image->width() > 2048) {
            $image->resize(2048, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
        }

        // Save with high quality
        $fullPath = $storagePath . '/' . $filename;
        Storage::disk('public')->put($fullPath, $image->encode('jpg', 90)->__toString());

        return $fullPath;
    }

    /**
     * Optimize image for document scanning
     */
    private function optimizeDocumentImage($image): void
    {
        // Increase contrast for better text readability
        $image->contrast(15);

        // Slightly increase brightness
        $image->brightness(5);

        // Sharpen the image for better text clarity
        $image->sharpen(10);

        // Convert to grayscale if it improves readability
        // This can be made optional based on user preference
        // $image->greyscale();
    }

    /**
     * Process PDF file
     */
    private function processPDF(UploadedFile $file, string $storagePath, string $filename): string
    {
        // For PDF files, we just store them as-is
        // Future enhancement: could add PDF optimization here
        $fullPath = $storagePath . '/' . $filename;
        Storage::disk('public')->putFileAs($storagePath, $file, $filename);

        return $fullPath;
    }

    /**
     * Generate thumbnail for preview
     */
    private function generateThumbnail(string $filePath, string $type): ?string
    {
        try {
            // Only generate thumbnails for images
            $fullPath = Storage::disk('public')->path($filePath);

            if (!file_exists($fullPath)) {
                return null;
            }

            $mimeType = mime_content_type($fullPath);
            if (!in_array($mimeType, ['image/jpeg', 'image/jpg', 'image/png'])) {
                return null;
            }

            // Create thumbnail
            $image = Image::make($fullPath);
            $image->resize(300, 200, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            // Save thumbnail
            $thumbnailPath = str_replace('.', '_thumb.', $filePath);
            Storage::disk('public')->put($thumbnailPath, $image->encode('jpg', 80)->__toString());

            return $thumbnailPath;

        } catch (\Exception $e) {
            Log::warning('Thumbnail generation failed', [
                'file_path' => $filePath,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Delete document and its thumbnail
     */
    public function deleteDocument(string $filePath): bool
    {
        try {
            // Delete main file
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }

            // Delete thumbnail
            $thumbnailPath = str_replace('.', '_thumb.', $filePath);
            if (Storage::disk('public')->exists($thumbnailPath)) {
                Storage::disk('public')->delete($thumbnailPath);
            }

            return true;

        } catch (\Exception $e) {
            Log::error('Document deletion failed', [
                'file_path' => $filePath,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Get document info
     */
    public function getDocumentInfo(string $filePath): array
    {
        if (!Storage::disk('public')->exists($filePath)) {
            return ['exists' => false];
        }

        $fullPath = Storage::disk('public')->path($filePath);
        $size = Storage::disk('public')->size($filePath);
        $mimeType = mime_content_type($fullPath);
        $lastModified = Storage::disk('public')->lastModified($filePath);

        return [
            'exists' => true,
            'size' => $size,
            'size_human' => $this->formatBytes($size),
            'mime_type' => $mimeType,
            'last_modified' => date('Y-m-d H:i:s', $lastModified),
            'url' => Storage::disk('public')->url($filePath),
            'thumbnail' => $this->getThumbnailUrl($filePath)
        ];
    }

    /**
     * Get thumbnail URL if exists
     */
    private function getThumbnailUrl(string $filePath): ?string
    {
        $thumbnailPath = str_replace('.', '_thumb.', $filePath);

        if (Storage::disk('public')->exists($thumbnailPath)) {
            return Storage::disk('public')->url($thumbnailPath);
        }

        return null;
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Batch process multiple documents
     */
    public function batchProcess(array $files, string $type = 'other', int $citizenId = null): array
    {
        $results = [];

        foreach ($files as $file) {
            $results[] = $this->processDocument($file, $type, $citizenId);
        }

        return $results;
    }

    /**
     * Extract text from document (OCR simulation)
     * This would require additional packages like Tesseract
     */
    public function extractText(string $filePath): array
    {
        // Placeholder for OCR functionality
        // In a real implementation, you would use:
        // - Tesseract OCR for text extraction
        // - Google Vision API
        // - AWS Textract
        // - Azure Computer Vision

        return [
            'success' => false,
            'message' => 'OCR functionality not implemented yet',
            'text' => null
        ];
    }
}
