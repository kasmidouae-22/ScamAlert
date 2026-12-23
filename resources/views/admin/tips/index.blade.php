
{{-- Utiliser le layout principal de l'administration --}}
@extends('admin.layouts.app')

{{-- Définir le titre de la page --}}
@section('title', 'Gestion des conseils')

{{-- Définir le titre affiché dans la barre supérieure --}}
@section('page-heading', 'Gestion des conseils')

{{-- Début du contenu principal --}}
@section('content')

    <!-- Conteneur principal de la gestion des conseils -->
    <div class="tips-page">

        <!-- Présentation de la page -->
        <div class="tips-header">

            <div>
                <h2>Conseils de sécurité</h2>

                <p>
                    Consulter et gérer les conseils de prévention
                    contre les arnaques numériques.
                </p>
            </div>

            <!-- Bouton pour ajouter un nouveau conseil -->
            <a href="{{ route('admin.tips.create') }}" class="tips-add-btn">
                <i class="fas fa-plus"></i>
                Ajouter un conseil
            </a>

        </div>

        <!-- Afficher le message de succès après une opération -->
        @if (session('success'))
            <div class="tips-success">
                <i class="fas fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Carte contenant le tableau des conseils -->
        <div class="tips-card">

            <!-- En-tête de la carte -->
            <div class="tips-card-header">
                <div>
                    <h3>Liste des conseils</h3>
                    <p>Gérer les conseils de prévention disponibles.</p>
                </div>

                <div class="tips-card-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>
            </div>

            <!-- Conteneur du tableau avec défilement horizontal -->
            <div class="tips-table-wrapper">

                <table class="tips-table">

                    <!-- En-tête du tableau -->
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Catégorie</th>
                            <th>Contenu</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <!-- Corps du tableau -->
                    <tbody>

                        <!-- Parcourir les conseils reçus depuis le contrôleur -->
                        @forelse ($tips as $tip)

                            <tr>

                                <!-- Afficher le titre -->
                                <td class="tips-title">
                                    {{ $tip->title }}
                                </td>

                                <!-- Afficher la catégorie -->
                                <td>
                                    <span class="tips-category">
                                        {{ $tip->category?->name ?? 'Non classé' }}
                                    </span>
                                </td>

                                <!-- Afficher le contenu -->
                                <td class="tips-content">
                                    {{ $tip->content }}
                                </td>

                                <!-- Actions de modification et de suppression -->
                                <td>
                                    <div class="tips-actions">

                                        <!-- Modifier le conseil -->
                                        <a href="{{ route('admin.tips.edit', $tip->id) }}"
                                           class="tips-edit">

                                            <i class="fas fa-pen"></i>
                                            Modifier

                                        </a>

                                        <!-- Formulaire de suppression -->
                                        <form action="{{ route('admin.tips.destroy', $tip->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Voulez-vous vraiment supprimer ce conseil ?')">

                                            @csrf
                                            @method('DELETE')

                                            <!-- Bouton Supprimer -->
                                            <button type="submit" class="tips-delete">
                                                <i class="fas fa-trash"></i>
                                                Supprimer
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        <!-- Afficher un message si aucun conseil n'existe -->
                        @empty

                            <tr>
                                <td colspan="4" class="tips-empty">
                                    <i class="fas fa-inbox"></i>

                                    <p>Aucun conseil disponible pour le moment.</p>

                                    <span>
                                        Commencez par ajouter votre premier conseil.
                                    </span>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection

{{-- Ajouter les styles spécifiques à cette page --}}
@push('styles')

<style>

/* Personnaliser la page de gestion des conseils */
.tips-page {
    width: 100%;
}

/* Organiser l'en-tête de la page */
.tips-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

/* Personnaliser le titre */
.tips-header h2 {
    color: #F8FAFC;
    font-size: 23px;
    margin: 0 0 8px;
}

/* Personnaliser la description */
.tips-header p {
    color: #94A3B8;
    font-size: 14px;
    margin: 0;
    line-height: 1.6;
}

/* Personnaliser le bouton d'ajout */
.tips-add-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 18px;
    border-radius: 10px;
    background: linear-gradient(110deg, #2563EB, #8B5CF6);
    color: white;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
}

/* Ajouter un effet au survol du bouton */
.tips-add-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(139, 92, 246, 0.3);
    color: white;
}

/* Personnaliser le message de succès */
.tips-success {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 17px;
    margin-bottom: 20px;
    background: rgba(16, 185, 129, 0.10);
    border: 1px solid rgba(16, 185, 129, 0.25);
    border-radius: 10px;
    color: #6EE7B7;
    font-size: 13px;
}

/* Personnaliser la carte principale */
.tips-card {
    background: #111E40;
    border: 1px solid rgba(148, 163, 184, 0.12);
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
}

/* Organiser l'en-tête de la carte */
.tips-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 24px;
    border-bottom: 1px solid rgba(148, 163, 184, 0.12);
}

