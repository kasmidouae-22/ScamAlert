
{{-- Étendre le layout principal de l'administration --}}
@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

{{-- ==========================================
     1. WELCOME SECTION
========================================== --}}

<section class="welcome-section">
    <div>
        <h1>Welcome back, Admin! 👋</h1>
        <p>Here's what's happening with your ScamAlert platform today.</p>
    </div>

    <div class="date-display">
        <i class="fas fa-calendar-alt"></i>
        {{ now()->format('d/m/Y') }}
    </div>
</section>


{{-- ==========================================
     2. MAIN STATISTICS
========================================== --}}

<section class="stats-grid">

    <div class="stat-card users-card">
        <div class="stat-top">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <span class="stat-label">Total Users</span>
        </div>
        <h2>{{ number_format($totalUsers) }}</h2>
        <p><i class="fas fa-user-check"></i> Registered users</p>
    </div>

    <div class="stat-card reports-card">
        <div class="stat-top">
            <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
            <span class="stat-label">Total Reports</span>
        </div>
        <h2>{{ number_format($totalReports) }}</h2>
        <p><i class="fas fa-chart-line"></i> Selected period</p>
    </div>

    <div class="stat-card pending-card">
        <div class="stat-top">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <span class="stat-label">Pending Reports</span>
        </div>
        <h2>{{ number_format($pendingReports) }}</h2>
        <p><i class="fas fa-hourglass-half"></i> Waiting for review</p>
    </div>

    <div class="stat-card tips-card">
        <div class="stat-top">
            <div class="stat-icon"><i class="fas fa-lightbulb"></i></div>
            <span class="stat-label">Published Tips</span>
        </div>
        <h2>{{ number_format($totalTips) }}</h2>
        <p><i class="fas fa-check-circle"></i> Available for users</p>
    </div>

    <div class="stat-card approved-card">
        <div class="stat-top">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <span class="stat-label">Approved Reports</span>
        </div>
        <h2>{{ number_format($approvedReports) }}</h2>
        <p>
            <i class="fas fa-chart-pie"></i>
            {{ $approvedPercentage }}% of reports
        </p>
    </div>

    <div class="stat-card rejected-card">
        <div class="stat-top">
            <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
            <span class="stat-label">Rejected Reports</span>
        </div>
        <h2>{{ number_format($rejectedReports) }}</h2>
        <p>
            <i class="fas fa-chart-pie"></i>
            {{ $rejectedPercentage }}% of reports
        </p>
    </div>

    <div class="stat-card high-risk-card">
        <div class="stat-top">
            <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <span class="stat-label">High Risk Reports</span>
        </div>
        <h2>{{ number_format($highRiskReports) }}</h2>
        <p>
            <i class="fas fa-shield-alt"></i>
            {{ $highRiskPercentage }}% of reports
        </p>
    </div>

    <div class="stat-card pending-review-card">
        <div class="stat-top">
            <div class="stat-icon"><i class="fas fa-hourglass-end"></i></div>
            <span class="stat-label">Pending High Risk</span>
        </div>
        <h2>{{ number_format($pendingHighRiskCount) }}</h2>
        <p><i class="fas fa-bell"></i> Require attention</p>
    </div>

</section>


{{-- ==========================================
     3. PREVIOUS PERIOD COMPARISON
========================================== --}}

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
                        {{ $comparison['difference'] > 0 ? '+' : '' }}{{ $comparison['difference'] }}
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
                <i class="fas fa-info-circle"></i>

                @if($comparison['direction'] === 'increase')
                    Reports increased compared to the previous period.
                @elseif($comparison['direction'] === 'decrease')
                    Reports decreased compared to the previous period.
                @else
                    No change compared to the previous period.
                @endif
            </div>
        </div>
    </div>
</section>


{{-- ==========================================
     4. ANALYTICS AND CHARTS
========================================== --}}

<section class="analytics-grid">

    {{-- Reports Evolution --}}
    <div class="dashboard-panel monthly-panel">
        <div class="panel-header">
            <div>
                <h3>Reports Analytics</h3>
                <p>Evolution of submitted reports over time</p>
            </div>

            <div class="dashboard-actions">

                <form method="GET"
                      action="{{ route('admin.dashboard') }}"
                      class="period-filter">

                    <select name="period"
                            onchange="this.form.submit()"
                            aria-label="Select statistics period">

                        <option value="7days" {{ $period === '7days' ? 'selected' : '' }}>
                            Last 7 days
                        </option>

                        <option value="30days" {{ $period === '30days' ? 'selected' : '' }}>
                            Last 30 days
                        </option>

                        <option value="3months" {{ $period === '3months' ? 'selected' : '' }}>
                            Last 3 months
                        </option>

                        <option value="6months" {{ $period === '6months' ? 'selected' : '' }}>
                            Last 6 months
                        </option>

                        <option value="12months" {{ $period === '12months' ? 'selected' : '' }}>
                            Last 12 months
                        </option>
                    </select>
                </form>

                <a href="{{ route('admin.dashboard.export-pdf', ['period' => $period]) }}"
                   class="export-pdf-btn">
                    <i class="fas fa-file-pdf"></i>
                    Export PDF
                </a>

                <a href="{{ route('admin.dashboard.export-excel', ['period' => $period]) }}"
                   class="export-excel-btn">
                    <i class="fas fa-file-excel"></i>
                    Export Excel
                </a>

            </div>
        </div>

        <div class="chart-container line-chart-container">
            <canvas id="monthlyReportsChart"></canvas>
        </div>
    </div>


    {{-- Risk Distribution --}}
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


    {{-- Status Distribution --}}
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


    {{-- Categories Bar Chart --}}
    <div class="dashboard-panel category-chart-panel">
        <div class="panel-header">
            <div>
                <h3>Reports by Category</h3>
                <p>Most frequently reported scam categories</p>
            </div>
            <i class="fas fa-layer-group intelligence-header-icon"></i>
        </div>

        <div class="chart-container category-chart-container">
            <canvas id="categoryReportsChart"></canvas>
        </div>
    </div>

</section>


{{-- ==========================================
     5. IMPORTANT SECURITY ALERTS
========================================== --}}

<section class="dashboard-panel alerts-panel">

    <div class="panel-header">
        <div>
            <h3><i class="fas fa-shield-alt alert-heading-icon"></i> Important Security Alerts</h3>
            <p>High-risk reports waiting for administrator review</p>
        </div>

        <span class="alert-counter">
            {{ $pendingHighRiskCount }} Pending
        </span>
    </div>

    <div class="alerts-list">

        @forelse(($pendingHighRiskReports ?? collect()) as $report)

            <div class="alert-item">

                <div class="alert-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>

                <div class="alert-content">
                    <strong>{{ $report->title }}</strong>

                    <p>
                        Report #SA{{ str_pad($report->id, 3, '0', STR_PAD_LEFT) }}
                        ·
                        {{ $report->category?->name ?? 'Uncategorized' }}
                        ·
                        {{ $report->created_at?->format('d/m/Y H:i') }}
                    </p>

                    <span class="alert-risk-label">HIGH RISK · PENDING</span>
                </div>

                <a href="{{ route('admin.reports.show', $report->id) }}"
                   class="alert-action">
                    Review <i class="fas fa-arrow-right"></i>
                </a>

            </div>

        @empty

            <div class="empty-state">
                <i class="fas fa-check-circle"></i>
                <p>No high-risk pending reports. Everything is up to date.</p>
            </div>

        @endforelse

    </div>

</section>


{{-- ==========================================
     6. TOP CATEGORIES AND RISK INTELLIGENCE
========================================== --}}

<section class="intelligence-grid">

    {{-- Top Categories --}}
    <div class="dashboard-panel intelligence-panel">

        <div class="panel-header">
            <div>
                <h3>Top Reported Categories</h3>
                <p>Most reported scam categories in the selected period</p>
            </div>
            <i class="fas fa-layer-group intelligence-header-icon"></i>
        </div>

        <div class="intelligence-list">

            @forelse(($topCategories ?? collect()) as $category)

                <div class="intelligence-list-item">
                    <div class="intelligence-item-info">
                        <span class="intelligence-item-name">{{ $category->name }}</span>
                        <span class="intelligence-item-description">Reports received</span>
                    </div>

                    <span class="intelligence-count">
                        {{ number_format($category->reports_count) }}
                    </span>
                </div>

            @empty

                <div class="intelligence-empty">
                    <i class="fas fa-folder-open"></i>
                    <p>No category data available for this period.</p>
                </div>

            @endforelse

        </div>
    </div>


    {{-- Risk Indicators --}}
    <div class="dashboard-panel intelligence-panel">

        <div class="panel-header">
            <div>
                <h3>Most Frequent Risk Signals</h3>
                <p>Indicators detected in submitted reports</p>
            </div>
            <i class="fas fa-shield-alt intelligence-header-icon"></i>
        </div>

        <div class="table-responsive intelligence-table-wrapper">

            <table class="intelligence-table">
                <thead>
                    <tr>
                        <th>Risk Indicator</th>
                        <th>Occurrences</th>
                        <th>Reports</th>
                        <th>Total Points</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse(($riskIndicators ?? collect()) as $indicator)

                        <tr>
                            <td>
                                <span class="indicator-name">
                                    {{ $indicator->indicator_name }}
                                </span>
                            </td>

                            <td>{{ number_format($indicator->occurrences) }}</td>
                            <td>{{ number_format($indicator->reports_count) }}</td>

                            <td>
                                <span class="indicator-points">
                                    {{ number_format($indicator->total_points) }}
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="empty-message">
                                No risk indicators available for this period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        <p class="intelligence-note">
            <i class="fas fa-info-circle"></i>
            Occurrences count indicator records; Reports counts distinct reports
            containing each indicator.
        </p>
    </div>

</section>


{{-- ==========================================
     7. RECENT ADMIN ACTIVITY
========================================== --}}

<section class="dashboard-panel activity-panel">

    <div class="panel-header">
        <div>
            <h3>Recent Admin Activities</h3>
            <p>Latest actions performed by administrators</p>
        </div>
        <i class="fas fa-history intelligence-header-icon"></i>
    </div>

    <div class="activity-list">

        @forelse(($recentActivities ?? collect()) as $activity)

            <div class="activity-item">

                <div class="activity-icon">
                    @if(str_contains($activity->action, 'approved'))
                        <i class="fas fa-check"></i>
                    @elseif(str_contains($activity->action, 'rejected'))
                        <i class="fas fa-times"></i>
                    @elseif(str_contains($activity->action, 'status'))
                        <i class="fas fa-user-cog"></i>
                    @elseif(str_contains($activity->action, 'role'))
                        <i class="fas fa-user-shield"></i>
                    @else
                        <i class="fas fa-bolt"></i>
                    @endif
                </div>

                <div class="activity-content">
                    <strong>{{ $activity->admin?->name ?? 'Administrator' }}</strong>
                    <p>{{ $activity->description }}</p>
                    <span>{{ $activity->created_at?->format('d/m/Y H:i') }}</span>
                </div>

                <span class="activity-action-label">
                    {{ str_replace('_', ' ', ucfirst($activity->action)) }}
                </span>

            </div>

        @empty

            <div class="empty-state">
                <i class="fas fa-history"></i>
                <p>No administrator activity recorded yet.</p>
            </div>

        @endforelse

    </div>

</section>


{{-- ==========================================
     8. RECENT USERS
========================================== --}}

<section class="dashboard-panel recent-users-panel">

    <div class="panel-header">
        <div>
            <h3>Recently Registered Users</h3>
            <p>Latest members who joined ScamAlert</p>
        </div>
        <i class="fas fa-user-plus intelligence-header-icon"></i>
    </div>

    <div class="recent-users-list">

        @forelse(($recentUsers ?? collect()) as $user)

            <div class="recent-user-item">

                <div class="user-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="recent-user-info">
                    <strong>{{ $user->name }}</strong>
                    <span>{{ $user->email }}</span>
                </div>

                <div class="recent-user-meta">
                    <span class="user-role {{ $user->role === 'admin' ? 'admin-role' : '' }}">
                        {{ ucfirst($user->role) }}
                    </span>

                    <span class="user-date">
                        {{ $user->created_at?->format('d/m/Y') }}
                    </span>
                </div>

            </div>

        @empty

            <div class="empty-state">
                <i class="fas fa-users"></i>
                <p>No registered users available.</p>
            </div>

        @endforelse

    </div>

</section>


{{-- ==========================================
     9. RECENT REPORTS
========================================== --}}

<section class="dashboard-panel recent-panel">

    <div class="panel-header">
        <div>
            <h3>Recent Reports</h3>
            <p>Latest submitted scam reports</p>
        </div>

        <a href="{{ route('admin.reports.index') }}" class="view-all">
            View All <i class="fas fa-arrow-right"></i>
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

                        <td>{{ $report->category?->name ?? 'Uncategorized' }}</td>

                        <td>
                            {{ \Illuminate\Support\Str::limit($report->title, 35) }}
                        </td>

                        <td>
                            @if($report->risk_level === 'high')
                                <span class="risk-badge high-badge">High</span>
                            @elseif($report->risk_level === 'medium')
                                <span class="risk-badge medium-badge">Medium</span>
                            @else
                                <span class="risk-badge low-badge">Low</span>
                            @endif
                        </td>

                        <td>
                            @if($report->status === 'pending')
                                <span class="status-badge pending-badge">Pending</span>
                            @elseif($report->status === 'approved')
                                <span class="status-badge approved-badge">Approved</span>
                            @elseif($report->status === 'rejected')
                                <span class="status-badge rejected-badge">Rejected</span>
                            @else
                                <span class="status-badge">{{ ucfirst($report->status) }}</span>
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
     10. DASHBOARD CSS
========================================== --}}

