<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ConsulateConfigMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Charger la configuration du consulat
        $consulateConfig = Config::get('consulat');

        // Définir le fuseau horaire du consulat
        if (isset($consulateConfig['info']['timezone'])) {
            Config::set('app.timezone', $consulateConfig['info']['timezone']);
            date_default_timezone_set($consulateConfig['info']['timezone']);
        }

        // Définir la langue par défaut
        if (isset($consulateConfig['info']['language'])) {
            Config::set('app.locale', $consulateConfig['info']['language']);
        }

        // Partager les données du consulat avec toutes les vues
        View::share('consulateInfo', $consulateConfig['info'] ?? []);
        View::share('consulateBranding', $consulateConfig['branding'] ?? []);
        View::share('consulateServices', $consulateConfig['services'] ?? []);
        View::share('consulateFeatures', $consulateConfig['features'] ?? []);
        View::share('consulateHours', $consulateConfig['working_hours'] ?? []);

        // Ajouter les métadonnées pour le SEO et le branding
        View::share('pageTitle', $consulateConfig['info']['name'] ?? 'SENID');
        View::share('pageDescription', 'Système de gestion des cartes consulaires - ' . ($consulateConfig['info']['name'] ?? 'SENID'));
        View::share('pageKeywords', 'consulat, sénégal, carte consulaire, ' . ($consulateConfig['info']['city'] ?? ''));

        // Vérifier les limites du consulat
        $this->checkConsulateLimit($consulateConfig['limits'] ?? []);

        return $next($request);
    }

    /**
     * Vérifier les limites du consulat
     */
    private function checkConsulateLimit(array $limits): void
    {
        // Vérifier le nombre maximum de citoyens
        if (isset($limits['max_citizens'])) {
            $currentCitizens = \App\Models\Citizen::count();
            if ($currentCitizens >= $limits['max_citizens']) {
                // Log ou notification d'alerte
                \Log::warning("Limite de citoyens atteinte: {$currentCitizens}/{$limits['max_citizens']}");
            }
        }

        // Vérifier le nombre maximum d'utilisateurs
        if (isset($limits['max_users'])) {
            $currentUsers = \App\Models\User::where('is_active', true)->count();
            if ($currentUsers >= $limits['max_users']) {
                \Log::warning("Limite d'utilisateurs atteinte: {$currentUsers}/{$limits['max_users']}");
            }
        }

        // Vérifier les cartes émises aujourd'hui
        if (isset($limits['max_cards_per_day'])) {
            $todayCards = \App\Models\ConsularCard::whereDate('created_at', today())->count();
            if ($todayCards >= $limits['max_cards_per_day']) {
                \Log::warning("Limite de cartes quotidienne atteinte: {$todayCards}/{$limits['max_cards_per_day']}");
            }
        }
    }
}
