<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportReview;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    /**
     * Afficher la liste des signalements avec recherche et filtres.
     */
    public function index(Request $request): View
    {
        $query = Report::with(['user', 'category']);

        // Recherche par identifiant ou titre.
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

        $reports = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reports.index', compact('reports'));
    }

    /**
     * Afficher les détails d'un signalement et son historique.
     */
    public function show(Report $report): View
    {
        // Charger les relations nécessaires.
        $report->load([
            'user',
            'category',
            'screenshots',
            'indicators'
        ]);

        // Récupérer l'historique des révisions administratives.
        $reviews = ReportReview::with('admin')
            ->where('report_id', $report->id)
            ->latest()
            ->get();

        return view('admin.reports.show', compact('report', 'reviews'));
    }

    /**
     * Accepter ou rejeter un signalement.
     */
    public function review(Request $request, Report $report): RedirectResponse
    {
        // Valider les données reçues.
        $validated = $request->validate([
            'decision' => [
                'required',
                Rule::in(['confirmed', 'rejected']),
            ],
            'comment' => [
                'required',
                'string',
                'min:3',
                'max:2000',
            ],
        ], [
            'decision.required' => 'Veuillez choisir une décision.',
            'decision.in' => 'La décision sélectionnée est invalide.',
            'comment.required' => 'Le commentaire de révision est obligatoire.',
            'comment.min' => 'Le commentaire doit contenir au moins 3 caractères.',
            'comment.max' => 'Le commentaire ne doit pas dépasser 2000 caractères.',
        ]);

        // Vérifier que l'utilisateur connecté est un administrateur.
        $admin = $request->user();

        if (!$admin || !$admin->isAdmin()) {
            abort(403, 'Action réservée aux administrateurs.');
        }

        $decision = $validated['decision'];

        // Enregistrer la décision, l'historique et l'activité.
        DB::transaction(function () use ($report, $validated, $admin, $decision) {

            // Mettre à jour le statut sans modifier les champs autorisés du Model.
            $report->status = $decision;
            $report->save();

            // Enregistrer l'historique de révision.
            ReportReview::create([
                'report_id' => $report->id,
                'admin_id' => $admin->id,
                'comment' => $validated['comment'],
                'decision' => $decision,
            ]);

            // Préparer la description de l'activité.
            $actionLabel = $decision === 'confirmed'
                ? 'confirmé'
                : 'rejeté';

            // Enregistrer l'action administrative.
            ActivityLog::create([
                'admin_id' => $admin->id,
                'action' => $decision === 'confirmed'
                    ? 'report_approved'
                    : 'report_rejected',
                'description' => "Le signalement #{$report->id} ({$report->title}) a été {$actionLabel}.",
                'subject_type' => Report::class,
                'subject_id' => $report->id,
            ]);
        });

        // Préparer le message de confirmation.
        $message = $decision === 'confirmed'
            ? 'Le signalement a été confirmé avec succès.'
            : 'Le signalement a été rejeté avec succès.';

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('success', $message);
    }
}
