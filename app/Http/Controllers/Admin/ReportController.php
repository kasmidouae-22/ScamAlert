<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportReview;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Afficher la liste des signalements avec recherche et filtres.
    public function index(Request $request)
    {
        // Construire la requête des signalements.
        $query = Report::with(['user', 'category']);

        // Rechercher par identifiant ou titre.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");

                if (is_numeric($search)) {
                    $q->orWhere('id', $search);
                }
            });
        }

        // Filtrer par statut.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtrer par niveau de risque.
        if ($request->filled('risk_level')) {
            $query->where('risk_level', $request->risk_level);
        }

        // Récupérer les signalements avec pagination.
        $reports = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // Envoyer les données vers la vue.
        return view('admin.reports.index', compact('reports'));
    }

    // Afficher les détails d'un signalement.
    public function show(Report $report)
    {
        // Charger les informations de l'utilisateur et de la catégorie.
        $report->load(['user', 'category']);

        // Récupérer l'historique des révisions du signalement.
        $reviews = ReportReview::with('admin')
            ->where('report_id', $report->id)
            ->latest()
            ->get();

        // Envoyer les informations vers la page des détails.
        return view('admin.reports.show', compact('report', 'reviews'));
    }
}
