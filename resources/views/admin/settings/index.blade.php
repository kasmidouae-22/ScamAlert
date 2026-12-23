
@extends('admin.layouts.app')

@section('title', 'Paramètres')

@section('page-heading', 'Paramètres')

@section('content')

<div class="settings-container">

    <div class="settings-intro">
        <h2>Paramètres de la plateforme</h2>
        <p>Consultez les informations générales et les préférences de ScamAlert.</p>
    </div>

    <div class="settings-grid">

        {{-- Informations générales --}}
        <div class="settings-card">
            <div class="settings-icon purple">
                <i class="fas fa-shield-alt"></i>
            </div>

            <h3>Informations générales</h3>
            <p>Informations principales concernant la plateforme.</p>

            <div class="setting-item">
                <span>Nom de la plateforme</span>
                <strong>ScamAlert</strong>
            </div>

            <div class="setting-item">
                <span>Type de plateforme</span>
                <strong>Prévention des arnaques</strong>
            </div>

            <div class="setting-item">
                <span>Public cible</span>
                <strong>Utilisateurs au Maroc</strong>
            </div>
        </div>

        {{-- Langues --}}
        <div class="settings-card">
            <div class="settings-icon cyan">
                <i class="fas fa-language"></i>
            </div>

            <h3>Langues</h3>
            <p>Langues prévues pour l'interface de ScamAlert.</p>

            <div class="setting-item">
                <span>Français</span>
                <strong class="status-active">Disponible</strong>
            </div>

            <div class="setting-item">
                <span>العربية</span>
                <strong class="status-planned">À intégrer</strong>
            </div>

            <div class="setting-item">
                <span>Darija</span>
                <strong class="status-planned">À intégrer</strong>
            </div>
        </div>

        {{-- Sécurité --}}
        <div class="settings-card">
            <div class="settings-icon pink">
                <i class="fas fa-lock"></i>
            </div>

            <h3>Sécurité</h3>
            <p>Informations relatives à la sécurité de la plateforme.</p>

            <div class="setting-item">
                <span>Protection des données</span>
                <strong>À configurer</strong>
            </div>

            <div class="setting-item">
                <span>Gestion des accès</span>
                <strong>Administration</strong>
            </div>

            <div class="setting-item">
                <span>Validation des signalements</span>
                <strong>Manuelle</strong>
            </div>
        </div>

        {{-- Préférences --}}
        <div class="settings-card">
            <div class="settings-icon green">
                <i class="fas fa-sliders-h"></i>
            </div>

            <h3>Préférences d'affichage</h3>
            <p>Présentation actuelle de l'espace d'administration.</p>

            <div class="setting-item">
                <span>Thème</span>
                <strong>Sombre</strong>
            </div>

            <div class="setting-item">
                <span>Interface</span>
                <strong>Dashboard Admin</strong>
            </div>

            <div class="setting-item">
                <span>Version</span>
                <strong>ScamAlert v1.0</strong>
            </div>
        </div>

    </div>

    <div class="settings-note">
        <i class="fas fa-info-circle"></i>
        <p>
            Cette page présente les paramètres généraux de la plateforme.
            Les options de modification et d'enregistrement seront ajoutées
            dans une prochaine version.
        </p>
    </div>

</div>

@endsection

@push('styles')
<style>
    .settings-container {
        padding: 10px 0;
    }

    .settings-intro {
        margin-bottom: 25px;
    }

    .settings-intro h2 {
        color: var(--text-main);
        font-size: 22px;
        margin-bottom: 8px;
    }

    .settings-intro p {
        color: var(--text-muted);
        font-size: 14px;
    }

    .settings-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .settings-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 15px;
        padding: 24px;
        transition: 0.3s;
    }

    .settings-card:hover {
        background: var(--bg-card-hover);
        transform: translateY(-3px);
    }

    .settings-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        margin-bottom: 17px;
    }

    .settings-icon.purple {
        color: #A78BFA;
        background: rgba(139, 92, 246, 0.15);
    }

    .settings-icon.cyan {
        color: #22D3EE;
        background: rgba(34, 211, 238, 0.15);
    }

    .settings-icon.pink {
        color: #EC4899;
        background: rgba(236, 72, 153, 0.15);
    }

    .settings-icon.green {
        color: #4ADE80;
        background: rgba(74, 222, 128, 0.15);
    }

    .settings-card h3 {
        color: var(--text-main);
        font-size: 17px;
        margin-bottom: 8px;
    }

    .settings-card > p {
        color: var(--text-muted);
        font-size: 13px;
        margin-bottom: 20px;
    }

    .setting-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 13px 0;
        border-top: 1px solid var(--border-color);
        font-size: 13px;
    }

    .setting-item span {
        color: var(--text-muted);
    }

    .setting-item strong {
        color: var(--text-main);
        text-align: right;
        font-size: 12px;
    }

    .setting-item .status-active {
        color: #4ADE80;
    }

    .setting-item .status-planned {
        color: #FBBF24;
    }

    .settings-note {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-top: 22px;
        padding: 16px;
        border-radius: 12px;
        background: rgba(34, 211, 238, 0.07);
        border: 1px solid rgba(34, 211, 238, 0.18);
        color: var(--cyan);
    }

    .settings-note p {
        color: var(--text-muted);
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
    }

    @media (max-width: 768px) {
        .settings-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush
