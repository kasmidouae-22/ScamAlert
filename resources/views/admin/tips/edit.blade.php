
{{-- Utiliser le layout principal de l'administration --}}
@extends('admin.layouts.app')

{{-- Définir le titre de la page --}}
@section('title', 'Modifier un conseil')

{{-- Définir le titre de la barre supérieure --}}
@section('page-heading', 'Modifier un conseil')

{{-- Début du contenu principal --}}
@section('content')

<div class="create-tip-page">

    <!-- En-tête de la page -->
    <div class="create-tip-header">
        <div>
            <h2>Modifier un conseil de sécurité</h2>
            <p>
                Mettre à jour les informations et le contenu
                de ce conseil de prévention.
            </p>
        </div>
    </div>

    <!-- Carte principale du formulaire -->
    <div class="create-tip-card">

        <!-- En-tête de la carte -->
        <div class="create-tip-card-header">

            <div class="create-tip-icon">
                <i class="fas fa-pen-to-square"></i>
            </div>

            <div>
                <h3>Modifier les informations</h3>
                <p>
                    Modifiez les champs nécessaires puis enregistrez.
                </p>
            </div>

        </div>

        <!-- Corps du formulaire -->
        <div class="create-tip-card-body">

            <!-- Formulaire de modification -->
            <form action="{{ route('admin.tips.update', $tip->id) }}" method="POST">

                @csrf
                @method('PUT')

                <!-- Champ du titre -->
                <div class="form-group">

                    <label for="title">
                        Titre du conseil
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $tip->title) }}"
                        placeholder="Saisir le titre du conseil"
                    >

                    <!-- Afficher les erreurs du titre -->
                    @error('title')
                        <p class="form-error">
                            <i class="fas fa-circle-exclamation"></i>
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- Champ de sélection de la catégorie -->
                <div class="form-group">

                    <label for="category_id">
                        Catégorie
                        <span class="required">*</span>
                    </label>

                    <select id="category_id" name="category_id">

                        <option value="">Choisir une catégorie</option>

                        <!-- Afficher les catégories disponibles -->
                        @foreach ($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id', $tip->category_id) == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>

                        @endforeach

                    </select>

                    <!-- Afficher les erreurs de catégorie -->
                    @error('category_id')
                        <p class="form-error">
                            <i class="fas fa-circle-exclamation"></i>
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- Champ du contenu -->
                <div class="form-group">

                    <label for="content">
                        Contenu du conseil
                        <span class="required">*</span>
                    </label>

                    <textarea
                        id="content"
                        name="content"
                        placeholder="Saisir le contenu détaillé du conseil..."
                    >{{ old('content', $tip->content) }}</textarea>

                    <!-- Afficher les erreurs du contenu -->
                    @error('content')
                        <p class="form-error">
                            <i class="fas fa-circle-exclamation"></i>
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- Boutons d'action -->
                <div class="form-actions">

                    <!-- Enregistrer les modifications -->
                    <button type="submit" class="save-tip-btn">
                        <i class="fas fa-check"></i>
                        Enregistrer les modifications
                    </button>

                    <!-- Retourner à la liste des conseils -->
                    <a href="{{ route('admin.tips.index') }}" class="back-tip-btn">
                        <i class="fas fa-arrow-left"></i>
                        Retour
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection

{{-- Ajouter les styles spécifiques à la page de modification --}}
@push('styles')

<style>

/* Personnaliser la page de modification */
.create-tip-page {
    width: 100%;
}

/* Personnaliser l'en-tête */
.create-tip-header {
    margin-bottom: 25px;
}

.create-tip-header h2 {
    color: #F8FAFC;
    font-size: 23px;
    margin: 0 0 8px;
}

.create-tip-header p {
    color: #94A3B8;
    font-size: 14px;
    line-height: 1.6;
    margin: 0;
}

/* Personnaliser la carte du formulaire */
.create-tip-card {
    max-width: 850px;
    background: #111E40;
    border: 1px solid rgba(148, 163, 184, 0.12);
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
}

/* Organiser l'en-tête de la carte */
.create-tip-card-header {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 23px 25px;
    border-bottom: 1px solid rgba(148, 163, 184, 0.12);
}

/* Personnaliser l'icône */
.create-tip-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    background: rgba(34, 211, 238, 0.10);
    color: #22D3EE;
    font-size: 20px;
}

/* Personnaliser le titre de la carte */
.create-tip-card-header h3 {
    color: #F1F5F9;
    font-size: 16px;
    margin: 0 0 6px;
}

/* Personnaliser la description */
.create-tip-card-header p {
    color: #94A3B8;
    font-size: 12px;
    margin: 0;
}

/* Espacer le contenu du formulaire */
.create-tip-card-body {
    padding: 28px 25px;
}

/* Organiser les champs */
.form-group {
    margin-bottom: 23px;
}

/* Personnaliser les étiquettes */
.form-group label {
    display: block;
    color: #E2E8F0;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 10px;
}

/* Indiquer les champs obligatoires */
.required {
    color: #F472B6;
}

/* Personnaliser les champs de saisie */
.form-group input,
.form-group select,
.form-group textarea {
    display: block;
    width: 100%;
    box-sizing: border-box;
    padding: 13px 15px;
    background: #0B1530;
    border: 1px solid #29395F;
    border-radius: 9px;
    color: #F1F5F9;
    font-family: inherit;
    font-size: 13px;
    outline: none;
    transition: 0.25s;
}

/* Personnaliser les textes indicatifs */
.form-group input::placeholder,
.form-group textarea::placeholder {
    color: #64748B;
}

/* Ajouter un effet lorsque le champ est sélectionné */
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #8B5CF6;
    box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.12);
}

/* Personnaliser les options */
.form-group select option {
    background: #111E40;
    color: #F1F5F9;
}

/* Définir la hauteur de la zone de texte */
.form-group textarea {
    min-height: 170px;
    resize: vertical;
    line-height: 1.7;
}

/* Personnaliser les messages d'erreur */
.form-error {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #FDA4AF;
    font-size: 12px;
    margin: 8px 0 0;
}

/* Organiser les boutons */
.form-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 30px;
    padding-top: 22px;
    border-top: 1px solid rgba(148, 163, 184, 0.12);
}

/* Style commun des boutons */
.save-tip-btn,
.back-tip-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 19px;
    border: none;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: 0.3s;
}

/* Bouton d'enregistrement */
.save-tip-btn {
    color: white;
    background: linear-gradient(110deg, #2563EB, #8B5CF6);
}

/* Effet au survol */
.save-tip-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(139, 92, 246, 0.25);
}

/* Bouton de retour */
.back-tip-btn {
    color: #CBD5E1;
    background: rgba(148, 163, 184, 0.10);
    border: 1px solid rgba(148, 163, 184, 0.15);
}

/* Effet au survol du bouton retour */
.back-tip-btn:hover {
    background: rgba(148, 163, 184, 0.18);
    color: white;
}

/* Adapter le formulaire aux petits écrans */
@media (max-width: 650px) {

    .create-tip-card-body {
        padding: 20px 16px;
    }

    .create-tip-card-header {
        padding: 18px 16px;
    }

    .form-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .save-tip-btn,
    .back-tip-btn {
        width: 100%;
        box-sizing: border-box;
    }

}

</style>

@endpush
