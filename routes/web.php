<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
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
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ConsularCardValidationController;
use App\Http\Controllers\NotificationTemplateController;
use App\Http\Controllers\Admin\LoginMonitoringController;
use App\Http\Controllers\CivilStatusController;
use App\Http\Controllers\VisaController;
use App\Http\Controllers\LegalizationController;
use App\Http\Controllers\PassportController;
use App\Http\Controllers\ConsularCertificateController;
use App\Http\Controllers\ElectoralAgentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Route de redirection de l'ancienne URL vers la nouvelle
Route::redirect('/admin/login-monitoring', '/activity-logs');

// Route pour servir le fichier de traduction DataTables
Route::get('/assets/js/datatables-fr.json', function () {
  return response()->file(resource_path('js/datatables-fr.json'));
})->name('datatables.fr');

// Route pour le changement de langue (navbar)
Route::get('language/{lang}', function ($lang) {
  if (in_array($lang, ['fr', 'en'])) {
    session(['locale' => $lang]);
  }
  return back();
})->name('language.switch');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
  // Profile utilisateur
  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

  // Dashboard API routes
  Route::get('/api/dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');
  Route::get('/api/dashboard/activities', [DashboardController::class, 'getActivities'])->name('dashboard.activities');
  
  // Routes avancées pour le dashboard SIGESC
  Route::post('/dashboard/search', [DashboardController::class, 'search'])->name('dashboard.search');
  Route::get('/dashboard/urgent-tasks', [DashboardController::class, 'getUrgentTasks'])->name('dashboard.urgent-tasks');
  Route::get('/dashboard/agents-data', [DashboardController::class, 'getAgentsData'])->name('dashboard.agents-data');

  // Routes Citoyens
  Route::prefix('citizens')->name('citizens.')->group(function () {
    Route::get('/', [CitizenController::class, 'index'])->middleware('permission:view_citizens')->name('index');
    Route::get('/dashboard', [CitizenController::class, 'dashboard'])->middleware('permission:view_citizens')->name('dashboard');
    Route::get('/create', [CitizenController::class, 'create'])->middleware('permission:create_citizens')->name('create');
    Route::post('/', [CitizenController::class, 'store'])->middleware('permission:create_citizens')->name('store');
    Route::get('/expired-passports', [CitizenController::class, 'expiredPassports'])->middleware('permission:view_citizens')->name('expired-passports');
    Route::get('/{citizen}', [CitizenController::class, 'show'])->middleware('permission:view_citizens')->name('show');
    Route::get('/{citizen}/edit', [CitizenController::class, 'edit'])->middleware('permission:edit_citizens')->name('edit');
    Route::put('/{citizen}', [CitizenController::class, 'update'])->middleware('permission:edit_citizens')->name('update');
    Route::delete('/{citizen}', [CitizenController::class, 'destroy'])->middleware('permission:delete_citizens')->name('destroy');
  });

  // Routes Rapports
  Route::prefix('reports')->name('reports.')->middleware('permission:view_reports')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');
    Route::get('/citizens', [ReportController::class, 'citizens'])->name('citizens');
    Route::get('/cards', [ReportController::class, 'cards'])->name('cards');
    Route::get('/passports', [ReportController::class, 'passports'])->name('passports');
    Route::get('/visas', [ReportController::class, 'visas'])->name('visas');
    Route::get('/civil-status', [ReportController::class, 'civilStatus'])->name('civil-status');
    Route::get('/legalizations', [ReportController::class, 'legalizations'])->name('legalizations');
    Route::get('/export/{format}', [ReportController::class, 'export'])->name('export');
    Route::post('/generate', [ReportController::class, 'generate'])->name('generate');
  });

  // Routes Cartes Consulaires
  Route::prefix('consular-cards')->name('consular-cards.')->group(function () {
    Route::get('/dashboard', [ConsularCardController::class, 'dashboard'])->name('dashboard');
    Route::get('/', [ConsularCardController::class, 'index'])->name('index');
    Route::get('/create', [ConsularCardController::class, 'create'])->name('create');
    Route::post('/', [ConsularCardController::class, 'store'])->name('store');
    Route::get('/{consularCard}', [ConsularCardController::class, 'show'])->name('show');
    Route::get('/{consularCard}/edit', [ConsularCardController::class, 'edit'])->name('edit');
    Route::put('/{consularCard}', [ConsularCardController::class, 'update'])->name('update');
    Route::delete('/{consularCard}', [ConsularCardController::class, 'destroy'])->name('destroy');
    Route::post('/{consularCard}/submit', [ConsularCardController::class, 'submit'])->name('submit');
    Route::post('/{consularCard}/validate', [ConsularCardController::class, 'validateCard'])->name('validate');
  });

  // Routes legacy pour compatibilité
  Route::get('/cards', [ConsularCardController::class, 'index'])->middleware('permission:view_cards')->name('cards.index');
  Route::get('/cards/{card}', [ConsularCardController::class, 'show'])->middleware('permission:view_cards')->name('cards.show');

  // Routes Utilisateurs
  Route::get('/users', [UserController::class, 'index'])->middleware('permission:view_users')->name('users.index');
  Route::get('/users/{user}', [UserController::class, 'show'])->middleware('permission:view_users')->name('users.show');

  // Routes Passeports
  Route::prefix('passports')->name('passports.')->group(function () {
    Route::get('/dashboard', [PassportController::class, 'dashboard'])->name('dashboard');
    Route::get('/', [PassportController::class, 'index'])->name('index');
    Route::get('/create', [PassportController::class, 'create'])->name('create');
    Route::post('/', [PassportController::class, 'store'])->name('store');
    Route::get('/{passport}', [PassportController::class, 'show'])->name('show');
    Route::get('/{passport}/edit', [PassportController::class, 'edit'])->name('edit');
    Route::put('/{passport}', [PassportController::class, 'update'])->name('update');
    Route::delete('/{passport}', [PassportController::class, 'destroy'])->name('destroy');
    Route::get('/by-type/{type}', [PassportController::class, 'byType'])->name('by-type');
  });

  // Routes Certificats Consulaires
  Route::prefix('consular-certificates')->name('consular-certificates.')->group(function () {
    Route::get('/dashboard', [ConsularCertificateController::class, 'dashboard'])->name('dashboard');
    Route::get('/', [ConsularCertificateController::class, 'index'])->name('index');
    Route::get('/create', [ConsularCertificateController::class, 'create'])->name('create');
    Route::post('/', [ConsularCertificateController::class, 'store'])->name('store');
    Route::get('/{consularCertificate}', [ConsularCertificateController::class, 'show'])->name('show');
    Route::get('/{consularCertificate}/edit', [ConsularCertificateController::class, 'edit'])->name('edit');
    Route::put('/{consularCertificate}', [ConsularCertificateController::class, 'update'])->name('update');
    Route::delete('/{consularCertificate}', [ConsularCertificateController::class, 'destroy'])->name('destroy');
    Route::get('/by-type/{type}', [ConsularCertificateController::class, 'byType'])->name('by-type');
  });

  // Routes Visas
  Route::prefix('visas')->name('visas.')->group(function () {
    Route::get('/dashboard', [VisaController::class, 'dashboard'])->name('dashboard');
    Route::get('/', [VisaController::class, 'index'])->name('index');
    Route::get('/create', [VisaController::class, 'create'])->name('create');
    Route::post('/', [VisaController::class, 'store'])->name('store');
    Route::get('/{visa}', [VisaController::class, 'show'])->name('show');
    Route::get('/{visa}/edit', [VisaController::class, 'edit'])->name('edit');
    Route::put('/{visa}', [VisaController::class, 'update'])->name('update');
    Route::delete('/{visa}', [VisaController::class, 'destroy'])->name('destroy');
  });

  // Routes Légalisations
  Route::prefix('legalizations')->name('legalizations.')->group(function () {
    Route::get('/dashboard', [LegalizationController::class, 'dashboard'])->name('dashboard');
    Route::get('/', [LegalizationController::class, 'index'])->name('index');
    Route::get('/create', [LegalizationController::class, 'create'])->name('create');
    Route::post('/', [LegalizationController::class, 'store'])->name('store');
    Route::get('/{legalization}', [LegalizationController::class, 'show'])->name('show');
    Route::get('/{legalization}/edit', [LegalizationController::class, 'edit'])->name('edit');
    Route::put('/{legalization}', [LegalizationController::class, 'update'])->name('update');
    Route::delete('/{legalization}', [LegalizationController::class, 'destroy'])->name('destroy');
  });

  // Routes État Civil
  Route::prefix('civil-status')->name('civil-status.')->group(function () {
    Route::get('/dashboard', [CivilStatusController::class, 'dashboard'])->name('dashboard');
    Route::get('/', [CivilStatusController::class, 'index'])->name('index');
    Route::get('/create', [CivilStatusController::class, 'create'])->name('create');
    Route::post('/', [CivilStatusController::class, 'store'])->name('store');
    Route::get('/{civilStatus}', [CivilStatusController::class, 'show'])->name('show');
    Route::get('/{civilStatus}/edit', [CivilStatusController::class, 'edit'])->name('edit');
    Route::put('/{civilStatus}', [CivilStatusController::class, 'update'])->name('update');
    Route::delete('/{civilStatus}', [CivilStatusController::class, 'destroy'])->name('destroy');
    
    // Routes spécialisées pour les différents types d'actes
    // Routes d'index pour chaque type
    Route::get('/births', [CivilStatusController::class, 'indexBirths'])->name('births.index');
    Route::get('/marriages', [CivilStatusController::class, 'indexMarriages'])->name('marriages.index');
    Route::get('/deaths', [CivilStatusController::class, 'indexDeaths'])->name('deaths.index');
    Route::get('/recognitions', [CivilStatusController::class, 'indexRecognitions'])->name('recognitions.index');
    Route::get('/corrections', [CivilStatusController::class, 'indexCorrections'])->name('corrections.index');
    Route::get('/late-declarations', [CivilStatusController::class, 'indexLateDeclarations'])->name('late-declarations.index');
    Route::get('/transcriptions', [CivilStatusController::class, 'indexTranscriptions'])->name('transcriptions.index');
    Route::get('/extracts', [CivilStatusController::class, 'indexExtracts'])->name('extracts.index');
    
    // Routes de création pour chaque type
    Route::get('/births/create', [CivilStatusController::class, 'createBirth'])->name('births.create');
    Route::get('/marriages/create', [CivilStatusController::class, 'createMarriage'])->name('marriages.create');
    Route::get('/deaths/create', [CivilStatusController::class, 'createDeath'])->name('deaths.create');
    Route::get('/recognitions/create', [CivilStatusController::class, 'createRecognition'])->name('recognitions.create');
    Route::get('/corrections/create', [CivilStatusController::class, 'createCorrection'])->name('corrections.create');
    Route::get('/late-declarations/create', [CivilStatusController::class, 'createLateDeclaration'])->name('late-declarations.create');
    Route::get('/transcriptions/create', [CivilStatusController::class, 'createTranscription'])->name('transcriptions.create');
    Route::get('/extracts/create', [CivilStatusController::class, 'createExtract'])->name('extracts.create');
  });

  // Routes Administration - Utilisateurs
  Route::prefix('users')->name('users.')->middleware('permission:manage_users')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('/{user}', [UserController::class, 'show'])->name('show');
    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
    Route::put('/{user}', [UserController::class, 'update'])->name('update');
    Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
  });

  // Routes Administration - Paramètres
  Route::prefix('settings')->name('settings.')->middleware('permission:manage_settings')->group(function () {
    Route::get('/', [SettingController::class, 'index'])->name('index');
    Route::get('/modules', [SettingController::class, 'modules'])->name('modules');
    Route::post('/modules', [SettingController::class, 'updateModules'])->name('modules.update');
    Route::get('/general', [SettingController::class, 'general'])->name('general');
    Route::post('/general', [SettingController::class, 'updateGeneral'])->name('general.update');
  });

  // Routes Activity Logs
  Route::prefix('activity-logs')->name('activity-logs.')->middleware('permission:view_activity_logs')->group(function () {
    Route::get('/', [ActivityLogController::class, 'index'])->name('index');
    Route::get('/{activityLog}', [ActivityLogController::class, 'show'])->name('show');
    Route::delete('/{activityLog}', [ActivityLogController::class, 'destroy'])->middleware('permission:delete_activity_logs')->name('destroy');
  });

  // Routes Notifications
  Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->middleware('permission:view_notifications')->name('index');
    Route::get('/dashboard', [NotificationController::class, 'dashboard'])->middleware('permission:view_notifications')->name('dashboard');
    Route::post('/', [NotificationController::class, 'store'])->middleware('permission:create_notifications')->name('store');
    Route::get('/{notification}', [NotificationController::class, 'show'])->middleware('permission:view_notifications')->name('show');
    Route::put('/{notification}', [NotificationController::class, 'update'])->middleware('permission:edit_notifications')->name('update');
    Route::delete('/{notification}', [NotificationController::class, 'destroy'])->middleware('permission:delete_notifications')->name('destroy');
  });

  // Routes supplémentaires pour les utilisateurs
  Route::get('/users/roles', [UserController::class, 'roles'])->middleware('permission:manage_users')->name('users.roles');
  Route::post('/users/roles', [UserController::class, 'storeRole'])->middleware('permission:manage_users')->name('users.roles.store');
  Route::put('/users/roles/{role}', [UserController::class, 'updateRole'])->middleware('permission:manage_users')->name('users.roles.update');
  Route::delete('/users/roles/{role}', [UserController::class, 'destroyRole'])->middleware('permission:manage_users')->name('users.roles.destroy');
  Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->middleware('permission:manage_users')->name('users.toggle-status');

  // Notification templates
  Route::resource('notification-templates', NotificationTemplateController::class)->middleware('can:manage_settings');

  // ==========================================
  // ROUTES ÉLECTIONS CONSULAIRES
  // ==========================================
  Route::prefix('elections')->name('elections.')->middleware('permission:view_elections')->group(function () {
    // Routes principales des scrutins
    Route::get('/', [App\Http\Controllers\Elections\ElectionsController::class, 'index'])->name('index');
    Route::get('/dashboard', [App\Http\Controllers\Elections\ElectionsController::class, 'dashboard'])->name('dashboard');
    Route::get('/create', [App\Http\Controllers\Elections\ElectionsController::class, 'create'])->middleware('permission:create_elections')->name('create');
    Route::post('/', [App\Http\Controllers\Elections\ElectionsController::class, 'store'])->middleware('permission:create_elections')->name('store');
    Route::get('/{scrutin}', [App\Http\Controllers\Elections\ElectionsController::class, 'show'])->name('show');
    Route::get('/{scrutin}/edit', [App\Http\Controllers\Elections\ElectionsController::class, 'edit'])->middleware('permission:edit_elections')->name('edit');
    Route::put('/{scrutin}', [App\Http\Controllers\Elections\ElectionsController::class, 'update'])->middleware('permission:edit_elections')->name('update');
    Route::delete('/{scrutin}', [App\Http\Controllers\Elections\ElectionsController::class, 'destroy'])->middleware('permission:delete_elections')->name('destroy');
    
    // Actions spéciales sur les scrutins
    Route::post('/{scrutin}/activate', [App\Http\Controllers\Elections\ElectionsController::class, 'activate'])->middleware('permission:manage_elections')->name('activate');
    Route::post('/{scrutin}/start-voting', [App\Http\Controllers\Elections\ElectionsController::class, 'startVoting'])->middleware('permission:manage_elections')->name('start-voting');
    Route::post('/{scrutin}/close-voting', [App\Http\Controllers\Elections\ElectionsController::class, 'closeVoting'])->middleware('permission:manage_elections')->name('close-voting');
    Route::post('/{scrutin}/validate-results', [App\Http\Controllers\Elections\ElectionsController::class, 'validateResults'])->middleware('permission:validate_elections')->name('validate-results');
    
    // Exports et rapports
    Route::get('/{scrutin}/export/{format}', [App\Http\Controllers\Elections\ElectionsController::class, 'export'])->middleware('permission:export_elections')->name('export');
    Route::get('/{scrutin}/real-time-api', [App\Http\Controllers\Elections\ElectionsController::class, 'realTimeApi'])->name('real-time-api');
    
    // Mode TV/Kiosque
    Route::get('/{scrutin}/tv-mode', [App\Http\Controllers\Elections\ElectionsController::class, 'tvMode'])->name('tv-mode');
    
    // ==========================================
    // BUREAUX DE VOTE
    // ==========================================
    Route::prefix('bureaux')->name('bureaux.')->group(function () {
      Route::get('/', [App\Http\Controllers\Elections\BureauxVoteController::class, 'index'])->name('index');
      Route::get('/create', [App\Http\Controllers\Elections\BureauxVoteController::class, 'create'])->middleware('permission:create_bureaux')->name('create');
      Route::post('/', [App\Http\Controllers\Elections\BureauxVoteController::class, 'store'])->middleware('permission:create_bureaux')->name('store');
      Route::get('/{bureau}', [App\Http\Controllers\Elections\BureauxVoteController::class, 'show'])->name('show');
      Route::get('/{bureau}/edit', [App\Http\Controllers\Elections\BureauxVoteController::class, 'edit'])->middleware('permission:edit_bureaux')->name('edit');
      Route::put('/{bureau}', [App\Http\Controllers\Elections\BureauxVoteController::class, 'update'])->middleware('permission:edit_bureaux')->name('update');
      Route::delete('/{bureau}', [App\Http\Controllers\Elections\BureauxVoteController::class, 'destroy'])->middleware('permission:delete_bureaux')->name('destroy');
      
      // Actions sur les bureaux
      Route::post('/{bureau}/open', [App\Http\Controllers\Elections\BureauxVoteController::class, 'open'])->middleware('permission:manage_bureaux')->name('open');
      Route::post('/{bureau}/close', [App\Http\Controllers\Elections\BureauxVoteController::class, 'close'])->middleware('permission:manage_bureaux')->name('close');
      Route::post('/{bureau}/suspend', [App\Http\Controllers\Elections\BureauxVoteController::class, 'suspend'])->middleware('permission:manage_bureaux')->name('suspend');
      
      // Géolocalisation
      Route::get('/{bureau}/map', [App\Http\Controllers\Elections\BureauxVoteController::class, 'showMap'])->name('map');
      Route::get('/map/all', [App\Http\Controllers\Elections\BureauxVoteController::class, 'mapAll'])->name('map.all');
    });
    
    // ==========================================
    // ÉLECTEURS
    // ==========================================
    Route::prefix('electeurs')->name('electeurs.')->group(function () {
      Route::get('/', [App\Http\Controllers\Elections\ElecteursController::class, 'index'])->name('index');
      Route::get('/create', [App\Http\Controllers\Elections\ElecteursController::class, 'create'])->middleware('permission:create_electeurs')->name('create');
      Route::post('/', [App\Http\Controllers\Elections\ElecteursController::class, 'store'])->middleware('permission:create_electeurs')->name('store');
      Route::get('/{electeur}', [App\Http\Controllers\Elections\ElecteursController::class, 'show'])->name('show');
      Route::get('/{electeur}/edit', [App\Http\Controllers\Elections\ElecteursController::class, 'edit'])->middleware('permission:edit_electeurs')->name('edit');
      Route::put('/{electeur}', [App\Http\Controllers\Elections\ElecteursController::class, 'update'])->middleware('permission:edit_electeurs')->name('update');
      Route::delete('/{electeur}', [App\Http\Controllers\Elections\ElecteursController::class, 'destroy'])->middleware('permission:delete_electeurs')->name('destroy');
      
      // Actions sur les électeurs
      Route::post('/{electeur}/validate', [App\Http\Controllers\Elections\ElecteursController::class, 'validate'])->middleware('permission:validate_electeurs')->name('validate');
      Route::post('/{electeur}/reject', [App\Http\Controllers\Elections\ElecteursController::class, 'reject'])->middleware('permission:validate_electeurs')->name('reject');
      Route::post('/{electeur}/assign-bureau', [App\Http\Controllers\Elections\ElecteursController::class, 'assignBureau'])->middleware('permission:manage_electeurs')->name('assign-bureau');
      
      // Import/Export
      Route::get('/import/template', [App\Http\Controllers\Elections\ElecteursController::class, 'downloadTemplate'])->name('import.template');
      Route::post('/import', [App\Http\Controllers\Elections\ElecteursController::class, 'import'])->middleware('permission:import_electeurs')->name('import');
      Route::get('/export/{format}', [App\Http\Controllers\Elections\ElecteursController::class, 'export'])->middleware('permission:export_electeurs')->name('export');
    });
    
    // ==========================================
    // CANDIDATS
    // ==========================================
    Route::prefix('candidats')->name('candidats.')->group(function () {
      Route::get('/', [App\Http\Controllers\Elections\CandidatsController::class, 'index'])->name('index');
      Route::get('/create', [App\Http\Controllers\Elections\CandidatsController::class, 'create'])->middleware('permission:create_candidats')->name('create');
      Route::post('/', [App\Http\Controllers\Elections\CandidatsController::class, 'store'])->middleware('permission:create_candidats')->name('store');
      Route::get('/{candidat}', [App\Http\Controllers\Elections\CandidatsController::class, 'show'])->name('show');
      Route::get('/{candidat}/edit', [App\Http\Controllers\Elections\CandidatsController::class, 'edit'])->middleware('permission:edit_candidats')->name('edit');
      Route::put('/{candidat}', [App\Http\Controllers\Elections\CandidatsController::class, 'update'])->middleware('permission:edit_candidats')->name('update');
      Route::delete('/{candidat}', [App\Http\Controllers\Elections\CandidatsController::class, 'destroy'])->middleware('permission:delete_candidats')->name('destroy');
      
      // Actions sur les candidats
      Route::post('/{candidat}/validate', [App\Http\Controllers\Elections\CandidatsController::class, 'validate'])->middleware('permission:validate_candidats')->name('validate');
      Route::post('/{candidat}/reject', [App\Http\Controllers\Elections\CandidatsController::class, 'reject'])->middleware('permission:validate_candidats')->name('reject');
      Route::post('/{candidat}/toggle-status', [App\Http\Controllers\Elections\CandidatsController::class, 'toggleStatus'])->middleware('permission:manage_candidats')->name('toggle-status');
    });
    
    // ==========================================
    // AGENTS ÉLECTORAUX
    // ==========================================
    Route::prefix('agents')->name('agents.')->group(function () {
      Route::get('/', [App\Http\Controllers\Elections\ElectoralAgentController::class, 'index'])->name('index');
      Route::get('/create', [App\Http\Controllers\Elections\ElectoralAgentController::class, 'create'])->middleware('permission:create_agents')->name('create');
      Route::post('/', [App\Http\Controllers\Elections\ElectoralAgentController::class, 'store'])->middleware('permission:create_agents')->name('store');
      Route::get('/{agent}', [App\Http\Controllers\Elections\ElectoralAgentController::class, 'show'])->name('show');
      Route::get('/{agent}/edit', [App\Http\Controllers\Elections\ElectoralAgentController::class, 'edit'])->middleware('permission:edit_agents')->name('edit');
      Route::put('/{agent}', [App\Http\Controllers\Elections\ElectoralAgentController::class, 'update'])->middleware('permission:edit_agents')->name('update');
      Route::delete('/{agent}', [App\Http\Controllers\Elections\ElectoralAgentController::class, 'destroy'])->middleware('permission:delete_agents')->name('destroy');
      
      // Actions sur les agents
      Route::post('/{agent}/certify', [App\Http\Controllers\Elections\ElectoralAgentController::class, 'certify'])->middleware('permission:certify_agents')->name('certify');
      Route::post('/{agent}/assign', [App\Http\Controllers\Elections\ElectoralAgentController::class, 'assign'])->middleware('permission:manage_agents')->name('assign');
      Route::post('/{agent}/attendance', [App\Http\Controllers\Elections\ElectoralAgentController::class, 'markAttendance'])->middleware('permission:manage_agents')->name('attendance');
    });
    
    // ==========================================
    // OBSERVATEURS
    // ==========================================
    Route::prefix('observateurs')->name('observateurs.')->group(function () {
      Route::get('/', [App\Http\Controllers\Elections\ObserversController::class, 'index'])->name('index');
      Route::get('/create', [App\Http\Controllers\Elections\ObserversController::class, 'create'])->middleware('permission:create_observateurs')->name('create');
      Route::post('/', [App\Http\Controllers\Elections\ObserversController::class, 'store'])->middleware('permission:create_observateurs')->name('store');
      Route::get('/{observateur}', [App\Http\Controllers\Elections\ObserversController::class, 'show'])->name('show');
      Route::get('/{observateur}/edit', [App\Http\Controllers\Elections\ObserversController::class, 'edit'])->middleware('permission:edit_observateurs')->name('edit');
      Route::put('/{observateur}', [App\Http\Controllers\Elections\ObserversController::class, 'update'])->middleware('permission:edit_observateurs')->name('update');
      Route::delete('/{observateur}', [App\Http\Controllers\Elections\ObserversController::class, 'destroy'])->middleware('permission:delete_observateurs')->name('destroy');
      
      // Actions sur les observateurs
      Route::post('/{observateur}/accredit', [App\Http\Controllers\Elections\ObserversController::class, 'accredit'])->middleware('permission:accredit_observateurs')->name('accredit');
      Route::post('/{observateur}/revoke', [App\Http\Controllers\Elections\ObserversController::class, 'revokeAccreditation'])->middleware('permission:accredit_observateurs')->name('revoke');
      Route::post('/{observateur}/assign-zone', [App\Http\Controllers\Elections\ObserversController::class, 'assignZone'])->middleware('permission:manage_observateurs')->name('assign-zone');
    });
    
    // ==========================================
    // INCIDENTS
    // ==========================================
    Route::prefix('incidents')->name('incidents.')->group(function () {
      Route::get('/', [App\Http\Controllers\Elections\IncidentsController::class, 'index'])->name('index');
      Route::get('/create', [App\Http\Controllers\Elections\IncidentsController::class, 'create'])->middleware('permission:create_incidents')->name('create');
      Route::post('/', [App\Http\Controllers\Elections\IncidentsController::class, 'store'])->middleware('permission:create_incidents')->name('store');
      Route::get('/{incident}', [App\Http\Controllers\Elections\IncidentsController::class, 'show'])->name('show');
      Route::get('/{incident}/edit', [App\Http\Controllers\Elections\IncidentsController::class, 'edit'])->middleware('permission:edit_incidents')->name('edit');
      Route::put('/{incident}', [App\Http\Controllers\Elections\IncidentsController::class, 'update'])->middleware('permission:edit_incidents')->name('update');
      Route::delete('/{incident}', [App\Http\Controllers\Elections\IncidentsController::class, 'destroy'])->middleware('permission:delete_incidents')->name('destroy');
      
      // Actions sur les incidents
      Route::post('/{incident}/assign', [App\Http\Controllers\Elections\IncidentsController::class, 'assign'])->middleware('permission:manage_incidents')->name('assign');
      Route::post('/{incident}/resolve', [App\Http\Controllers\Elections\IncidentsController::class, 'resolve'])->middleware('permission:resolve_incidents')->name('resolve');
      Route::post('/{incident}/close', [App\Http\Controllers\Elections\IncidentsController::class, 'close'])->middleware('permission:resolve_incidents')->name('close');
      Route::post('/{incident}/escalate', [App\Http\Controllers\Elections\IncidentsController::class, 'escalate'])->middleware('permission:manage_incidents')->name('escalate');
    });
    
    // ==========================================
    // VOTES ET RÉSULTATS
    // ==========================================
    Route::prefix('votes')->name('votes.')->group(function () {
      Route::get('/interface', [App\Http\Controllers\Elections\VotesController::class, 'interface'])->middleware('permission:cast_votes')->name('interface');
      Route::post('/cast', [App\Http\Controllers\Elections\VotesController::class, 'cast'])->middleware('permission:cast_votes')->name('cast');
      Route::get('/verify/{vote}', [App\Http\Controllers\Elections\VotesController::class, 'verify'])->middleware('permission:verify_votes')->name('verify');
    });
    
    Route::prefix('resultats')->name('resultats.')->group(function () {
      Route::get('/', [App\Http\Controllers\Elections\ResultatsController::class, 'index'])->name('index');
      Route::get('/dashboard', [App\Http\Controllers\Elections\ResultatsController::class, 'dashboard'])->name('dashboard');
      Route::post('/consolidate', [App\Http\Controllers\Elections\ResultatsController::class, 'consolidate'])->middleware('permission:consolidate_results')->name('consolidate');
      Route::get('/export/{format}', [App\Http\Controllers\Elections\ResultatsController::class, 'export'])->middleware('permission:export_results')->name('export');
      Route::get('/real-time', [App\Http\Controllers\Elections\ResultatsController::class, 'realTime'])->name('real-time');
    });
    
    // ==========================================
    // STATIONS DE VOTE (VotingStations)
    // ==========================================
    Route::prefix('voting-stations')->name('voting-stations.')->group(function () {
      Route::get('/', [App\Http\Controllers\Elections\VotingStationController::class, 'index'])->name('index');
      Route::get('/create', [App\Http\Controllers\Elections\VotingStationController::class, 'create'])->middleware('permission:create_voting_stations')->name('create');
      Route::post('/', [App\Http\Controllers\Elections\VotingStationController::class, 'store'])->middleware('permission:create_voting_stations')->name('store');
      Route::get('/{station}', [App\Http\Controllers\Elections\VotingStationController::class, 'show'])->name('show');
      Route::get('/{station}/edit', [App\Http\Controllers\Elections\VotingStationController::class, 'edit'])->middleware('permission:edit_voting_stations')->name('edit');
      Route::put('/{station}', [App\Http\Controllers\Elections\VotingStationController::class, 'update'])->middleware('permission:edit_voting_stations')->name('update');
      Route::delete('/{station}', [App\Http\Controllers\Elections\VotingStationController::class, 'destroy'])->middleware('permission:delete_voting_stations')->name('destroy');
      
      // Actions sur les stations
      Route::post('/{station}/activate', [App\Http\Controllers\Elections\VotingStationController::class, 'activate'])->middleware('permission:manage_voting_stations')->name('activate');
      Route::post('/{station}/deactivate', [App\Http\Controllers\Elections\VotingStationController::class, 'deactivate'])->middleware('permission:manage_voting_stations')->name('deactivate');
      
      // Cartes
      Route::get('/{station}/map', [App\Http\Controllers\Elections\VotingStationController::class, 'showMap'])->name('map');
      Route::get('/map/all', [App\Http\Controllers\Elections\VotingStationController::class, 'mapAll'])->name('map.all');
    });
  });
});

require __DIR__ . '/auth.php';
