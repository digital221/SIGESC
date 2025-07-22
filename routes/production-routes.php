<?php

use App\Http\Controllers\ProductionCardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes de Production des Cartes
|--------------------------------------------------------------------------
|
| Routes pour la génération et gestion des cartes consulaires de production
|
*/

Route::prefix('production')->name('production.')->middleware(['auth'])->group(function () {
    
    // Interface principale de production
    Route::get('/cards', [ProductionCardController::class, 'index'])->name('cards.index');
    
    // Aperçu des cartes
    Route::get('/cards/{card}/preview/{side?}', [ProductionCardController::class, 'preview'])
        ->name('cards.preview')
        ->where('side', 'front|back');
    
    // Génération d'images individuelles
    Route::post('/cards/{card}/generate/{side?}', [ProductionCardController::class, 'generateImage'])
        ->name('cards.generate')
        ->where('side', 'front|back');
    
    // Génération de toutes les images d'une carte
    Route::post('/cards/{card}/generate-all', [ProductionCardController::class, 'generateAllImages'])
        ->name('cards.generate-all');
    
    // Génération en lot
    Route::post('/cards/batch-generate', [ProductionCardController::class, 'batchGenerate'])
        ->name('cards.batch-generate');
    
    // Téléchargement d'images
    Route::get('/cards/{card}/download/{side?}', [ProductionCardController::class, 'downloadImage'])
        ->name('cards.download')
        ->where('side', 'front|back');
    
    // Export complet
    Route::post('/cards/export-all', [ProductionCardController::class, 'exportAll'])
        ->name('cards.export-all');
    
    // Interface de design personnalisé
    Route::get('/cards/{card}/design', [ProductionCardController::class, 'designInterface'])
        ->name('cards.design');
    
    // Sauvegarde de templates
    Route::post('/templates', [ProductionCardController::class, 'saveTemplate'])
        ->name('templates.save');
    
});

// Routes API pour les templates
Route::prefix('api/production')->name('api.production.')->middleware(['auth'])->group(function () {
    
    // Liste des templates
    Route::get('/templates', function () {
        return response()->json(
            \App\Models\CardTemplate::active()->get()
        );
    })->name('templates.index');
    
    // Détails d'un template
    Route::get('/templates/{template}', function (\App\Models\CardTemplate $template) {
        return response()->json($template);
    })->name('templates.show');
    
});