@push('styles')

<style>

/* GENERAL */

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
    white-space: nowrap;
}


/* STATISTICS CARDS */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 25px;
}

.stat-card {
    background: linear-gradient(145deg, var(--bg-card), #101A37);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 21px;
    transition: transform .3s ease, border-color .3s ease;
    min-width: 0;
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
    flex-shrink: 0;
}

.stat-label {
    color: var(--text-muted);
    font-size: 12px;
    text-align: right;
}

.stat-card h2 {
    font-size: 29px;
    margin: 20px 0 10px;
}

.stat-card p {
    color: var(--text-muted);
    font-size: 11px;
}

.stat-card p i {
    margin-right: 5px;
}

.users-card .stat-icon {
    color: var(--cyan);
    background: rgba(34,211,238,.12);
}

.reports-card .stat-icon {
    color: var(--primary);
    background: rgba(139,92,246,.15);
}

.pending-card .stat-icon {
    color: var(--pink);
    background: rgba(236,72,153,.12);
}

.tips-card .stat-icon {
    color: #A3E635;
    background: rgba(163,230,53,.12);
}

.approved-card .stat-icon {
    color: #4ADE80;
    background: rgba(74,222,128,.12);
}

.rejected-card .stat-icon {
    color: #FB7185;
    background: rgba(251,113,133,.12);
}

.high-risk-card .stat-icon {
    color: #F87171;
    background: rgba(248,113,113,.12);
}

.pending-review-card .stat-icon {
    color: #FBBF24;
    background: rgba(251,191,36,.12);
}

.users-card p i,
.reports-card p i,
.tips-card p i {
    color: var(--cyan);
}

.pending-card p i,
.pending-review-card p i {
    color: #FBBF24;
}

.approved-card p i {
    color: #4ADE80;
}

.rejected-card p i,
.high-risk-card p i {
    color: #FB7185;
}


/* DASHBOARD PANEL */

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
    margin-bottom: 23px;
}

