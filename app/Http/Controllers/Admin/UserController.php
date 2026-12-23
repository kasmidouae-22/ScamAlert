<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Afficher la liste des utilisateurs avec recherche et pagination.
     */
    public function index(Request $request): View
    {
        // Construire la requête des utilisateurs.
        $query = User::withCount('reports');

        // Rechercher par nom ou adresse e-mail.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Récupérer le nombre total d'utilisateurs.
        $totalUsers = User::count();

        // Récupérer les utilisateurs avec pagination.
        $users = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // Envoyer les données vers la vue.
        return view('admin.users.index', compact(
            'users',
            'totalUsers'
        ));
    }

    /**
     * Modifier le rôle d'un utilisateur.
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        // Valider le rôle demandé.
        $validated = $request->validate([
            'role' => ['required', 'in:user,admin'],
        ]);

        // Empêcher la modification de son propre rôle.
        if ($request->user()->id === $user->id) {
            return back()->with(
                'error',
                'Vous ne pouvez pas modifier votre propre rôle.'
            );
        }

        // Vérifier si on veut rétrograder un administrateur actif.
        if (
            $user->role === 'admin' &&
            $validated['role'] !== 'admin' &&
            $user->isActive()
        ) {
            $activeAdmins = User::where('role', 'admin')
                ->where('status', 'active')
                ->count();

            // Protéger le dernier administrateur actif.
            if ($activeAdmins <= 1) {
                return back()->with(
                    'error',
                    'Impossible de rétrograder le dernier administrateur actif.'
                );
            }
        }

        $oldRole = $user->role;
        $newRole = $validated['role'];

        // Éviter d'enregistrer une opération sans changement.
        if ($oldRole === $newRole) {
            return back()->with(
                'info',
                'Le rôle de cet utilisateur est déjà identique.'
            );
        }

        // Mettre à jour le rôle et enregistrer l'activité.
        DB::transaction(function () use ($user, $oldRole, $newRole, $request) {

            $user->update([
                'role' => $newRole,
            ]);

            ActivityLog::create([
                'admin_id' => $request->user()->id,
                'action' => 'user_role_updated',
                'description' => "Modification du rôle de {$user->name} : {$oldRole} → {$newRole}.",
                'subject_type' => User::class,
                'subject_id' => $user->id,
            ]);
        });

        return back()->with(
            'success',
            'Le rôle de l’utilisateur a été modifié avec succès.'
        );
    }

    /**
     * Activer ou désactiver un compte utilisateur.
     */
    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        // Empêcher la désactivation de son propre compte.
        if ($request->user()->id === $user->id) {
            return back()->with(
                'error',
                'Vous ne pouvez pas désactiver votre propre compte.'
            );
        }

        // Vérifier si on veut désactiver un administrateur actif.
        if (
            $user->role === 'admin' &&
            $user->isActive()
        ) {
            $activeAdmins = User::where('role', 'admin')
                ->where('status', 'active')
                ->count();

            // Protéger le dernier administrateur actif.
            if ($activeAdmins <= 1) {
                return back()->with(
                    'error',
                    'Impossible de désactiver le dernier administrateur actif.'
                );
            }
        }

        // Déterminer l'ancien et le nouveau statut.
        $oldStatus = $user->status;
        $newStatus = $user->isActive()
            ? 'inactive'
            : 'active';

        // Mettre à jour le statut et enregistrer l'activité.
        DB::transaction(function () use ($user, $oldStatus, $newStatus, $request) {

            $user->update([
                'status' => $newStatus,
            ]);

            ActivityLog::create([
                'admin_id' => $request->user()->id,
                'action' => 'user_status_updated',
                'description' => "Modification du statut de {$user->name} : {$oldStatus} → {$newStatus}.",
                'subject_type' => User::class,
                'subject_id' => $user->id,
            ]);
        });

        // Préparer le message.
        $message = $newStatus === 'active'
            ? 'Le compte a été activé avec succès.'
            : 'Le compte a été désactivé avec succès.';

        return back()->with('success', $message);
    }
}
