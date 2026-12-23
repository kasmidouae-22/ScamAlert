
@extends('admin.layouts.app')

@section('title', 'Notifications')

@section('page-heading')
    Notifications
@endsection

@section('content')

<div class="notifications-page">

    {{-- HEADER --}}
    <div class="notifications-header">
        <div class="header-info">
            <div class="header-icon">
                <i class="fas fa-bell"></i>
            </div>

            <div>
                <h2>Centre de notifications</h2>
                <p>Surveillez les alertes et les nouveaux signalements.</p>
            </div>
        </div>

        <div class="header-actions">

            {{-- EXPORT CSV --}}
            <a href="{{ route('admin.notifications.export', request()->query()) }}"
               class="export-csv-btn">
                <i class="fas fa-file-csv"></i>
                Exporter CSV
            </a>

            {{-- MARK ALL AS READ --}}
            @if($unreadCount > 0)
                <form action="{{ route('admin.notifications.read-all') }}"
                      method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="mark-all-btn">
                        <i class="fas fa-check-double"></i>
                        Tout marquer comme lu
                    </button>
                </form>
            @endif

        </div>
    </div>

    {{-- STATISTICS --}}
    <div class="notification-stats">

        <div class="stat-card total-stat">
            <div class="stat-icon">
                <i class="fas fa-bell"></i>
            </div>
            <div>
                <span>Notifications totales</span>
                <h3>{{ $totalNotifications }}</h3>
                <small>Historique disponible</small>
            </div>
        </div>

        <div class="stat-card unread-stat">
            <div class="stat-icon">
                <i class="fas fa-envelope-open-text"></i>
            </div>
            <div>
                <span>Notifications non lues</span>
                <h3>{{ $unreadCount }}</h3>
                <small>En attente de consultation</small>
            </div>
        </div>

        <div class="stat-card high-stat">
            <div class="stat-icon">
                <i class="fas fa-shield-virus"></i>
            </div>
            <div>
                <span>Alertes High sur cette page</span>
                <h3>{{ $highCount }}</h3>
                <small>Priorité élevée</small>
            </div>
        </div>

    </div>

    {{-- RISK OVERVIEW --}}
    <div class="risk-overview">

        <div class="risk-overview-title">
            <i class="fas fa-chart-pie"></i>
            <span>Répartition des niveaux de risque sur cette page</span>
        </div>

        <div class="risk-overview-items">

            <div class="overview-item">
                <span class="overview-dot high-dot"></span>
                <span>High</span>
                <strong>{{ $highCount }}</strong>
            </div>

            <div class="overview-item">
                <span class="overview-dot medium-dot"></span>
                <span>Medium</span>
                <strong>{{ $mediumCount }}</strong>
            </div>

            <div class="overview-item">
                <span class="overview-dot low-dot"></span>
                <span>Low</span>
                <strong>{{ $lowCount }}</strong>
            </div>

        </div>
    </div>

    {{-- SEARCH AND FILTERS --}}
    <div class="filters-card">

        <div class="filters-heading">
            <div>
                <h3>
                    <i class="fas fa-sliders"></i>
                    Recherche et filtres
                </h3>
                <p>Retrouvez rapidement les notifications recherchées.</p>
            </div>

            <span class="filter-indicator">
                <i class="fas fa-filter"></i>
                Filtrage avancé
            </span>
        </div>

        <form action="{{ route('admin.notifications.index') }}"
              method="GET"
              class="filters-form">

            {{-- SEARCH --}}
            <div class="filter-field search-field">
                <label for="search">
                    <i class="fas fa-search"></i>
                    Recherche
                </label>

                <div class="search-input-wrapper">
                    <i class="fas fa-search"></i>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Rechercher par titre ou message..."
                    >
                </div>
            </div>

            {{-- RISK --}}
            <div class="filter-field">
                <label for="risk">
                    <i class="fas fa-shield-halved"></i>
                    Niveau de risque
                </label>

                <select name="risk" id="risk">
                    <option value="all" {{ $risk === 'all' ? 'selected' : '' }}>
                        Tous les niveaux
                    </option>

                    <option value="high" {{ $risk === 'high' ? 'selected' : '' }}>
                        High
                    </option>

                    <option value="medium" {{ $risk === 'medium' ? 'selected' : '' }}>
                        Medium
                    </option>

                    <option value="low" {{ $risk === 'low' ? 'selected' : '' }}>
                        Low
                    </option>
                </select>
            </div>

            {{-- STATUS --}}
            <div class="filter-field">
                <label for="status">
                    <i class="fas fa-envelope"></i>
                    Statut
                </label>

                <select name="status" id="status">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>
                        Tous les statuts
                    </option>

                    <option value="unread" {{ $status === 'unread' ? 'selected' : '' }}>
                        Non lues
                    </option>

                    <option value="read" {{ $status === 'read' ? 'selected' : '' }}>
                        Lues
                    </option>
                </select>
            </div>

            {{-- SORT --}}
            <div class="filter-field">
                <label for="sort">
                    <i class="fas fa-sort"></i>
                    Trier par
                </label>

                <select name="sort" id="sort">
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>
                        Plus récentes
                    </option>

                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>
                        Plus anciennes
                    </option>
                </select>
            </div>

            {{-- ACTIONS --}}
            <div class="filter-actions">

                <button type="submit" class="apply-filter-btn">
                    <i class="fas fa-search"></i>
                    Appliquer les filtres
                </button>

                <a href="{{ route('admin.notifications.index') }}"
                   class="reset-filter-btn">
                    <i class="fas fa-rotate-left"></i>
                    Réinitialiser
                </a>

                {{-- EXPORT WITH CURRENT FILTERS --}}
                <a href="{{ route('admin.notifications.export', request()->query()) }}"
                   class="export-filter-btn">
                    <i class="fas fa-file-export"></i>
                    Exporter les résultats
                </a>

            </div>

        </form>

    </div>

    {{-- NOTIFICATIONS LIST --}}
    <div class="notifications-card">

        <div class="notifications-card-header">

            <div>
                <h3>
                    <i class="fas fa-list-ul"></i>
                    Vos notifications
                </h3>

                <p>
                    Consultez les activités et alertes de ScamAlert.
                </p>
            </div>

            <span class="notification-total">
                <i class="fas fa-bell"></i>
                {{ $notifications->total() }} résultat(s)
            </span>

        </div>

        {{-- ACTIVE FILTERS --}}
        @if($search !== '' || $risk !== 'all' || $status !== 'all' || $sort !== 'newest')
            <div class="active-filters">

                <span class="active-filter-label">
                    <i class="fas fa-filter"></i>
                    Filtres actifs :
                </span>

                @if($search !== '')
                    <span class="active-filter-tag">
                        Recherche : {{ $search }}
                    </span>
                @endif

                @if($risk !== 'all')
                    <span class="active-filter-tag">
                        Risque : {{ ucfirst($risk) }}
                    </span>
                @endif

                @if($status !== 'all')
                    <span class="active-filter-tag">
                        Statut : {{ $status === 'unread' ? 'Non lues' : 'Lues' }}
                    </span>
                @endif

                @if($sort !== 'newest')
                    <span class="active-filter-tag">
                        Tri : Plus anciennes
                    </span>
                @endif

            </div>
        @endif

        {{-- LIST --}}
        @forelse($notifications as $notification)

            @php
                $data = $notification->data ?? [];

                $isUnread = is_null($notification->read_at);

                $riskLevel = strtolower($data['risk_level'] ?? 'unknown');

                $riskConfig = [
                    'high' => [
                        'label' => 'High',
                        'icon' => 'fa-triangle-exclamation',
                        'class' => 'risk-high',
                    ],
                    'medium' => [
                        'label' => 'Medium',
                        'icon' => 'fa-shield-halved',
                        'class' => 'risk-medium',
                    ],
                    'low' => [
                        'label' => 'Low',
                        'icon' => 'fa-circle-check',
                        'class' => 'risk-low',
                    ],
                ];

                $riskBadge = $riskConfig[$riskLevel] ?? [
                    'label' => 'Non défini',
                    'icon' => 'fa-circle-question',
                    'class' => 'risk-unknown',
                ];

                $isHighRisk = $riskLevel === 'high';

                $notificationType = $data['type'] ?? '';

                $icon = $notificationType === 'new_report'
                    ? 'fa-file-circle-exclamation'
                    : 'fa-bell';

                $safeUrl = null;

                if (isset($data['url']) && is_string($data['url'])) {
                    $parsedUrl = parse_url($data['url']);

                    if (
                        $parsedUrl &&
                        isset($parsedUrl['path']) &&
                        str_starts_with($parsedUrl['path'], '/admin/') &&
                        !str_starts_with($parsedUrl['path'], '//')
                    ) {
                        $safeUrl = url($parsedUrl['path']);
                    }
                }
            @endphp

            <div class="notification-item
                {{ $isUnread ? 'unread' : '' }}
                {{ $isHighRisk ? 'high-priority' : '' }}">

                {{-- ICON --}}
                <div class="notification-icon
                    {{ $isHighRisk ? 'icon-high' : '' }}
                    {{ $riskLevel === 'medium' ? 'icon-medium' : '' }}
                    {{ $riskLevel === 'low' ? 'icon-low' : '' }}">

                    <i class="fas {{ $icon }}"></i>

                    @if($isUnread)
                        <span class="icon-indicator"></span>
                    @endif

                </div>

                {{-- CONTENT --}}
                <div class="notification-content">

                    <div class="notification-title-row">

                        <h4>
                            {{ $data['title'] ?? 'Notification' }}
                        </h4>

                        @if($isUnread)
                            <span class="status-badge unread-badge">
                                <i class="fas fa-circle"></i>
                                Nouveau
                            </span>
                        @else
                            <span class="status-badge read-badge">
                                <i class="fas fa-check"></i>
                                Lu
                            </span>
                        @endif

                        @if($isHighRisk)
                            <span class="priority-badge">
                                <i class="fas fa-bolt"></i>
                                Prioritaire
                            </span>
                        @endif

                    </div>

                    <p class="notification-message">
                        {{ $data['message'] ?? 'Nouvelle activité sur ScamAlert.' }}
                    </p>

                    {{-- METADATA --}}
                    <div class="notification-meta">

                        <span>
                            <i class="far fa-calendar"></i>
                            {{ $notification->created_at->format('d/m/Y') }}
                        </span>

                        <span>
                            <i class="far fa-clock"></i>
                            {{ $notification->created_at->format('H:i') }}
                        </span>

                        @if(isset($data['report_id']))
                            <span>
                                <i class="fas fa-hashtag"></i>
                                Signalement #{{ $data['report_id'] }}
                            </span>
                        @endif

                    </div>

                    {{-- FOOTER --}}
                    <div class="notification-footer">

                        <div class="risk-information">
                            <span class="risk-badge {{ $riskBadge['class'] }}">
                                <i class="fas {{ $riskBadge['icon'] }}"></i>
                                Risque {{ $riskBadge['label'] }}
                            </span>
                        </div>

                        @if($safeUrl)

                            @if($isUnread)

                                <form action="{{ route('admin.notifications.read', $notification->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="view-notification-btn">
                                        Consulter le signalement
                                        <i class="fas fa-arrow-right"></i>
                                    </button>

                                </form>

                            @else

                                <a href="{{ $safeUrl }}"
                                   class="view-notification-btn">
                                    Consulter le signalement
                                    <i class="fas fa-arrow-right"></i>
                                </a>

                            @endif

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="empty-notifications">

                <div class="empty-icon">
                    <i class="far fa-bell-slash"></i>
                </div>

                <h3>Aucune notification trouvée</h3>

                <p>
                    Aucune notification ne correspond à vos critères de recherche.
                </p>

                <a href="{{ route('admin.notifications.index') }}"
                   class="reset-empty-btn">
                    <i class="fas fa-rotate-left"></i>
                    Afficher toutes les notifications
                </a>

            </div>

        @endforelse

        {{-- PAGINATION --}}
        @if($notifications->hasPages())
            <div class="notifications-pagination">
                {{ $notifications->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

@push('styles')
<style>

/* =====================================
   PAGE
===================================== */

.notifications-page {
    display: flex;
    flex-direction: column;
    gap: 22px;
}

/* HEADER */

.notifications-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
}

.header-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.header-icon {
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: rgba(139,92,246,.15);
    color: #A78BFA;
    font-size: 20px;
    border: 1px solid rgba(139,92,246,.20);
}

.notifications-header h2 {
    color: var(--text-main);
    font-size: 21px;
    margin-bottom: 6px;
}

.notifications-header p {
    color: var(--text-muted);
    font-size: 12px;
}

/* EXPORT CSV BUTTON */

.export-csv-btn,
.export-filter-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    border: 1px solid rgba(34,197,94,.25);
    background: rgba(34,197,94,.10);
    color: #4ADE80;
    padding: 11px 15px;
    border-radius: 10px;
    cursor: pointer;
    font-size: 11px;
    font-weight: 650;
    text-decoration: none;
    transition: .25s;
}

