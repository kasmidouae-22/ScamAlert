<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Report;
use App\Models\Tip;
use App\Models\Category;
use App\Models\ReportIndicator;
use App\Models\ActivityLog;
use App\Exports\DashboardExport;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    /**
     * Déterminer la date de début selon la période.
     */
    private function getStartDate(string $period)
    {
        $now = now();

        return match ($period) {
            '7days' => $now->copy()->subDays(6)->startOfDay(),
            '30days' => $now->copy()->subDays(29)->startOfDay(),
            '3months' => $now->copy()->subMonths(2)->startOfMonth(),
            '12months' => $now->copy()->subMonths(11)->startOfMonth(),
            default => $now->copy()->subMonths(5)->startOfMonth(),
        };
    }

    /**
     * Calculer la période précédente.
     */
    private function getPreviousStartDate(string $period)
    {
        $startDate = $this->getStartDate($period);

        return match ($period) {
            '7days' => $startDate->copy()->subDays(7),
            '30days' => $startDate->copy()->subDays(30),
            '3months' => $startDate->copy()->subMonths(3),
            '12months' => $startDate->copy()->subMonths(12),
            default => $startDate->copy()->subMonths(6),
        };
    }

    /**
     * Calculer les statistiques de comparaison.
     */
    private function getComparisonData($currentTotal, $previousTotal): array
    {
        $difference = $currentTotal - $previousTotal;

        if ($previousTotal > 0) {
            $percentage = round(
                ($difference / $previousTotal) * 100,
                1
            );
        } else {
            $percentage = $currentTotal > 0 ? 100 : 0;
        }

        return [
            'previousTotal' => $previousTotal,
            'difference' => $difference,
            'percentage' => $percentage,
            'direction' => $difference > 0
                ? 'increase'
                : ($difference < 0 ? 'decrease' : 'stable'),
        ];
    }

    /**
     * Construire la requête des signalements selon la période.
     */
    private function getReportsQuery(string $period)
    {
        $startDate = $this->getStartDate($period);

        return Report::whereBetween('created_at', [
            $startDate,
            now()
        ]);
    }

    /**
     * Afficher le tableau de bord.
     */
    public function index(Request $request): View
    {
        $allowedPeriods = [
            '7days',
            '30days',
            '3months',
            '6months',
            '12months'
        ];

        $period = in_array($request->get('period'), $allowedPeriods)
            ? $request->get('period')
            : '6months';

        $now = now();

        $startDate = $this->getStartDate($period);
        $previousStartDate = $this->getPreviousStartDate($period);

        $reportsQuery = $this->getReportsQuery($period);

        /*
        |--------------------------------------------------------------------------
        | 1. Statistiques générales
        |--------------------------------------------------------------------------
        */

        $totalReports = (clone $reportsQuery)->count();

        $previousTotalReports = Report::whereBetween('created_at', [
            $previousStartDate,
            $startDate->copy()->subSecond()
        ])->count();

        $comparison = $this->getComparisonData(
            $totalReports,
            $previousTotalReports
        );

        $totalUsers = User::count();
        $totalTips = Tip::count();

        $pendingReports = (clone $reportsQuery)
            ->where('status', 'pending')
            ->count();

        $approvedReports = (clone $reportsQuery)
            ->where('status', 'approved')
            ->count();

        $rejectedReports = (clone $reportsQuery)
            ->where('status', 'rejected')
            ->count();

        $highRiskReports = (clone $reportsQuery)
            ->where('risk_level', 'high')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 2. Pourcentages des statistiques
        |--------------------------------------------------------------------------
        */

        $approvedPercentage = $totalReports > 0
            ? round(($approvedReports / $totalReports) * 100, 1)
            : 0;

        $rejectedPercentage = $totalReports > 0
            ? round(($rejectedReports / $totalReports) * 100, 1)
            : 0;

        $pendingPercentage = $totalReports > 0
            ? round(($pendingReports / $totalReports) * 100, 1)
            : 0;

        $highRiskPercentage = $totalReports > 0
            ? round(($highRiskReports / $totalReports) * 100, 1)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | 3. Derniers signalements
        |--------------------------------------------------------------------------
        */

        $recentReports = (clone $reportsQuery)
            ->with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 4. Répartition des niveaux de risque
        |--------------------------------------------------------------------------
        */

        $riskDistribution = [
            'high' => (clone $reportsQuery)
                ->where('risk_level', 'high')
                ->count(),

            'medium' => (clone $reportsQuery)
                ->where('risk_level', 'medium')
                ->count(),

            'low' => (clone $reportsQuery)
                ->where('risk_level', 'low')
                ->count(),
        ];

        $riskPercentages = [];

        foreach ($riskDistribution as $level => $count) {
            $riskPercentages[$level] = $totalReports > 0
                ? round(($count / $totalReports) * 100)
                : 0;
        }

        /*
        |--------------------------------------------------------------------------
        | 5. Répartition des statuts
        |--------------------------------------------------------------------------
        */

        $statusDistribution = [
            'pending' => $pendingReports,
            'approved' => $approvedReports,
            'rejected' => $rejectedReports,
        ];

        /*
        |--------------------------------------------------------------------------
        | 6. Cas critiques
        |--------------------------------------------------------------------------
        */

        $criticalCases = $highRiskReports;

        // Signalements à risque élevé qui attendent encore une décision.
        $pendingHighRiskReports = (clone $reportsQuery)
            ->with(['user', 'category'])
            ->where('risk_level', 'high')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $pendingHighRiskCount = (clone $reportsQuery)
            ->where('risk_level', 'high')
            ->where('status', 'pending')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 7. Top catégories
        |--------------------------------------------------------------------------
        */

        $topCategories = Category::withCount([
            'reports' => function ($query) use ($startDate, $now) {
                $query->whereBetween('created_at', [
                    $startDate,
                    $now
                ]);
            }
        ])
            ->orderByDesc('reports_count')
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 8. Données du graphique des catégories
        |--------------------------------------------------------------------------
        */

        $categoryChartLabels = $topCategories
            ->pluck('name')
            ->values()
            ->all();

        $categoryChartData = $topCategories
            ->pluck('reports_count')
            ->map(fn ($count) => (int) $count)
            ->values()
            ->all();

        /*
        |--------------------------------------------------------------------------
        | 9. Indicateurs de risque les plus fréquents
        |--------------------------------------------------------------------------
        */

        $riskIndicators = ReportIndicator::query()
            ->join(
                'reports',
                'report_indicators.report_id',
                '=',
                'reports.id'
            )
            ->whereBetween('reports.created_at', [
                $startDate,
                $now
            ])
            ->selectRaw('
                report_indicators.indicator_name as indicator_name,
                COUNT(*) as occurrences,
                COUNT(DISTINCT report_indicators.report_id) as reports_count,
                MAX(report_indicators.points) as max_points,
                SUM(report_indicators.points) as total_points
            ')
            ->groupBy('report_indicators.indicator_name')
            ->orderByDesc('occurrences')
            ->take(8)
            ->get();

        $mostFrequentSignals = $riskIndicators;
        $mostReportedIndicators = $riskIndicators;

        /*
        |--------------------------------------------------------------------------
        | 10. Évolution temporelle des signalements
        |--------------------------------------------------------------------------
        */

        $monthlyReports = [];

        if (in_array($period, ['7days', '30days'])) {

            $numberOfDays = $period === '7days' ? 7 : 30;

            for ($i = $numberOfDays - 1; $i >= 0; $i--) {

                $day = $now->copy()->subDays($i);

                $count = (clone $reportsQuery)
                    ->whereDate(
                        'created_at',
                        $day->toDateString()
                    )
                    ->count();

                $monthlyReports[] = [
                    'label' => $day->format('d/m'),
                    'count' => $count,
                ];
            }

        } else {

            $numberOfMonths = match ($period) {
                '3months' => 3,
                '12months' => 12,
                default => 6,
            };

            for ($i = $numberOfMonths - 1; $i >= 0; $i--) {

                $month = $now->copy()
                    ->startOfMonth()
                    ->subMonths($i);

                $count = (clone $reportsQuery)
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count();

                $monthlyReports[] = [
                    'label' => $month->format('M Y'),
                    'count' => $count,
                ];
            }
        }

        $maxMonthlyReports = max(
            1,
            max(array_column($monthlyReports, 'count'))
        );

        foreach ($monthlyReports as &$month) {
            $month['height'] = $month['count'] > 0
                ? max(
                    8,
                    round(
                        ($month['count'] / $maxMonthlyReports) * 100
                    )
                )
                : 0;
        }

        unset($month);

        /*
        |--------------------------------------------------------------------------
        | 11. Derniers utilisateurs inscrits
        |--------------------------------------------------------------------------
        */

        $recentUsers = User::latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 12. Journal des activités administratives
        |--------------------------------------------------------------------------
        */

        $recentActivities = ActivityLog::with('admin')
            ->latest()
            ->take(8)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 13. Retourner les données vers le Dashboard
        |--------------------------------------------------------------------------
        */

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalReports',
            'pendingReports',
            'approvedReports',
            'rejectedReports',
            'highRiskReports',
            'approvedPercentage',
            'rejectedPercentage',
            'pendingPercentage',
            'highRiskPercentage',
            'totalTips',
            'recentReports',
            'riskDistribution',
            'riskPercentages',
            'statusDistribution',
            'monthlyReports',
            'period',
            'comparison',
            'topCategories',
            'criticalCases',
            'riskIndicators',
            'mostFrequentSignals',
            'mostReportedIndicators',
            'pendingHighRiskReports',
            'pendingHighRiskCount',
            'categoryChartLabels',
            'categoryChartData',
            'recentUsers',
            'recentActivities'
        ));
    }

    /**
     * Exporter les statistiques du dashboard en PDF.
     */
    public function exportPdf(Request $request)
    {
        $allowedPeriods = [
            '7days',
            '30days',
            '3months',
            '6months',
            '12months'
        ];

        $period = in_array($request->get('period'), $allowedPeriods)
            ? $request->get('period')
            : '6months';

        $startDate = $this->getStartDate($period);
        $previousStartDate = $this->getPreviousStartDate($period);
        $now = now();

        $reportsQuery = $this->getReportsQuery($period);

        $totalReports = (clone $reportsQuery)->count();

        $previousTotalReports = Report::whereBetween('created_at', [
            $previousStartDate,
            $startDate->copy()->subSecond()
        ])->count();

        $comparison = $this->getComparisonData(
            $totalReports,
            $previousTotalReports
        );

        $pendingReports = (clone $reportsQuery)
            ->where('status', 'pending')
            ->count();

        $totalUsers = User::count();
        $totalTips = Tip::count();

        $riskDistribution = [
            'high' => (clone $reportsQuery)->where('risk_level', 'high')->count(),
            'medium' => (clone $reportsQuery)->where('risk_level', 'medium')->count(),
            'low' => (clone $reportsQuery)->where('risk_level', 'low')->count(),
        ];

        $statusDistribution = [
            'pending' => (clone $reportsQuery)->where('status', 'pending')->count(),
            'approved' => (clone $reportsQuery)->where('status', 'approved')->count(),
            'rejected' => (clone $reportsQuery)->where('status', 'rejected')->count(),
        ];

        $monthlyReports = [];

        if (in_array($period, ['7days', '30days'])) {

            $numberOfDays = $period === '7days' ? 7 : 30;

            for ($i = $numberOfDays - 1; $i >= 0; $i--) {

                $day = $now->copy()->subDays($i);

                $monthlyReports[] = [
                    'label' => $day->format('d/m'),
                    'count' => (clone $reportsQuery)
                        ->whereDate('created_at', $day->toDateString())
                        ->count(),
                ];
            }

        } else {

            $numberOfMonths = match ($period) {
                '3months' => 3,
                '12months' => 12,
                default => 6,
            };

            for ($i = $numberOfMonths - 1; $i >= 0; $i--) {

                $month = $now->copy()->startOfMonth()->subMonths($i);

                $monthlyReports[] = [
                    'label' => $month->format('M Y'),
                    'count' => (clone $reportsQuery)
                        ->whereYear('created_at', $month->year)
                        ->whereMonth('created_at', $month->month)
                        ->count(),
                ];
            }
        }

        $periodLabels = [
            '7days' => 'Derniers 7 jours',
            '30days' => 'Derniers 30 jours',
            '3months' => 'Derniers 3 mois',
            '6months' => 'Derniers 6 mois',
            '12months' => 'Derniers 12 mois',
        ];

        $pdf = Pdf::loadView('admin.pdf.statistics', compact(
            'period',
            'periodLabels',
            'startDate',
            'now',
            'totalUsers',
            'totalReports',
            'pendingReports',
            'totalTips',
            'riskDistribution',
            'statusDistribution',
            'monthlyReports',
            'comparison'
        ));

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('ScamAlert-Statistiques.pdf');
    }

    /**
     * Exporter les statistiques du dashboard en Excel.
     */
    public function exportExcel(Request $request)
    {
        $allowedPeriods = [
            '7days',
            '30days',
            '3months',
            '6months',
            '12months'
        ];

        $period = in_array($request->get('period'), $allowedPeriods)
            ? $request->get('period')
            : '6months';

        return Excel::download(
            new DashboardExport($period),
            'ScamAlert-Statistiques.xlsx'
        );
    }
}
