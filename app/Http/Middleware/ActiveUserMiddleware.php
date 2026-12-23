<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ActiveUserMiddleware
{
    /**
     * Vérifier si le compte connecté est actif.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si un utilisateur est connecté.
        if (Auth::check()) {

            $user = Auth::user();

            // Vérifier si le compte est actif.
            if (!$user->isActive()) {

                // Déconnecter le compte désactivé.
                Auth::logout();

                // Invalider la session.
                $request->session()->invalidate();

                // Régénérer le token CSRF.
                $request->session()->regenerateToken();

                // Rediriger vers la connexion.
                return redirect()->route('login')
                    ->with(
                        'error',
                        'Votre compte est désactivé. Veuillez contacter l’administration.'
                    );
            }
        }

        return $next($request);
    }
}

