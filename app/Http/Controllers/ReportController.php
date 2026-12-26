<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Report;
use Illuminate\View\View;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Services\RiskAnalyzer;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    // Afficher les signalements de l'utilisateur connecté avec recherche et filtres.
    public function index(Request $request): View
    {
        // Définir les statuts disponibles.
        $statuses = [
            'pending',
            'under_review',
            'confirmed',
            'rejected',
        ];

        // Récupérer uniquement les signalements de l'utilisateur connecté.
        $query = Report::with('category')
            ->where('user_id', auth()->id());

        // Rechercher dans les informations du signalement.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('suspicious_url', 'like', "%{$search}%")
                    ->orWhere('suspicious_phone', 'like', "%{$search}%")
                    ->orWhere('suspicious_email', 'like', "%{$search}%");
            });
        }

        // Filtrer les signalements selon leur statut.
        if (
            $request->filled('status') &&
            in_array($request->status, $statuses, true)
        ) {
            $query->where('status', $request->status);
        }

        // Récupérer les résultats avec pagination.
        $reports = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('reports.index', compact('reports', 'statuses'));
    }

    // Afficher le formulaire de création.
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('reports.create', compact('categories'));
    }

    // Enregistrer un nouveau signalement.
    public function store(Request $request, RiskAnalyzer $riskAnalyzer): RedirectResponse
    {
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

        DB::transaction(function () use ($validated, $request, $riskAnalyzer) {

            // Analyser le niveau de risque.
            $analysis = $riskAnalyzer->analyze(
                $validated['description'],
                $validated['suspicious_url'] ?? null,
                $validated['suspicious_phone'] ?? null,
                $validated['suspicious_email'] ?? null
            );

            // Créer le signalement.
            $report = Report::create([
                'user_id' => auth()->id(),
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'suspicious_url' => $validated['suspicious_url'] ?? null,
                'suspicious_phone' => $validated['suspicious_phone'] ?? null,
                'suspicious_email' => $validated['suspicious_email'] ?? null,
            ]);

            // Enregistrer le score et le niveau de risque.
            $report->risk_score = $analysis['risk_score'];
            $report->risk_level = strtolower($analysis['risk_level']);
            $report->save();

            // Enregistrer les indicateurs.
            foreach ($analysis['indicators'] as $indicator) {
                $report->indicators()->create($indicator);
            }

            // Télécharger les captures d'écran.
            if ($request->hasFile('screenshots')) {
                foreach ($request->file('screenshots') as $image) {
                    $path = $image->store('reports', 'public');

                    $report->screenshots()->create([
                        'image_path' => $path,
                    ]);
                }
            }
        });

        return redirect()
            ->route('reports.index')
            ->with('success', 'Signalement créé avec succès.');
    }

    // Afficher les détails d'un signalement.
    public function show(Report $report): View
    {
        abort_unless($report->user_id === auth()->id(), 403);

        $report->load(['category', 'screenshots', 'indicators']);

        return view('reports.show', compact('report'));
    }

    // Afficher le formulaire de modification.
    public function edit(Report $report): View
    {
        abort_unless($report->user_id === auth()->id(), 403);

        $categories = Category::orderBy('name')->get();

        return view('reports.edit', compact('report', 'categories'));
    }

    // Modifier un signalement.
    public function update(
        Request $request,
        Report $report,
        RiskAnalyzer $riskAnalyzer
    ): RedirectResponse {

        abort_unless($report->user_id === auth()->id(), 403);

        // Valider les données.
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

        DB::transaction(function () use ($validated, $request, $report, $riskAnalyzer) {

            // Recalculer le niveau de risque.
            $analysis = $riskAnalyzer->analyze(
                $validated['description'],
                $validated['suspicious_url'] ?? null,
                $validated['suspicious_phone'] ?? null,
                $validated['suspicious_email'] ?? null
            );

            // Mettre à jour les informations du signalement.
            $report->category_id = $validated['category_id'];
            $report->title = $validated['title'];
            $report->description = $validated['description'];
            $report->suspicious_url = $validated['suspicious_url'] ?? null;
            $report->suspicious_phone = $validated['suspicious_phone'] ?? null;
            $report->suspicious_email = $validated['suspicious_email'] ?? null;

            // Mettre à jour le score et le niveau de risque.
            $report->risk_score = $analysis['risk_score'];
            $report->risk_level = strtolower($analysis['risk_level']);

            $report->save();

            // Supprimer les anciens indicateurs.
            $report->indicators()->delete();

            // Enregistrer les nouveaux indicateurs.
            foreach ($analysis['indicators'] as $indicator) {
                $report->indicators()->create($indicator);
            }

            // Télécharger les nouvelles captures d'écran.
            if ($request->hasFile('screenshots')) {
                foreach ($request->file('screenshots') as $image) {
                    $path = $image->store('reports', 'public');

                    $report->screenshots()->create([
                        'image_path' => $path,
                    ]);
                }
            }
        });

        return redirect()
            ->route('reports.show', $report)
            ->with('success', 'Signalement modifié avec succès.');
    }

    // Supprimer une capture d'écran.
    public function deleteScreenshot(
        Report $report,
        $screenshotId
    ): RedirectResponse {

        abort_unless($report->user_id === auth()->id(), 403);

        $screenshot = $report->screenshots()->findOrFail($screenshotId);

        DB::transaction(function () use ($screenshot) {
            Storage::disk('public')->delete($screenshot->image_path);
            $screenshot->delete();
        });

        return redirect()
            ->route('reports.edit', $report)
            ->with('success', 'Capture supprimée avec succès.');
    }

    // Supprimer un signalement.
    public function destroy(Report $report): RedirectResponse
    {
        abort_unless($report->user_id === auth()->id(), 403);

        DB::transaction(function () use ($report) {

            // Supprimer les fichiers des captures d'écran.
            foreach ($report->screenshots as $screenshot) {
                Storage::disk('public')->delete($screenshot->image_path);
            }

            $report->screenshots()->delete();
            $report->indicators()->delete();
            $report->delete();
        });

        return redirect()
            ->route('reports.index')
            ->with('success', 'Signalement supprimé avec succès.');
    }
}
