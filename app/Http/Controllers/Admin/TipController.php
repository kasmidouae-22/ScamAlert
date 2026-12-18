<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tip;
use Illuminate\Http\Request;

use App\Models\Category;

class TipController extends Controller
{
    // Afficher la liste des conseils de sécurité.
    public function index()
    {
        // Récupérer tous les conseils avec leurs catégories.
        $tips = Tip::with('category')->latest()->get();

        // Envoyer les conseils à la vue d'administration.
        return view('admin.tips.index', compact('tips'));
    }

    // Afficher le formulaire de création d'un conseil.
    public function create()
    {
        // Récupérer toutes les catégories disponibles.
        $categories = Category::all();

        // Envoyer les catégories au formulaire de création.
        return view('admin.tips.create', compact('categories'));
    }

    // Enregistrer un nouveau conseil dans la base de données.
    public function store(Request $request)
    {
        // Vérifier les données saisies dans le formulaire.
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Créer un nouveau conseil avec les données validées.
        Tip::create($validated);

        // Retourner à la liste des conseils avec un message de succès.
        return redirect()->route('admin.tips.index')
            ->with('success', 'Le conseil a été ajouté avec succès.');
    }

    // Afficher les détails d'un conseil.
    public function show(string $id)
    {
        //
    }

    // Afficher le formulaire de modification d'un conseil.
    public function edit(string $id)
    {
        // Récupérer le conseil à modifier.
        $tip = Tip::findOrFail($id);

        // Récupérer toutes les catégories disponibles.
        $categories = Category::all();

        // Envoyer le conseil et les catégories à la vue.
        return view('admin.tips.edit', compact('tip', 'categories'));
    }

    // Mettre à jour un conseil existant.
    public function update(Request $request, string $id)
    {
        // Vérifier les nouvelles données saisies.
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Récupérer le conseil à modifier.
        $tip = Tip::findOrFail($id);

        // Enregistrer les modifications.
        $tip->update($validated);

        // Retourner à la liste avec un message de succès.
        return redirect()->route('admin.tips.index')
            ->with('success', 'Le conseil a été modifié avec succès.');
    }

    // Supprimer un conseil.
    public function destroy(string $id)
    {
        // Récupérer le conseil à supprimer.
        $tip = Tip::findOrFail($id);

        // Supprimer le conseil de la base de données.
        $tip->delete();

        // Retourner à la liste avec un message de confirmation.
        return redirect()->route('admin.tips.index')
            ->with('success', 'Le conseil a été supprimé avec succès.');
    }
}



