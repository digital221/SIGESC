<?php

use App\Http\Controllers\ConsularCardPrintController;
use App\Http\Controllers\PrinterController;
use App\Http\Controllers\PrintJobController;
use Illuminate\Support\Facades\Route;

// Ces routes seront incluses dans le groupe middleware auth du fichier web.php

// Routes pour l'impression des cartes consulaires et la gestion recto-verso
Route::prefix('printing')->name('printing.')->group(function () {
    // Imprimantes
    Route::get('printers', [PrinterController::class, 'index'])->name('printers');
    Route::get('printers/create', [PrinterController::class, 'create'])->name('printers.create');
    Route::post('printers', [PrinterController::class, 'store'])->name('printers.store');
    Route::get('printers/{printer}', [PrinterController::class, 'show'])->name('printers.show');
    Route::get('printers/{printer}/edit', [PrinterController::class, 'edit'])->name('printers.edit');
    Route::put('printers/{printer}', [PrinterController::class, 'update'])->name('printers.update');
    Route::delete('printers/{printer}', [PrinterController::class, 'destroy'])->name('printers.destroy');

    // Jobs d'impression
    Route::get('jobs', [PrintJobController::class, 'index'])->name('jobs.index');
    Route::post('jobs/{job}/process', [PrintJobController::class, 'process'])->name('jobs.process');
    Route::post('jobs/{job}/cancel', [PrintJobController::class, 'cancel'])->name('jobs.cancel');
    
    // Impression de cartes consulaires avec gestion recto-verso
    Route::get('cards/{card}', [ConsularCardPrintController::class, 'printForm'])->name('cards.print-form');
    Route::post('cards/{card}', [ConsularCardPrintController::class, 'print'])->name('cards.print');
    Route::post('cards/{card}/whatsapp', [ConsularCardPrintController::class, 'sendWhatsApp'])->name('cards.send-whatsapp');
    Route::get('cards/{card}/preview', [ConsularCardPrintController::class, 'preview'])->name('cards.preview');
});
