
{{-- Étendre le layout principal de l'administration --}}
@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

<!-- ==========================================
     1. SECTION DE BIENVENUE
========================================== -->

<section class="welcome-section">

    <div>
        <h1>Welcome back, Admin! 👋</h1>
        <p>Here's what's happening with your ScamAlert platform today.</p>
    </div>

    <div class="date-display">
        <i class="fas fa-calendar-alt"></i>
        {{ date('d/m/Y') }}
    </div>

</section>


<!-- ==========================================
     2. CARTES DES STATISTIQUES
========================================== -->

<section class="stats-grid">

    <div class="stat-card users-card">
        <div class="stat-top">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <span class="stat-label">Total Users</span>
        </div>

        <h2>{{ $totalUsers }}</h2>

        <p>
            <i class="fas fa-arrow-up"></i>
            Registered users
        </p>
    </div>


    <div class="stat-card reports-card">
        <div class="stat-top">
            <div class="stat-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <span class="stat-label">Total Reports</span>
        </div>

        <h2>{{ $totalReports }}</h2>

        <p>
            <i class="fas fa-chart-line"></i>
            Reports in selected period
        </p>
    </div>


    <div class="stat-card pending-card">
        <div class="stat-top">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <span class="stat-label">Pending Reports</span>
        </div>

        <h2>{{ $pendingReports }}</h2>

        <p>
            <i class="fas fa-hourglass-half"></i>
            Waiting for review
        </p>
    </div>


    <div class="stat-card tips-card">
        <div class="stat-top">
            <div class="stat-icon">
                <i class="fas fa-lightbulb"></i>
            </div>
            <span class="stat-label">Published Tips</span>
        </div>

        <h2>{{ $totalTips }}</h2>

        <p>
            <i class="fas fa-check-circle"></i>
            Available for users
        </p>
    </div>

</section>


<!-- ==========================================
     2.1 COMPARAISON AVEC LA PÉRIODE PRÉCÉDENTE
========================================== -->

<section class="comparison-section">

    <div class="dashboard-panel comparison-panel">

        <div class="comparison-icon">
            <i class="fas fa-chart-line"></i>
        </div>

        <div class="comparison-content">

            <div class="comparison-heading">
                <h3>Previous Period Comparison</h3>
                <p>Comparison with the previous equivalent period</p>
            </div>

            <div class="comparison-stats">

                <div class="comparison-item">
                    <span>Previous Reports</span>
                    <strong>{{ $comparison['previousTotal'] }}</strong>
                </div>

                <div class="comparison-item">
                    <span>Current Reports</span>
                    <strong>{{ $totalReports }}</strong>
                </div>

                <div class="comparison-item">
                    <span>Difference</span>

                    <strong>
                        @if($comparison['difference'] > 0)
                            +{{ $comparison['difference'] }}
                        @else
                            {{ $comparison['difference'] }}
                        @endif
                    </strong>
                </div>

                <div class="comparison-item">
                    <span>Percentage Change</span>

                    <strong class="comparison-change {{ $comparison['direction'] }}">

                        @if($comparison['direction'] === 'increase')

                            <i class="fas fa-arrow-up"></i>
                            +{{ $comparison['percentage'] }}%

                        @elseif($comparison['direction'] === 'decrease')

                            <i class="fas fa-arrow-down"></i>
                            {{ $comparison['percentage'] }}%

                        @else

                            <i class="fas fa-minus"></i>
                            0%

                        @endif

                    </strong>
                </div>

            </div>

            <div class="comparison-message">

                @if($comparison['direction'] === 'increase')

                    <i class="fas fa-info-circle"></i>
                    Reports increased compared to the previous period.

                @elseif($comparison['direction'] === 'decrease')

                    <i class="fas fa-info-circle"></i>
                    Reports decreased compared to the previous period.

                @else

                    <i class="fas fa-info-circle"></i>
                    No change compared to the previous period.

                @endif

            </div>

        </div>

    </div>

</section>


<!-- ==========================================
     3. SECTION ANALYTICS - CHART.JS
========================================== -->

<section class="analytics-grid">

    <!-- Graphique 1 : Évolution des signalements -->

    <div class="dashboard-panel monthly-panel">

        <div class="panel-header">

            <div>
                <h3>Reports Analytics</h3>
                <p>Evolution of submitted reports</p>
            </div>

            <!-- Filtre temporel et export PDF / EXCEL -->

            <div class="dashboard-actions">

                <form method="GET"
                      action="{{ route('admin.dashboard') }}"
                      class="period-filter">

                    <select name="period"
                            onchange="this.form.submit()"
                            aria-label="Select statistics period">

                        <option value="7days"
                            {{ $period === '7days' ? 'selected' : '' }}>
                            Last 7 days
                        </option>

                        <option value="30days"
                            {{ $period === '30days' ? 'selected' : '' }}>
                            Last 30 days
                        </option>

                        <option value="3months"
                            {{ $period === '3months' ? 'selected' : '' }}>
                            Last 3 months
                        </option>

                        <option value="6months"
                            {{ $period === '6months' ? 'selected' : '' }}>
                            Last 6 months
                        </option>

                        <option value="12months"
                            {{ $period === '12months' ? 'selected' : '' }}>
                            Last 12 months
                        </option>

                    </select>

                </form>

                <!-- Bouton Export PDF -->

                <a href="{{ route('admin.dashboard.export-pdf', ['period' => $period]) }}"
                   class="export-pdf-btn">

                    <i class="fas fa-file-pdf"></i>
                    Export PDF

                </a>

                <!-- Bouton Export Excel -->

                <a href="{{ route('admin.dashboard.export-excel', ['period' => $period]) }}"
                   class="export-excel-btn">

                    <i class="fas fa-file-excel"></i>
                    Export Excel

                </a>

            </div>

        </div>

        <div class="chart-container">
            <canvas id="monthlyReportsChart"></canvas>
        </div>

    </div>


    <!-- Graphique 2 : Répartition des risques -->

    <div class="dashboard-panel">

        <div class="panel-header">
            <div>
                <h3>Risk Distribution</h3>
                <p>Reports classified by risk level</p>
            </div>
        </div>

        <div class="chart-container doughnut-container">
            <canvas id="riskDistributionChart"></canvas>
        </div>

    </div>


    <!-- Graphique 3 : Répartition des statuts -->

    <div class="dashboard-panel">

        <div class="panel-header">
            <div>
                <h3>Reports Status</h3>
                <p>Overview of report validation</p>
            </div>
        </div>

        <div class="chart-container doughnut-container">
            <canvas id="statusDistributionChart"></canvas>
        </div>

    </div>

</section>


<!-- ==========================================
     4. TABLEAU DES DERNIERS SIGNALEMENTS
========================================== -->

<section class="dashboard-panel recent-panel">

    <div class="panel-header">

        <div>
            <h3>Recent Reports</h3>
            <p>Latest submitted scam reports</p>
        </div>

        <a href="{{ route('admin.reports.index') }}" class="view-all">
            View All
            <i class="fas fa-arrow-right"></i>
        </a>

    </div>


    <div class="table-responsive">

        <table class="reports-table">

            <thead>
                <tr>
                    <th>Report ID</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Risk Level</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($recentReports as $report)

                    <tr>

                        <td>
                            #SA{{ str_pad($report->id, 3, '0', STR_PAD_LEFT) }}
                        </td>

                        <td>
                            {{ $report->category?->name ?? 'Non classée' }}
                        </td>

                        <td>
                            {{ \Illuminate\Support\Str::limit($report->title, 35) }}
                        </td>

                        <td>

                            @if($report->risk_level === 'high')

                                <span class="risk-badge high-badge">
                                    High
                                </span>

                            @elseif($report->risk_level === 'medium')

                                <span class="risk-badge medium-badge">
                                    Medium
                                </span>

                            @else

                                <span class="risk-badge low-badge">
                                    Low
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($report->status === 'pending')

                                <span class="status-badge pending-badge">
                                    Pending
                                </span>

                            @elseif($report->status === 'approved')

                                <span class="status-badge approved-badge">
                                    Approved
                                </span>

                            @elseif($report->status === 'rejected')

                                <span class="status-badge rejected-badge">
                                    Rejected
                                </span>

                            @else

                                <span class="status-badge">
                                    {{ ucfirst($report->status) }}
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="empty-message">
                            No reports available in this period.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>

@endsection


{{-- ==========================================
     5. STYLES CSS DU DASHBOARD
========================================== --}}

@push('styles')

<style>

/* SECTION DE BIENVENUE */

.welcome-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 30px;
}

.welcome-section h1 {
    font-size: 26px;
    margin-bottom: 8px;
}

.welcome-section p {
    color: var(--text-muted);
    font-size: 14px;
}

.date-display {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    padding: 12px 18px;
    border-radius: 10px;
    color: var(--cyan);
    font-size: 13px;
}


/* CARTES DES STATISTIQUES */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 25px;
}

