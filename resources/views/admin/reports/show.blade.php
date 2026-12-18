@extends('admin.layouts.app')

{{-- Titre de la page --}}
@section('title', 'Détails du signalement')

{{-- Titre affiché dans l’en-tête --}}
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
                <p>{{ $report->title ?: 'Titre non disponible' }}</p>
            </div>

            <div class="info-item full-width">
                <label>Description complète</label>
                <p class="description-text">
                    {{ $report->description ?: 'Aucune description disponible.' }}
                </p>
            </div>

            <div class="info-item">
                <label>Catégorie</label>
                <p>{{ $report->category?->name ?? 'Non classée' }}</p>
            </div>

            <div class="info-item">
                <label>Date de création</label>
                <p>
                    {{ $report->created_at?->format('d/m/Y à H:i') ?? 'Date non disponible' }}
                </p>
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
                        {{ $report->status ?: 'Non défini' }}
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
                <p>{{ $report->user?->name ?? 'Utilisateur inconnu' }}</p>
            </div>

            <div class="info-item">
                <label>Adresse e-mail</label>
                <p>{{ $report->user?->email ?? 'Non disponible' }}</p>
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
                    {{ $report->risk_score ?? 0 }}<small>/255</small>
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
                @elseif($report->risk_level === 'low')
                    <span class="risk-badge risk-low">
                        <i class="fas fa-check-circle"></i>
                        Faible
                    </span>
                @else
                    <span class="risk-badge status-other">
                        Non défini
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

            {{-- URL suspecte --}}
            <div class="info-item">
                <label>
                    <i class="fas fa-link"></i>
                    URL suspecte
                </label>

                @if($report->suspicious_url)
                    <p class="suspicious-value">
                        {{ $report->suspicious_url }}
                    </p>
                @else
                    <p>Aucune URL fournie</p>
                @endif
            </div>

            {{-- Téléphone suspect --}}
            <div class="info-item">
                <label>
                    <i class="fas fa-phone"></i>
                    Téléphone suspect
                </label>

                @if($report->suspicious_phone)
                    <div class="copy-field">
                        <p class="suspicious-value">
                            {{ $report->suspicious_phone }}
                        </p>

                        <button
                            type="button"
                            class="copy-btn"
                            data-copy="{{ $report->suspicious_phone }}"
                            aria-label="Copier le numéro de téléphone"
                        >
                            <i class="fas fa-copy"></i>
                            Copier
                        </button>
                    </div>
                @else
                    <p>Aucun téléphone fourni</p>
                @endif
            </div>

            {{-- E-mail suspect --}}
            <div class="info-item">
                <label>
                    <i class="fas fa-envelope"></i>
                    E-mail suspect
                </label>

                @if($report->suspicious_email)
                    <div class="copy-field">
                        <p class="suspicious-value">
                            {{ $report->suspicious_email }}
                        </p>

                        <button
                            type="button"
                            class="copy-btn"
                            data-copy="{{ $report->suspicious_email }}"
                            aria-label="Copier l'adresse e-mail"
                        >
                            <i class="fas fa-copy"></i>
                            Copier
                        </button>
                    </div>
                @else
                    <p>Aucun e-mail fourni</p>
                @endif
            </div>

        </div>

        {{-- Message de confirmation de copie --}}
        <div id="copy-message" class="copy-message" role="status" aria-live="polite"></div>

    </div>

    {{-- Pièce jointe du signalement --}}
    <div class="details-card">

        <div class="card-heading">
            <i class="fas fa-images"></i>
            <h3>Pièce jointe du signalement</h3>
        </div>

        @if($report->screenshot)

            <div class="screenshot-container">

                <div class="screenshot-preview">
                    <img
                        src="{{ asset('storage/' . $report->screenshot) }}"
                        alt="Capture d'écran du signalement"
                        loading="lazy"
                    >
                </div>

                <div class="screenshot-info">

                    <div class="screenshot-filename">
                        <i class="fas fa-file-image"></i>
                        <span>{{ basename($report->screenshot) }}</span>
                    </div>

                    <a
                        href="{{ asset('storage/' . $report->screenshot) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="screenshot-open-btn"
                    >
                        <i class="fas fa-external-link-alt"></i>
                        Voir l'image en taille réelle
                    </a>

                </div>

            </div>

        @else

            <div class="no-screenshot">
                <i class="fas fa-image"></i>
                <p>Aucune pièce jointe disponible pour ce signalement.</p>
            </div>

        @endif

    </div>

    {{-- Historique des révisions --}}
    <div class="details-card">

        <div class="card-heading">
            <i class="fas fa-history"></i>
            <h3>Historique des révisions</h3>
        </div>

        @if(isset($reviews) && $reviews->isNotEmpty())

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
                                {{ $review->decision ?: 'Décision non définie' }}
                            </span>
                        @endif

                        <span class="review-date">
                            {{ $review->created_at?->format('d/m/Y à H:i') ?? 'Date non disponible' }}
                        </span>

                    </div>

                    <div class="review-comment">
                        <label>Commentaire de l'administration</label>
                        <p>{{ $review->comment ?: 'Aucun commentaire disponible.' }}</p>
                    </div>

                    <small class="review-admin">
                        <i class="fas fa-user-shield"></i>
                        Administrateur :
                        {{ $review->admin?->name ?? 'Non disponible' }}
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

    /* Informations suspectes */
    .suspicious-value {
        color: #22D3EE !important;
        font-weight: 500;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    /* Zone contenant la valeur et le bouton Copier */
    .copy-field {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .copy-field p {
        flex: 1;
        min-width: 0;
    }

    /* Bouton Copier */
    .copy-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 12px;
        border: 1px solid rgba(34, 211, 238, 0.25);
        border-radius: 7px;
        background: rgba(34, 211, 238, 0.10);
        color: #22D3EE;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        white-space: nowrap;
    }

    .copy-btn:hover {
        background: rgba(34, 211, 238, 0.22);
        color: #FFFFFF;
        transform: translateY(-2px);
    }

    .copy-btn:focus-visible {
        outline: 2px solid #22D3EE;
        outline-offset: 3px;
    }

    /* Message de confirmation */
    .copy-message {
        display: none;
        margin-top: 18px;
        padding: 11px 14px;
        border-radius: 8px;
        background: rgba(34, 197, 94, 0.12);
        border: 1px solid rgba(34, 197, 94, 0.25);
        color: #86EFAC;
        font-size: 13px;
    }

    .copy-message.visible {
        display: block;
    }

    .copy-message.error {
        background: rgba(239, 68, 68, 0.12);
        border-color: rgba(239, 68, 68, 0.25);
        color: #FCA5A5;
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

    /* Aperçu de la pièce jointe */
    .screenshot-preview {
        background: rgba(8, 13, 32, 0.45);
        border: 1px solid rgba(148, 163, 184, 0.15);
        border-radius: 12px;
        padding: 15px;
        text-align: center;
    }

    .screenshot-preview img {
        display: block;
        max-width: 100%;
        max-height: 450px;
        margin: auto;
        object-fit: contain;
        border-radius: 8px;
    }

    /* Informations du fichier */
    .screenshot-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 15px;
    }

    .screenshot-filename {
        color: #94A3B8;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .screenshot-filename i {
        color: #A78BFA;
        margin-right: 7px;
    }

    /* Bouton pour ouvrir l'image */
    .screenshot-open-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        background: rgba(139, 92, 246, 0.15);
        border: 1px solid rgba(139, 92, 246, 0.3);
        border-radius: 8px;
        color: #C4B5FD;
        text-decoration: none;
        font-size: 12px;
        transition: 0.3s;
    }

    .screenshot-open-btn:hover {
        background: rgba(139, 92, 246, 0.3);
        color: #FFFFFF;
    }

    /* Absence de pièce jointe */
    .no-screenshot {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 18px;
        background: rgba(8, 13, 32, 0.45);
        border-radius: 10px;
        color: #94A3B8;
        font-size: 13px;
    }

    .no-screenshot p {
        margin: 0;
    }

    .no-screenshot i {
        color: #A78BFA;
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

        .screenshot-info {
            align-items: flex-start;
            flex-direction: column;
        }

        .copy-field {
            align-items: flex-start;
            flex-direction: column;
        }
    }