.panel-header h3 {
    font-size: 16px;
    margin-bottom: 6px;
}

.panel-header p {
    color: var(--text-muted);
    font-size: 12px;
}

.intelligence-header-icon {
    color: var(--cyan);
    font-size: 20px;
}


/* PERIOD COMPARISON */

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
    background: rgba(34,211,238,.12);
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


/* ANALYTICS */

.analytics-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 25px;
}

.monthly-panel {
    grid-column: 1 / -1;
}

.category-chart-panel {
    grid-column: 1 / -1;
}

.chart-container {
    position: relative;
    width: 100%;
    height: 280px;
}

.line-chart-container {
    height: 320px;
}

.doughnut-container {
    height: 260px;
    max-width: 420px;
    margin: 0 auto;
}

.category-chart-container {
    height: 300px;
}


/* FILTERS AND EXPORT */

.dashboard-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.period-filter select {
    background: var(--bg-main);
    color: var(--cyan);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    padding: 9px 12px;
    font-size: 12px;
    outline: none;
    cursor: pointer;
}

.period-filter select:hover,
.period-filter select:focus {
    border-color: var(--primary);
}

.period-filter select option {
    background: var(--bg-card);
    color: var(--text-main);
}

.export-pdf-btn,
.export-excel-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 9px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all .3s ease;
    white-space: nowrap;
}