.export-csv-btn:hover,
.export-filter-btn:hover {
    background: rgba(34,197,94,.19);
    border-color: rgba(34,197,94,.45);
    color: #86EFAC;
    transform: translateY(-2px);
}

.export-csv-btn i,
.export-filter-btn i {
    font-size: 14px;
}

.mark-all-btn {
    display: flex;
    align-items: center;
    gap: 9px;
    border: 1px solid rgba(34,211,238,.25);
    background: rgba(34,211,238,.10);
    color: var(--cyan);
    padding: 11px 16px;
    border-radius: 10px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
    transition: .25s;
}

.mark-all-btn:hover {
    background: rgba(34,211,238,.20);
    transform: translateY(-2px);
}

/* STATISTICS */

.notification-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}

.stat-card {
    position: relative;
    overflow: hidden;
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 15px;
    padding: 19px;
    display: flex;
    align-items: center;
    gap: 14px;
    transition: .25s;
}

.stat-card:hover {
    transform: translateY(-3px);
    border-color: rgba(139,92,246,.4);
}

.stat-card::after {
    content: "";
    position: absolute;
    width: 75px;
    height: 75px;
    right: -25px;
    bottom: -30px;
    border-radius: 50%;
    background: var(--stat-glow);
    opacity: .10;
}