.stat-card {
    background: linear-gradient(145deg, var(--bg-card), #101A37);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 22px;
    transition: transform 0.3s ease, border-color 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    border-color: var(--primary);
}

.stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
}

.stat-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 18px;
}

.users-card .stat-icon {
    color: var(--cyan);
    background: rgba(34, 211, 238, 0.12);
}

.reports-card .stat-icon {
    color: var(--primary);
    background: rgba(139, 92, 246, 0.15);
}

.pending-card .stat-icon {
    color: var(--pink);
    background: rgba(236, 72, 153, 0.12);
}

.tips-card .stat-icon {
    color: #A3E635;
    background: rgba(163, 230, 53, 0.12);
}

.stat-label {
    color: var(--text-muted);
    font-size: 12px;
}

.stat-card h2 {
    font-size: 30px;
    margin: 20px 0 10px;
}

.stat-card p {
    color: var(--text-muted);
    font-size: 11px;
}

.stat-card p i {
    margin-right: 5px;
    color: var(--cyan);
}


/* COMPARAISON AVEC LA PÉRIODE PRÉCÉDENTE */

.comparison-section {
    margin-bottom: 25px;
}

.comparison-panel {
    display: flex;
    align-items: flex-start;
    gap: 20px;
}

.comparison-icon {
    width: 48px;
    height: 48px;
    min-width: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: rgba(34, 211, 238, 0.12);
    color: var(--cyan);
    font-size: 20px;
}

