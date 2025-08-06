<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BirthRecordController;
use App\Http\Controllers\BirthRecordOcrController;
use App\Http\Controllers\BirthRecordPdfController;

/*
|--------------------------------------------------------------------------
| Birth Records Routes
|--------------------------------------------------------------------------
|
| Routes for the Birth Records digitalization module
| Includes CRUD operations, OCR processing, PDF generation, and verification
|
*/

// Main Birth Records Routes (Protected)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard and Statistics
    Route::get('/birth-records/dashboard', [BirthRecordController::class, 'dashboard'])
        ->name('birth-records.dashboard')
        ->middleware('permission:birth-records.view');
    
    Route::get('/birth-records/statistics/api', [BirthRecordController::class, 'getStatistics'])
        ->name('birth-records.statistics.api')
        ->middleware('permission:birth-records.view');
    
    // CRUD Operations
    Route::resource('birth-records', BirthRecordController::class)->except(['destroy'])
        ->middleware('permission:birth-records.view');
    
    Route::post('/birth-records/{birthRecord}/validate', [BirthRecordController::class, 'validateRecord'])
        ->name('birth-records.validate')
        ->middleware('permission:birth-records.validate');
    
    Route::post('/birth-records/{birthRecord}/reject', [BirthRecordController::class, 'reject'])
        ->name('birth-records.reject')
        ->middleware('permission:birth-records.validate');
    
    Route::post('/birth-records/bulk-validate', [BirthRecordController::class, 'bulkValidate'])
        ->name('birth-records.bulk-validate')
        ->middleware('permission:birth-records.validate');
    
    Route::delete('/birth-records/{birthRecord}', [BirthRecordController::class, 'destroy'])
        ->name('birth-records.destroy')
        ->middleware('permission:birth-records.delete');
    
    // Export Functions
    Route::get('/birth-records/export/csv', [BirthRecordController::class, 'exportCsv'])
        ->name('birth-records.export.csv')
        ->middleware('permission:birth-records.export');
    
    Route::get('/birth-records/export/excel', [BirthRecordController::class, 'exportExcel'])
        ->name('birth-records.export.excel')
        ->middleware('permission:birth-records.export');
    
    // OCR Processing Routes
    Route::prefix('birth-records/ocr')->name('birth-records.ocr.')->group(function () {
        
        Route::post('/process-pdf', [BirthRecordOcrController::class, 'processPdf'])
            ->name('process-pdf')
            ->middleware('permission:birth-records.ocr');
        
        Route::post('/batch-process', [BirthRecordOcrController::class, 'batchProcess'])
            ->name('batch-process')
            ->middleware('permission:birth-records.ocr');
        
        Route::get('/history', [BirthRecordOcrController::class, 'getProcessingHistory'])
            ->name('history')
            ->middleware('permission:birth-records.ocr');
        
        Route::get('/statistics', [BirthRecordOcrController::class, 'getStatistics'])
            ->name('statistics')
            ->middleware('permission:birth-records.ocr');
        
        Route::post('/reprocess-failed', [BirthRecordOcrController::class, 'reprocessFailed'])
            ->name('reprocess-failed')
            ->middleware('permission:birth-records.ocr');
    });
    
    // PDF Generation Routes
    Route::prefix('birth-records/pdf')->name('birth-records.pdf.')->group(function () {
        
        Route::post('/{birthRecord}/generate-official', [BirthRecordPdfController::class, 'generateOfficial'])
            ->name('generate-official')
            ->middleware('permission:birth-records.pdf');
        
        Route::post('/{birthRecord}/generate-extract', [BirthRecordPdfController::class, 'generateExtract'])
            ->name('generate-extract')
            ->middleware('permission:birth-records.pdf');
        
        Route::post('/batch-generate', [BirthRecordPdfController::class, 'batchGenerate'])
            ->name('batch-generate')
            ->middleware('permission:birth-records.pdf');
        
        Route::get('/{birthRecord}/download', [BirthRecordPdfController::class, 'download'])
            ->name('download')
            ->middleware('permission:birth-records.pdf');
        
        Route::get('/{birthRecord}/preview', [BirthRecordPdfController::class, 'preview'])
            ->name('preview')
            ->middleware('permission:birth-records.pdf');
        
        Route::get('/batch-download/{archiveId}', [BirthRecordPdfController::class, 'downloadBatch'])
            ->name('download-batch')
            ->middleware('permission:birth-records.pdf');
    });
    
    // Workflow Routes
    Route::prefix('birth-records/workflow')->name('birth-records.workflow.')->group(function () {
        
        Route::post('/{birthRecord}/submit', [BirthRecordController::class, 'submitForValidation'])
            ->name('submit')
            ->middleware('permission:birth-records.edit');
        
        Route::post('/{birthRecord}/approve', [BirthRecordController::class, 'approve'])
            ->name('approve')
            ->middleware('permission:birth-records.approve');
        
        Route::post('/{birthRecord}/archive', [BirthRecordController::class, 'archive'])
            ->name('archive')
            ->middleware('permission:birth-records.archive');
        
        Route::post('/{birthRecord}/restore', [BirthRecordController::class, 'restore'])
            ->name('restore')
            ->middleware('permission:birth-records.restore');
        
        Route::get('/pending', [BirthRecordController::class, 'getPendingRecords'])
            ->name('pending')
            ->middleware('permission:birth-records.validate');
        
        Route::get('/archived', [BirthRecordController::class, 'getArchivedRecords'])
            ->name('archived')
            ->middleware('permission:birth-records.archive');
    });
    
    // Search and Filter Routes
    Route::prefix('birth-records/search')->name('birth-records.search.')->group(function () {
        
        Route::get('/advanced', [BirthRecordController::class, 'advancedSearch'])
            ->name('advanced')
            ->middleware('permission:birth-records.view');
        
        Route::post('/quick', [BirthRecordController::class, 'quickSearch'])
            ->name('quick')
            ->middleware('permission:birth-records.view');
        
        Route::get('/suggestions', [BirthRecordController::class, 'getSearchSuggestions'])
            ->name('suggestions')
            ->middleware('permission:birth-records.view');
    });
    
    // Import Routes
    Route::prefix('birth-records/import')->name('birth-records.import.')->group(function () {
        
        Route::post('/csv', [BirthRecordController::class, 'importCsv'])
            ->name('csv')
            ->middleware('permission:birth-records.import');
        
        Route::post('/excel', [BirthRecordController::class, 'importExcel'])
            ->name('excel')
            ->middleware('permission:birth-records.import');
        
        Route::get('/template', [BirthRecordController::class, 'downloadImportTemplate'])
            ->name('template')
            ->middleware('permission:birth-records.import');
        
        Route::post('/validate', [BirthRecordController::class, 'validateImportData'])
            ->name('validate')
            ->middleware('permission:birth-records.import');
    });
});