.export-pdf-btn {
    background: rgba(239,68,68,.12);
    border: 1px solid rgba(239,68,68,.35);
    color: #F87171;
}

.export-pdf-btn:hover {
    background: #DC2626;
    border-color: #DC2626;
    color: #FFFFFF;
    transform: translateY(-2px);
}

.export-excel-btn {
    background: rgba(34,197,94,.12);
    border: 1px solid rgba(34,197,94,.35);
    color: #22C55E;
}

.export-excel-btn:hover {
    background: #16A34A;
    border-color: #16A34A;
    color: #FFFFFF;
    transform: translateY(-2px);
}


/* INTELLIGENCE */

.intelligence-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 25px;
}

.intelligence-panel {
    min-width: 0;
}

.intelligence-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.intelligence-list-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 14px;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    background: rgba(139,92,246,.04);
}

.intelligence-item-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}

.intelligence-item-name {
    color: #E2E8F0;
    font-size: 13px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.intelligence-item-description {
    color: var(--text-muted);
    font-size: 11px;
}

.intelligence-count {
    color: var(--cyan);
    font-size: 16px;
    font-weight: 700;
    white-space: nowrap;
}

.intelligence-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.intelligence-table {
    width: 100%;
    min-width: 350px;
    table-layout: fixed;
    border-collapse: collapse;
    text-align: left;
}

.intelligence-table th,
.intelligence-table td {
    padding: 13px 8px;
    border-bottom: 1px solid var(--border-color);
    font-size: 10px;
    overflow-wrap: anywhere;
}

.intelligence-table th {
    color: var(--text-muted);
    font-weight: 600;
    line-height: 1.4;
}

.intelligence-table td {
    color: #D5DDEF;
}

.intelligence-table th:nth-child(1),
.intelligence-table td:nth-child(1) {
    width: 34%;
}

.intelligence-table th:nth-child(2),
.intelligence-table td:nth-child(2) {
    width: 21%;
}

.intelligence-table th:nth-child(3),
.intelligence-table td:nth-child(3) {
    width: 17%;
}

.intelligence-table th:nth-child(4),
.intelligence-table td:nth-child(4) {
    width: 28%;
}

.indicator-name {
    color: #E2E8F0;
    font-weight: 600;
}

.indicator-points {
    color: var(--cyan);
    font-weight: 700;
}

.intelligence-note {
    margin-top: 14px;
    color: var(--text-muted);
    font-size: 10px;
    line-height: 1.6;
}

.intelligence-note i {
    margin-right: 5px;
    color: var(--cyan);
}

.intelligence-empty {
    padding: 25px 10px;
    text-align: center;
    color: var(--text-muted);
}

.intelligence-empty i {
    margin-bottom: 10px;
    color: var(--cyan);
    font-size: 22px;
}

.intelligence-empty p {
    font-size: 12px;
}


/* SECURITY ALERTS */

.alerts-panel {
    margin-bottom: 25px;
    border-color: rgba(248,113,113,.25);
}

.alert-heading-icon {
    color: #FB7185;
    margin-right: 7px;
}

.alert-counter {
    color: #FB7185;
    background: rgba(244,63,94,.12);
    border: 1px solid rgba(244,63,94,.25);
    border-radius: 20px;
    padding: 7px 12px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.alerts-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.alert-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 16px;
    border: 1px solid rgba(248,113,113,.2);
    border-radius: 12px;
    background: rgba(244,63,94,.045);
}

.alert-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: rgba(244,63,94,.13);
    color: #FB7185;
    font-size: 17px;
}

