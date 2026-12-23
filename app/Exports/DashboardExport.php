<?php

namespace App\Exports;

use App\Models\Report;
use App\Models\User;
use App\Models\Tip;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DashboardExport implements FromArray, WithHeadings, WithTitle
{
    protected string $period;

    public function __construct(string $period = '6months')
    {
        $this->period = $period;
    }

    /**
     * Déterminer la date de début selon la période.
     */
    private function getStartDate(): Carbon
    {
        $now = now();

        return match ($this->period) {
            '7days' => $now->copy()->subDays(6)->startOfDay(),
            '30days' => $now->copy()->subDays(29)->startOfDay(),
            '3months' => $now->copy()->subMonths(2)->startOfMonth(),
            '12months' => $now->copy()->subMonths(11)->startOfMonth(),
            default => $now->copy()->subMonths(5)->startOfMonth(),
        };
    }

    /**
     * Générer les statistiques à exporter.
     */
    public function array(): array
    {
        $startDate = $this->getStartDate();
        $now = now();

        $reportsQuery = Report::whereBetween('created_at', [
            $startDate,
            $now
        ]);

        $totalReports = (clone $reportsQuery)->count();

        $pendingReports = (clone $reportsQuery)
            ->where('status', 'pending')
            ->count();

        $approvedReports = (clone $reportsQuery)
            ->where('status', 'approved')
            ->count();

        $rejectedReports = (clone $reportsQuery)
            ->where('status', 'rejected')
            ->count();

        $lowRisk = (clone $reportsQuery)
            ->where('risk_level', 'low')
            ->count();

        $mediumRisk = (clone $reportsQuery)
            ->where('risk_level', 'medium')
            ->count();

        $highRisk = (clone $reportsQuery)
            ->where('risk_level', 'high')
            ->count();

        $totalUsers = User::count();
        $totalTips = Tip::count();

        // Calculer les statistiques de la période précédente.
        $previousStartDate = match ($this->period) {
            '7days' => $startDate->copy()->subDays(7),
            '30days' => $startDate->copy()->subDays(30),
            '3months' => $startDate->copy()->subMonths(3),
            '12months' => $startDate->copy()->subMonths(12),
            default => $startDate->copy()->subMonths(6),
        };

        $previousTotalReports = Report::whereBetween('created_at', [
            $previousStartDate,
            $startDate->copy()->subSecond()
        ])->count();

        $difference = $totalReports - $previousTotalReports;

        $percentage = $previousTotalReports > 0
            ? round(($difference / $previousTotalReports) * 100, 1)
            : ($totalReports > 0 ? 100 : 0);

        // Préparer les lignes Excel.
        return [
            ['General Statistics', ''],
            ['Total Users', $totalUsers],
            ['Total Tips', $totalTips],
            ['Total Reports', $totalReports],
            ['Pending Reports', $pendingReports],
            ['Approved Reports', $approvedReports],
            ['Rejected Reports', $rejectedReports],

            ['Risk Distribution', ''],
            ['Low Risk Reports', $lowRisk],
            ['Medium Risk Reports', $mediumRisk],
            ['High Risk Reports', $highRisk],

            ['Period Comparison', ''],
            ['Selected Period', $this->period],
            ['Previous Period Reports', $previousTotalReports],
            ['Difference', $difference],
            ['Percentage Change', $percentage . '%'],

            ['Export Information', ''],
            ['Start Date', $startDate->format('d/m/Y')],
            ['End Date', $now->format('d/m/Y')],
            ['Export Date', $now->format('d/m/Y H:i')],
        ];
    }

    /**
     * Définir les en-têtes Excel.
     */
    public function headings(): array
    {
        return [
            'Statistic',
            'Value',
        ];
    }

    /**
     * Nom de la feuille Excel.
     */
    public function title(): string
    {
        return 'Dashboard Statistics';
    }
}
