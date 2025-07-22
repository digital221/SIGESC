<?php

namespace App\Listeners;

use App\Services\UserLoginService;
use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogSuccessfulLogin
{
    /**
     * Create the event listener.
     */
    public function __construct(
        protected UserLoginService $userLoginService
    ) {}

    /**
     * Handle the event.
     *
     * @param  \Illuminate\Auth\Events\Login  $event
     * @return void
     */
    public function handle(Login $event)
    {
        // Log pour le débogage
        \Log::info('Connexion détectée pour utilisateur: ' . $event->user->email . ' depuis IP: ' . request()->ip());
        
        try {
            $this->userLoginService->recordSuccessfulLogin(
                $event->user,
                request()
            );
            \Log::info('Login enregistré avec succès dans l\'historique');
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'enregistrement de la connexion: ' . $e->getMessage());
            // Ne pas propager l'exception pour ne pas empêcher la connexion
        }
    }
}
