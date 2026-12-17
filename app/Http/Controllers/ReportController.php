<?php

namespace App\Http\Controllers;

// Importation du modèle Report.
use App\Models\Report;
// Importation de la classe View pour le retour de la vue.
use Illuminate\View\View;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Afficher les signalements de l'utilisateur connecté. 
    public function index(): View
    {
        // Récupération des signalements de l'utilisateur connecté.
        $reports = Report::where('user_id', auth()->id())
                             ->latest()
                             ->get();

        // Retourner la vue avec la liste des signalements.
        return view('reports.index', compact('reports'));
    }
}