</style>
@endpush

{{-- Script pour copier les informations suspectes --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const copyButtons = document.querySelectorAll('.copy-btn');
    const copyMessage = document.getElementById('copy-message');

    // Afficher un message après la copie.
    function showCopyMessage(message, isError = false) {
        copyMessage.textContent = message;
        copyMessage.classList.add('visible');
        copyMessage.classList.toggle('error', isError);
    }

    // Copier une valeur dans le presse-papiers.
    async function copyText(text) {

        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
            return;
        }

        // Méthode de secours pour les navigateurs non compatibles.
        const temporaryInput = document.createElement('textarea');

        temporaryInput.value = text;
        temporaryInput.style.position = 'fixed';
        temporaryInput.style.opacity = '0';

        document.body.appendChild(temporaryInput);

        temporaryInput.select();

        const copied = document.execCommand('copy');

        temporaryInput.remove();

        if (!copied) {
            throw new Error('La copie a échoué.');
        }
    }

    // Écouter les clics sur les boutons Copier.
    copyButtons.forEach(function (button) {

        button.addEventListener('click', async function () {

            const value = button.dataset.copy;
            const originalContent = button.innerHTML;

            try {

                await copyText(value);

                button.innerHTML = '<i class="fas fa-check"></i> Copié';

                showCopyMessage('Les informations ont été copiées avec succès.');

                setTimeout(function () {
                    button.innerHTML = originalContent;
                }, 2000);

            } catch (error) {

                showCopyMessage(
                    'Impossible de copier cette information. Veuillez réessayer.',
                    true
                );

            }

        });

    });

});
</script>
@endpush
