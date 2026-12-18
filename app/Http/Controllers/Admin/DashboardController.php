<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Report;
use App\Models\Tip;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Afficher le tableau de bord avec les statistiques réelles.
     */
    public function index(): View
    {
        // Calculer le nombre total d'utilisateurs.
        $totalUsers = User::count();

        // Calculer le nombre total de signalements.
        $totalReports = Report::count();

        // Calculer les signalements en attente.
        $pendingReports = Report::where('status', 'pending')->count();

        // Calculer le nombre total de conseils.
        $totalTips = Tip::count();

        // Récupérer les cinq derniers signalements.
        $recentReports = Report::with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        // Calculer la répartition des niveaux de risque.
        $riskDistribution = [
            'high' => Report::where('risk_level', 'high')->count(),
            'medium' => Report::where('risk_level', 'medium')->count(),
            'low' => Report::where('risk_level', 'low')->count(),
        ];

        // Calculer le pourcentage de chaque niveau de risque.
        $riskPercentages = [];

        foreach ($riskDistribution as $level => $count) {
            $riskPercentages[$level] = $totalReports > 0
                ? round(($count / $totalReports) * 100)
                : 0;
        }

        // Récupérer le nombre de signalements des sept derniers mois.
        $monthlyReports = [];

        for ($i = 6; $i >= 0; $i--) {

            // Déterminer le mois concerné.
            $month = now()->startOfMonth()->subMonths($i);

            // Compter les signalements créés pendant ce mois.
            $count = Report::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();

            // Ajouter les informations du mois au tableau.
            $monthlyReports[] = [
                'label' => $month->format('M'),
                'count' => $count,
            ];
        }

        // Déterminer le nombre maximum pour calculer la hauteur des barres.
        $maxMonthlyReports = max(
            1,
            max(array_column($monthlyReports, 'count'))
        );

        // Calculer la hauteur de chaque barre en pourcentage.
        foreach ($monthlyReports as &$month) {
            $month['height'] = $month['count'] > 0
                ? max(8, round(($month['count'] / $maxMonthlyReports) * 100))
                : 0;
        }

        unset($month);

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalReports',
            'pendingReports',
            'totalTips',
            'recentReports',
            'riskDistribution',
            'riskPercentages',
            'monthlyReports'
        ));
    }
}