.total-stat { --stat-glow: #8B5CF6; }
.unread-stat { --stat-glow: #22D3EE; }
.high-stat { --stat-glow: #EF4444; }

.stat-icon {
    width: 46px;
    height: 46px;
    min-width: 46px;
    border-radius: 13px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: rgba(139,92,246,.14);
    color: #A78BFA;
    font-size: 18px;
}

.unread-stat .stat-icon {
    background: rgba(34,211,238,.12);
    color: #22D3EE;
}

.high-stat .stat-icon {
    background: rgba(239,68,68,.12);
    color: #F87171;
}

.stat-card span {
    color: var(--text-muted);
    font-size: 11px;
}

.stat-card h3 {
    color: var(--text-main);
    font-size: 23px;
    margin: 5px 0;
}

.stat-card small {
    color: var(--text-muted);
    font-size: 10px;
}

/* RISK OVERVIEW */

.risk-overview {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 14px;
    padding: 17px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
}

.risk-overview-title {
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--text-main);
    font-size: 12px;
    font-weight: 600;
}

.risk-overview-title i {
    color: var(--primary);
}

.risk-overview-items {
    display: flex;
    align-items: center;
    gap: 22px;
    flex-wrap: wrap;
}

.overview-item {
    display: flex;
    align-items: center;
    gap: 7px;
    color: var(--text-muted);
    font-size: 11px;
}

.overview-item strong {
    color: var(--text-main);
}

.overview-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.high-dot {
    background: #EF4444;
    box-shadow: 0 0 9px rgba(239,68,68,.5);
}

.medium-dot { background: #F59E0B; }
.low-dot { background: #22C55E; }

/* FILTERS CARD */

.filters-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 21px;
}

.filters-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 21px;
    flex-wrap: wrap;
}

.filters-heading h3 {
    color: var(--text-main);
    font-size: 15px;
    margin-bottom: 6px;
}

.filters-heading h3 i {
    color: var(--primary);
    margin-right: 7px;
}

.filters-heading p {
    color: var(--text-muted);
    font-size: 11px;
}

.filter-indicator {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 11px;
    border-radius: 8px;
    color: #C4B5FD;
    background: rgba(139,92,246,.12);
    font-size: 10px;
}

.filters-form {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1fr;
    gap: 16px;
}

.filter-field {
    display: flex;
    flex-direction: column;
    gap: 9px;
    min-width: 0;
}

.filter-field label {
    color: var(--text-muted);
    font-size: 11px;
    font-weight: 600;
}

.filter-field label i {
    color: var(--primary);
    margin-right: 5px;
}

.filter-field input,
.filter-field select {
    width: 100%;
    height: 43px;
    padding: 0 12px;
    border: 1px solid var(--border-color);
    border-radius: 9px;
    outline: none;
    background: var(--bg-main);
    color: var(--text-main);
    font-size: 11px;
    transition: .25s;
}

.filter-field input:focus,
.filter-field select:focus {
    border-color: #8B5CF6;
    box-shadow: 0 0 0 3px rgba(139,92,246,.10);
}

.filter-field select option {
    background: var(--bg-card);
    color: var(--text-main);
}

.search-input-wrapper {
    position: relative;
}

.search-input-wrapper > i {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted);
    font-size: 12px;
}

.search-input-wrapper input {
    padding-left: 36px;
}

.filter-actions {
    grid-column: 1 / -1;
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    padding-top: 5px;
}

.apply-filter-btn,
.reset-filter-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 40px;
    padding: 0 16px;
    border-radius: 9px;
    font-size: 11px;
    font-weight: 650;
    text-decoration: none;
    cursor: pointer;
    transition: .25s;
}

