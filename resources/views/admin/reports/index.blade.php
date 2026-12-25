@extends('admin.layouts.app')

@section('title', 'Gestion des signalements')

@section('page-heading')
    Gestion des signalements
@endsection

@section('content')

    <div class="reports-container">

        {{-- En-tête --}}
        <div class="reports-header">
            <div>
                <h2>Liste des signalements</h2>
                <p>Consultez et suivez les signalements des utilisateurs.</p>
            </div>

            <div class="total-badge">
                <i class="fas fa-flag"></i>
                {{ $reports->total() }} signalement(s)
            </div>
        </div>

        {{-- Messages --}}
        @if(session('success'))
            <div class="alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- Carte principale --}}
        <div class="reports-card">

            {{-- Recherche et filtres --}}
            <form method="GET" action="{{ route('admin.reports.index') }}" class="filters-form">

                <div class="search-box">
                    <i class="fas fa-search"></i>

                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Rechercher par ID ou titre...">
                </div>

                <select name="status" class="filter-select">
                    <option value="">Tous les statuts</option>

                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                        En attente
                    </option>

                    <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>
                        En cours de révision
                    </option>

                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>
                        Confirmé
                    </option>

                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                        Rejeté
                    </option>
                </select>

                <select name="risk_level" class="filter-select">
                    <option value="">Tous les niveaux</option>

                    <option value="high" {{ request('risk_level') === 'high' ? 'selected' : '' }}>
                        Élevé
                    </option>

                    <option value="medium" {{ request('risk_level') === 'medium' ? 'selected' : '' }}>
                        Moyen
                    </option>

                    <option value="low" {{ request('risk_level') === 'low' ? 'selected' : '' }}>
                        Faible
                    </option>
                </select>

                <button type="submit" class="filter-btn">
                    <i class="fas fa-filter"></i>
                    Filtrer
                </button>

                <a href="{{ route('admin.reports.index') }}" class="reset-btn">
                    <i class="fas fa-rotate-left"></i>
                    Réinitialiser
                </a>

            </form>

            {{-- Tableau --}}
            <div class="table-responsive">

                <table class="reports-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Titre</th>
                            <th>Utilisateur</th>
                            <th>Catégorie</th>
                            <th>Score</th>
                            <th>Niveau de risque</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($reports as $report)

                            <tr>

                                {{-- Identifiant non cliquable --}}
                                <td class="report-id">
                                    #{{ $report->id }}
                                </td>

                                {{-- Titre non cliquable --}}
                                <td class="report-title">
                                    {{ $report->title }}
                                </td>

                                {{-- Utilisateur --}}
                                <td>
                                    {{ $report->user->name ?? 'Utilisateur inconnu' }}
                                </td>

                                {{-- Catégorie --}}
                                <td>
                                    <span class="category-badge">
                                        {{ $report->category->name ?? 'Non classée' }}
                                    </span>
                                </td>

                                {{-- Score de risque sur 100 --}}
                                <td>
                                    <strong>{{ min(100, max(0, (int) $report->risk_score)) }}/100</strong>
                                </td>

                                {{-- Niveau de risque --}}
                                <td>
                                    @if($report->risk_level === 'high')

                                        <span class="risk-badge risk-high">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            Élevé
                                        </span>

                                    @elseif($report->risk_level === 'medium')

                                        <span class="risk-badge risk-medium">
                                            <i class="fas fa-exclamation-circle"></i>
                                            Moyen
                                        </span>

                                    @else

                                        <span class="risk-badge risk-low">
                                            <i class="fas fa-check-circle"></i>
                                            Faible
                                        </span>

                                    @endif
                                </td>

                                {{-- Statut --}}
                                <td>
                                    @if($report->status === 'pending')

                                        <span class="status-badge status-pending">
                                            En attente
                                        </span>

                                    @elseif($report->status === 'under_review')

                                        <span class="status-badge status-under-review">
                                            En cours de révision
                                        </span>

                                    @elseif($report->status === 'confirmed')

                                        <span class="status-badge status-confirmed">
                                            Confirmé
                                        </span>

                                    @elseif($report->status === 'rejected')

                                        <span class="status-badge status-rejected">
                                            Rejeté
                                        </span>

                                    @else

                                        <span class="status-badge status-other">
                                            {{ $report->status }}
                                        </span>

                                    @endif
                                </td>

                                {{-- Date --}}
                                <td class="report-date">
                                    {{ $report->created_at->format('d/m/Y') }}
                                </td>

                                {{-- Action : seul élément cliquable --}}
                                <td>
                                    <a href="{{ route('admin.reports.show', ['report' => $report->id]) }}" class="details-btn">

                                        <i class="fas fa-eye"></i>
                                        Voir détails

                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="empty-message">

                                    <i class="fas fa-inbox"></i>

                                    <p>
                                        Aucun signalement ne correspond à votre recherche.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if($reports->hasPages())

                <div class="pagination-container">
                    {{ $reports->links() }}
                </div>

            @endif

        </div>

    </div>

@endsection