.comparison-content {
    flex: 1;
    min-width: 0;
}

.comparison-heading h3 {
    font-size: 16px;
    margin-bottom: 6px;
}

.comparison-heading p {
    color: var(--text-muted);
    font-size: 12px;
}

.comparison-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-top: 22px;
}

.comparison-item {
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.comparison-item span {
    color: var(--text-muted);
    font-size: 12px;
}

.comparison-item strong {
    color: #FFFFFF;
    font-size: 22px;
}

.comparison-change.increase {
    color: #F87171;
}

.comparison-change.decrease {
    color: #4ADE80;
}

.comparison-change.stable {
    color: var(--cyan);
}

.comparison-message {
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid var(--border-color);
    color: var(--text-muted);
    font-size: 12px;
}

.comparison-message i {
    color: var(--cyan);
    margin-right: 6px;
}


/* PANNEAUX ANALYTICS */

.analytics-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 25px;
}

.dashboard-panel {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 24px;
    min-width: 0;
}

.monthly-panel {
    grid-column: 1 / -1;
}

.panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 25px;
}

.panel-header h3 {
    font-size: 16px;
    margin-bottom: 6px;
}

.panel-header p {
    color: var(--text-muted);
    font-size: 12px;
}


/* FILTRE TEMPOREL */

