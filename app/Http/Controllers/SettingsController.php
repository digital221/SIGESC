<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->all();
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'consul_name' => 'required|string|max:255',
            'consul_title' => 'required|string|max:255',
            'consul_signature' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Mettre à jour le nom et le titre du Consul
        Setting::updateOrCreate(
            ['key' => 'consul_name'],
            ['value' => $request->consul_name]
        );

        Setting::updateOrCreate(
            ['key' => 'consul_title'],
            ['value' => $request->consul_title]
        );

        // Gérer l'upload de la signature
        if ($request->hasFile('consul_signature')) {
            try {
                // Supprimer l'ancienne signature si elle existe
                $oldSignature = Setting::where('key', 'consul_signature_path')->first();
                if ($oldSignature && $oldSignature->value) {
                    Storage::disk('public')->delete($oldSignature->value);
                }

                // Sauvegarder la nouvelle signature
                $path = $request->file('consul_signature')->store('signatures/consul', 'public');

                Setting::updateOrCreate(
                    ['key' => 'consul_signature_path'],
                    ['value' => $path]
                );

                Log::info('Signature du Consul mise à jour', [
                    'user_id' => auth()->id(),
                    'path' => $path
                ]);
            } catch (\Exception $e) {
                Log::error('Erreur lors de l\'upload de la signature du Consul', [
                    'error' => $e->getMessage(),
                    'user_id' => auth()->id()
                ]);
                return back()->with('error', 'Erreur lors de l\'upload de la signature: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Paramètres mis à jour avec succès.');
    }
    
    /**
     * Met à jour les paramètres de sécurité
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateSecurity(Request $request)
    {
        try {
            // Valider les données
            $validated = $request->validate([
                'min_password_length' => 'required|integer|min:6|max:20',
                'session_lifetime' => 'required|integer|min:30',
                'max_login_attempts' => 'required|integer|min:3',
                'require_uppercase' => 'nullable|string|in:0,1',
                'require_lowercase' => 'nullable|string|in:0,1',
                'require_numbers' => 'nullable|string|in:0,1',
                'require_symbols' => 'nullable|string|in:0,1',
                'force_https' => 'nullable|string|in:0,1',
                'enable_2fa' => 'nullable|string|in:0,1',
            ]);
            
            // Convertir les valeurs checkbox en booléens pour le stockage
            $booleanFields = [
                'require_uppercase', 'require_lowercase', 'require_numbers',
                'require_symbols', 'force_https', 'enable_2fa'
            ];
            
            foreach ($validated as $key => $value) {
                if (in_array($key, $booleanFields)) {
                    $value = $value === '1' ? true : false;
                }
                
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }
            
            Log::info('Paramètres de sécurité mis à jour', ['user_id' => auth()->id()]);
            
            return response()->json([
                'success' => true,
                'message' => '<i class="mdi mdi-check-circle"></i> Paramètres de sécurité mis à jour avec succès.'
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour des paramètres de sécurité', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => '<i class="mdi mdi-alert-circle"></i> Erreur: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Met à jour les paramètres de validité des cartes
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateCardValidity(Request $request)
    {
        try {
            // Valider les données
            $validated = $request->validate([
                'card_validity_years' => 'required|integer|min:0|max:20',
                'card_validity_months' => 'required|integer|min:0|max:11',
                'card_validity_days' => 'required|integer|min:0|max:30',
            ]);
            
            // Vérifier qu'au moins une valeur est supérieure à 0
            if ($validated['card_validity_years'] == 0 && 
                $validated['card_validity_months'] == 0 && 
                $validated['card_validity_days'] == 0) {
                return response()->json([
                    'success' => false,
                    'message' => '<i class="mdi mdi-alert-circle"></i> La durée de validité doit être supérieure à zéro.'
                ], 422);
            }
            
            // Mettre à jour les paramètres
            foreach ($validated as $key => $value) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }
            
            // Vider le cache des settings
            Setting::clearCache();
            
            Log::info('Paramètres de validité des cartes mis à jour', [
                'user_id' => auth()->id(),
                'settings' => $validated
            ]);
            
            // Calculer la durée totale pour affichage
            $totalDuration = '';
            if ($validated['card_validity_years'] > 0) {
                $totalDuration .= $validated['card_validity_years'] . ' an' . ($validated['card_validity_years'] > 1 ? 's' : '');
            }
            if ($validated['card_validity_months'] > 0) {
                $totalDuration .= ($totalDuration ? ', ' : '') . $validated['card_validity_months'] . ' mois';
            }
            if ($validated['card_validity_days'] > 0) {
                $totalDuration .= ($totalDuration ? ', ' : '') . $validated['card_validity_days'] . ' jour' . ($validated['card_validity_days'] > 1 ? 's' : '');
            }
            
            return response()->json([
                'success' => true,
                'message' => '<i class="mdi mdi-check-circle"></i> Paramètres de validité mis à jour avec succès. Durée: ' . $totalDuration
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour des paramètres de validité', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => '<i class="mdi mdi-alert-circle"></i> Erreur: ' . $e->getMessage()
            ], 500);
        }
    }
}
