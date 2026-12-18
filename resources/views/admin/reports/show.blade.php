

@extends('admin.layouts.app')

{{-- Titre de la page --}}
@section('title', 'Détails du signalement')

{{-- Titre affiché dans l'en-tête --}}
@section('page-heading')
    Détails du signalement
@endsection

@section('content')

<div class="details-container">

    {{-- En-tête avec le titre et le bouton de retour --}}
    <div class="details-header">
        <div>
            <h2>Détails du signalement #{{ $report->id }}</h2>
            <p>Consultez toutes les informations de ce signalement.</p>
        </div>

        {{-- Retour vers la liste des signalements --}}
        <a href="{{ route('admin.reports.index') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Retour
        </a>
    </div>

    {{-- Informations générales --}}
    <div class="details-card">
        <div class="card-heading">
            <i class="fas fa-file-alt"></i>
            <h3>Informations générales</h3>
        </div>

        <div class="info-grid">

            <div class="info-item full-width">
                <label>Titre du signalement</label>
                <p>{{ $report->title }}</p>
            </div>

            <div class="info-item full-width">
                <label>Description complète</label>
                <p class="description-text">{{ $report->description }}</p>
            </div>

            <div class="info-item">
                <label>Catégorie</label>
                <p>{{ $report->category->name ?? 'Non classée' }}</p>
            </div>

            <div class="info-item">
                <label>Date de création</label>
                <p>{{ $report->created_at->format('d/m/Y à H:i') }}</p>
            </div>

            <div class="info-item">
                <label>Statut</label>

                @if($report->status === 'pending')
                    <span class="status-badge status-pending">En attente</span>
                @elseif($report->status === 'approved')
                    <span class="status-badge status-approved">Approuvé</span>
                @elseif($report->status === 'rejected')
                    <span class="status-badge status-rejected">Rejeté</span>
                @else
                    <span class="status-badge status-other">
                        {{ $report->status }}
                    </span>
                @endif
            </div>

        </div>
    </div>

    {{-- Informations sur l'utilisateur --}}
    <div class="details-card">
        <div class="card-heading">
            <i class="fas fa-user"></i>
            <h3>Informations de l'utilisateur</h3>
        </div>

        <div class="info-grid">

            <div class="info-item">
                <label>Nom complet</label>
                <p>{{ $report->user->name ?? 'Utilisateur inconnu' }}</p>
            </div>

            <div class="info-item">
                <label>Adresse e-mail</label>
                <p>{{ $report->user->email ?? 'Non disponible' }}</p>
            </div>

        </div>
    </div>

    {{-- Analyse du risque --}}
    <div class="details-card">
        <div class="card-heading">
            <i class="fas fa-shield-alt"></i>
            <h3>Analyse du risque</h3>
        </div>

        <div class="risk-grid">

            <div class="risk-box">
                <label>Score de risque</label>
                <div class="risk-score">
                    {{ $report->risk_score }}<small>/255</small>
                </div>
            </div>

            <div class="risk-box">
                <label>Niveau de risque</label>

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
            </div>

        </div>
    </div>

    {{-- Informations suspectes --}}
    <div class="details-card">
        <div class="card-heading">
            <i class="fas fa-search"></i>
            <h3>Informations suspectes</h3>
        </div>

        <div class="info-grid">

            <div class="info-item">
                <label><i class="fas fa-link"></i> URL suspecte</label>
                <p>{{ $report->suspicious_url ?: 'Aucune URL fournie' }}</p>
            </div>

            <div class="info-item">
                <label><i class="fas fa-phone"></i> Téléphone suspect</label>
                <p>{{ $report->suspicious_phone ?: 'Aucun téléphone fourni' }}</p>
            </div>

            <div class="info-item">
                <label><i class="fas fa-envelope"></i> E-mail suspect</label>
                <p>{{ $report->suspicious_email ?: 'Aucun e-mail fourni' }}</p>
            </div>

        </div>
    </div>

    {{-- Capture d'écran du signalement --}}
    <div class="details-card">
        <div class="card-heading">
            <i class="fas fa-image"></i>
            <h3>Capture d'écran</h3>
        </div>

        @if($report->screenshot)
            <div class="screenshot-container">
                <img
                    src="{{ asset('storage/' . $report->screenshot) }}"
                    alt="Capture d'écran du signalement"
                >
            </div>
        @else
            <p class="no-screenshot">
                <i class="fas fa-image"></i>
                Aucune capture d'écran disponible.
            </p>
        @endif
    </div>

    {{-- Historique des révisions --}}
    <div class="details-card">

        <div class="card-heading">
            <i class="fas fa-history"></i>
            <h3>Historique des révisions</h3>
        </div>

        @if(isset($reviews) && $reviews->count() > 0)

            @foreach($reviews as $review)

                <div class="review-item">

                    <div class="review-header">

                        @if($review->decision === 'approved')
                            <span class="status-badge status-approved">
                                <i class="fas fa-check-circle"></i>
                                Approuvé
                            </span>
                        @elseif($review->decision === 'rejected')
                            <span class="status-badge status-rejected">
                                <i class="fas fa-times-circle"></i>
                                Rejeté
                            </span>
                        @else
                            <span class="status-badge status-other">
                                {{ $review->decision }}
                            </span>
                        @endif

                        <span class="review-date">
                            {{ $review->created_at->format('d/m/Y à H:i') }}
                        </span>

                    </div>

                    <div class="review-comment">
                        <label>Commentaire de l'administration</label>
                        <p>{{ $review->comment }}</p>
                    </div>

                    <small class="review-admin">
                        <i class="fas fa-user-shield"></i>
                        Administrateur :
                        {{ $review->admin->name ?? 'Non disponible' }}
                    </small>

                </div>

            @endforeach

        @else

            <p class="no-reviews">
                <i class="fas fa-info-circle"></i>
                Aucune révision effectuée pour ce signalement.
            </p>

        @endif

    </div>

</div>

@endsection

{{-- Styles CSS de la page --}}
@push('styles')
<style>

    /* Conteneur principal */
    .details-container {
        width: 100%;
    }

    /* En-tête */
    .details-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .details-header h2 {
        color: #F8FAFC;
        font-size: 22px;
        margin-bottom: 7px;
    }

    .details-header p {
        color: #94A3B8;
        font-size: 14px;
        margin: 0;
    }

    /* Bouton de retour */
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 11px 17px;
        border-radius: 9px;
        color: #FFFFFF;
        background: linear-gradient(135deg, #8B5CF6, #6366F1);
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: 0.3s;
    }

    .back-btn:hover {
        color: #FFFFFF;
        opacity: 0.85;
        transform: translateY(-2px);
    }

    /* Cartes de contenu */
    .details-card {
        background: #111E40;
        border: 1px solid rgba(148, 163, 184, 0.12);
        border-radius: 15px;
        padding: 23px;
        margin-bottom: 22px;
    }

    /* En-tête des cartes */
    .card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
        padding-bottom: 15px;
        border-bottom: 1px solid rgba(148, 163, 184, 0.12);
    }

    .card-heading i {
        color: #A78BFA;
        font-size: 18px;
    }

    .card-heading h3 {
        color: #F8FAFC;
        font-size: 16px;
        margin: 0;
    }

    /* Organisation des informations */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .info-item {
        min-width: 0;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    .info-item label,
    .risk-box label {
        display: block;
        color: #94A3B8;
        font-size: 12px;
        margin-bottom: 9px;
        font-weight: 600;
    }

    .info-item label i {
        color: #22D3EE;
        margin-right: 5px;
    }

    .info-item p {
        color: #F8FAFC;
        font-size: 14px;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .description-text {
        background: rgba(8, 13, 32, 0.45);
        padding: 16px;
        border-radius: 9px;
        line-height: 1.8;
        white-space: pre-wrap;
    }

    /* Score et niveau de risque */
    .risk-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .risk-box {
        background: rgba(8, 13, 32, 0.45);
        border-radius: 10px;
        padding: 18px;
    }

    .risk-score {
        color: #22D3EE;
        font-size: 30px;
        font-weight: 700;
    }

    .risk-score small {
        color: #94A3B8;
        font-size: 14px;
        font-weight: 400;
    }

    /* Badges de risque et de statut */
    .risk-badge,
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .risk-high,
    .status-rejected {
        color: #FCA5A5;
        background: rgba(239, 68, 68, 0.13);
    }

    .risk-medium,
    .status-pending {
        color: #FCD34D;
        background: rgba(245, 158, 11, 0.13);
    }

    .risk-low,
    .status-approved {
        color: #86EFAC;
        background: rgba(34, 197, 94, 0.13);
    }

    .status-other {
        color: #CBD5E1;
        background: rgba(148, 163, 184, 0.13);
    }

    /* Capture d'écran */
    .screenshot-container img {
        display: block;
        max-width: 100%;
        max-height: 450px;
        object-fit: contain;
        border-radius: 10px;
        border: 1px solid rgba(148, 163, 184, 0.15);
    }

    .no-screenshot {
        color: #94A3B8;
        font-size: 13px;
        margin: 0;
    }

    .no-screenshot i {
        color: #A78BFA;
        margin-right: 8px;
    }

    /* Historique des révisions */
    .review-item {
        background: rgba(8, 13, 32, 0.45);
        border: 1px solid rgba(148, 163, 184, 0.12);
        border-radius: 10px;
        padding: 17px;
        margin-bottom: 15px;
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 15px;
    }

    .review-date {
        color: #94A3B8;
        font-size: 12px;
    }

    .review-comment label {
        display: block;
        color: #94A3B8;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .review-comment p {
        color: #F8FAFC;
        font-size: 14px;
        line-height: 1.7;
        margin: 0 0 14px;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .review-admin {
        color: #94A3B8;
        font-size: 12px;
    }

    .review-admin i {
        color: #A78BFA;
        margin-right: 5px;
    }

    .no-reviews {
        color: #94A3B8;
        font-size: 13px;
        margin: 0;
    }

    .no-reviews i {
        color: #22D3EE;
        margin-right: 7px;
    }

    /* Adaptation aux petits écrans */
    @media (max-width: 768px) {
        .info-grid,
        .risk-grid {
            grid-template-columns: 1fr;
        }

        .details-card {
            padding: 17px;
        }

        .details-header h2 {
            font-size: 19px;
        }
    }

</style>
@endpush