.period-filter select {
    background: var(--bg-main);
    color: var(--cyan);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    padding: 9px 12px;
    font-size: 12px;
    outline: none;
    cursor: pointer;
    transition: border-color 0.3s ease;
}

.period-filter select:hover,
.period-filter select:focus {
    border-color: var(--primary);
}

.period-filter select option {
    background: var(--bg-card);
    color: var(--text-main);
}


/* FILTRE ET EXPORT PDF / EXCEL */

.dashboard-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

/* Bouton Export PDF */

.export-pdf-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 9px 14px;
    border-radius: 8px;
    background: rgba(239, 68, 68, 0.12);
    border: 1px solid rgba(239, 68, 68, 0.35);
    color: #F87171;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.export-pdf-btn:hover {
    background: #DC2626;
    border-color: #DC2626;
    color: #FFFFFF;
    transform: translateY(-2px);
}

/* Bouton Export Excel */

.export-excel-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 9px 14px;
    border-radius: 8px;
    background: rgba(34, 197, 94, 0.12);
    border: 1px solid rgba(34, 197, 94, 0.35);
    color: #22C55E;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.export-excel-btn:hover {
    background: #16A34A;
    border-color: #16A34A;
    color: #FFFFFF;
    transform: translateY(-2px);
}


/* GRAPHIQUES CHART.JS */

.chart-container {
    position: relative;
    width: 100%;
    height: 280px;
}

.doughnut-container {
    height: 260px;
    max-width: 420px;
    margin: 0 auto;
}


/* TABLEAU DES SIGNALEMENTS RÉCENTS */

.recent-panel {
    margin-bottom: 25px;
}

.view-all {
    color: var(--cyan);
    font-size: 12px;
    white-space: nowrap;
}

.view-all i {
    margin-left: 5px;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

.reports-table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
    text-align: left;
}

.reports-table th,
.reports-table td {
    padding: 15px 12px;
    border-bottom: 1px solid var(--border-color);
    font-size: 12px;
}

.reports-table th {
    color: var(--text-muted);
    font-weight: 600;
}

.reports-table td {
    color: #D5DDEF;
}

.reports-table tbody tr:hover {
    background: rgba(139, 92, 246, 0.07);
}

.empty-message {
    text-align: center;
    padding: 25px !important;
}


/* BADGES DES RISQUES ET STATUTS */

.risk-badge,
.status-badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 600;
}

.high-badge {
    color: #FB7185;
    background: rgba(244, 63, 94, 0.12);
}

.medium-badge {
    color: #FBBF24;
    background: rgba(245, 158, 11, 0.12);
}

.low-badge {
    color: var(--cyan);
    background: rgba(34, 211, 238, 0.12);
}

.pending-badge {
    color: #FBBF24;
    background: rgba(245, 158, 11, 0.12);
}

.approved-badge {
    color: #4ADE80;
    background: rgba(74, 222, 128, 0.12);
}

.rejected-badge {
    color: #FB7185;
    background: rgba(244, 63, 94, 0.12);
}


/* RESPONSIVE DESIGN */

@media (max-width: 1100px) {

    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .analytics-grid {
        grid-template-columns: 1fr;
    }

    .monthly-panel {
        grid-column: auto;
    }

}

@media (max-width: 650px) {

    .welcome-section {
        align-items: flex-start;
        flex-direction: column;
    }

    .welcome-section h1 {
        font-size: 21px;
    }

    .stats-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .dashboard-panel {
        padding: 16px;
    }

    .panel-header {
        flex-wrap: wrap;
    }

    .dashboard-actions {
        width: 100%;
        flex-direction: column;
        align-items: stretch;
    }

    .dashboard-actions .period-filter {
        width: 100%;
    }

    .dashboard-actions .period-filter select {
        width: 100%;
    }

    .export-pdf-btn,
    .export-excel-btn {
        width: 100%;
        box-sizing: border-box;
    }

    .chart-container {
        height: 240px;
    }

    .comparison-panel {
        flex-direction: column;
    }

    .comparison-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        row-gap: 22px;
    }

}