.alert-content {
    flex: 1;
    min-width: 0;
}

.alert-content strong {
    display: block;
    color: #F1F5F9;
    font-size: 13px;
    margin-bottom: 5px;
    overflow-wrap: anywhere;
}

.alert-content p {
    color: var(--text-muted);
    font-size: 11px;
    margin-bottom: 6px;
}

.alert-risk-label {
    color: #FB7185;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .5px;
}

.alert-action {
    color: var(--cyan);
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
}

.alert-action:hover {
    color: #FFFFFF;
}

.alert-action i {
    margin-left: 4px;
}


/* RECENT ADMIN ACTIVITIES */

.activity-panel,
.recent-users-panel {
    margin-bottom: 25px;
}

.activity-list,
.recent-users-list {
    display: flex;
    flex-direction: column;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 15px 5px;
    border-bottom: 1px solid var(--border-color);
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 38px;
    height: 38px;
    min-width: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: rgba(139,92,246,.13);
    color: var(--cyan);
}

.activity-content {
    flex: 1;
    min-width: 0;
}

.activity-content strong {
    color: #E2E8F0;
    font-size: 12px;
}

.activity-content p {
    color: var(--text-muted);
    font-size: 11px;
    margin: 4px 0;
    overflow-wrap: anywhere;
}