.apply-filter-btn {
    border: 1px solid rgba(139,92,246,.3);
    background: rgba(139,92,246,.17);
    color: #C4B5FD;
}

.apply-filter-btn:hover {
    background: rgba(139,92,246,.28);
    transform: translateY(-2px);
}

.reset-filter-btn {
    border: 1px solid var(--border-color);
    background: transparent;
    color: var(--text-muted);
}

.reset-filter-btn:hover {
    border-color: rgba(34,211,238,.4);
    color: var(--cyan);
}

/* ACTIVE FILTERS */

.active-filters {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
    padding: 13px 22px;
    border-bottom: 1px solid var(--border-color);
    background: rgba(139,92,246,.035);
}

.active-filter-label {
    color: var(--text-muted);
    font-size: 10px;
}

.active-filter-tag {
    color: #C4B5FD;
    background: rgba(139,92,246,.13);
    padding: 6px 10px;
    border-radius: 7px;
    font-size: 10px;
}

/* MAIN CARD */

.notifications-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    overflow: hidden;
}

.notifications-card-header {
    padding: 21px 23px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    border-bottom: 1px solid var(--border-color);
}

.notifications-card-header h3 {
    color: var(--text-main);
    font-size: 15px;
    margin-bottom: 6px;
}

.notifications-card-header h3 i {
    color: var(--primary);
    margin-right: 7px;
}

