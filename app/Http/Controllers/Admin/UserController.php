<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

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
}