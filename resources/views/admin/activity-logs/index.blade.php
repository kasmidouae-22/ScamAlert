
@extends('admin.layouts.app')

@section('title', 'Activity Logs')

@section('page-heading')
    Activity Logs
@endsection

@section('content')

<div class="activity-page">

    {{-- HEADER --}}
    <div class="activity-header">
        <div class="header-info">
            <div class="header-icon">
                <i class="fas fa-history"></i>
            </div>

            <div>
                <h2>Journal des activités</h2>
                <p>Suivez et consultez les opérations effectuées par les administrateurs.</p>
            </div>
        </div>

        <div class="header-badge">
            <i class="fas fa-shield-alt"></i>
            Historique administratif
        </div>
    </div>

    {{-- STATISTICS --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="fas fa-list"></i>
            </div>
            <div>
                <span class="stat-label">Total des activités</span>
                <h3>{{ number_format($totalActivities) }}</h3>
                <small>Toutes les opérations enregistrées</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon cyan">
                <i class="fas fa-filter"></i>
            </div>
            <div>
                <span class="stat-label">Résultats affichés</span>
                <h3>{{ number_format($activities->total()) }}</h3>
                <small>Selon les filtres sélectionnés</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon pink">
                <i class="fas fa-bolt"></i>
            </div>
            <div>
                <span class="stat-label">Types d'actions</span>
                <h3>{{ number_format($actions->count()) }}</h3>
                <small>Catégories d'opérations enregistrées</small>
            </div>
        </div>

    </div>

    {{-- FILTERS --}}
    <div class="filter-card">

        <div class="filter-heading">
            <div>
                <i class="fas fa-sliders-h"></i>
                <span>Recherche et filtres</span>
            </div>

            <span class="filter-hint">Affinez les résultats</span>
        </div>

        <form method="GET"
              action="{{ route('admin.activity-logs.index') }}"
              class="filter-form">

            <div class="filter-field search-field">
                <label for="search">Recherche</label>

                <div class="input-wrapper">
                    <i class="fas fa-search"></i>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Description, administrateur..."
                        maxlength="100">
                </div>
            </div>

            <div class="filter-field">
                <label for="action">Type d'activité</label>

                <select name="action" id="action">
                    <option value="all">Toutes les actions</option>

                    @foreach($actions as $availableAction)
                        <option value="{{ $availableAction }}"
                            {{ $action === $availableAction ? 'selected' : '' }}>
                            {{ ucwords(str_replace('_', ' ', $availableAction)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label for="from">Date début</label>

                <input
                    type="date"
                    id="from"
                    name="from"
                    value="{{ $from }}">
            </div>

            <div class="filter-field">
                <label for="to">Date fin</label>

                <input
                    type="date"
                    id="to"
                    name="to"
                    value="{{ $to }}">
            </div>

            <div class="filter-field">
                <label for="sort">Ordre</label>

                <select name="sort" id="sort">
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>
                        Plus récent
                    </option>

                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>
                        Plus ancien
                    </option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-filter">
                    <i class="fas fa-search"></i>
                    Filtrer
                </button>

                <a href="{{ route('admin.activity-logs.index') }}"
                   class="btn-reset">
                    <i class="fas fa-undo"></i>
                    Réinitialiser
                </a>
            </div>

        </form>
    </div>

    {{-- ACTIVITY TABLE --}}
    <div class="table-card">

        <div class="table-header">
            <div>
                <h3>
                    <i class="fas fa-clipboard-list"></i>
                    Historique des opérations
                </h3>
                <p>Consultez les dernières actions administratives.</p>
            </div>

            <div class="results-count">
                {{ $activities->firstItem() ?? 0 }}
                -
                {{ $activities->lastItem() ?? 0 }}
                sur {{ $activities->total() }}
            </div>
        </div>

        <div class="table-responsive">
            <table class="activity-table">

                <thead>
                    <tr>
                        <th>Administrateur</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>Élément concerné</th>
                        <th>Date et heure</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($activities as $activity)

                        @php
                            $actionColors = [
                                'report_approved' => 'success',
                                'report_rejected' => 'danger',
                                'user_role_updated' => 'purple',
                                'user_status_updated' => 'warning',
                            ];

                            $actionIcons = [
                                'report_approved' => 'fa-check-circle',
                                'report_rejected' => 'fa-times-circle',
                                'user_role_updated' => 'fa-user-shield',
                                'user_status_updated' => 'fa-user-cog',
                            ];

                            $actionColor = $actionColors[$activity->action] ?? 'default';
                            $actionIcon = $actionIcons[$activity->action] ?? 'fa-bolt';

                            $subjectName = $activity->subject_type
                                ? class_basename($activity->subject_type)
                                : null;
                        @endphp

                        <tr>

                            {{-- ADMIN --}}
                            <td>
                                <div class="admin-cell">
                                    <div class="admin-avatar">
                                        <i class="fas fa-user-shield"></i>
                                    </div>

                                    <div>
                                        <strong>
                                            {{ $activity->admin?->name ?? 'Administrateur supprimé' }}
                                        </strong>
                                        <small>
                                            {{ $activity->admin?->email ?? 'Compte indisponible' }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            {{-- ACTION --}}
                            <td>
                                <span class="action-badge {{ $actionColor }}">
                                    <i class="fas {{ $actionIcon }}"></i>

                                    {{ ucwords(str_replace('_', ' ', $activity->action)) }}
                                </span>
                            </td>

                            {{-- DESCRIPTION --}}
                            <td>
                                <div class="description-cell">
                                    {{ $activity->description }}
                                </div>
                            </td>

                            {{-- SUBJECT --}}
                            <td>
                                @if($subjectName)
                                    <div class="subject-cell">
                                        <span class="subject-type">
                                            {{ $subjectName }}
                                        </span>

                                        @if($activity->subject_id)
                                            <small>
                                                ID #{{ $activity->subject_id }}
                                            </small>
                                        @endif
                                    </div>
                                @else
                                    <span class="no-subject">Non spécifié</span>
                                @endif
                            </td>

                            {{-- DATE --}}
                            <td>
                                <div class="date-cell">
                                    <strong>
                                        {{ $activity->created_at?->format('d/m/Y') ?? '—' }}
                                    </strong>

                                    <small>
                                        {{ $activity->created_at?->format('H:i:s') ?? '—' }}
                                    </small>
                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="fas fa-history"></i>
                                    </div>

                                    <h3>Aucune activité trouvée</h3>

                                    <p>
                                        Aucun résultat ne correspond à votre recherche.
                                    </p>

                                    <a href="{{ route('admin.activity-logs.index') }}"
                                       class="btn-reset">
                                        Réinitialiser les filtres
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($activities->hasPages())
            <div class="pagination-wrapper">
                {{ $activities->links() }}
            </div>
        @endif

    </div>

    {{-- SECURITY NOTE --}}
    <div class="security-note">
        <div class="security-note-icon">
            <i class="fas fa-lock"></i>
        </div>

        <div>
            <strong>Journal sécurisé</strong>
            <p>
                Les activités administratives sont conservées à titre de traçabilité
                et de suivi des opérations.
            </p>
        </div>
    </div>

</div>

@endsection

@push('styles')
<style>

.activity-page {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

/* HEADER */

.activity-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    padding: 25px;
    background: linear-gradient(120deg, #111E40, #192B55);
    border: 1px solid var(--border-color);
    border-radius: 18px;
}

.header-info {
    display: flex;
    align-items: center;
    gap: 17px;
}

.header-icon {
    width: 58px;
    height: 58px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(139, 92, 246, .15);
    color: #A78BFA;
    font-size: 24px;
}

.header-info h2 {
    font-size: 22px;
    margin-bottom: 7px;
}

.header-info p {
    color: var(--text-muted);
    font-size: 13px;
}

.header-badge {
    padding: 11px 15px;
    border-radius: 10px;
    background: rgba(34, 211, 238, .10);
    color: var(--cyan);
    font-size: 12px;
    font-weight: 600;
}

.header-badge i {
    margin-right: 6px;
}

/* STATISTICS */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 22px;
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 16px;
}

.stat-icon {
    width: 50px;
    height: 50px;
    min-width: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    font-size: 19px;
}

.stat-icon.purple {
    color: #A78BFA;
    background: rgba(139, 92, 246, .15);
}

.stat-icon.cyan {
    color: var(--cyan);
    background: rgba(34, 211, 238, .12);
}

.stat-icon.pink {
    color: #F472B6;
    background: rgba(236, 72, 153, .12);
}

.stat-label {
    color: var(--text-muted);
    font-size: 12px;
}

.stat-card h3 {
    font-size: 25px;
    margin: 5px 0;
}

.stat-card small {
    color: var(--text-muted);
    font-size: 11px;
}

/* FILTERS */

.filter-card,
.table-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    overflow: hidden;
}

.filter-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 22px;
    border-bottom: 1px solid var(--border-color);
}

.filter-heading > div {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 15px;
    font-weight: 700;
}

.filter-heading i {
    color: var(--cyan);
}

.filter-hint {
    color: var(--text-muted);
    font-size: 11px;
}

.filter-form {
    padding: 22px;
    display: grid;
    grid-template-columns: 1.5fr 1.2fr 1fr 1fr 1fr;
    gap: 16px;
}

.filter-field {
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.filter-field label {
    font-size: 12px;
    color: var(--text-muted);
    font-weight: 600;
}

.filter-field input,
.filter-field select {
    width: 100%;
    min-width: 0;
    height: 43px;
    padding: 0 12px;
    border-radius: 9px;
    border: 1px solid var(--border-color);
    background: #0B1530;
    color: var(--text-main);
    outline: none;
    font-size: 12px;
}

.filter-field input:focus,
.filter-field select:focus {
    border-color: var(--primary);
}

.input-wrapper {
    position: relative;
}

.input-wrapper i {
    position: absolute;
    left: 13px;
    top: 15px;
    color: var(--text-muted);
    font-size: 12px;
}

.input-wrapper input {
    padding-left: 35px;
}

.filter-actions {
    display: flex;
    align-items: flex-end;
    gap: 9px;
    grid-column: 1 / -1;
}

.btn-filter,
.btn-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 41px;
    padding: 0 17px;
    border-radius: 9px;
    border: none;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s;
}

.btn-filter {
    background: linear-gradient(135deg, #8B5CF6, #6D28D9);
    color: white;
}

.btn-filter:hover {
    opacity: .85;
}

.btn-reset {
    background: rgba(148, 163, 184, .10);
    border: 1px solid var(--border-color);
    color: var(--text-muted);
}

.btn-reset:hover {
    color: white;
    border-color: var(--primary);
}

/* TABLE HEADER */

.table-header {
    padding: 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    border-bottom: 1px solid var(--border-color);
}

.table-header h3 {
    font-size: 16px;
    margin-bottom: 7px;
}

.table-header h3 i {
    color: var(--cyan);
    margin-right: 8px;
}

.table-header p {
    color: var(--text-muted);
    font-size: 12px;
}

.results-count {
    padding: 8px 12px;
    border-radius: 8px;
    background: rgba(34, 211, 238, .10);
    color: var(--cyan);
    font-size: 11px;
    font-weight: 600;
}

/* TABLE */

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

.activity-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 950px;
}

.activity-table th {
    padding: 16px;
    text-align: left;
    color: var(--text-muted);
    background: rgba(8, 13, 32, .45);
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    white-space: nowrap;
}

.activity-table td {
    padding: 17px 16px;
    border-top: 1px solid var(--border-color);
    vertical-align: middle;
    font-size: 12px;
}

.activity-table tbody tr {
    transition: background .2s;
}

.activity-table tbody tr:hover {
    background: rgba(139, 92, 246, .045);
}

.admin-cell {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 170px;
}

.admin-avatar {
    width: 36px;
    height: 36px;
    min-width: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    color: #A78BFA;
    background: rgba(139, 92, 246, .15);
}

.admin-cell strong,
.admin-cell small {
    display: block;
}

.admin-cell strong {
    font-size: 12px;
    margin-bottom: 5px;
}

.admin-cell small {
    color: var(--text-muted);
    font-size: 10px;
}

.action-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 10px;
    border-radius: 8px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.action-badge.success {
    background: rgba(34, 197, 94, .12);
    color: #4ADE80;
}

.action-badge.danger {
    background: rgba(239, 68, 68, .12);
    color: #F87171;
}

.action-badge.purple {
    background: rgba(139, 92, 246, .15);
    color: #C4B5FD;
}

.action-badge.warning {
    background: rgba(245, 158, 11, .12);
    color: #FBBF24;
}

.action-badge.default {
    background: rgba(148, 163, 184, .12);
    color: #CBD5E1;
}

.description-cell {
    max-width: 270px;
    min-width: 180px;
    color: #CBD5E1;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.subject-cell span,
.subject-cell small {
    display: block;
}

.subject-type {
    color: var(--cyan);
    font-weight: 600;
}

.subject-cell small {
    color: var(--text-muted);
    margin-top: 5px;
}

.no-subject {
    color: var(--text-muted);
    font-size: 11px;
}

.date-cell strong,
.date-cell small {
    display: block;
}

.date-cell strong {
    font-size: 12px;
    white-space: nowrap;
}

.date-cell small {
    margin-top: 5px;
    color: var(--text-muted);
    font-size: 11px;
}

/* EMPTY STATE */

.empty-state {
    text-align: center;
    padding: 55px 20px;
}

.empty-icon {
    width: 65px;
    height: 65px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 17px;
    border-radius: 18px;
    background: rgba(139, 92, 246, .12);
    color: #A78BFA;
    font-size: 25px;
}

.empty-state h3 {
    font-size: 16px;
    margin-bottom: 9px;
}

.empty-state p {
    color: var(--text-muted);
    font-size: 12px;
    margin-bottom: 18px;
}

/* PAGINATION */

.pagination-wrapper {
    padding: 20px;
    border-top: 1px solid var(--border-color);
}

.pagination-wrapper nav {
    display: flex;
    justify-content: center;
}

.pagination-wrapper nav > div:first-child {
    display: none;
}

.pagination-wrapper nav > div:last-child {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 5px;
}

.pagination-wrapper a,
.pagination-wrapper span[aria-current="page"] span,
.pagination-wrapper span[aria-disabled="true"] span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 35px;
    height: 35px;
    padding: 0 10px;
    border-radius: 8px;
    background: rgba(148, 163, 184, .08);
    border: 1px solid var(--border-color);
    color: var(--text-muted);
    font-size: 12px;
}

.pagination-wrapper span[aria-current="page"] span {
    background: var(--primary);
    border-color: var(--primary);
    color: white;
}

.pagination-wrapper a:hover {
    color: white;
    border-color: var(--primary);
}

.pagination-wrapper span[aria-disabled="true"] span {
    opacity: .4;
}

/* SECURITY NOTE */

.security-note {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 17px 20px;
    border: 1px solid rgba(34, 211, 238, .15);
    border-radius: 13px;
    background: rgba(34, 211, 238, .045);
}

.security-note-icon {
    width: 40px;
    height: 40px;
    min-width: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: rgba(34, 211, 238, .12);
    color: var(--cyan);
}

.security-note strong {
    display: block;
    font-size: 12px;
    margin-bottom: 5px;
}

.security-note p {
    color: var(--text-muted);
    font-size: 11px;
    line-height: 1.5;
}

/* RESPONSIVE */

@media (max-width: 1100px) {
    .filter-form {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .activity-header {
        padding: 18px;
    }

    .header-info h2 {
        font-size: 18px;
    }

    .header-info p {
        line-height: 1.5;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .filter-form {
        grid-template-columns: 1fr;
        padding: 16px;
    }

    .filter-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .filter-actions > * {
        width: 100%;
    }

    .filter-hint {
        display: none;
    }

    .table-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .security-note {
        align-items: flex-start;
    }
}

</style>
@endpush
