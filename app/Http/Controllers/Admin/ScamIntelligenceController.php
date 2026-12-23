<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\ScamIntelligenceService;
use Illuminate\View\View;

class ScamIntelligenceController extends Controller
{
    /**
     * Afficher les résultats de l'analyse intelligente.
     */
    public function index(
        ScamIntelligenceService $intelligence
    ): View {

        // Détecter les signalements similaires.
        $matches = $intelligence->analyze();

        // Nombre total de signalements.
        $totalReports = Report::count();

        // Nombre de signalements concernés par une correspondance.
        $reportsWithMatches = $matches
            ->flatMap(function ($match) {
                return [
                    $match['report']->id,
                    $match['similar_report']->id,
                ];
            })
            ->unique()
            ->count();

        // Correspondances basées sur les indicateurs exacts.
        $exactMatches = $matches->filter(function ($match) {
            return collect($match['reasons'])->contains(
                fn ($reason) => $reason !== 'Descriptions similaires'
            );
        })->count();

        // Correspondances basées sur les textes.
        $textMatches = $matches->filter(function ($match) {
            return in_array(
                'Descriptions similaires',
                $match['reasons']
            );
        })->count();

        return view('admin.intelligence.index', compact(
            'matches',
            'totalReports',
            'reportsWithMatches',
            'exactMatches',
            'textMatches'
        ));
    }
}
