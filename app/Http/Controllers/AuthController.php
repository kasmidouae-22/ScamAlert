<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Afficher le formulaire de connexion.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Vérifier les identifiants et connecter l'utilisateur.
     */
    public function login(Request $request)
    {
        // Valider les informations saisies.
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Vérifier les identifiants.
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Les identifiants sont incorrects.',
            ]);
        }

        // Récupérer l'utilisateur connecté.
        $user = Auth::user();

        // Vérifier si le compte est désactivé.
        if (!$user->isActive()) {

            // Déconnecter immédiatement l'utilisateur.
            Auth::logout();

            // Invalider la session.
            $request->session()->invalidate();

            // Régénérer le token CSRF.
            $request->session()->regenerateToken();

            // Afficher un message d'erreur.
            throw ValidationException::withMessages([
                'email' => 'Votre compte est désactivé. Veuillez contacter l’administration.',
            ]);
        }

        // Sécuriser la session après connexion.
        $request->session()->regenerate();

        // Rediriger selon le rôle.
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Rediriger l'utilisateur normal vers l'accueil.
        return redirect('/');
    }

    /**
     * Déconnecter l'utilisateur.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalider la session actuelle.
        $request->session()->invalidate();

        // Régénérer le token CSRF.
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Vous êtes déconnecté avec succès.');
    }
}
