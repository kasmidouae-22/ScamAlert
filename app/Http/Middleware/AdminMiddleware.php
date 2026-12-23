<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Vérifier les autorisations de l'administrateur.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si l'utilisateur est connecté.
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Vérifier si le compte est actif.
        if (!$request->user()->isActive()) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with(
                    'error',
                    'Votre compte est désactivé. Veuillez contacter l’administration.'
                );
        }

        // Vérifier si l'utilisateur est administrateur.
        if (!$request->user()->isAdmin()) {
            abort(403, 'Accès interdit. Réservé aux administrateurs.');
        }

        return $next($request);
    }
}