@push('styles')

    <style>
        .reports-container {
            width: 100%;
        }

        /* En-tête */
        .reports-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .reports-header h2 {
            color: #F8FAFC;
            font-size: 22px;
            margin-bottom: 7px;
        }

        .reports-header p {
            color: #94A3B8;
            font-size: 14px;
            margin: 0;
        }

        /* Total */
        .total-badge {
            background: rgba(139, 92, 246, .15);
            color: #C4B5FD;
            border: 1px solid rgba(139, 92, 246, .3);
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        /* Carte */
        .reports-card {
            background: #111E40;
            border: 1px solid rgba(148, 163, 184, .12);
            border-radius: 15px;
            padding: 20px;
            overflow: hidden;
        }

        /* Messages */
        .alert-success,
        .alert-error {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            color: #86EFAC;
            background: rgba(34, 197, 94, .12);
            border: 1px solid rgba(34, 197, 94, .25);
        }

        .alert-error {
            color: #FCA5A5;
            background: rgba(239, 68, 68, .12);
            border: 1px solid rgba(239, 68, 68, .25);
        }

        /* Recherche et filtres */
        .filters-form {
            display: grid;
            grid-template-columns: minmax(200px, 2fr) repeat(2, minmax(150px, 1fr)) auto auto;
            gap: 12px;
            align-items: center;
            margin-bottom: 22px;
        }

        .search-box {
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
        }

        .search-box input,
        .filter-select {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 1px solid rgba(148, 163, 184, .2);
            border-radius: 9px;
            background: #0B1733;
            color: #F8FAFC;
            font-size: 12px;
            outline: none;
        }

        .search-box input {
            padding-left: 38px;
        }

        .search-box input::placeholder {
            color: #64748B;
        }

        .search-box input:focus,
        .filter-select:focus {
            border-color: #8B5CF6;
        }

        .filter-select option {
            background: #111E40;
            color: #F8FAFC;
        }

        .filter-btn,
        .reset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 42px;
            padding: 0 14px;
            border: 0;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: .3s ease;
        }

        .filter-btn {
            background: linear-gradient(135deg, #8B5CF6, #6366F1);
            color: white;
        }

        .reset-btn {
            background: rgba(148, 163, 184, .12);
            color: #CBD5E1;
        }

        .filter-btn:hover,
        .details-btn:hover {
            opacity: .9;
            transform: translateY(-2px);
        }

        .reset-btn:hover {
            background: rgba(148, 163, 184, .2);
            color: white;
        }

        /* Tableau */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .reports-table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
            color: #F8FAFC;
        }

        .reports-table thead th {
            color: #94A3B8;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            padding: 16px 12px;
            text-align: left;
            border-bottom: 1px solid rgba(148, 163, 184, .15);
            white-space: nowrap;
        }

        .reports-table tbody td {
            padding: 17px 12px;
            font-size: 13px;
            border-bottom: 1px solid rgba(148, 163, 184, .08);
            white-space: nowrap;
        }

        .reports-table tbody tr:hover {
            background: rgba(139, 92, 246, .08);
        }

        /* Identifiant */
        .report-id {
            color: #A78BFA;
            font-weight: 700;
        }

        /* Titre */
        .report-title {
            color: #F8FAFC;
            font-weight: 600;
            max-width: 230px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Catégorie */
        .category-badge {
            display: inline-block;
            background: rgba(34, 211, 238, .10);
            color: #22D3EE;
            padding: 6px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
        }

        /* Badges */
        .risk-badge,
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
        }

        .risk-high,
        .status-rejected {
            color: #FCA5A5;
            background: rgba(239, 68, 68, .13);
        }

        .risk-medium,
        .status-pending {
            color: #FCD34D;
            background: rgba(245, 158, 11, .13);
        }

        .risk-low,
        .status-confirmed {
            color: #86EFAC;
            background: rgba(34, 197, 94, .13);
        }

        .status-under-review {
            color: #93C5FD;
            background: rgba(59, 130, 246, .13);
        }

        .status-other {
            color: #CBD5E1;
            background: rgba(148, 163, 184, .13);
        }

        /* Date */
        .report-date {
            color: #94A3B8;
        }

        /* Bouton détails */
        .details-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 13px;
            background: linear-gradient(135deg, #8B5CF6, #6366F1);
            color: #FFFFFF;
            text-decoration: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            transition: .3s ease;
            white-space: nowrap;
        }

        .details-btn:hover {
            color: #FFFFFF;
        }

        /* Aucun résultat */
        .empty-message {
            text-align: center !important;
            padding: 55px 20px !important;
            color: #94A3B8;
        }

        .empty-message i {
            font-size: 35px;
            color: #8B5CF6;
            margin-bottom: 12px;
        }

        .empty-message p {
            margin: 0;
        }

        /* Pagination */
        .pagination-container {
            padding-top: 20px;
        }

        .pagination-container nav {
            display: flex;
            justify-content: center;
        }

        .pagination-container nav div:first-child {
            color: #94A3B8;
            font-size: 12px;
        }

        .pagination-container a,
        .pagination-container span {
            color: #CBD5E1;
        }

        /* Responsive */
        @media (max-width: 1000px) {
            .filters-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .search-box {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 768px) {
            .reports-card {
                padding: 12px;
            }

            .reports-header h2 {
                font-size: 19px;
            }
        }

        @media (max-width: 550px) {
            .filters-form {
                grid-template-columns: 1fr;
            }

            .search-box {
                grid-column: auto;
            }
        }
    </style>
@endpush