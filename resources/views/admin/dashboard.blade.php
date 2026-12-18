

{{-- Étendre le layout principal de l'administration --}}
@extends('admin.layouts.app')

{{-- Définir le titre de la page --}}
@section('title', 'Dashboard')

{{-- Définir le titre affiché dans la barre supérieure --}}
@section('page-heading', 'Dashboard')

{{-- Début du contenu principal de la page --}}
@section('content')

<!-- ==========================================
     1. SECTION DE BIENVENUE
========================================== -->

<section class="welcome-section">

    <div>
        <h1>Welcome back, Admin! 👋</h1>
        <p>Here's what's happening with your ScamAlert platform today.</p>
    </div>

    <!-- Afficher la date actuelle -->
    <div class="date-display">
        <i class="fas fa-calendar-alt"></i>
        {{ date('d/m/Y') }}
    </div>

</section>


<!-- ==========================================
     2. CARTES DES STATISTIQUES
========================================== -->

<section class="stats-grid">

    <!-- Nombre total d'utilisateurs -->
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


    <!-- Nombre total de signalements -->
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
            All submitted reports
        </p>
    </div>


    <!-- Signalements en attente -->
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


    <!-- Nombre total de conseils -->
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
     3. SECTION ANALYTICS
========================================== -->

<section class="analytics-grid">

    <!-- Graphique dynamique des signalements -->
    <div class="dashboard-panel">

        <div class="panel-header">
            <div>
                <h3>Reports Analytics</h3>
                <p>Overview of submitted reports</p>
            </div>

            <span class="period-label">Last 7 months</span>
        </div>

        <div class="chart-container">

            <div class="chart-bars">

                @foreach($monthlyReports as $month)

                    <div class="bar-item">

                        <!-- Nombre de signalements du mois -->
                        <strong class="bar-count">
                            {{ $month['count'] }}
                        </strong>

                        <!-- Barre proportionnelle au nombre de signalements -->
                        <div
                            class="bar"
                            style="height: {{ $month['height'] }}%;"
                            title="{{ $month['count'] }} reports"
                        ></div>

                        <!-- Nom du mois -->
                        <span>{{ $month['label'] }}</span>

                    </div>

                @endforeach

            </div>

        </div>

    </div>


    <!-- Répartition des niveaux de risque -->
    <div class="dashboard-panel">

        <div class="panel-header">
            <div>
                <h3>Risk Distribution</h3>
                <p>Reports classified by risk level</p>
            </div>
        </div>

        <div class="risk-list">

            <!-- Niveau de risque élevé -->
            <div class="risk-item">

                <div class="risk-info">
                    <span class="risk-dot high"></span>
                    <span>High Risk</span>
                    <strong>{{ $riskPercentages['high'] }}%</strong>
                </div>

                <div class="progress-bar">
                    <div class="progress high-progress"
                         style="width: {{ $riskPercentages['high'] }}%;">
                    </div>
                </div>

            </div>


            <!-- Niveau de risque moyen -->
            <div class="risk-item">

                <div class="risk-info">
                    <span class="risk-dot medium"></span>
                    <span>Medium Risk</span>
                    <strong>{{ $riskPercentages['medium'] }}%</strong>
                </div>

                <div class="progress-bar">
                    <div class="progress medium-progress"
                         style="width: {{ $riskPercentages['medium'] }}%;">
                    </div>
                </div>

            </div>


            <!-- Niveau de risque faible -->
            <div class="risk-item">

                <div class="risk-info">
                    <span class="risk-dot low"></span>
                    <span>Low Risk</span>
                    <strong>{{ $riskPercentages['low'] }}%</strong>
                </div>

                <div class="progress-bar">
                    <div class="progress low-progress"
                         style="width: {{ $riskPercentages['low'] }}%;">
                    </div>
                </div>

            </div>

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

        <!-- Redirection vers la liste des signalements -->
        <a href="{{ route('admin.reports.index') }}" class="view-all">
            View All
            <i class="fas fa-arrow-right"></i>
        </a>

    </div>


    <div class="table-responsive">

        <table class="reports-table">

            <!-- Colonnes du tableau -->
            <thead>
                <tr>
                    <th>Report ID</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Risk Level</th>
                    <th>Status</th>
                </tr>
            </thead>


            <!-- Afficher les cinq derniers signalements réels -->
            <tbody>

                @forelse($recentReports as $report)

                    <tr>

                        <!-- Identifiant du signalement -->
                        <td>
                            #SA{{ str_pad($report->id, 3, '0', STR_PAD_LEFT) }}
                        </td>

                        <!-- Catégorie -->
                        <td>
                            {{ $report->category?->name ?? 'Non classée' }}
                        </td>

                        <!-- Description -->
                        <td>
                            {{ \Illuminate\Support\Str::limit($report->title, 35) }}
                        </td>

                        <!-- Niveau de risque -->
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

                        <!-- Statut du signalement -->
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

                    <!-- Message affiché si aucun signalement n'existe -->
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 25px;">
                            No reports available yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>

@endsection


{{-- Ajouter les styles CSS spécifiques au Dashboard --}}
@push('styles')

<style>

/* ==========================================
   5. SECTION DE BIENVENUE
========================================== */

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


/* ==========================================
   6. CARTES DES STATISTIQUES
========================================== */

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


/* ==========================================
   7. PANNEAUX ANALYTICS
========================================== */

.analytics-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr);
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

.period-label {
    color: var(--cyan);
    font-size: 11px;
    background: rgba(34, 211, 238, 0.08);
    padding: 8px 10px;
    border-radius: 8px;
}


/* ==========================================
   8. GRAPHIQUE DYNAMIQUE DES SIGNALEMENTS
========================================== */

.chart-container {
    height: 210px;
    padding-top: 15px;
}

.chart-bars {
    height: 100%;
    display: flex;
    align-items: flex-end;
    justify-content: space-around;
    gap: 15px;
    border-bottom: 1px solid var(--border-color);
}

.bar-item {
    flex: 1;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
}

.bar-count {
    font-size: 10px;
    color: var(--text-muted);
}

.bar {
    width: 75%;
    max-width: 38px;
    min-height: 0;
    background: linear-gradient(180deg, var(--cyan), var(--primary));
    border-radius: 7px 7px 0 0;
    transition: opacity 0.3s ease;
}

.bar:hover {
    opacity: 0.7;
}

.bar-item span {
    color: var(--text-muted);
    font-size: 11px;
}


/* ==========================================
   9. RÉPARTITION DES NIVEAUX DE RISQUE
========================================== */

.risk-list {
    display: flex;
    flex-direction: column;
    gap: 25px;
    padding-top: 15px;
}

.risk-info {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
    font-size: 12px;
}

.risk-info strong {
    margin-left: auto;
    color: white;
}

.risk-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
}

.risk-dot.high {
    background: #F43F5E;
}

.risk-dot.medium {
    background: #F59E0B;
}

.risk-dot.low {
    background: #22D3EE;
}

.progress-bar {
    width: 100%;
    height: 7px;
    background: rgba(148, 163, 184, 0.12);
    border-radius: 20px;
    overflow: hidden;
}

.progress {
    height: 100%;
    border-radius: 20px;
}

.high-progress {
    background: #F43F5E;
}

.medium-progress {
    background: #F59E0B;
}

.low-progress {
    background: var(--cyan);
}


/* ==========================================
   10. TABLEAU DES SIGNALEMENTS RÉCENTS
========================================== */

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


/* ==========================================
   11. BADGES DES RISQUES ET STATUTS
========================================== */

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

/* Personnaliser le statut rejeté */
.rejected-badge {
    color: #FB7185;
    background: rgba(244, 63, 94, 0.12);
}


/* ==========================================
   12. RESPONSIVE DESIGN
========================================== */

@media (max-width: 1100px) {

    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .analytics-grid {
        grid-template-columns: 1fr;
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

}

</style>

@endpush