.notifications-card-header p {
    color: var(--text-muted);
    font-size: 11px;
}

.notification-total {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: var(--cyan);
    background: rgba(34,211,238,.10);
    border: 1px solid rgba(34,211,238,.13);
    padding: 8px 12px;
    border-radius: 9px;
    font-size: 10px;
    white-space: nowrap;
}

/* NOTIFICATION ITEM */

.notification-item {
    display: flex;
    gap: 16px;
    padding: 21px 23px;
    border-bottom: 1px solid var(--border-color);
    transition: background .25s;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-item:hover {
    background: rgba(255,255,255,.025);
}

.notification-item.unread {
    background: rgba(139,92,246,.045);
}

.notification-item.unread:hover {
    background: rgba(139,92,246,.075);
}

.notification-item.high-priority {
    border-left: 3px solid #EF4444;
    background: rgba(239,68,68,.035);
}

.notification-item.high-priority:hover {
    background: rgba(239,68,68,.07);
}

/* ICONS */

.notification-icon {
    position: relative;
    width: 45px;
    height: 45px;
    min-width: 45px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(139,92,246,.14);
    color: #A78BFA;
    font-size: 17px;
}

.icon-high {
    color: #F87171;
    background: rgba(239,68,68,.13);
}

.icon-medium {
    color: #FBBF24;
    background: rgba(245,158,11,.13);
}

.icon-low {
    color: #4ADE80;
    background: rgba(34,197,94,.13);
}

.icon-indicator {
    position: absolute;
    top: -3px;
    right: -3px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #22D3EE;
    border: 2px solid var(--bg-card);
}

/* CONTENT */

.notification-content {
    flex: 1;
    min-width: 0;
}

.notification-title-row {
    display: flex;
    align-items: center;
    gap: 9px;
    flex-wrap: wrap;
    margin-bottom: 8px;
}

.notification-title-row h4 {
    color: var(--text-main);
    font-size: 13px;
    font-weight: 650;
}

.status-badge,
.priority-badge,
.risk-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 9px;
    padding: 5px 9px;
    border-radius: 20px;
    font-weight: 650;
}