.activity-content span {
    color: #64748B;
    font-size: 10px;
}

.activity-action-label {
    color: var(--cyan);
    background: rgba(34,211,238,.08);
    padding: 6px 9px;
    border-radius: 7px;
    font-size: 9px;
    white-space: nowrap;
}


/* RECENT USERS */

.recent-user-item {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 14px 5px;
    border-bottom: 1px solid var(--border-color);
}

.recent-user-item:last-child {
    border-bottom: none;
}

.user-avatar {
    width: 40px;
    height: 40px;
    min-width: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: linear-gradient(135deg, #8B5CF6, #22D3EE);
    color: #FFFFFF;
    font-size: 16px;
    font-weight: 700;
}

.recent-user-info {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.recent-user-info strong {
    color: #E2E8F0;
    font-size: 12px;
}

.recent-user-info span {
    color: var(--text-muted);
    font-size: 11px;
    overflow-wrap: anywhere;
}

.recent-user-meta {
    display: flex;
    align-items: flex-end;
    flex-direction: column;
    gap: 6px;
}

.user-role {
    color: var(--cyan);
    background: rgba(34,211,238,.1);
    padding: 5px 9px;
    border-radius: 7px;
    font-size: 9px;
}

.admin-role {
    color: #C4B5FD;
    background: rgba(139,92,246,.15);
}

.user-date {
    color: var(--text-muted);
    font-size: 10px;
}


/* RECENT REPORTS */

.recent-panel {
    margin-bottom: 25px;
}

.view-all {
    color: var(--cyan);
    font-size: 12px;
    text-decoration: none;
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
    background: rgba(139,92,246,.07);
}


/* BADGES */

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
    background: rgba(244,63,94,.12);
}

.medium-badge {
    color: #FBBF24;
    background: rgba(245,158,11,.12);
}

.low-badge {
    color: var(--cyan);
    background: rgba(34,211,238,.12);
}

.pending-badge {
    color: #FBBF24;
    background: rgba(245,158,11,.12);
}

.approved-badge {
    color: #4ADE80;
    background: rgba(74,222,128,.12);
}

.rejected-badge {
    color: #FB7185;
    background: rgba(244,63,94,.12);
}


/* EMPTY STATES */

.empty-message {
    text-align: center;
    padding: 25px !important;
    color: var(--text-muted);
}

.empty-state {
    text-align: center;
    padding: 25px 10px;
    color: var(--text-muted);
}

.empty-state i {
    display: block;
    color: var(--cyan);
    font-size: 24px;
    margin-bottom: 10px;
}

.empty-state p {
    font-size: 12px;
}


/* RESPONSIVE */

@media (max-width: 1100px) {

    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .analytics-grid,
    .intelligence-grid {
        grid-template-columns: 1fr;
    }

    .monthly-panel,
    .category-chart-panel {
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

    .dashboard-actions .period-filter,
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

    .line-chart-container {
        height: 260px;
    }

    .category-chart-container {
        height: 280px;
    }

    .comparison-panel {
        flex-direction: column;
    }

    .comparison-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        row-gap: 22px;
    }

    .intelligence-table th,
    .intelligence-table td {
        padding: 9px 4px;
        font-size: 9px;
    }

    .alert-item {
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .alert-action {
        margin-left: 57px;
    }

    .activity-item {
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .activity-action-label {
        margin-left: 52px;
    }

    .recent-user-item {
        flex-wrap: wrap;
    }
}

</style>

@endpush


{{-- ==========================================
     11. CHART.JS SCRIPTS
========================================== --}}

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    if (typeof Chart === 'undefined') {
        console.error('Chart.js could not be loaded.');
        return;
    }

    // Laravel data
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

    const categoryLabels = @json($categoryChartLabels);
    const categoryData = @json($categoryChartData);

    // Common chart settings
    Chart.defaults.color = '#94A3B8';
    Chart.defaults.font.family = 'Arial, sans-serif';


    // ======================================
    // 1. REPORTS EVOLUTION - LINE CHART
    // ======================================

    const monthlyCanvas = document.getElementById('monthlyReportsChart');

    if (monthlyCanvas) {

        new Chart(monthlyCanvas, {
            type: 'line',

            data: {
                labels: monthlyLabels,

                datasets: [{
                    label: 'Submitted Reports',
                    data: monthlyData,

                    borderColor: '#22D3EE',
                    backgroundColor: 'rgba(34,211,238,0.12)',

                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,

                    pointBackgroundColor: '#8B5CF6',
                    pointBorderColor: '#FFFFFF',
                    pointBorderWidth: 2,

                    pointRadius: 4,
                    pointHoverRadius: 7,

                    cubicInterpolationMode: 'monotone'
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#111E40',
                        titleColor: '#FFFFFF',
                        bodyColor: '#CBD5E1',
                        padding: 12,
                        displayColors: false
                    }
                },

                scales: {
                    x: {
                        ticks: {
                            color: '#94A3B8',
                            maxRotation: 0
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
                            color: 'rgba(148,163,184,0.10)'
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
                labels: ['High Risk', 'Medium Risk', 'Low Risk'],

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
                labels: ['Pending', 'Approved', 'Rejected'],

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


    // ======================================
    // 4. REPORTS BY CATEGORY - BAR CHART
    // ======================================

    const categoryCanvas = document.getElementById('categoryReportsChart');

    if (categoryCanvas) {

        new Chart(categoryCanvas, {
            type: 'bar',

            data: {
                labels: categoryLabels,

                datasets: [{
                    label: 'Number of Reports',
                    data: categoryData,

                    backgroundColor: [
                        'rgba(139,92,246,0.85)',
                        'rgba(34,211,238,0.85)',
                        'rgba(59,130,246,0.85)',
                        'rgba(236,72,153,0.85)',
                        'rgba(163,230,53,0.85)'
                    ],

                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 55
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#111E40',
                        titleColor: '#FFFFFF',
                        bodyColor: '#CBD5E1',
                        padding: 12
                    }
                },

                scales: {
                    x: {
                        ticks: {
                            color: '#CBD5E1'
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
                            color: 'rgba(148,163,184,0.10)'
                        }
                    }
                }
            }
        });
    }

});

</script>

@endpush
