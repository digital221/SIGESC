<?php

namespace App\Http\Middleware;

use App\Services\ActivityLogService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    /**
     * Create a new middleware instance.
     */
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Continuer avec la requête
        $response = $next($request);
        
        // Après la requête, vérifier si c'est une action à logger
        $this->logActivity($request, $response);
        
        return $response;
    }
    
    /**
     * Détermine si l'action doit être journalisée et l'enregistre
     */
    protected function logActivity(Request $request, Response $response): void
    {
        // Ne logger que les actions importantes (POST, PUT, DELETE)
        if (!$request->user() || !in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return;
        }
        
        // Ignorer les routes spécifiques qui ne sont pas importantes à logger
        $skipRoutes = [
            'logout',
            '_ignition',
            'livewire',
            'sanctum',
            'broadcasting',
            'api/broadcasting',
            'login',
            // Ajouter d'autres routes à ignorer si nécessaire
        ];
        
        $currentRoute = $request->route() ? $request->route()->getName() : $request->path();
        
        foreach ($skipRoutes as $skipRoute) {
            if (str_contains($currentRoute, $skipRoute)) {
                return;
            }
        }
        
        // Déterminer l'action en fonction de la méthode HTTP
        $action = match ($request->method()) {
            'POST' => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            default => strtolower($request->method()),
        };
        
        // Extraire le nom de la ressource à partir de l'URL
        $segments = $request->segments();
        $resourceName = end($segments);
        if (is_numeric($resourceName) && count($segments) > 1) {
            $resourceName = $segments[count($segments) - 2];
        }
        $resourceName = str_replace('-', ' ', $resourceName);
        
        // Créer une description significative
        $description = ucfirst($action) . ' ' . $resourceName;
        
        // Journaliser l'action
        $this->activityLogService->logCustom(
            $action,
            $description,
            $request->except(['_token', 'password', 'password_confirmation'])
        );
    }
}
