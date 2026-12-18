
@extends('admin.layouts.app')

@section('title', 'Ajouter une catégorie')
@section('page-heading', 'Ajouter une catégorie')

@section('content')

<div class="category-form-container">

    <div class="form-header">
        <div>
            <h2>Nouvelle catégorie</h2>
            <p>Ajoutez une nouvelle catégorie d'arnaque à ScamAlert.</p>
        </div>

        <a href="{{ route('admin.categories.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i>
            Retour
        </a>
    </div>

    <div class="form-card">

        <div class="form-card-header">
            <div class="form-icon">
                <i class="fas fa-layer-group"></i>
            </div>

            <div>
                <h3>Informations de la catégorie</h3>
                <p>Remplissez les informations ci-dessous.</p>
            </div>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">
                    Nom de la catégorie <span>*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Ex : Phishing, Faux paiement..."
                    class="@error('name') input-error @enderror"
                    required
                >

                @error('name')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    placeholder="Décrivez brièvement cette catégorie..."
                    class="@error('description') input-error @enderror"
                >{{ old('description') }}</textarea>

                @error('description')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-note">
                <i class="fas fa-info-circle"></i>
                Le nom de la catégorie est obligatoire et doit être unique.
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.categories.index') }}" class="btn-cancel">
                    Annuler
                </a>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i>
                    Enregistrer la catégorie
                </button>
            </div>

        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
.category-form-container {
    color: #e5e7eb;
    max-width: 900px;
}

.form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.form-header h2 {
    color: #fff;
    font-size: 21px;
    margin-bottom: 7px;
}

.form-header p {
    color: #9ca3af;
    font-size: 14px;
    margin: 0;
}

.btn-back {
    padding: 11px 15px;
    background: #30364d;
    color: #d1d5db;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.form-card {
    background: #171b2e;
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 14px;
    padding: 27px;
}

.form-card-header {
    display: flex;
    align-items: center;
    gap: 14px;
    padding-bottom: 22px;
    margin-bottom: 25px;
    border-bottom: 1px solid #343a52;
}

.form-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: rgba(99,102,241,.15);
    color: #a5b4fc;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.form-card-header h3 {
    color: #fff;
    font-size: 16px;
    margin-bottom: 5px;
}

.form-card-header p {
    color: #9ca3af;
    font-size: 12px;
    margin: 0;
}

.form-group {
    margin-bottom: 22px;
}

.form-group label {
    display: block;
    color: #e5e7eb;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 9px;
}

.form-group label span {
    color: #f87171;
}

.form-group input,
.form-group textarea {
    width: 100%;
    background: #20253b;
    border: 1px solid #343a52;
    border-radius: 8px;
    padding: 13px 14px;
    color: #fff;
    font-size: 13px;
    outline: none;
    font-family: inherit;
}

.form-group input {
    height: 46px;
}

.form-group textarea {
    resize: vertical;
    min-height: 120px;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #818cf8;
}

.form-group input::placeholder,
.form-group textarea::placeholder {
    color: #777f98;
}

.input-error {
    border-color: #f87171 !important;
}

.error-message {
    display: block;
    color: #fca5a5;
    margin-top: 7px;
    font-size: 12px;
}

.form-note {
    background: rgba(99,102,241,.10);
    color: #a5b4fc;
    padding: 13px 15px;
    border-radius: 8px;
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 25px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    padding-top: 20px;
    border-top: 1px solid #343a52;
}

.btn-cancel,
.btn-submit {
    padding: 12px 18px;
    border-radius: 8px;
    font-size: 13px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
}

.btn-cancel {
    background: #30364d;
    color: #d1d5db;
}

.btn-submit {
    background: #6366f1;
    color: #fff;
    border: none;
}

.btn-submit:hover {
    background: #4f46e5;
}

@media(max-width: 600px) {
    .form-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .form-card {
        padding: 18px;
    }

    .form-actions {
        flex-direction: column;
    }

    .form-actions a,
    .form-actions button {
        width: 100%;
    }
}
</style>
@endpush
