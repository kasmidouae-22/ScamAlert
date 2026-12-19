<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
// Importation du modèle Report.
use App\Models\Report;
// Importation de la classe View pour le retour de la vue.
use Illuminate\View\View;
// Importation du modèle Category.
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ReportController extends Controller
{
    // Afficher les signalements de l'utilisateur connecté. 
    public function index(): View
    {
        // Récupération des signalements de l'utilisateur connecté.
        $reports = Report::where('user_id', auth()->id())->latest()->paginate(10);

        // Retourner la vue avec la liste des signalements.
        return view('reports.index', compact('reports'));
    }
    // Afficher le formulaire de création d'un signalement.
    public function create(): View
    {
        // Récupération des catégories triées par nom.
        $categories = Category::orderBy('name')->get();
        
        // Retourner le formulaire avec la liste des catégories.
        return view('reports.create', compact('categories'));
    }

    // Enregistrer un nouveau signalement
    public function store(Request $request): RedirectResponse
    {
        // Vérification des données envoyées par le formulaire.
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'suspicious_url' => 'nullable|url|max:255',
            'suspicious_phone' => 'nullable|string|max:30',
            'suspicious_email' => 'nullable|email|max:255',
            'screenshots' => 'nullable|array|max:5',
            'screenshots.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Enregistrement du signalement et de ses captures.
        DB::transaction(function () use ($validated, $request) {

            // Création du signalement.
            $report = Report::create([
                'user_id' => auth()->id(),
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'suspicious_url' => $validated['suspicious_url'] ?? null,
                'suspicious_phone' => $validated['suspicious_phone'] ?? null,
                'suspicious_email' => $validated['suspicious_email'] ?? null,
            ]);

            // Vérification de la présence des captures.
            if ($request->hasFile('screenshots')) {

                // Parcourir toutes les captures envoyées.
                foreach ($request->file('screenshots') as $image) {

                    // Stocker l'image.
                    $path = $image->store('reports', 'public');

                    // Enregistrer le chemin dans la base de données.
                    $report->screenshots()->create([
                        'image_path' => $path,
                    ]);
                }
            }
        });

        // Redirection après l'enregistrement.
        return redirect()
            ->route('reports.index')
            ->with('success', 'Signalement créé avec succès.');
    }
}