</style>

@endpush


{{-- ==========================================
     6. SCRIPTS CHART.JS
========================================== --}}

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    // Vérifier le chargement de Chart.js.
    if (typeof Chart === 'undefined') {
        console.error('Chart.js n\'a pas pu être chargé.');
        return;
    }

    // Récupérer les données depuis Laravel.
    const monthlyLabels = @json(array_column($monthlyReports, 'label'));
    const monthlyData = @json(array_column($monthlyReports, 'count'));

    const riskData = @json([
        $riskDistribution['high'],
        $riskDistribution['medium'],
        $riskDistribution['low']
    ]);

    const statusData = @json([
        $statusDistribution['pending'],
        $statusDistribution['approved'],
        $statusDistribution['rejected']
    ]);


    // ======================================
    // 1. MONTHLY REPORTS - LINE CHART
    // ======================================

    const monthlyCanvas = document.getElementById('monthlyReportsChart');

    if (monthlyCanvas) {

        new Chart(monthlyCanvas, {

            type: 'line',

            data: {

                labels: monthlyLabels,

                datasets: [{

                    label: 'Number of Reports',

                    data: monthlyData,

                    borderColor: '#22D3EE',
                    backgroundColor: 'rgba(34, 211, 238, 0.12)',

                    borderWidth: 3,

                    pointBackgroundColor: '#8B5CF6',
                    pointBorderColor: '#FFFFFF',

                    pointRadius: 5,
                    pointHoverRadius: 7,

                    fill: true,
                    tension: 0.4

                }]

            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    }

                },

                scales: {

                    x: {

                        ticks: {
                            color: '#94A3B8'
                        },

                        grid: {
                            display: false
                        }

                    },

                    y: {

                        beginAtZero: true,

                        ticks: {
                            color: '#94A3B8',
                            precision: 0
                        },

                        grid: {
                            color: 'rgba(148, 163, 184, 0.10)'
                        }

                    }

                }

            }

        });

    }


    // ======================================
    // 2. RISK DISTRIBUTION - DOUGHNUT
    // ======================================

    const riskCanvas = document.getElementById('riskDistributionChart');

    if (riskCanvas) {

        new Chart(riskCanvas, {

            type: 'doughnut',

            data: {

                labels: [
                    'High Risk',
                    'Medium Risk',
                    'Low Risk'
                ],

                datasets: [{

                    data: riskData,

                    backgroundColor: [
                        '#F43F5E',
                        '#F59E0B',
                        '#22D3EE'
                    ],

                    borderColor: '#111E40',
                    borderWidth: 4,

                    hoverOffset: 10

                }]

            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                cutout: '65%',

                plugins: {

                    legend: {

                        position: 'bottom',

                        labels: {

                            color: '#CBD5E1',
                            padding: 18,
                            usePointStyle: true

                        }

                    }

                }

            }

        });

    }


    // ======================================
    // 3. STATUS DISTRIBUTION - PIE
    // ======================================

    const statusCanvas = document.getElementById('statusDistributionChart');

    if (statusCanvas) {

        new Chart(statusCanvas, {

            type: 'pie',

            data: {

                labels: [
                    'Pending',
                    'Approved',
                    'Rejected'
                ],

                datasets: [{

                    data: statusData,

                    backgroundColor: [
                        '#F59E0B',
                        '#4ADE80',
                        '#F43F5E'
                    ],

                    borderColor: '#111E40',
                    borderWidth: 4,

                    hoverOffset: 10

                }]

            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        position: 'bottom',

                        labels: {

                            color: '#CBD5E1',
                            padding: 18,
                            usePointStyle: true

                        }

                    }

                }

            }

        });

    }

});

</script>

@endpush
