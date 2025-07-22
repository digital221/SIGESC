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
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ConsularCardValidationController;
use App\Http\Controllers\NotificationTemplateController;
use App\Http\Controllers\Admin\LoginMonitoringController;

Route::get('/', function () {
  return view('welcome');
});

// Routes pour accéder au monitoring des connexions
Route::get('/activity-logs', [App\Http\Controllers\Admin\LoginMonitoringController::class, 'index'])->name('activity.logs');
Route::get('/activity-logs/export', [App\Http\Controllers\Admin\LoginMonitoringController::class, 'export'])->name('activity.logs.export');
Route::delete('/activity-logs/{id}', [App\Http\Controllers\Admin\LoginMonitoringController::class, 'destroy'])->name('activity.logs.destroy');
Route::delete('/activity-logs', [App\Http\Controllers\Admin\LoginMonitoringController::class, 'clear'])->name('activity.logs.clear');

// Route de redirection de l'ancienne URL vers la nouvelle
Route::redirect('/admin/login-monitoring', '/activity-logs');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
  // Dashboard API routes
  Route::get('/api/dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');
  Route::get('/api/dashboard/activities', [DashboardController::class, 'getActivities'])->name('dashboard.activities');

  // Settings API routes
  Route::get('/api/card-validity-settings', [SettingController::class, 'getCardValiditySettings'])->name('api.card-validity-settings');

  // Consulats - Supprimé car chaque instance gère un seul consulat

  // Citoyens
  Route::get('citizens/expired-passports', [CitizenController::class, 'expiredPassports'])->name('citizens.expired-passports');
  Route::resource('citizens', CitizenController::class);
  Route::get('citizens/{citizen}/preview', [CitizenController::class, 'preview'])->name('citizens.preview');
  Route::post('citizens/{citizen}/toggle-status', [CitizenController::class, 'toggleStatus'])->name('citizens.toggle-status');

  // AJAX Routes for web interface (non-API, uses web auth)
  Route::get('ajax/citizens/search', [CitizenController::class, 'search'])->name('ajax.citizens.search');
  Route::get('ajax/citizens/{citizen}/cards', [CitizenController::class, 'getCards'])->name('ajax.citizens.cards');
  Route::get('ajax/settings/card-validity', [SettingController::class, 'getCardValiditySettings'])->name('ajax.settings.card-validity');
  
  // Aperçu de la carte consulaire depuis la liste des citoyens
  Route::get('citizens/{citizen}/card-preview', [CitizenController::class, 'cardPreview'])->name('citizens.card-preview');

  // Cartes consulaires
  Route::resource('consular-cards', ConsularCardController::class);
  Route::get('consular-cards/data', [ConsularCardController::class, 'getCardsData'])->name('consular-cards.data');
  Route::get('consular-cards/{consularCard}/details', [ConsularCardController::class, 'getDetails'])->name('consular-cards.details');
  Route::get('consular-cards/status/pending', [ConsularCardController::class, 'pending'])->name('consular-cards.pending');
  Route::get('consular-cards/print/queue', [ConsularCardController::class, 'printQueue'])->name('consular-cards.print-queue');
  Route::post('consular-cards/{card}/approve', [ConsularCardController::class, 'approve'])->name('consular-cards.approve');
  Route::post('consular-cards/{card}/reject', [ConsularCardController::class, 'reject'])->name('consular-cards.reject');
  Route::post('consular-cards/{card}/print', [ConsularCardController::class, 'print'])->name('consular-cards.print');
  Route::post('consular-cards/{card}/deliver', [ConsularCardController::class, 'deliver'])->name('consular-cards.deliver');
  Route::get('consular-cards/{consularCard}/print-card', [ConsularCardController::class, 'printCard'])->name('consular-cards.print-card');
  Route::post('citizens/{citizen}/create-card-automatic', [ConsularCardController::class, 'createAutomatic'])->name('consular-cards.create-automatic');

  // WhatsApp Communication for Citizens
  Route::post('citizens/{citizen}/send-whatsapp-message', [CitizenController::class, 'sendWhatsAppMessage'])->name('citizens.send-whatsapp-message');
  Route::post('citizens/{citizen}/send-document-request', [CitizenController::class, 'sendDocumentRequest'])->name('citizens.send-document-request');
  Route::post('citizens/{citizen}/send-quick-message', [CitizenController::class, 'sendQuickMessage'])->name('citizens.send-quick-message');
  Route::get('citizens/{citizen}/whatsapp-messages', [CitizenController::class, 'getWhatsAppMessages'])->name('citizens.whatsapp-messages');
  Route::get('citizens/{citizen}/whatsapp-history', [CitizenController::class, 'whatsappHistory'])->name('citizens.whatsapp-history');
  
  // Citizen Status Management
  Route::post('citizens/{citizen}/toggle-status', [CitizenController::class, 'toggleStatus'])->name('citizens.toggle-status');

  // Documents
  Route::resource('documents', DocumentController::class);

  // Impression
  Route::prefix('printing')->name('printing.')->group(function () {
    Route::get('jobs', [PrintJobController::class, 'index'])->name('jobs');
    Route::get('printers', [PrinterController::class, 'index'])->name('printers');
    Route::post('jobs/{job}/process', [PrintJobController::class, 'process'])->name('jobs.process');
    Route::post('jobs/{job}/cancel', [PrintJobController::class, 'cancel'])->name('jobs.cancel');
  });

  // Rapports
  Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('citizens', [ReportController::class, 'citizens'])->name('citizens');
    Route::get('cards', [ReportController::class, 'cards'])->name('cards');
    Route::get('export/{type}', [ReportController::class, 'export'])->name('export');
  });

  // Notifications avancées
  Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/', [NotificationController::class, 'store'])->name('store');
    Route::get('{notification}', [NotificationController::class, 'show'])->name('show');
    Route::delete('{notification}', [NotificationController::class, 'destroy'])->name('destroy');
    Route::post('{notification}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('mark-as-read');
    Route::post('{notification}/mark-as-unread', [NotificationController::class, 'markAsUnread'])->name('mark-as-unread');
    Route::post('mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-as-read');
    Route::delete('clear-read', [NotificationController::class, 'clearRead'])->name('clear-read');
    Route::get('export', [NotificationController::class, 'export'])->name('export');
    Route::get('counters', [NotificationController::class, 'counters'])->name('counters');
    Route::post('settings', [NotificationController::class, 'saveSettings'])->name('settings');
  });

  // Paramètres système
  Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/', [SettingController::class, 'index'])->name('index');
    Route::get('consulate', [SettingController::class, 'consulate'])->name('consulate');
    Route::put('consulate', [SettingController::class, 'updateConsulate'])->name('consulate.update');
    Route::post('general', [SettingController::class, 'updateGeneral'])->name('general');
    Route::post('email', [SettingController::class, 'updateEmail'])->name('email');
    Route::post('security', [SettingController::class, 'updateSecurity'])->name('security');
    Route::post('notifications', [SettingController::class, 'updateNotifications'])->name('notifications');
    Route::post('backup', [SettingController::class, 'updateBackup'])->name('backup');
    Route::post('cards', [SettingController::class, 'updateCards'])->name('cards');
    Route::post('test-email', [SettingController::class, 'testEmail'])->name('test-email');
    Route::post('create-backup', [SettingController::class, 'createBackup'])->name('create-backup');
    Route::get('download-backup/{filename}', [SettingController::class, 'downloadBackup'])->name('download-backup');
    Route::delete('delete-backup/{filename}', [SettingController::class, 'deleteBackup'])->name('delete-backup');
    Route::post('reset-defaults', [SettingController::class, 'resetDefaults'])->name('reset-defaults');

    // WhatsApp Settings
    Route::get('whatsapp', [SettingController::class, 'whatsapp'])->name('whatsapp');
    Route::put('whatsapp', [SettingController::class, 'updateWhatsApp'])->name('whatsapp.update');
    Route::post('whatsapp/test', [SettingController::class, 'testWhatsApp'])->name('whatsapp.test');

    // WhatsApp History and Messages
    Route::get('whatsapp/history', [SettingController::class, 'whatsappHistory'])->name('whatsapp.history');
    Route::post('whatsapp/test/send', [SettingController::class, 'sendTestMessage'])->name('whatsapp.test.send');
    Route::post('whatsapp/messages/{message}/resend', [SettingController::class, 'resendMessage'])->name('whatsapp.message.resend');
    Route::delete('whatsapp/messages/{message}', [SettingController::class, 'deleteMessage'])->name('whatsapp.message.delete');
    Route::get('whatsapp/messages/{message}', [SettingController::class, 'getMessageDetails'])->name('whatsapp.messages.details');
  });

  // Gestion des rôles et permissions (doit être AVANT la ressource users)
  Route::get('users/roles', [UserController::class, 'roles'])->name('users.roles');
  Route::post('users/roles', [UserController::class, 'storeRole'])->name('users.roles.store');
  Route::put('users/roles/{role}', [UserController::class, 'updateRole'])->name('users.roles.update');
  Route::delete('users/roles/{role}', [UserController::class, 'destroyRole'])->name('users.roles.destroy');
  Route::post('users/{user}/assign-role', [UserController::class, 'assignRole'])->name('users.assign-role');
  Route::post('users/{user}/assign-permission', [UserController::class, 'assignPermission'])->name('users.assign-permission');

  // Administration
  Route::resource('users', UserController::class);
  Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
  Route::resource('activity-logs', ActivityLogController::class)->only(['index', 'show']);
  Route::resource('notifications', NotificationController::class);
  Route::resource('settings', SettingController::class);
  Route::resource('card-templates', CardTemplateController::class);
  Route::resource('printers', PrinterController::class);
  Route::resource('print-job-items', PrintJobItemController::class);
  Route::resource('languages', LanguageController::class);
  Route::resource('translations', TranslationController::class);

  // Routes pour la gestion des rôles
  Route::middleware(['auth', 'permission:view_users'])->group(function () {
    Route::resource('roles', RoleController::class);
  });

  // Routes pour le monitoring des connexions
  Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/login-monitoring', [LoginMonitoringController::class, 'index'])->name('login-monitoring.index');
    Route::get('/login-monitoring/export', [LoginMonitoringController::class, 'export'])->name('login-monitoring.export');
    Route::delete('/login-monitoring/{loginHistory}', [LoginMonitoringController::class, 'destroy'])->name('login-monitoring.destroy');
    Route::post('/login-monitoring/clear', [LoginMonitoringController::class, 'clear'])->name('login-monitoring.clear');
  });

  // Routes pour les paramètres
  Route::middleware(['auth', 'permission:manage_settings'])->group(function () {
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::get('/settings/consulate', [SettingController::class, 'consulate'])->name('settings.consulate');
    Route::put('/settings/consulate', [SettingController::class, 'updateConsulate'])->name('settings.consulate.update');
    Route::get('/settings/whatsapp', [SettingController::class, 'whatsapp'])->name('settings.whatsapp');
    Route::put('/settings/whatsapp', [SettingController::class, 'updateWhatsApp'])->name('settings.whatsapp.update');
    Route::post('/settings/whatsapp/test', [SettingController::class, 'testWhatsApp'])->name('settings.whatsapp.test');
    Route::get('/settings/whatsapp/history', [SettingController::class, 'whatsappHistory'])->name('settings.whatsapp.history');
    Route::post('/settings/whatsapp/test/send', [SettingController::class, 'sendTestMessage'])->name('settings.whatsapp.test.send');
    Route::post('/settings/whatsapp/test-message', [SettingController::class, 'testMessage'])->name('settings.whatsapp.test-message');
    Route::get('/settings/whatsapp/messages/{message}', [SettingController::class, 'getMessageDetails'])->name('settings.whatsapp.messages.details');
    Route::post('/settings/cards', [SettingController::class, 'updateCards'])->name('settings.cards.update');
    Route::post('/settings/security', [SettingsController::class, 'updateSecurity'])->name('settings.security.update');

    // Notification Templates
    Route::get('notification-templates', [NotificationTemplateController::class, 'index'])->name('notification-templates.index');
    Route::get('notification-templates/create', [NotificationTemplateController::class, 'create'])->name('notification-templates.create');
    Route::post('notification-templates', [NotificationTemplateController::class, 'store'])->name('notification-templates.store');
    Route::get('notification-templates/{template}/edit', [NotificationTemplateController::class, 'edit'])->name('notification-templates.edit');
    Route::put('notification-templates/{template}', [NotificationTemplateController::class, 'update'])->name('notification-templates.update');
    Route::delete('notification-templates/{template}', [NotificationTemplateController::class, 'destroy'])->name('notification-templates.destroy');
    Route::post('notification-templates/{template}/toggle', [NotificationTemplateController::class, 'toggle'])->name('notification-templates.toggle');
  });

  // Routes pour la validation des cartes consulaires
  Route::post('/cards/{card}/submit', [ConsularCardValidationController::class, 'submit'])->name('cards.submit');
  Route::post('/cards/{card}/validate', [ConsularCardValidationController::class, 'validateCard'])->name('cards.validate');
  Route::post('/cards/{card}/approve', [ConsularCardValidationController::class, 'approve'])->name('cards.approve');
  Route::post('/cards/{card}/reject', [ConsularCardValidationController::class, 'reject'])->name('cards.reject');
});