// Public Verification Routes (No Authentication Required)
Route::prefix('verify')->name('verify.')->group(function () {
    
    // QR Code Verification
    Route::get('/birth-record/{year}/{number}', [BirthRecordController::class, 'verifyByReference'])
        ->name('birth-record');
    
    // Manual Verification
    Route::post('/birth-record/manual', [BirthRecordController::class, 'verifyManual'])
        ->name('birth-record.manual');
    
    // QR Code Data Verification
    Route::post('/qr-code', [BirthRecordController::class, 'verifyQrCode'])
        ->name('qr-code');
    
    // Verification Statistics (for analytics)
    Route::post('/track', [BirthRecordController::class, 'trackVerification'])
        ->name('track');
});

// API Routes for External Integration
Route::prefix('api/birth-records')->name('api.birth-records.')->middleware(['auth:sanctum'])->group(function () {
    
    // Basic CRUD API
    Route::apiResource('records', BirthRecordController::class);
    
    // OCR API
    Route::post('/ocr/process', [BirthRecordOcrController::class, 'processPdf'])
        ->name('ocr.process');
    
    // PDF API
    Route::post('/{birthRecord}/pdf', [BirthRecordPdfController::class, 'generateOfficial'])
        ->name('pdf.generate');
    
    // Verification API
    Route::post('/verify', [BirthRecordController::class, 'verifyApi'])
        ->name('verify');
    
    // Statistics API
    Route::get('/statistics', [BirthRecordController::class, 'getStatisticsApi'])
        ->name('statistics');
});

// Admin Routes (Super Admin Only)
Route::prefix('admin/birth-records')->name('admin.birth-records.')->middleware(['auth', 'role:admin'])->group(function () {
    
    // System Configuration
    Route::get('/config', [BirthRecordController::class, 'getSystemConfig'])
        ->name('config');
    
    Route::post('/config', [BirthRecordController::class, 'updateSystemConfig'])
        ->name('config.update');
    
    // OCR Configuration
    Route::get('/ocr/config', [BirthRecordOcrController::class, 'getOcrConfig'])
        ->name('ocr.config');
    
    Route::post('/ocr/config', [BirthRecordOcrController::class, 'updateOcrConfig'])
        ->name('ocr.config.update');
    
    // System Maintenance
    Route::post('/maintenance/cleanup', [BirthRecordController::class, 'cleanupSystem'])
        ->name('maintenance.cleanup');
    
    Route::post('/maintenance/reindex', [BirthRecordController::class, 'reindexRecords'])
        ->name('maintenance.reindex');
    
    // Audit Logs
    Route::get('/audit', [BirthRecordController::class, 'getAuditLogs'])
        ->name('audit');
    
    Route::get('/audit/export', [BirthRecordController::class, 'exportAuditLogs'])
        ->name('audit.export');
});

// Webhook Routes (for external integrations)
Route::prefix('webhooks/birth-records')->name('webhooks.birth-records.')->group(function () {
    
    Route::post('/ocr-complete', [BirthRecordOcrController::class, 'handleOcrWebhook'])
        ->name('ocr.complete');
    
    Route::post('/pdf-generated', [BirthRecordPdfController::class, 'handlePdfWebhook'])
        ->name('pdf.generated');
    
    Route::post('/validation-complete', [BirthRecordController::class, 'handleValidationWebhook'])
        ->name('validation.complete');
});

// Development/Testing Routes (Only in non-production environments)
if (app()->environment(['local', 'testing', 'staging'])) {
    Route::prefix('dev/birth-records')->name('dev.birth-records.')->middleware(['auth'])->group(function () {
        
        // Test Data Generation
        Route::post('/generate-test-data', [BirthRecordController::class, 'generateTestData'])
            ->name('generate-test-data');
        
        // OCR Testing
        Route::post('/test-ocr', [BirthRecordOcrController::class, 'testOcr'])
            ->name('test-ocr');
        
        // PDF Testing
        Route::post('/test-pdf', [BirthRecordPdfController::class, 'testPdf'])
            ->name('test-pdf');
        
        // Performance Testing
        Route::get('/performance-test', [BirthRecordController::class, 'performanceTest'])
            ->name('performance-test');
    });
}