.unread-badge {
    color: #C4B5FD;
    background: rgba(139,92,246,.17);
}

.unread-badge i { font-size: 6px; }

.read-badge {
    color: #94A3B8;
    background: rgba(148,163,184,.12);
}

.priority-badge {
    color: #FCA5A5;
    background: rgba(239,68,68,.13);
    border: 1px solid rgba(239,68,68,.18);
}

.notification-message {
    color: var(--text-muted);
    font-size: 11px;
    line-height: 1.8;
    margin-bottom: 12px;
    overflow-wrap: anywhere;
}

/* METADATA */

.notification-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    color: var(--text-muted);
    font-size: 10px;
}

.notification-meta span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.notification-meta i {
    color: #8492A6;
}

/* FOOTER */

.notification-footer {
    margin-top: 14px;
    padding-top: 11px;
    border-top: 1px solid rgba(148,163,184,.09);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.risk-high {
    color: #FCA5A5;
    background: rgba(239,68,68,.13);
}

.risk-medium {
    color: #FCD34D;
    background: rgba(245,158,11,.13);
}

.risk-low {
    color: #86EFAC;
    background: rgba(34,197,94,.13);
}

.risk-unknown {
    color: #CBD5E1;
    background: rgba(148,163,184,.12);
}

.view-notification-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: 1px solid rgba(34,211,238,.20);
    background: rgba(34,211,238,.07);
    color: var(--cyan);
    font-size: 10px;
    font-weight: 650;
    padding: 8px 12px;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    transition: .25s;
}

.view-notification-btn:hover {
    background: rgba(34,211,238,.15);
    transform: translateX(2px);
    color: #A5F3FC;
}

/* EMPTY STATE */

.empty-notifications {
    padding: 65px 20px;
    text-align: center;
}

.empty-icon {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: rgba(139,92,246,.12);
    color: #A78BFA;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    margin: 0 auto 18px;
}

.empty-notifications h3 {
    color: var(--text-main);
    font-size: 16px;
    margin-bottom: 9px;
}

.empty-notifications p {
    color: var(--text-muted);
    font-size: 11px;
    line-height: 1.7;
}

.reset-empty-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 17px;
    padding: 10px 14px;
    border-radius: 9px;
    color: #C4B5FD;
    background: rgba(139,92,246,.13);
    text-decoration: none;
    font-size: 11px;
}

/* PAGINATION */

.notifications-pagination {
    padding: 19px 22px;
    border-top: 1px solid var(--border-color);
}

/* RESPONSIVE */

@media(max-width: 950px) {
    .notification-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .high-stat {
        grid-column: span 2;
    }

    .filters-form {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 650px) {
    .notifications-header {
        align-items: flex-start;
    }

    .header-actions {
        width: 100%;
        align-items: stretch;
        flex-direction: column;
    }

    .header-actions form,
    .header-actions button,
    .export-csv-btn {
        width: 100%;
        justify-content: center;
    }

    .notification-stats {
        grid-template-columns: 1fr;
    }

    .high-stat {
        grid-column: auto;
    }

    .risk-overview {
        align-items: flex-start;
        flex-direction: column;
    }

    .risk-overview-items {
        gap: 14px;
    }

    .filters-card {
        padding: 16px;
    }

    .filters-form {
        grid-template-columns: 1fr;
    }

    .filter-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .apply-filter-btn,
    .reset-filter-btn,
    .export-filter-btn {
        width: 100%;
    }

    .notifications-card-header {
        align-items: flex-start;
        flex-direction: column;
        padding: 17px;
    }

    .notification-item {
        padding: 17px 13px;
        gap: 11px;
    }

    .notification-icon {
        width: 38px;
        height: 38px;
        min-width: 38px;
        font-size: 15px;
    }

    .notification-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    .notification-title-row h4 {
        font-size: 12px;
    }

    .notification-meta {
        gap: 9px;
    }

    .mark-all-btn {
        font-size: 10px;
        padding: 9px 12px;
    }

    .active-filters {
        padding: 13px;
    }
}

</style>
@endpush