/* Personnaliser le titre de la carte */
.tips-card-header h3 {
    color: #F1F5F9;
    font-size: 16px;
    margin: 0 0 6px;
}

/* Personnaliser le sous-titre */
.tips-card-header p {
    color: #94A3B8;
    font-size: 12px;
    margin: 0;
}

/* Créer une icône décorative */
.tips-card-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: rgba(34, 211, 238, 0.10);
    color: #22D3EE;
    font-size: 18px;
}

/* Permettre le défilement horizontal du tableau */
.tips-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

/* Personnaliser le tableau */
.tips-table {
    width: 100%;
    min-width: 700px;
    border-collapse: collapse;
}

/* Personnaliser les cellules */
.tips-table th,
.tips-table td {
    padding: 17px 20px;
    text-align: left;
    border-bottom: 1px solid rgba(148, 163, 184, 0.10);
    vertical-align: middle;
}

/* Personnaliser l'en-tête du tableau */
.tips-table th {
    color: #A5B4FC;
    background: rgba(139, 92, 246, 0.08);
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

/* Personnaliser les données */
.tips-table td {
    color: #CBD5E1;
    font-size: 13px;
}

/* Ajouter un effet au survol des lignes */
.tips-table tbody tr {
    transition: background 0.2s;
}

.tips-table tbody tr:hover {
    background: rgba(139, 92, 246, 0.06);
}

/* Mettre en évidence le titre du conseil */
.tips-title {
    color: #F1F5F9 !important;
    font-weight: 600;
}

/* Personnaliser l'étiquette de catégorie */
.tips-category {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 7px;
    background: rgba(34, 211, 238, 0.10);
    color: #67E8F9;
    font-size: 11px;
}

/* Limiter la largeur du contenu affiché */
.tips-content {
    max-width: 280px;
    line-height: 1.6;
}

/* Organiser les boutons d'action */
.tips-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

/* Personnaliser les liens et boutons d'action */
.tips-edit,
.tips-delete {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 10px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: 0.2s;
}

/* Personnaliser le bouton Modifier */
.tips-edit {
    color: #93C5FD;
    background: rgba(59, 130, 246, 0.10);
}

/* Ajouter un effet au survol de Modifier */
.tips-edit:hover {
    background: rgba(59, 130, 246, 0.20);
    color: #BFDBFE;
}

/* Personnaliser le bouton Supprimer */
.tips-delete {
    color: #FDA4AF;
    background: rgba(244, 63, 94, 0.10);
    border: none;
}

/* Ajouter un effet au survol de Supprimer */
.tips-delete:hover {
    background: rgba(244, 63, 94, 0.20);
}

/* Personnaliser le message lorsqu'aucun conseil n'existe */
.tips-empty {
    text-align: center !important;
    padding: 55px 20px !important;
    color: #94A3B8 !important;
}

/* Personnaliser l'icône du message vide */
.tips-empty i {
    display: block;
    color: #64748B;
    font-size: 35px;
    margin-bottom: 15px;
}

/* Personnaliser le texte du message vide */
.tips-empty p {
    color: #CBD5E1;
    font-size: 14px;
    margin: 0 0 7px;
}

/* Personnaliser le texte secondaire */
.tips-empty span {
    color: #64748B;
    font-size: 12px;
}

/* Adapter la page aux petits écrans */
@media (max-width: 650px) {

    .tips-header {
        align-items: stretch;
        flex-direction: column;
    }

    .tips-add-btn {
        width: 100%;
        box-sizing: border-box;
    }

    .tips-card-header {
        padding: 17px;
    }

    .tips-table th,
    .tips-table td {
        padding: 13px;
    }

}

</style>

@endpush
