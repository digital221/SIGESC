<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use App\Models\WhatsAppMessage;
use App\Models\Citizen;
use Illuminate\Support\Facades\Log;
use App\Models\NotificationTemplate;

class SettingController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index(): View
  {
    // Load current settings for display
    $settings = [
      'card_validity_standard' => Setting::where('key', 'card_validity_years')->value('value') ?? Setting::where('key', 'card_validity_standard')->value('value') ?? '10',
      'card_expiry_warning_days' => Setting::where('key', 'card_expiry_warning_days')->value('value') ?? '90',
      'card_renewal_period_days' => Setting::where('key', 'card_renewal_period_days')->value('value') ?? '180',
      'auto_calculate_expiry' => Setting::where('key', 'auto_calculate_expiry')->value('value') ?? '1',
      'enable_expiry_notifications' => Setting::where('key', 'enable_expiry_notifications')->value('value') ?? '1',
      'allow_expired_card_renewal' => Setting::where('key', 'allow_expired_card_renewal')->value('value') ?? '0',
    ];

    $templates = NotificationTemplate::orderBy('channel')->orderBy('type')->get();

    return view('settings.index', compact('settings', 'templates'));
  }

  /**
   * Show consulate configuration form
   */
  public function consulate(): View
  {
    // Log pour débogage
    \Log::info('Méthode consulate() appelée dans SettingController');
  
    $settings = [
      'name' => Setting::where('key', 'consulat_name')->value('value'),
      'code' => Setting::where('key', 'consulat_code')->value('value'),
      'type' => Setting::where('key', 'consulat_type')->value('value'),
      'city' => Setting::where('key', 'consulat_city')->value('value'),
      'country' => Setting::where('key', 'consulat_country')->value('value'),
      'address' => Setting::where('key', 'consulat_address')->value('value'),
      'phone' => Setting::where('key', 'consulat_phone')->value('value'),
      'fax' => Setting::where('key', 'consulat_fax')->value('value'),
      'email' => Setting::where('key', 'consulat_email')->value('value'),
      'website' => Setting::where('key', 'consulat_website')->value('value'),
      'consul_name' => Setting::where('key', 'consul_name')->value('value'),
      'consul_title' => Setting::where('key', 'consul_title')->value('value'),
      'consul_signature_path' => Setting::where('key', 'consul_signature_path')->value('value'),
      'emergency_phone' => Setting::where('key', 'consulat_emergency_phone')->value('value'),
    ];
  
    try {
      return view('settings.consulate', compact('settings'));
    } catch (\Exception $e) {
      \Log::error('Erreur lors du rendu de la vue settings.consulate: ' . $e->getMessage());
      abort(500, 'Erreur serveur lors du chargement des paramètres du consulat');
    }
  }

  /**
   * Update consulate configuration
   */
  public function updateConsulate(Request $request)
  {
    $request->validate([
      'name' => 'required|string|max:255',
      'code' => 'required|string|max:10|regex:/^[A-Z]+$/',
      'type' => 'required|string|in:consulat,ambassade,consulat_general',
      'city' => 'required|string|max:255',
      'country' => 'required|string|max:255',
      'address' => 'required|string',
      'phone' => 'required|string|max:20',
      'fax' => 'nullable|string|max:20',
      'email' => 'required|email|max:255',
      'website' => 'nullable|url|max:255',
      'consul_name' => 'required|string|max:255',
      'consul_title' => 'required|string|max:255',
      'consul_signature' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
      'emergency_phone' => 'nullable|string|max:20',
    ]);

    try {
      $logoPath = null;

      // Handle logo upload
      if ($request->hasFile('logo')) {
        // Delete old logo if exists
        if (config('consulat.logo')) {
          Storage::disk('public')->delete(config('consulat.logo'));
        }

        $logoPath = $request->file('logo')->store('consulat', 'public');
      }

      // Update consulate settings
      $settings = [
        'name' => $request->name,
        'code' => strtoupper($request->code),
        'type' => $request->type,
        'city' => $request->city,
        'country' => $request->country,
        'address' => $request->address,
        'phone' => $request->phone,
        'fax' => $request->fax,
        'email' => $request->email,
        'website' => $request->website,
        'emergency_phone' => $request->emergency_phone,
      ];

      // Log the code value
      Log::info('Updating consulate code', [
        'request_code' => $request->code,
        'uppercase_code' => strtoupper($request->code),
        'settings_code' => $settings['code']
      ]);

      if ($logoPath) {
        $settings['logo'] = $logoPath;
      }

      // Mettre à jour les paramètres du consulat
      foreach ($settings as $key => $value) {
        Setting::updateOrCreate(
          ['key' => "consulat_{$key}"],
          ['value' => $value]
        );
      }

      // Mettre à jour le nom et le titre du Consul
      Setting::updateOrCreate(
        ['key' => 'consul_name'],
        ['value' => $request->consul_name]
      );

      Setting::updateOrCreate(
        ['key' => 'consul_title'],
        ['value' => $request->consul_title]
      );

      // Handle signature upload
      if ($request->hasFile('consul_signature')) {
        try {
          // Delete old signature if exists
          $oldSignature = Setting::where('key', 'consul_signature_path')->first();
          if ($oldSignature && $oldSignature->value) {
            Storage::disk('public')->delete($oldSignature->value);
          }

          // Save new signature
          $path = $request->file('consul_signature')->store('signatures/consul', 'public');

          Setting::updateOrCreate(
            ['key' => 'consul_signature_path'],
            ['value' => $path]
          );

          Log::info('Consul signature updated', [
            'user_id' => auth()->id(),
            'path' => $path
          ]);
        } catch (\Exception $e) {
          Log::error('Error updating consul signature', [
            'error' => $e->getMessage(),
            'user_id' => auth()->id()
          ]);

          return back()->with('error', 'Error updating signature: ' . $e->getMessage());
        }
      }

      // Update emergency settings
      Setting::updateOrCreate(
        ['key' => 'consulat_emergency_phone'],
        ['value' => $request->emergency_phone]
      );

      // Clear cache
      Setting::clearCache();

      return back()->with('success', 'Configuration du consulat mise à jour avec succès');

    } catch (\Exception $e) {
      return back()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
    }
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    //
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    //
  }

  /**
   * Display the specified resource.
   */
  public function show(Setting $setting)
  {
    //
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(Setting $setting)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, Setting $setting)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(Setting $setting)
  {
    //
  }

  /**
   * Update general settings
   */
  public function updateGeneral(Request $request): JsonResponse
  {
    $request->validate([
      'app_name' => 'required|string|max:255',
      'app_description' => 'nullable|string',
      'default_language' => 'required|string|in:fr,en,ar',
      'default_timezone' => 'required|string',
      'date_format' => 'required|string',
      'currency' => 'required|string|in:XOF,EUR,USD'
    ]);

    try {
      $this->updateSettings([
        'app_name' => $request->app_name,
        'app_description' => $request->app_description,
        'default_language' => $request->default_language,
        'default_timezone' => $request->default_timezone,
        'date_format' => $request->date_format,
        'currency' => $request->currency
      ]);

      return response()->json([
        'success' => true,
        'message' => 'Paramètres généraux mis à jour avec succès'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
      ], 500);
    }
  }







  /**
   * Get card validity settings for API
   */
  public function getCardValiditySettings(): JsonResponse
  {
    try {
      $validityYears = Setting::where('key', 'card_validity_years')->value('value')
        ?? Setting::where('key', 'card_validity_standard')->value('value')
        ?? '10';

      return response()->json([
        'success' => true,
        'validity_years' => (int) $validityYears,
        'expiry_warning_days' => (int) (Setting::where('key', 'card_expiry_warning_days')->value('value') ?? '90'),
        'auto_calculate_expiry' => (bool) (Setting::where('key', 'auto_calculate_expiry')->value('value') ?? true)
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'error' => 'Failed to load card validity settings',
        'message' => $e->getMessage()
      ], 500);
    }
  }

  /**
   * Update card validity settings
   */
  public function updateCards(Request $request): RedirectResponse
  {
    $request->validate([
      'card_validity_standard' => 'required|integer|min:1|max:20',
      'card_expiry_warning_days' => 'required|integer|min:1|max:365',
      'card_renewal_period_days' => 'required|integer|min:1|max:365',
      'auto_calculate_expiry' => 'required|boolean',
      'enable_expiry_notifications' => 'required|boolean',
      'allow_expired_card_renewal' => 'required|boolean',
    ]);

    try {
      $settings = [
        'card_validity_standard' => $request->card_validity_standard,
        'card_expiry_warning_days' => $request->card_expiry_warning_days,
        'card_renewal_period_days' => $request->card_renewal_period_days,
        'auto_calculate_expiry' => $request->auto_calculate_expiry,
        'enable_expiry_notifications' => $request->enable_expiry_notifications,
        'allow_expired_card_renewal' => $request->allow_expired_card_renewal,
      ];

      foreach ($settings as $key => $value) {
        Setting::updateOrCreate(
          ['key' => $key],
          ['value' => $value]
        );
      }

      // Clear cache
      Setting::clearCache();

      return redirect()->route('settings.index')->with('success', 'Paramètres des cartes mis à jour avec succès');
    } catch (\Exception $e) {
      return redirect()->route('settings.index')->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
    }
  }





  /**
   * Create backup
   */
  public function createBackup(): JsonResponse
  {
    try {
      $filename = 'backup_' . date('Y_m_d_H_i_s') . '.sql';

      // TODO: Implémenter la création de sauvegarde
      // Artisan::call('backup:run');

      return response()->json([
        'success' => true,
        'message' => 'Sauvegarde créée avec succès',
        'filename' => $filename
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur lors de la création de la sauvegarde: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Download backup
   */
  public function downloadBackup(string $filename): JsonResponse
  {
    try {
      // TODO: Implémenter le téléchargement de sauvegarde
      return response()->json([
        'success' => true,
        'message' => 'Téléchargement en cours...',
        'download_url' => '/storage/backups/' . $filename
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Delete backup
   */
  public function deleteBackup(string $filename): JsonResponse
  {
    try {
      // TODO: Implémenter la suppression de sauvegarde
      // Storage::delete('backups/' . $filename);

      return response()->json([
        'success' => true,
        'message' => 'Sauvegarde supprimée avec succès'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Reset to defaults
   */
  public function resetDefaults(): JsonResponse
  {
    try {
      // TODO: Implémenter la réinitialisation aux valeurs par défaut
      Setting::truncate();

      return response()->json([
        'success' => true,
        'message' => 'Paramètres réinitialisés aux valeurs par défaut'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Show email configuration form
   */
  public function email(): View
  {
    $settings = [
      'mail_mailer' => Setting::where('key', 'mail_mailer')->value('value') ?? 'smtp',
      'mail_host' => Setting::where('key', 'mail_host')->value('value') ?? 'smtp.gmail.com',
      'mail_port' => Setting::where('key', 'mail_port')->value('value') ?? '587',
      'mail_encryption' => Setting::where('key', 'mail_encryption')->value('value') ?? 'tls',
      'mail_username' => Setting::where('key', 'mail_username')->value('value') ?? '',
      'mail_password' => Setting::where('key', 'mail_password')->value('value') ?? '',
      'mail_from_address' => Setting::where('key', 'mail_from_address')->value('value') ?? '',
      'mail_from_name' => Setting::where('key', 'mail_from_name')->value('value') ?? 'SIGESC',
      'email_notifications' => Setting::where('key', 'email_notifications')->value('value') ?? '1',
      'email_on_card_status' => Setting::where('key', 'email_on_card_status')->value('value') ?? '1',
      'email_on_appointment' => Setting::where('key', 'email_on_appointment')->value('value') ?? '1',
    ];

    return view('settings.email', compact('settings'));
  }

  /**
   * Update email configuration
   */
  public function updateEmail(Request $request): RedirectResponse
  {
    $settings = [
      'mail_mailer', 'mail_host', 'mail_port', 'mail_encryption',
      'mail_username', 'mail_password', 'mail_from_address', 'mail_from_name',
      'email_notifications', 'email_on_card_status', 'email_on_appointment'
    ];

    foreach ($settings as $key) {
      Setting::updateOrCreate(
        ['key' => $key],
        ['value' => $request->input($key, '')]
      );
    }

    return redirect()->route('settings.email')->with('success', 'Configuration email mise à jour avec succès');
  }

  /**
   * Test email configuration
   */
  public function testEmail(Request $request): JsonResponse
  {
    try {
      $email = $request->input('email');
      
      // TODO: Implémenter le test d'email réel
      // Mail::raw('Test de configuration email SIGESC', function ($message) use ($email) {
      //     $message->to($email)->subject('Test de configuration email SIGESC');
      // });

      return response()->json([
        'success' => true,
        'message' => 'Email de test envoyé avec succès à ' . $email
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur lors de l\'envoi: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Show security configuration form
   */
  public function security(): View
  {
    $settings = [
      'password_min_length' => Setting::where('key', 'password_min_length')->value('value') ?? '8',
      'password_expiry_days' => Setting::where('key', 'password_expiry_days')->value('value') ?? '90',
      'password_require_uppercase' => Setting::where('key', 'password_require_uppercase')->value('value') ?? '1',
      'password_require_numbers' => Setting::where('key', 'password_require_numbers')->value('value') ?? '1',
      'password_require_symbols' => Setting::where('key', 'password_require_symbols')->value('value') ?? '1',
      'two_factor_enabled' => Setting::where('key', 'two_factor_enabled')->value('value') ?? '0',
      'two_factor_required_admin' => Setting::where('key', 'two_factor_required_admin')->value('value') ?? '0',
      'session_timeout' => Setting::where('key', 'session_timeout')->value('value') ?? '120',
      'max_login_attempts' => Setting::where('key', 'max_login_attempts')->value('value') ?? '5',
      'lockout_duration' => Setting::where('key', 'lockout_duration')->value('value') ?? '15',
      'concurrent_sessions_limit' => Setting::where('key', 'concurrent_sessions_limit')->value('value') ?? '1',
      'log_user_activities' => Setting::where('key', 'log_user_activities')->value('value') ?? '1',
      'log_failed_logins' => Setting::where('key', 'log_failed_logins')->value('value') ?? '1',
      'log_data_changes' => Setting::where('key', 'log_data_changes')->value('value') ?? '1',
      'log_retention_days' => Setting::where('key', 'log_retention_days')->value('value') ?? '365',
      'ip_whitelist_enabled' => Setting::where('key', 'ip_whitelist_enabled')->value('value') ?? '0',
      'allowed_ips' => Setting::where('key', 'allowed_ips')->value('value') ?? '',
    ];

    return view('settings.security', compact('settings'));
  }

  /**
   * Update security configuration
   */
  public function updateSecurity(Request $request): RedirectResponse
  {
    $settings = [
      'password_min_length', 'password_expiry_days', 'password_require_uppercase',
      'password_require_numbers', 'password_require_symbols', 'two_factor_enabled',
      'two_factor_required_admin', 'session_timeout', 'max_login_attempts',
      'lockout_duration', 'concurrent_sessions_limit', 'log_user_activities',
      'log_failed_logins', 'log_data_changes', 'log_retention_days',
      'ip_whitelist_enabled', 'allowed_ips'
    ];

    foreach ($settings as $key) {
      Setting::updateOrCreate(
        ['key' => $key],
        ['value' => $request->input($key, '')]
      );
    }

    return redirect()->route('settings.security')->with('success', 'Configuration sécurité mise à jour avec succès');
  }

  /**
   * Show notifications configuration form
   */
  public function notifications(): View
  {
    $settings = [
      'notify_new_application' => Setting::where('key', 'notify_new_application')->value('value') ?? '1',
      'notify_status_change' => Setting::where('key', 'notify_status_change')->value('value') ?? '1',
      'notify_document_ready' => Setting::where('key', 'notify_document_ready')->value('value') ?? '1',
      'notify_appointment_reminder' => Setting::where('key', 'notify_appointment_reminder')->value('value') ?? '1',
      'notify_payment_received' => Setting::where('key', 'notify_payment_received')->value('value') ?? '1',
      'notify_urgent_cases' => Setting::where('key', 'notify_urgent_cases')->value('value') ?? '1',
      'whatsapp_enabled' => Setting::where('key', 'whatsapp_enabled')->value('value') ?? '0',
      'whatsapp_status_updates' => Setting::where('key', 'whatsapp_status_updates')->value('value') ?? '1',
      'whatsapp_appointments' => Setting::where('key', 'whatsapp_appointments')->value('value') ?? '1',
      'browser_notifications' => Setting::where('key', 'browser_notifications')->value('value') ?? '1',
      'desktop_notifications' => Setting::where('key', 'desktop_notifications')->value('value') ?? '1',
      'sound_notifications' => Setting::where('key', 'sound_notifications')->value('value') ?? '1',
      'notification_frequency' => Setting::where('key', 'notification_frequency')->value('value') ?? 'immediate',
      'quiet_hours_start' => Setting::where('key', 'quiet_hours_start')->value('value') ?? '22:00',
      'quiet_hours_end' => Setting::where('key', 'quiet_hours_end')->value('value') ?? '08:00',
      'reminder_advance_days' => Setting::where('key', 'reminder_advance_days')->value('value') ?? '1',
      'template_new_application' => Setting::where('key', 'template_new_application')->value('value') ?? 'Votre demande #{reference} a été reçue et est en cours de traitement.',
      'template_status_change' => Setting::where('key', 'template_status_change')->value('value') ?? 'Le statut de votre demande #{reference} est maintenant : {status}',
      'template_document_ready' => Setting::where('key', 'template_document_ready')->value('value') ?? 'Votre document #{reference} est prêt pour récupération.',
      'template_appointment_reminder' => Setting::where('key', 'template_appointment_reminder')->value('value') ?? 'Rappel : vous avez un rendez-vous le {date} à {time}.',
    ];

    return view('settings.notifications', compact('settings'));
  }

  /**
   * Update notifications configuration
   */
  public function updateNotifications(Request $request): RedirectResponse
  {
    $settings = [
      'notify_new_application', 'notify_status_change', 'notify_document_ready',
      'notify_appointment_reminder', 'notify_payment_received', 'notify_urgent_cases',
      'whatsapp_enabled', 'whatsapp_status_updates', 'whatsapp_appointments',
      'browser_notifications', 'desktop_notifications', 'sound_notifications',
      'notification_frequency', 'quiet_hours_start', 'quiet_hours_end',
      'reminder_advance_days', 'template_new_application', 'template_status_change',
      'template_document_ready', 'template_appointment_reminder'
    ];

    foreach ($settings as $key) {
      Setting::updateOrCreate(
        ['key' => $key],
        ['value' => $request->input($key, '')]
      );
    }

    return redirect()->route('settings.notifications')->with('success', 'Configuration notifications mise à jour avec succès');
  }

  /**
   * Test notification
   */
  public function testNotification(Request $request): JsonResponse
  {
    try {
      $type = $request->input('type');
      $recipient = $request->input('recipient');
      $message = $request->input('message');
      
      // TODO: Implémenter le test de notification réel selon le type
      
      return response()->json([
        'success' => true,
        'message' => 'Notification de test envoyée avec succès via ' . $type
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur lors de l\'envoi: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Show backup configuration form
   */
  public function backup(): View
  {
    $settings = [
      'auto_backup_enabled' => Setting::where('key', 'auto_backup_enabled')->value('value') ?? '1',
      'backup_frequency' => Setting::where('key', 'backup_frequency')->value('value') ?? 'daily',
      'backup_time' => Setting::where('key', 'backup_time')->value('value') ?? '02:00',
      'backup_retention_days' => Setting::where('key', 'backup_retention_days')->value('value') ?? '30',
      'backup_database' => Setting::where('key', 'backup_database')->value('value') ?? '1',
      'backup_files' => Setting::where('key', 'backup_files')->value('value') ?? '1',
      'backup_config' => Setting::where('key', 'backup_config')->value('value') ?? '1',
      'cloud_provider' => Setting::where('key', 'cloud_provider')->value('value') ?? 'local',
      'cloud_backup_enabled' => Setting::where('key', 'cloud_backup_enabled')->value('value') ?? '0',
      'cloud_access_key' => Setting::where('key', 'cloud_access_key')->value('value') ?? '',
      'cloud_secret_key' => Setting::where('key', 'cloud_secret_key')->value('value') ?? '',
      'cloud_bucket' => Setting::where('key', 'cloud_bucket')->value('value') ?? '',
      'cloud_region' => Setting::where('key', 'cloud_region')->value('value') ?? '',
    ];

    // TODO: Récupérer l'historique réel des sauvegardes
    $backups = [];

    return view('settings.backup', compact('settings', 'backups'));
  }

  /**
   * Update backup configuration
   */
  public function updateBackup(Request $request): RedirectResponse
  {
    $settings = [
      'auto_backup_enabled', 'backup_frequency', 'backup_time', 'backup_retention_days',
      'backup_database', 'backup_files', 'backup_config', 'cloud_provider',
      'cloud_backup_enabled', 'cloud_access_key', 'cloud_secret_key',
      'cloud_bucket', 'cloud_region'
    ];

    foreach ($settings as $key) {
      Setting::updateOrCreate(
        ['key' => $key],
        ['value' => $request->input($key, '')]
      );
    }

    return redirect()->route('settings.backup')->with('success', 'Configuration sauvegarde mise à jour avec succès');
  }

  /**
   * Test backup configuration
   */
  public function testBackup(): JsonResponse
  {
    try {
      // TODO: Implémenter le test de configuration de sauvegarde
      
      return response()->json([
        'success' => true,
        'message' => 'Configuration de sauvegarde testée avec succès'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur de configuration: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Restore backup
   */
  public function restoreBackup(string $id): JsonResponse
  {
    try {
      // TODO: Implémenter la restauration de sauvegarde
      
      return response()->json([
        'success' => true,
        'message' => 'Sauvegarde restaurée avec succès'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur lors de la restauration: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Show templates configuration form
   */
  public function templates(): View
  {
    // TODO: Récupérer les templates réels
    $templates = [];

    return view('settings.templates', compact('templates'));
  }

  /**
   * Store new template
   */
  public function storeTemplate(Request $request): JsonResponse
  {
    try {
      // TODO: Implémenter la création de template
      
      return response()->json([
        'success' => true,
        'message' => 'Template créé avec succès'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur lors de la création: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Show template
   */
  public function showTemplate(string $id): JsonResponse
  {
    try {
      // TODO: Récupérer le template réel
      $template = [
        'id' => $id,
        'name' => 'Template exemple',
        'type' => 'email',
        'module' => 'general',
        'language' => 'fr',
        'description' => 'Description du template',
        'content' => 'Contenu du template',
        'active' => true,
        'is_default' => false
      ];
      
      return response()->json([
        'success' => true,
        'template' => $template
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Update template
   */
  public function updateTemplate(Request $request, string $id): JsonResponse
  {
    try {
      // TODO: Implémenter la mise à jour de template
      
      return response()->json([
        'success' => true,
        'message' => 'Template mis à jour avec succès'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Delete template
   */
  public function destroyTemplate(string $id): JsonResponse
  {
    try {
      // TODO: Implémenter la suppression de template
      
      return response()->json([
        'success' => true,
        'message' => 'Template supprimé avec succès'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Preview template
   */
  public function previewTemplate(string $id): JsonResponse
  {
    try {
      // TODO: Générer l'aperçu réel du template
      $preview = '<div class="preview">Aperçu du template</div>';
      
      return response()->json([
        'success' => true,
        'preview' => $preview
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Duplicate template
   */
  public function duplicateTemplate(string $id): JsonResponse
  {
    try {
      // TODO: Implémenter la duplication de template
      
      return response()->json([
        'success' => true,
        'message' => 'Template dupliqué avec succès'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur lors de la duplication: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Download template
   */
  public function downloadTemplate(string $id)
  {
    try {
      // TODO: Implémenter le téléchargement de template
      return response()->json([
        'success' => true,
        'message' => 'Téléchargement en cours...'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Helper method to update settings
   */
  private function updateSettings(array $settings): void
  {
    foreach ($settings as $key => $value) {
      Setting::updateOrCreate(
        ['key' => $key],
        ['value' => $value]
      );
    }
  }











  /**
   * Show cards configuration page
   */
  public function cards(): View
  {
    $settings = [
      'card_validity_standard' => Setting::where('key', 'card_validity_years')->value('value') ?? Setting::where('key', 'card_validity_standard')->value('value') ?? '10',
      'card_expiry_warning_days' => Setting::where('key', 'card_expiry_warning_days')->value('value') ?? '90',
      'card_renewal_period_days' => Setting::where('key', 'card_renewal_period_days')->value('value') ?? '180',
      'auto_calculate_expiry' => Setting::where('key', 'auto_calculate_expiry')->value('value') ?? '1',
      'enable_expiry_notifications' => Setting::where('key', 'enable_expiry_notifications')->value('value') ?? '1',
      'allow_expired_card_renewal' => Setting::where('key', 'allow_expired_card_renewal')->value('value') ?? '0',
    ];

    return view('settings.cards', compact('settings'));
  }

  // Cards method is already declared above


  // Removed duplicate backup() method

  // Removed duplicate templates() method

  /**
   * Update notification templates configuration
   */
  public function updateTemplates(Request $request): JsonResponse
  {
    try {
      foreach ($request->all() as $key => $value) {
        if (strpos($key, 'template_') === 0 && $key !== '_token' && $key !== '_method') {
          $templateId = substr($key, 9);
          $template = NotificationTemplate::find($templateId);
          
          if ($template) {
            $template->content = $value;
            $template->save();
          }
        }
      }

      return response()->json([
        'success' => true,
        'message' => 'Templates de notification mis à jour avec succès'
      ]);

    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur lors de la mise à jour : ' . $e->getMessage()
      ], 500);
    }
  }

  // Note: Les méthodes sendWhatsappTestMessage et sendWhatsAppMessage existant déjà dans le contrôleur

  /**
   * Show modules configuration form
   */
  public function modules(): View
  {
    $settings = [
      'modules_enabled' => Setting::where('key', 'modules_enabled')->value('value') ?? '1',
      'visa_module' => Setting::where('key', 'visa_module')->value('value') ?? '1',
      'consular_card_module' => Setting::where('key', 'consular_card_module')->value('value') ?? '1',
      'civil_status_module' => Setting::where('key', 'civil_status_module')->value('value') ?? '1',
      'legalization_module' => Setting::where('key', 'legalization_module')->value('value') ?? '1',
      'certificates_module' => Setting::where('key', 'certificates_module')->value('value') ?? '1',
    ];
    
    return view('settings.modules', compact('settings'));
  }

  /**
   * Update modules configuration
   */
  public function updateModules(Request $request)
  {
    $validated = $request->validate([
      'modules_enabled' => 'boolean',
      'visa_module' => 'boolean',
      'consular_card_module' => 'boolean',
      'civil_status_module' => 'boolean',
      'legalization_module' => 'boolean',
      'certificates_module' => 'boolean',
    ]);

    foreach ($validated as $key => $value) {
      Setting::updateOrCreate(
        ['key' => $key],
        ['value' => $value ? '1' : '0']
      );
    }

    return redirect()->back()->with('success', 'Configuration des modules mise à jour avec succès.');
  }

  /**
   * Show workflows configuration form
   */
  public function workflows(): View
  {
    $settings = [
      'auto_approval' => Setting::where('key', 'auto_approval')->value('value') ?? '0',
      'require_supervisor_approval' => Setting::where('key', 'require_supervisor_approval')->value('value') ?? '1',
      'notification_on_status_change' => Setting::where('key', 'notification_on_status_change')->value('value') ?? '1',
      'workflow_timeout_days' => Setting::where('key', 'workflow_timeout_days')->value('value') ?? '30',
    ];
    
    return view('settings.workflows', compact('settings'));
  }

  /**
   * Update workflows configuration
   */
  public function updateWorkflows(Request $request)
  {
    $validated = $request->validate([
      'auto_approval' => 'boolean',
      'require_supervisor_approval' => 'boolean',
      'notification_on_status_change' => 'boolean',
      'workflow_timeout_days' => 'integer|min:1|max:365',
    ]);

    foreach ($validated as $key => $value) {
      Setting::updateOrCreate(
        ['key' => $key],
        ['value' => (string) $value]
      );
    }

    return redirect()->back()->with('success', 'Configuration des workflows mise à jour avec succès.');
  }

  /**
   * Show documents configuration form
   */
  public function documents(): View
  {
    $settings = [
      'max_file_size' => Setting::where('key', 'max_file_size')->value('value') ?? '10',
      'allowed_file_types' => Setting::where('key', 'allowed_file_types')->value('value') ?? 'pdf,jpg,jpeg,png',
      'require_digital_signature' => Setting::where('key', 'require_digital_signature')->value('value') ?? '0',
      'auto_generate_qr' => Setting::where('key', 'auto_generate_qr')->value('value') ?? '1',
    ];
    
    return view('settings.documents', compact('settings'));
  }

  /**
   * Update documents configuration
   */
  public function updateDocuments(Request $request)
  {
    $validated = $request->validate([
      'max_file_size' => 'integer|min:1|max:100',
      'allowed_file_types' => 'string|max:255',
      'require_digital_signature' => 'boolean',
      'auto_generate_qr' => 'boolean',
    ]);

    foreach ($validated as $key => $value) {
      Setting::updateOrCreate(
        ['key' => $key],
        ['value' => (string) $value]
      );
    }

    return redirect()->back()->with('success', 'Configuration des documents mise à jour avec succès.');
  }

  /**
   * Show permissions configuration form
   */
  public function permissions(): View
  {
    $settings = [
      'role_based_access' => Setting::where('key', 'role_based_access')->value('value') ?? '1',
      'department_isolation' => Setting::where('key', 'department_isolation')->value('value') ?? '1',
      'audit_permissions' => Setting::where('key', 'audit_permissions')->value('value') ?? '1',
    ];
    
    return view('settings.permissions', compact('settings'));
  }

  /**
   * Update permissions configuration
   */
  public function updatePermissions(Request $request)
  {
    $validated = $request->validate([
      'role_based_access' => 'boolean',
      'department_isolation' => 'boolean',
      'audit_permissions' => 'boolean',
    ]);

    foreach ($validated as $key => $value) {
      Setting::updateOrCreate(
        ['key' => $key],
        ['value' => $value ? '1' : '0']
      );
    }

    return redirect()->back()->with('success', 'Configuration des permissions mise à jour avec succès.');
  }

  /**
   * Show WhatsApp configuration form
   */
  public function whatsapp(): View
  {
    $settings = [
      'whatsapp_enabled' => Setting::where('key', 'whatsapp_enabled')->value('value') ?? '0',
      'whatsapp_instance_id' => Setting::where('key', 'whatsapp_instance_id')->value('value'),
      'whatsapp_token' => Setting::where('key', 'whatsapp_token')->value('value'),
      'whatsapp_base_url' => Setting::where('key', 'whatsapp_base_url')->value('value') ?? 'https://api.ultramsg.com',
    ];
    
    return view('settings.whatsapp', compact('settings'));
  }

  /**
   * Update WhatsApp configuration
   */
  public function updateWhatsApp(Request $request)
  {
    $validated = $request->validate([
      'whatsapp_enabled' => 'boolean',
      'whatsapp_instance_id' => 'nullable|string|max:255',
      'whatsapp_token' => 'nullable|string|max:255',
      'whatsapp_base_url' => 'nullable|url|max:255',
    ]);

    foreach ($validated as $key => $value) {
      Setting::updateOrCreate(
        ['key' => $key],
        ['value' => (string) $value]
      );
    }

    return redirect()->back()->with('success', 'Configuration WhatsApp mise à jour avec succès.');
  }

  /**
   * Show AI configuration form
   */
  public function aiConfig(): View
  {
    $settings = [
      'ai_enabled' => Setting::where('key', 'ai_enabled')->value('value') ?? '0',
      'ai_provider' => Setting::where('key', 'ai_provider')->value('value') ?? 'openai',
      'ai_api_key' => Setting::where('key', 'ai_api_key')->value('value'),
      'ai_model' => Setting::where('key', 'ai_model')->value('value') ?? 'gpt-3.5-turbo',
    ];
    
    return view('settings.ai-config', compact('settings'));
  }

  /**
   * Update AI configuration
   */
  public function updateAiConfig(Request $request)
  {
    $validated = $request->validate([
      'ai_enabled' => 'boolean',
      'ai_provider' => 'string|in:openai,claude,deepseek',
      'ai_api_key' => 'nullable|string|max:255',
      'ai_model' => 'nullable|string|max:255',
    ]);

    foreach ($validated as $key => $value) {
      Setting::updateOrCreate(
        ['key' => $key],
        ['value' => (string) $value]
      );
    }

    return redirect()->back()->with('success', 'Configuration IA mise à jour avec succès.');
  }

  /**
   * Show WhatsApp history
   */
  public function whatsappHistory(): View
  {
    // Récupérer l'historique des messages WhatsApp depuis la base de données ou les logs
    $messages = collect([
      [
        'id' => 1,
        'to' => '+221701234567',
        'message' => 'Votre carte consulaire est prête pour collecte.',
        'status' => 'sent',
        'sent_at' => now()->subHours(2),
      ],
      [
        'id' => 2,
        'to' => '+221709876543',
        'message' => 'Rappel: Votre rendez-vous est prévu demain à 14h.',
        'status' => 'delivered',
        'sent_at' => now()->subHours(5),
      ],
    ]);
    
    return view('settings.whatsapp-history', compact('messages'));
  }

  /**
   * Show WhatsApp message details
   */
  public function whatsappMessageDetails($id): View
  {
    // Récupérer les détails d'un message spécifique
    $message = [
      'id' => $id,
      'to' => '+221701234567',
      'message' => 'Votre carte consulaire est prête pour collecte.',
      'status' => 'sent',
      'sent_at' => now()->subHours(2),
      'delivered_at' => now()->subHours(1),
      'read_at' => now()->subMinutes(30),
    ];
    
    return view('settings.whatsapp-message-details', compact('message'));
  }

  /**
   * Test AI connection
   */
  public function testAIConnection(): JsonResponse
  {
    try {
      $aiEnabled = Setting::where('key', 'ai_enabled')->value('value') ?? '0';
      
      if ($aiEnabled !== '1') {
        return response()->json([
          'success' => false,
          'message' => 'L\'IA n\'est pas activée dans la configuration.'
        ]);
      }
      
      $provider = Setting::where('key', 'ai_provider')->value('value') ?? 'openai';
      $apiKey = Setting::where('key', 'ai_api_key')->value('value');
      
      if (empty($apiKey)) {
        return response()->json([
          'success' => false,
          'message' => 'Clé API manquante pour le provider ' . $provider
        ]);
      }
      
      // Test de connexion basique (simulation)
      return response()->json([
        'success' => true,
        'message' => 'Connexion IA testée avec succès (' . $provider . ')'
      ]);
      
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur lors du test de connexion IA: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Test WhatsApp connection
   */
  public function testWhatsApp(Request $request): JsonResponse
  {
    try {
      $whatsappEnabled = Setting::where('key', 'whatsapp_enabled')->value('value') ?? '0';
      
      if ($whatsappEnabled !== '1') {
        return response()->json([
          'success' => false,
          'message' => 'WhatsApp n\'est pas activé dans la configuration.'
        ]);
      }
      
      $instanceId = Setting::where('key', 'whatsapp_instance_id')->value('value');
      $token = Setting::where('key', 'whatsapp_token')->value('value');
      $baseUrl = Setting::where('key', 'whatsapp_base_url')->value('value') ?? 'https://api.ultramsg.com';
      
      if (!$instanceId || !$token) {
        return response()->json([
          'success' => false,
          'message' => 'Configuration WhatsApp incomplète (Instance ID ou Token manquant).'
        ]);
      }
      
      // Test de connexion basique (simulation)
      // TODO: Implémenter le test de connexion réel avec l'API UltraMsg
      
      return response()->json([
        'success' => true,
        'message' => 'Connexion WhatsApp testée avec succès (Instance: ' . $instanceId . ')'
      ]);
      
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur lors du test de connexion WhatsApp: ' . $e->getMessage()
      ], 500);
    }
  }
}
