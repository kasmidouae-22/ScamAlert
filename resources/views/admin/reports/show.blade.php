@extends('admin.layouts.app')

@section('title', 'Détails du signalement')

@section('page-heading')
    Détails du signalement
@endsection

@section('content')

    <div class="details-container">

        {{-- En-tête --}}
        <div class="details-header">
            <div>
                <h2>Détails du signalement #{{ $report->id }}</h2>
                <p>Consultez et gérez toutes les informations de ce signalement.</p>
            </div>

            <a href="{{ route('admin.reports.index') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Retour
            </a>
        </div>

        {{-- Messages de succès et d'erreur --}}
        @if(session('success'))
            <div class="alert-message alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-message alert-error">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-message alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    <strong>Veuillez corriger les erreurs suivantes :</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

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
                    <p class="description-text">{{ $report->description ?: 'Aucune description disponible.' }}</p>
                </div>

                <div class="info-item">
                    <label>Catégorie</label>
                    <p>{{ $report->category?->name ?? 'Non classée' }}</p>
                </div>

                <div class="info-item">
                    <label>Date de création</label>
                    <p>{{ $report->created_at?->format('d/m/Y à H:i') ?? 'Date non disponible' }}</p>
                </div>

                <div class="info-item">
                    <label>Statut actuel</label>

                    @if($report->status === 'pending')
                        <span class="status-badge status-pending">
                            <i class="fas fa-clock"></i> En attente
                        </span>
                    @elseif($report->status === 'under_review')
                        <span class="status-badge status-under-review">
                            <i class="fas fa-search"></i> En cours de révision
                        </span>
                    @elseif($report->status === 'confirmed')
                        <span class="status-badge status-confirmed">
                            <i class="fas fa-check-circle"></i> Confirmé
                        </span>
                    @elseif($report->status === 'rejected')
                        <span class="status-badge status-rejected">
                            <i class="fas fa-times-circle"></i> Rejeté
                        </span>
                    @else
                        <span class="status-badge status-other">
                            {{ $report->status ?: 'Non défini' }}
                        </span>
                    @endif
                </div>

            </div>
        </div>

        {{-- Informations utilisateur --}}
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
                        {{ min(100, max(0, (int) ($report->risk_score ?? 0))) }}<small>/100</small>
                    </div>
                </div>

                <div class="risk-box">
                    <label>Niveau de risque</label>

                    @if($report->risk_level === 'high')
                        <span class="risk-badge risk-high">
                            <i class="fas fa-exclamation-triangle"></i> Élevé
                        </span>
                    @elseif($report->risk_level === 'medium')
                        <span class="risk-badge risk-medium">
                            <i class="fas fa-exclamation-circle"></i> Moyen
                        </span>
                    @elseif($report->risk_level === 'low')
                        <span class="risk-badge risk-low">
                            <i class="fas fa-check-circle"></i> Faible
                        </span>
                    @else
                        <span class="risk-badge status-other">Non défini</span>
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
                    @if($report->suspicious_url)
                        <p class="suspicious-value">{{ $report->suspicious_url }}</p>
                    @else
                        <p>Aucune URL fournie</p>
                    @endif
                </div>

                <div class="info-item">
                    <label><i class="fas fa-phone"></i> Téléphone suspect</label>

                    @if($report->suspicious_phone)
                        <div class="copy-field">
                            <p class="suspicious-value">{{ $report->suspicious_phone }}</p>
                            <button type="button" class="copy-btn" data-copy="{{ $report->suspicious_phone }}">
                                <i class="fas fa-copy"></i> Copier
                            </button>
                        </div>
                    @else
                        <p>Aucun téléphone fourni</p>
                    @endif
                </div>

                <div class="info-item">
                    <label><i class="fas fa-envelope"></i> E-mail suspect</label>

                    @if($report->suspicious_email)
                        <div class="copy-field">
                            <p class="suspicious-value">{{ $report->suspicious_email }}</p>
                            <button type="button" class="copy-btn" data-copy="{{ $report->suspicious_email }}">
                                <i class="fas fa-copy"></i> Copier
                            </button>
                        </div>
                    @else
                        <p>Aucun e-mail fourni</p>
                    @endif
                </div>

            </div>

            <div id="copy-message" class="copy-message" role="status" aria-live="polite"></div>
        </div>

        {{-- Pièces jointes du signalement --}}
        <div class="details-card">
            <div class="card-heading">
                <i class="fas fa-images"></i>
                <h3>Pièces jointes du signalement</h3>
            </div>

            @if($report->screenshots && $report->screenshots->isNotEmpty())

                <div class="screenshots-grid">

                    @foreach($report->screenshots as $screenshot)

                        <div class="screenshot-container">

                            <div class="screenshot-preview">
                                <img src="{{ asset('storage/' . $screenshot->image_path) }}" alt="Capture d'écran du signalement"
                                    loading="lazy">
                            </div>

                            <div class="screenshot-info">

                                <div class="screenshot-filename">
                                    <i class="fas fa-file-image"></i>
                                    {{ basename($screenshot->image_path) }}
                                </div>

                                <a href="{{ asset('storage/' . $screenshot->image_path) }}" target="_blank"
                                    rel="noopener noreferrer" class="screenshot-open-btn">
                                    <i class="fas fa-external-link-alt"></i>
                                    Voir l'image en taille réelle
                                </a>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="no-screenshot">
                    <i class="fas fa-image"></i>
                    <p>Aucune pièce jointe disponible pour ce signalement.</p>
                </div>

            @endif
        </div>

        {{-- Formulaire de validation et de rejet --}}
        <div class="details-card review-form-card">

            <div class="card-heading">
                <i class="fas fa-clipboard-check"></i>
                <h3>Révision du signalement</h3>
            </div>

            <div class="current-status">
                <span>Statut actuel :</span>

                @if($report->status === 'pending')
                    <span class="status-badge status-pending">En attente</span>
                @elseif($report->status === 'under_review')
                    <span class="status-badge status-under-review">En cours de révision</span>
                @elseif($report->status === 'confirmed')
                    <span class="status-badge status-confirmed">Confirmé</span>
                @elseif($report->status === 'rejected')
                    <span class="status-badge status-rejected">Rejeté</span>
                @else
                    <span class="status-badge status-other">
                        {{ $report->status ?: 'Non défini' }}
                    </span>
                @endif
            </div>

            <p class="review-description">
                Examinez les informations du signalement, choisissez une décision
                et ajoutez un commentaire expliquant votre choix.
            </p>

            <form action="{{ route('admin.reports.review', $report) }}" method="POST" id="review-form">
                @csrf

                <div class="form-group">
                    <label for="decision">
                        Décision administrative <span class="required">*</span>
                    </label>

                    <select name="decision" id="decision" class="form-control" required>
                        <option value="">-- Choisir une décision --</option>

                        <option value="confirmed" {{ old('decision') === 'confirmed' ? 'selected' : '' }}>
                            Confirmer le signalement
                        </option>

                        <option value="rejected" {{ old('decision') === 'rejected' ? 'selected' : '' }}>
                            Rejeter le signalement
                        </option>
                    </select>

                    @error('decision')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="comment">
                        Commentaire de révision <span class="required">*</span>
                    </label>

                    <textarea name="comment" id="comment" class="form-control" rows="5" minlength="3" maxlength="2000"
                        placeholder="Expliquez votre décision et ajoutez les observations nécessaires..."
                        required>{{ old('comment') }}</textarea>

                    <div class="textarea-footer">
                        <small>Minimum 3 caractères, maximum 2000 caractères.</small>
                        <small id="char-count">0 / 2000</small>
                    </div>

                    @error('comment')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="review-warning">
                    <i class="fas fa-info-circle"></i>
                    Votre décision et votre commentaire seront enregistrés
                    dans l'historique des révisions avec votre compte administrateur.
                </div>

                <div class="review-actions">

                    <button type="submit" class="review-submit-btn approve-btn" data-decision="confirmed">
                        <i class="fas fa-check-circle"></i>
                        Confirmer
                    </button>

                    <button type="submit" class="review-submit-btn reject-btn" data-decision="rejected">
                        <i class="fas fa-times-circle"></i>
                        Rejeter
                    </button>

                </div>

            </form>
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

                            @if($review->decision === 'confirmed')
                                <span class="status-badge status-confirmed">
                                    <i class="fas fa-check-circle"></i> Confirmé
                                </span>
                            @elseif($review->decision === 'rejected')
                                <span class="status-badge status-rejected">
                                    <i class="fas fa-times-circle"></i> Rejeté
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


{{-- CSS --}}
@push('styles')
    <style>
        .details-container {
            width: 100%;
        }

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
            opacity: .85;
            transform: translateY(-2px);
        }

        .details-card {
            background: #111E40;
            border: 1px solid rgba(148, 163, 184, .12);
            border-radius: 15px;
            padding: 23px;
            margin-bottom: 22px;
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(148, 163, 184, .12);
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
            background: rgba(8, 13, 32, .45);
            padding: 16px;
            border-radius: 9px;
            line-height: 1.8;
            white-space: pre-wrap;
        }

        .suspicious-value {
            color: #22D3EE !important;
            font-weight: 500;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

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

        .copy-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 12px;
            border: 1px solid rgba(34, 211, 238, .25);
            border-radius: 7px;
            background: rgba(34, 211, 238, .10);
            color: #22D3EE;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
            white-space: nowrap;
        }

        .copy-btn:hover {
            background: rgba(34, 211, 238, .22);
            color: #FFFFFF;
            transform: translateY(-2px);
        }

        .copy-btn:focus-visible {
            outline: 2px solid #22D3EE;
            outline-offset: 3px;
        }

        .copy-message {
            display: none;
            margin-top: 18px;
            padding: 11px 14px;
            border-radius: 8px;
            background: rgba(34, 197, 94, .12);
            border: 1px solid rgba(34, 197, 94, .25);
            color: #86EFAC;
            font-size: 13px;
        }

        .copy-message.visible {
            display: block;
        }

        .copy-message.error {
            background: rgba(239, 68, 68, .12);
            border-color: rgba(239, 68, 68, .25);
            color: #FCA5A5;
        }

        .risk-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .risk-box {
            background: rgba(8, 13, 32, .45);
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
            color: #A5B4FC;
            background: rgba(99, 102, 241, .15);
        }

        .status-other {
            color: #CBD5E1;
            background: rgba(148, 163, 184, .13);
        }

        /* Affichage de plusieurs captures d'écran */
        .screenshots-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .screenshot-container {
            min-width: 0;
        }

        .screenshot-preview {
            background: rgba(8, 13, 32, .45);
            border: 1px solid rgba(148, 163, 184, .15);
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

        .screenshot-open-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            background: rgba(139, 92, 246, .15);
            border: 1px solid rgba(139, 92, 246, .3);
            border-radius: 8px;
            color: #C4B5FD;
            text-decoration: none;
            font-size: 12px;
            transition: .3s;
        }

        .screenshot-open-btn:hover {
            background: rgba(139, 92, 246, .3);
            color: #FFFFFF;
        }

        .no-screenshot {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 18px;
            background: rgba(8, 13, 32, .45);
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

        .review-item {
            background: rgba(8, 13, 32, .45);
            border: 1px solid rgba(148, 163, 184, .12);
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

        /* Messages */
        .alert-message {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-message ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        .alert-success {
            background: rgba(34, 197, 94, .12);
            border: 1px solid rgba(34, 197, 94, .25);
            color: #86EFAC;
        }

        .alert-error {
            background: rgba(239, 68, 68, .12);
            border: 1px solid rgba(239, 68, 68, .25);
            color: #FCA5A5;
        }

        /* Formulaire de révision */
        .current-status {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 17px;
            color: #CBD5E1;
            font-size: 13px;
        }

        .review-description {
            color: #94A3B8;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            color: #E2E8F0;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .required {
            color: #F87171;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            color: #F8FAFC;
            background: #0B1733;
            border: 1px solid rgba(148, 163, 184, .22);
            border-radius: 9px;
            outline: none;
            font-size: 13px;
            transition: .2s;
        }

        .form-control:focus {
            border-color: #8B5CF6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, .12);
        }

        .form-control option {
            background: #111E40;
            color: #FFFFFF;
        }

        .form-control::placeholder {
            color: #64748B;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
            line-height: 1.7;
        }

        .textarea-footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 8px;
            color: #94A3B8;
            font-size: 11px;
        }

        .field-error {
            display: block;
            color: #FCA5A5;
            margin-top: 8px;
            font-size: 12px;
        }

        .review-warning {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 15px;
            background: rgba(34, 211, 238, .08);
            border: 1px solid rgba(34, 211, 238, .18);
            border-radius: 9px;
            color: #A5F3FC;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .review-warning i {
            margin-top: 3px;
        }

        .review-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
        }

        .review-submit-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            padding: 12px 22px;
            border: none;
            border-radius: 9px;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .25s;
        }

        .review-submit-btn:hover {
            transform: translateY(-2px);
            opacity: .9;
        }

        .approve-btn {
            background: linear-gradient(135deg, #16A34A, #15803D);
        }

        .reject-btn {
            background: linear-gradient(135deg, #DC2626, #B91C1C);
        }

        @media (max-width: 768px) {

            .info-grid,
            .risk-grid,
            .screenshots-grid {
                grid-template-columns: 1fr;
            }

            .details-card {
                padding: 17px;
            }

            .details-header h2 {
                font-size: 19px;
            }

            .screenshot-info,
            .copy-field {
                align-items: flex-start;
                flex-direction: column;
            }

            .review-actions {
                flex-direction: column;
            }

            .review-submit-btn {
                width: 100%;
            }
        }
    </style>
@endpush


{{-- JavaScript --}}
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Copier les informations suspectes.
            const copyButtons = document.querySelectorAll('.copy-btn');
            const copyMessage = document.getElementById('copy-message');

            function showCopyMessage(message, isError = false) {
                copyMessage.textContent = message;
                copyMessage.classList.add('visible');
                copyMessage.classList.toggle('error', isError);
            }

            async function copyText(text) {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(text);
                    return;
                }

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

            // Compteur de caractères du commentaire.
            const commentInput = document.getElementById('comment');
            const charCount = document.getElementById('char-count');

            function updateCharCount() {
                charCount.textContent = commentInput.value.length + ' / 2000';
            }

            commentInput.addEventListener('input', updateCharCount);
            updateCharCount();

            // Définir la décision selon le bouton choisi.
            const reviewForm = document.getElementById('review-form');
            const decisionSelect = document.getElementById('decision');

            document.querySelectorAll('.review-submit-btn').forEach(function (button) {
                button.addEventListener('click', function () {
                    decisionSelect.value = button.dataset.decision;
                });
            });

            // Confirmation avant l'envoi.
            reviewForm.addEventListener('submit', function (event) {
                const decision = decisionSelect.value;

                if (!decision) {
                    event.preventDefault();
                    alert('Veuillez choisir une décision.');
                    decisionSelect.focus();
                    return;
                }

                const message = decision === 'confirmed'
                    ? 'Voulez-vous vraiment confirmer ce signalement ?'
                    : 'Voulez-vous vraiment rejeter ce signalement ?';

                if (!confirm(message)) {
                    event.preventDefault();
                }
            });

        });
    </script>
@endpush