// Route courte pour visualiser une carte consulaire via QR code
Route::get('/v/c/{card_number}', [ConsularCardController::class, 'viewByCardNumber'])->name('consular-cards.view-by-number');

// Importer les routes d'impression recto-verso
require __DIR__ . '/printing-routes.php';

// Importer les routes de production des cartes
require __DIR__ . '/production-routes.php';

require __DIR__ . '/auth.php';

// Routes protégées par authentification
Route::middleware('auth')->group(function () {
  // Dashboard
  Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

  // Gestion des citoyens
  Route::middleware('permission:view_citizens')->group(function () {
    Route::get('/citizens', [CitizenController::class, 'index'])->name('citizens.index');
    Route::get('/citizens/{citizen}', [CitizenController::class, 'show'])->name('citizens.show');
  });

  Route::middleware('permission:create_citizens')->group(function () {
    Route::get('/citizens/create', [CitizenController::class, 'create'])->name('citizens.create');
    Route::post('/citizens', [CitizenController::class, 'store'])->name('citizens.store');
  });

  Route::middleware('permission:edit_citizens')->group(function () {
    Route::get('/citizens/{citizen}/edit', [CitizenController::class, 'edit'])->name('citizens.edit');
    Route::put('/citizens/{citizen}', [CitizenController::class, 'update'])->name('citizens.update');
  });

  Route::middleware('permission:delete_citizens')->group(function () {
    Route::delete('/citizens/{citizen}', [CitizenController::class, 'destroy'])->name('citizens.destroy');
  });

  // Gestion des cartes consulaires
  Route::middleware('permission:view_cards')->group(function () {
    Route::get('/cards', [ConsularCardController::class, 'index'])->name('cards.index');
    Route::get('/cards/{card}', [ConsularCardController::class, 'show'])->name('cards.show');
  });

  // Gestion des utilisateurs (admin uniquement)
  Route::middleware('permission:view_users')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
  });

  // Paramètres système (admin uniquement)
  Route::middleware('permission:view_settings')->group(function () {
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
  });

  // Profile utilisateur
  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('notification-templates', NotificationTemplateController::class)->middleware(['auth', 'can:manage_settings']);

// Route pour le changement de langue (navbar)
Route::get('language/{lang}', function ($lang) {
  if (in_array($lang, ['fr', 'en'])) {
    session(['locale' => $lang]);
  }
  return back();
})->name('language.switch');

Route::post('/consular-cards/{consularCard}/submit', [ConsularCardController::class, 'submit'])->name('consular-cards.submit');
Route::post('/consular-cards/{consularCard}/validate', [ConsularCardController::class, 'validateCard'])->name('consular-cards.validate');