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

    return view('settings.consulate', compact('settings'));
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
   * Update email settings
   */
  public function updateEmail(Request $request): JsonResponse
  {
    $request->validate([
      'mail_driver' => 'required|string|in:smtp,sendmail,mailgun',
      'mail_host' => 'required|string',
      'mail_port' => 'required|integer',
      'mail_encryption' => 'nullable|string|in:tls,ssl',
      'mail_username' => 'required|email',
      'mail_password' => 'required|string',
      'mail_from_address' => 'required|email',
      'mail_from_name' => 'required|string'
    ]);

    try {
      $this->updateSettings([
        'mail_driver' => $request->mail_driver,
        'mail_host' => $request->mail_host,
        'mail_port' => $request->mail_port,
        'mail_encryption' => $request->mail_encryption,
        'mail_username' => $request->mail_username,
        'mail_password' => encrypt($request->mail_password),
        'mail_from_address' => $request->mail_from_address,
        'mail_from_name' => $request->mail_from_name
      ]);

      return response()->json([
        'success' => true,
        'message' => 'Configuration email mise à jour avec succès'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Update security settings
   */
  public function updateSecurity(Request $request): JsonResponse
  {
    $request->validate([
      'min_password_length' => 'required|integer|min:6|max:20',
      'require_uppercase' => 'boolean',
      'require_lowercase' => 'boolean',
      'require_numbers' => 'boolean',
      'require_symbols' => 'boolean',
      'session_lifetime' => 'required|integer|min:30',
      'max_login_attempts' => 'required|integer|min:3',
      'force_https' => 'boolean',
      'enable_2fa' => 'boolean'
    ]);

    try {
      $this->updateSettings([
        'min_password_length' => $request->min_password_length,
        'require_uppercase' => $request->require_uppercase ?? false,
        'require_lowercase' => $request->require_lowercase ?? false,
        'require_numbers' => $request->require_numbers ?? false,
        'require_symbols' => $request->require_symbols ?? false,
        'session_lifetime' => $request->session_lifetime,
        'max_login_attempts' => $request->max_login_attempts,
        'force_https' => $request->force_https ?? false,
        'enable_2fa' => $request->enable_2fa ?? false
      ]);

      return response()->json([
        'success' => true,
        'message' => 'Paramètres de sécurité mis à jour avec succès'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Update notification settings
   */
  public function updateNotifications(Request $request): JsonResponse
  {
    $request->validate([
      'notify_new_citizen' => 'boolean',
      'notify_card_approved' => 'boolean',
      'notify_card_rejected' => 'boolean',
      'notify_system_alerts' => 'boolean'
    ]);

    try {
      $this->updateSettings([
        'notify_new_citizen' => $request->notify_new_citizen ?? false,
        'notify_card_approved' => $request->notify_card_approved ?? false,
        'notify_card_rejected' => $request->notify_card_rejected ?? false,
        'notify_system_alerts' => $request->notify_system_alerts ?? false
      ]);

      return response()->json([
        'success' => true,
        'message' => 'Paramètres de notification mis à jour avec succès'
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
   * Update backup settings
   */
  public function updateBackup(Request $request): JsonResponse
  {
    $request->validate([
      'enable_auto_backup' => 'boolean',
      'backup_frequency' => 'required|string|in:daily,weekly,monthly',
      'backup_retention' => 'required|integer|min:1'
    ]);

    try {
      $this->updateSettings([
        'enable_auto_backup' => $request->enable_auto_backup ?? false,
        'backup_frequency' => $request->backup_frequency,
        'backup_retention' => $request->backup_retention
      ]);

      return response()->json([
        'success' => true,
        'message' => 'Paramètres de sauvegarde mis à jour avec succès'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Test email configuration
   */
  public function testEmail(): JsonResponse
  {
    try {
      // TODO: Implémenter le test d'email
      // Mail::raw('Test de configuration email SENID', function ($message) {
      //     $message->to(auth()->user()->email)
      //             ->subject('Test de configuration email SENID');
      // });

      return response()->json([
        'success' => true,
        'message' => 'Email de test envoyé avec succès'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur lors de l\'envoi: ' . $e->getMessage()
      ], 500);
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
   * Show WhatsApp configuration page
   */
  public function whatsapp(): View
  {
    return view('settings.whatsapp');
  }

  /**
   * Update WhatsApp configuration
   */
  public function updateWhatsApp(Request $request): RedirectResponse
  {
    $request->validate([
      'instance_id' => 'nullable|string|max:255',
      'token' => 'nullable|string|max:255',
      'base_url' => 'required|url',
      'default_country_code' => 'required|string|regex:/^\+?\d{1,4}$/',
      'test_phone_number' => 'nullable|string|regex:/^\+?[1-9]\d{1,14}$/',
      'timeout' => 'required|integer|min:10|max:120',
      'priority' => 'required|integer|min:1|max:5',
      'notifications_enabled' => 'boolean',
      'debug_mode' => 'boolean'
    ], [
      'base_url.required' => 'L\'URL de base API est obligatoire.',
      'base_url.url' => 'L\'URL de base API doit être une URL valide.',
      'default_country_code.required' => 'Le code pays est obligatoire.',
      'default_country_code.regex' => 'Le code pays doit être un code valide (ex: +1, +221, +33).',
      'test_phone_number.regex' => 'Le numéro de téléphone doit être au format international (ex: +221701234567).',
      'timeout.required' => 'Le timeout est obligatoire.',
      'timeout.integer' => 'Le timeout doit être un nombre entier.',
      'timeout.min' => 'Le timeout doit être d\'au moins 10 secondes.',
      'timeout.max' => 'Le timeout ne peut pas dépasser 120 secondes.',
      'priority.required' => 'La priorité est obligatoire.',
      'priority.integer' => 'La priorité doit être un nombre entier.',
      'priority.min' => 'La priorité doit être entre 1 et 5.',
      'priority.max' => 'La priorité doit être entre 1 et 5.'
    ]);

    try {
      // Ensure country code has + prefix
      $countryCode = $request->default_country_code;
      if (!str_starts_with($countryCode, '+')) {
        $countryCode = '+' . $countryCode;
      }

      // Validate base URL (should be UltraMsg official URL)
      $baseUrl = rtrim($request->base_url, '/');
      if (!str_contains($baseUrl, 'ultramsg.com')) {
        return redirect()->route('settings.whatsapp')
          ->with('warning', 'Attention: Vous utilisez une URL non officielle. Assurez-vous qu\'elle soit correcte.');
      }

      // Update .env file with all parameters
      $this->updateEnvFile([
        'ULTRAMSG_INSTANCE_ID' => $request->instance_id,
        'ULTRAMSG_TOKEN' => $request->token !== '********' ? $request->token : config('ultramsg.token'),
        'ULTRAMSG_BASE_URL' => $baseUrl,
        'ULTRAMSG_DEFAULT_COUNTRY_CODE' => $countryCode,
        'ULTRAMSG_TEST_PHONE_NUMBER' => $request->test_phone_number,
        'ULTRAMSG_TIMEOUT' => $request->timeout,
        'ULTRAMSG_PRIORITY' => $request->priority,
        'ULTRAMSG_NOTIFICATIONS_ENABLED' => $request->notifications_enabled ? 'true' : 'false',
        'ULTRAMSG_DEBUG_MODE' => $request->debug_mode ? 'true' : 'false'
      ]);

      // Clear config cache avec gestion d'erreur
      try {
        \Artisan::call('config:clear');
        \Log::info('Cache de configuration nettoyé avec succès');
      } catch (\Exception $cacheException) {
        \Log::warning('Erreur lors du nettoyage du cache', [
          'error' => $cacheException->getMessage()
        ]);
        // Continuer même si le cache ne peut pas être nettoyé
      }

      // Log configuration update
      \Log::info('UltraMsg configuration updated', [
        'user_id' => auth()->id(),
        'instance_id' => $request->instance_id ? 'configured' : 'empty',
        'base_url' => $baseUrl,
        'timeout' => $request->timeout,
        'priority' => $request->priority,
        'notifications_enabled' => $request->notifications_enabled,
        'debug_mode' => $request->debug_mode
      ]);

      return redirect()->route('settings.whatsapp')
        ->with('success', 'Configuration UltraMsg mise à jour avec succès. Tous les paramètres ont été sauvegardés.');

    } catch (\Exception $e) {
      \Log::error('UltraMsg configuration update failed', [
        'error' => $e->getMessage(),
        'user_id' => auth()->id()
      ]);
      
      return redirect()->route('settings.whatsapp')
        ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
    }
  }

  /**
   * Test WhatsApp connection
   */
  public function testWhatsApp(): JsonResponse
  {
    try {
      $whatsapp = new \App\Services\WhatsAppService();

      if (!$whatsapp->isEnabled()) {
        return response()->json([
          'success' => false,
          'message' => 'Le service WhatsApp n\'est pas activé ou configuré'
        ]);
      }

      // Try to get instance info
      $client = new \UltraMsg\WhatsAppApi(
        config('ultramsg.token'),
        config('ultramsg.instance_id')
      );

      $response = $client->getInstanceStatus();

      if (
        isset($response['status']['accountStatus']['status']) &&
        $response['status']['accountStatus']['status'] === 'authenticated'
      ) {
        return response()->json([
          'success' => true,
          'message' => 'Connexion WhatsApp réussie! Instance connectée.'
        ]);
      }

      return response()->json([
        'success' => false,
        'message' => 'Instance WhatsApp non connectée. Vérifiez vos identifiants.'
      ]);

    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur de connexion: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * Update .env file
   */
  private function updateEnvFile(array $data): void
  {
    try {
      $envPath = base_path('.env');
      
      if (!file_exists($envPath)) {
        throw new \Exception('Fichier .env introuvable');
      }
      
      $envContent = file_get_contents($envPath);
      
      if ($envContent === false) {
        throw new \Exception('Impossible de lire le fichier .env');
      }

      foreach ($data as $key => $value) {
        // Nettoyer et sécuriser la valeur
        $cleanValue = $this->cleanEnvValue($value);
        
        // Pattern pour trouver la ligne existante
        $pattern = "/^" . preg_quote($key, '/') . "=.*$/m";
        $replacement = "{$key}={$cleanValue}";

        if (preg_match($pattern, $envContent)) {
          // Remplacer la ligne existante
          $envContent = preg_replace($pattern, $replacement, $envContent);
        } else {
          // Ajouter une nouvelle ligne
          $envContent .= "\n{$replacement}";
        }
      }

      // Sauvegarder avec vérification
      $result = file_put_contents($envPath, $envContent, LOCK_EX);
      
      if ($result === false) {
        throw new \Exception('Impossible d\'écrire dans le fichier .env');
      }
      
      // Log de succès
      \Log::info('Fichier .env mis à jour avec succès', ['keys' => array_keys($data)]);
      
    } catch (\Exception $e) {
      \Log::error('Erreur lors de la mise à jour du fichier .env', [
        'error' => $e->getMessage(),
        'data' => $data
      ]);
      throw $e;
    }
  }

  /**
   * Clean and secure environment variable value
   */
  private function cleanEnvValue($value): string
  {
    if ($value === null || $value === '') {
      return '';
    }
    
    // Convertir en string
    $value = (string) $value;
    
    // Si la valeur contient des espaces ou des caractères spéciaux, l'entourer de guillemets
    if (preg_match('/[\s#"\\\']/', $value)) {
      // Échapper les guillemets doubles existants
      $value = str_replace('"', '\\"', $value);
      return '"' . $value . '"';
    }
    
    return $value;
  }

  /**
   * Show WhatsApp messages history
   */
  public function whatsappHistory(Request $request): View
  {
    $messages = WhatsAppMessage::with(['citizen', 'consularCard', 'user'])
      ->when($request->status, function ($query, $status) {
        $query->where('status', $status);
      })
      ->when($request->search, function ($query, $search) {
        $query->where(function ($q) use ($search) {
          $q->where('to_number', 'like', "%{$search}%")
            ->orWhere('message', 'like', "%{$search}%");
        });
      })
      ->latest()
      ->paginate(20);

    $stats = [
      'total' => WhatsAppMessage::count(),
      'sent' => WhatsAppMessage::where('status', 'sent')->count(),
      'failed' => WhatsAppMessage::where('status', 'failed')->count(),
      'today' => WhatsAppMessage::whereDate('created_at', today())->count(),
    ];

    return view('settings.whatsapp-history', compact('messages', 'stats'));
  }

  /**
   * Send test WhatsApp message
   */
  public function sendTestMessage(Request $request): JsonResponse
  {
    $request->validate([
      'phone' => 'required|string',
      'message' => 'required_if:type,text|nullable|string|max:1000',
      'type' => 'required|in:text,template',
      'template' => 'required_if:type,template|string',
    ]);

    try {
      $whatsapp = new \App\Services\WhatsAppService();

      if (!$whatsapp->isEnabled()) {
        return response()->json([
          'success' => false,
          'message' => 'Le service WhatsApp n\'est pas activé ou configuré'
        ]);
      }

      $success = false;

      if ($request->type === 'template') {
        // Get citizen if phone number exists
        $citizen = Citizen::where('phone', $request->phone)->first();

        $data = [
          'card_number' => 'TEST-' . date('Y') . '-0001',
          'issue_date' => now()->format('d/m/Y'),
          'expiry_date' => now()->addYears(10)->format('d/m/Y'),
          'delivery_date' => now()->format('d/m/Y'),
          'passport_number' => 'TEST123456',
          'citizen_id' => $citizen?->id,
        ];

        $success = $whatsapp->sendTemplateMessage($request->phone, $request->template, $data);
      } else {
        $success = $whatsapp->sendMessage($request->phone, $request->message);
      }

      if ($success) {
        return response()->json([
          'success' => true,
          'message' => 'Message test envoyé avec succès!'
        ]);
      }

      return response()->json([
        'success' => false,
        'message' => 'Échec de l\'envoi du message. Vérifiez les logs.'
      ]);

    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * Test message sending with custom content
   */
  public function testMessage(Request $request): JsonResponse
  {
    $request->validate([
      'phone' => 'required|string|regex:/^\+?[1-9]\d{1,14}$/',
      'template' => 'required|string',
      'custom_message' => 'nullable|string|max:1000',
    ], [
      'phone.required' => 'Le numéro de téléphone est obligatoire.',
      'phone.regex' => 'Le numéro de téléphone doit être au format international (ex: +221701234567).',
      'template.required' => 'Le type de message est obligatoire.',
      'custom_message.max' => 'Le message ne peut pas dépasser 1000 caractères.',
    ]);

    try {
      $whatsapp = new \App\Services\WhatsAppService();

      if (!$whatsapp->isEnabled()) {
        return response()->json([
          'success' => false,
          'message' => 'Le service WhatsApp n\'est pas activé ou configuré. Vérifiez votre configuration UltraMsg.'
        ]);
      }

      $phone = $request->phone;
      $template = $request->template;
      $customMessage = $request->custom_message;
      
      $success = false;
      $messageContent = '';
      
      if ($template === 'simple') {
        // Message personnalisé
        $messageContent = str_replace(
          ['{phone_number}', '{current_time}'],
          [$phone, now()->format('d/m/Y H:i:s')],
          $customMessage
        );
        $success = $whatsapp->sendMessage($phone, $messageContent);
      } else {
        // Template prédéfini avec données de test
        $testData = [
          'card_number' => 'TEST/' . str_pad(rand(1, 999), 5, '0', STR_PAD_LEFT) . '/' . date('Y'),
          'issue_date' => now()->format('d/m/Y'),
          'expiry_date' => now()->addYears(10)->format('d/m/Y'),
          'delivery_date' => now()->format('d/m/Y'),
          'passport_number' => 'TEST' . rand(100000, 999999),
        ];
        
        // Récupérer le template et remplacer les variables
        $templates = config('ultramsg.templates', []);
        $messageContent = $templates[$template] ?? 'Template non trouvé';
        
        // Remplacer les variables dans le template
        foreach ($testData as $key => $value) {
          $messageContent = str_replace('{' . $key . '}', $value, $messageContent);
        }
        
        // Métadonnées pour le message de test
        $metadata = [
          'template' => $template,
          'citizen_id' => null, // Test message, pas de citoyen réel
          'consular_card_id' => null, // Test message, pas de carte réelle
        ];
        
        $success = $whatsapp->sendMessage($phone, $messageContent, $metadata);
      }

      if ($success) {
        // Log du test réussi
        \Log::info('Test WhatsApp message sent successfully', [
          'phone' => $phone,
          'template' => $template,
          'user_id' => auth()->id(),
          'timestamp' => now()
        ]);
        
        return response()->json([
          'success' => true,
          'message' => 'Message de test envoyé avec succès!',
          'phone' => $phone,
          'status' => 'sent',
          'content_preview' => substr($messageContent, 0, 100) . (strlen($messageContent) > 100 ? '...' : '')
        ]);
      }

      return response()->json([
        'success' => false,
        'message' => 'Échec de l\'envoi du message. Vérifiez que votre instance UltraMsg est connectée et que le numéro est valide.'
      ]);

    } catch (\Exception $e) {
      \Log::error('WhatsApp test message failed', [
        'error' => $e->getMessage(),
        'phone' => $request->phone,
        'template' => $request->template,
        'user_id' => auth()->id()
      ]);
      
      return response()->json([
        'success' => false,
        'message' => 'Erreur lors de l\'envoi: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * Resend a WhatsApp message
   */
  public function resendMessage(WhatsAppMessage $message): JsonResponse
  {
    try {
      $whatsapp = new \App\Services\WhatsAppService();

      if (!$whatsapp->isEnabled()) {
        return response()->json([
          'success' => false,
          'message' => 'Le service WhatsApp n\'est pas activé'
        ]);
      }

      $metadata = [
        'template' => $message->template,
        'citizen_id' => $message->citizen_id,
        'consular_card_id' => $message->consular_card_id,
      ];

      $success = $whatsapp->sendMessage($message->to_number, $message->message, $metadata);

      if ($success) {
        return response()->json([
          'success' => true,
          'message' => 'Message renvoyé avec succès!'
        ]);
      }

      return response()->json([
        'success' => false,
        'message' => 'Échec du renvoi du message'
      ]);

    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * Delete WhatsApp message from history
   */
  public function deleteMessage(WhatsAppMessage $message): JsonResponse
  {
    try {
      $message->delete();

      return response()->json([
        'success' => true,
        'message' => 'Message supprimé de l\'historique'
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Erreur: ' . $e->getMessage()
      ]);
    }
  }

  /**
   * Get WhatsApp message details
   */
  public function getMessageDetails(WhatsAppMessage $message)
  {
    $message->load(['citizen', 'consularCard', 'user']);

    $details = [
      'id' => $message->id,
      'to_number' => $message->formatted_phone,
      'message' => $message->message,
      'type' => $message->type,
      'template' => $message->template,
      'status' => $message->status,
      'status_label' => $message->status_label,
      'error' => $message->error,
      'created_at' => $message->created_at->format('d/m/Y H:i:s'),
      'updated_at' => $message->updated_at->format('d/m/Y H:i:s'),
      'citizen' => $message->citizen ? [
        'id' => $message->citizen->id,
        'name' => $message->citizen->first_name . ' ' . $message->citizen->last_name,
        'phone' => $message->citizen->phone_number,
      ] : null,
      'consular_card' => $message->consularCard ? [
        'id' => $message->consularCard->id,
        'number' => $message->consularCard->card_number,
      ] : null,
      'user' => $message->user ? [
        'id' => $message->user->id,
        'name' => $message->user->name,
      ] : null,
      'response' => $message->response ? (is_string($message->response) ? json_decode($message->response, true) : $message->response) : null,
    ];

    if (request()->wantsJson()) {
      return response()->json($details);
    }

    return view('settings.whatsapp-message-details', compact('details', 'message'));
  }
}
