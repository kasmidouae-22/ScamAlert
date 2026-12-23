
@extends('admin.layouts.app')

@section('title', 'Scam Intelligence')

@section('page-heading', 'Scam Intelligence')

@section('content')

<style>
    .intel-page {
        color: #F8FAFC;
    }

    .intel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .intel-header h2 {
        font-size: 25px;
        margin-bottom: 8px;
    }

    .intel-header p {
        color: #94A3B8;
        font-size: 13px;
        line-height: 1.6;
    }

    .intel-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        border-radius: 30px;
        background: rgba(139, 92, 246, .13);
        border: 1px solid rgba(139, 92, 246, .3);
        color: #C4B5FD;
        font-size: 12px;
    }

    .intel-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .intel-card {
        position: relative;
        overflow: hidden;
        background: #111E40;
        border: 1px solid rgba(148, 163, 184, .12);
        border-radius: 16px;
        padding: 22px;
        min-height: 145px;
        transition: .3s ease;
    }

    .intel-card:hover {
        transform: translateY(-4px);
        background: #17264D;
        border-color: rgba(139, 92, 246, .4);
    }

    .intel-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
    }

    .intel-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .icon-purple {
        background: rgba(139, 92, 246, .15);
        color: #A78BFA;
    }

    .icon-cyan {
        background: rgba(34, 211, 238, .13);
        color: #22D3EE;
    }

    .icon-pink {
        background: rgba(236, 72, 153, .13);
        color: #F472B6;
    }

    .icon-green {
        background: rgba(34, 197, 94, .13);
        color: #4ADE80;
    }

    .intel-card h3 {
        font-size: 27px;
        margin-bottom: 5px;
    }

    .intel-card p {
        font-size: 12px;
        color: #94A3B8;
    }

    .intel-section {
        background: #111E40;
        border: 1px solid rgba(148, 163, 184, .12);
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 25px;
    }

    .intel-section-header {
        padding: 22px 24px;
        border-bottom: 1px solid rgba(148, 163, 184, .12);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .intel-section-header h3 {
        font-size: 17px;
        margin-bottom: 5px;
    }

    .intel-section-header p {
        color: #94A3B8;
        font-size: 12px;
    }

    .results-count {
        padding: 7px 12px;
        border-radius: 20px;
        background: rgba(34, 211, 238, .1);
        color: #22D3EE;
        font-size: 12px;
    }

    .intel-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .intel-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .intel-table th {
        text-align: left;
        padding: 16px 20px;
        color: #94A3B8;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .7px;
        background: rgba(8, 13, 32, .3);
        white-space: nowrap;
    }

    .intel-table td {
        padding: 18px 20px;
        border-top: 1px solid rgba(148, 163, 184, .09);
        font-size: 13px;
        vertical-align: middle;
    }

    .intel-table tbody tr:hover {
        background: rgba(139, 92, 246, .05);
    }

    .report-id {
        color: #A78BFA;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .report-title {
        color: #F8FAFC;
        font-weight: 600;
        max-width: 220px;
        line-height: 1.5;
    }

    .report-meta {
        color: #94A3B8;
        font-size: 11px;
        margin-top: 5px;
    }

    .reason-list {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .reason-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        width: fit-content;
        padding: 6px 9px;
        border-radius: 7px;
        font-size: 11px;
        background: rgba(139, 92, 246, .13);
        color: #C4B5FD;
        white-space: nowrap;
    }

    .similarity-value {
        color: #22D3EE;
        font-weight: 700;
        font-size: 16px;
    }

    .similarity-label {
        color: #94A3B8;
        font-size: 10px;
        margin-top: 4px;
    }

    .view-report {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 12px;
        border-radius: 8px;
        background: rgba(34, 211, 238, .1);
        color: #22D3EE;
        font-size: 11px;
        transition: .3s;
        white-space: nowrap;
    }

    .view-report:hover {
        background: #0891B2;
        color: white;
    }

    .empty-state {
        padding: 65px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 75px;
        height: 75px;
        margin: 0 auto 20px;
        border-radius: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(34, 211, 238, .1);
        color: #22D3EE;
        font-size: 30px;
    }

    .empty-state h3 {
        font-size: 18px;
        margin-bottom: 9px;
    }

    .empty-state p {
        color: #94A3B8;
        font-size: 13px;
        line-height: 1.7;
        max-width: 480px;
        margin: auto;
    }

    .intel-info {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 19px;
        border-radius: 13px;
        background: rgba(34, 211, 238, .06);
        border: 1px solid rgba(34, 211, 238, .16);
    }

    .intel-info i {
        color: #22D3EE;
        font-size: 19px;
        margin-top: 2px;
    }

    .intel-info h4 {
        font-size: 13px;
        margin-bottom: 6px;
    }

    .intel-info p {
        font-size: 12px;
        color: #94A3B8;
        line-height: 1.7;
    }

    @media (max-width: 1100px) {
        .intel-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 550px) {
        .intel-stats {
            grid-template-columns: 1fr;
        }

        .intel-header h2 {
            font-size: 21px;
        }

        .intel-card {
            min-height: 125px;
        }

        .intel-section-header {
            padding: 18px;
        }
    }
</style>

<div class="intel-page">

    <!-- PAGE HEADER -->
    <div class="intel-header">
        <div>
            <h2>
                <i class="fas fa-brain" style="color:#A78BFA;"></i>
                Centre d'intelligence des arnaques
            </h2>

            <p>
                Détection automatique des signalements similaires
                et identification des indicateurs suspects.
            </p>
        </div>

        <div class="intel-label">
            <i class="fas fa-microchip"></i>
            Analyse automatique
        </div>
    </div>

    <!-- STATISTIQUES -->
    <div class="intel-stats">

        <div class="intel-card">
            <div class="intel-card-top">
                <div class="intel-icon icon-purple">
                    <i class="fas fa-file-alt"></i>
                </div>
                <i class="fas fa-chart-line" style="color:#A78BFA;"></i>
            </div>

            <h3>{{ $totalReports }}</h3>
            <p>Total des signalements</p>
        </div>

        <div class="intel-card">
            <div class="intel-card-top">
                <div class="intel-icon icon-cyan">
                    <i class="fas fa-copy"></i>
                </div>
                <i class="fas fa-arrow-trend-up" style="color:#22D3EE;"></i>
            </div>

            <h3>{{ $reportsWithMatches }}</h3>
            <p>Signalements concernés par des correspondances</p>
        </div>

        <div class="intel-card">
            <div class="intel-card-top">
                <div class="intel-icon icon-pink">
                    <i class="fas fa-fingerprint"></i>
                </div>
                <i class="fas fa-link" style="color:#F472B6;"></i>
            </div>

            <h3>{{ $exactMatches }}</h3>
            <p>Correspondances sur les indicateurs exacts</p>
        </div>

        <div class="intel-card">
            <div class="intel-card-top">
                <div class="intel-icon icon-green">
                    <i class="fas fa-align-left"></i>
                </div>
                <i class="fas fa-spell-check" style="color:#4ADE80;"></i>
            </div>

            <h3>{{ $textMatches }}</h3>
            <p>Correspondances textuelles</p>
        </div>

    </div>

    <!-- RESULTATS -->
    <div class="intel-section">

        <div class="intel-section-header">
            <div>
                <h3>
                    <i class="fas fa-magnifying-glass-chart"
                       style="color:#22D3EE; margin-right:8px;"></i>
                    Résultats de l'analyse
                </h3>

                <p>
                    Signalements présentant des éléments communs.
                </p>
            </div>

            <span class="results-count">
                {{ $matches->count() }} correspondance(s)
            </span>
        </div>

        @if($matches->isNotEmpty())

            <div class="intel-table-wrapper">

                <table class="intel-table">

                    <thead>
                        <tr>
                            <th>Signalement principal</th>
                            <th>Signalement similaire</th>
                            <th>Raisons détectées</th>
                            <th>Similarité textuelle</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($matches as $match)

                            <tr>

                                <!-- PREMIER SIGNALEMENT -->
                                <td>
                                    <div class="report-id">
                                        #{{ $match['report']->id }}
                                    </div>

                                    <div class="report-title">
                                        {{ $match['report']->title }}
                                    </div>

                                    <div class="report-meta">
                                        {{ $match['report']->user->name ?? 'Utilisateur inconnu' }}
                                    </div>
                                </td>

                                <!-- SIGNALEMENT SIMILAIRE -->
                                <td>
                                    <div class="report-id">
                                        #{{ $match['similar_report']->id }}
                                    </div>

                                    <div class="report-title">
                                        {{ $match['similar_report']->title }}
                                    </div>

                                    <div class="report-meta">
                                        {{ $match['similar_report']->user->name ?? 'Utilisateur inconnu' }}
                                    </div>
                                </td>

                                <!-- RAISONS -->
                                <td>
                                    <div class="reason-list">

                                        @foreach($match['reasons'] as $reason)

                                            <span class="reason-badge">

                                                @if($reason === 'Même URL suspecte')
                                                    <i class="fas fa-link"></i>
                                                @elseif($reason === 'Même numéro de téléphone')
                                                    <i class="fas fa-phone"></i>
                                                @elseif($reason === 'Même adresse e-mail')
                                                    <i class="fas fa-envelope"></i>
                                                @else
                                                    <i class="fas fa-align-left"></i>
                                                @endif

                                                {{ $reason }}

                                            </span>

                                        @endforeach

                                    </div>
                                </td>

                                <!-- SIMILARITE -->
                                <td>
                                    <div class="similarity-value">
                                        {{ $match['similarity'] }}%
                                    </div>

                                    <div class="similarity-label">
                                        Similarité textuelle
                                    </div>
                                </td>

                                <!-- ACTIONS -->
                                <td>
                                    <div style="display:flex; flex-direction:column; gap:7px;">

                                        <a href="{{ route('admin.reports.show', $match['report']->id) }}"
                                           class="view-report">
                                            <i class="fas fa-eye"></i>
                                            Voir principal
                                        </a>

                                        <a href="{{ route('admin.reports.show', $match['similar_report']->id) }}"
                                           class="view-report">
                                            <i class="fas fa-eye"></i>
                                            Voir similaire
                                        </a>

                                    </div>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <!-- EMPTY STATE -->
            <div class="empty-state">

                <div class="empty-icon">
                    <i class="fas fa-shield-halved"></i>
                </div>

                <h3>Aucune correspondance détectée</h3>

                <p>
                    Le système n'a pas encore trouvé de signalements similaires.
                    Les résultats apparaîtront lorsqu'il détectera des URL,
                    numéros de téléphone, adresses e-mail ou descriptions communes.
                </p>

            </div>

        @endif

    </div>

    <!-- INFORMATION -->
    <div class="intel-info">

        <i class="fas fa-circle-info"></i>

        <div>
            <h4>À propos du système Scam Intelligence</h4>

            <p>
                Le système compare les URL, numéros de téléphone,
                adresses e-mail et contenus textuels des signalements
                afin d'identifier des correspondances potentielles.
                Ces résultats constituent une aide à l'analyse :
                la décision finale reste sous la responsabilité de l'administrateur.
            </p>
        </div>

    </div>

</div>

@endsection
