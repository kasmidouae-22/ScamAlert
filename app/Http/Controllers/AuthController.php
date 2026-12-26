<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    // Afficher le formulaire d'inscription.
    public function showRegister(): View
    {
        return view('auth.register');
    }

    // Enregistrer un nouvel utilisateur.
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'status' => 'active',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('reports.index')
            ->with('success', 'Compte créé avec succès.');
    }

    // Afficher le formulaire de connexion.
    public function showLogin(): View
    {
        return view('auth.login');
    }

    // Connecter un utilisateur ou un administrateur.
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email ou mot de passe incorrect.',
            ]);
        }

        $user = Auth::user();

        // Vérifier si le compte est actif.
        if (!$user->isActive()) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Votre compte est désactivé. Veuillez contacter l’administration.',
            ]);
        }

        $request->session()->regenerate();

        // Rediriger l'administrateur vers son tableau de bord.
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Rediriger l'utilisateur vers ses signalements.
        return redirect()->intended(route('reports.index'));
    }

    // Déconnecter l'utilisateur.
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Rediriger vers la page d'accueil après la déconnexion.
        return redirect()
            ->route('home')
            ->with('success', 'Déconnexion réussie.');
    }
}
