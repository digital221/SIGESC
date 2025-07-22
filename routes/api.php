<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CitizenController;
use App\Http\Controllers\ConsularCardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\PrintJobController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\CardTemplateController;
use App\Http\Controllers\PrinterController;
use App\Http\Controllers\PrintJobItemController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\TranslationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function () {
    // Consulates API removed - single consulate system
    Route::apiResource('citizens', CitizenController::class);
    Route::apiResource('consular-cards', ConsularCardController::class);
    Route::apiResource('documents', DocumentController::class);
    Route::apiResource('print-jobs', PrintJobController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('activity-logs', ActivityLogController::class);
    Route::apiResource('notifications', NotificationController::class);
    Route::apiResource('settings', SettingController::class);
    Route::apiResource('card-templates', CardTemplateController::class);
    Route::apiResource('printers', PrinterController::class);
    Route::apiResource('print-job-items', PrintJobItemController::class);
    Route::apiResource('languages', LanguageController::class);
    Route::apiResource('translations', TranslationController::class);
});
