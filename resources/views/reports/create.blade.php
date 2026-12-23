@extends('layouts.app')

@section('title', 'Nouveau signalement')

@section('content')

    <div class="report-form">

        {{-- En-tête du formulaire --}}
        <div class="form-header">
            <span class="form-badge">SCAMALERT / REPORT</span>

            <h1>Signaler une arnaque</h1>

            <p>
                Partagez les informations concernant une activité suspecte
                afin de contribuer à la protection de la communauté.
            </p>
        </div>

        {{-- Formulaire principal --}}
        <div class="form-card">

            <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                {{-- Informations générales --}}
                <div class="form-section">
                    <h2>
                        <i class="fa-solid fa-circle-info me-2"></i>
                        Informations générales
                    </h2>

                    <p>Décrivez le signalement avec le maximum de détails.</p>

                    <div class="form-group">
                        <label for="category_id">
                            Catégorie <span class="required">*</span>
                        </label>

                        <select name="category_id" id="category_id" class="@error('category_id') is-invalid @enderror"
                            required>

                            <option value="">Choisir une catégorie</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="title">
                            Titre du signalement <span class="required">*</span>
                        </label>

                        <input type="text" name="title" id="title" value="{{ old('title') }}"
                            placeholder="Ex : Faux message bancaire" maxlength="255"
                            class="@error('title') is-invalid @enderror" required>

                        @error('title')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">
                            Description <span class="required">*</span>
                        </label>

                        <textarea name="description" id="description" rows="6"
                            placeholder="Décrivez les faits, le message reçu et les détails de l'arnaque..."
                            class="@error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>

                        @error('description')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-divider"></div>

                {{-- Informations suspectes --}}
                <div class="form-section">
                    <h2>
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>
                        Informations suspectes
                    </h2>

                    <p>Ces informations sont facultatives.</p>

                    <div class="form-group">
                        <label for="suspicious_url">
                            <i class="fa-solid fa-link me-2"></i>
                            URL suspecte
                        </label>

                        <input type="url" name="suspicious_url" id="suspicious_url" maxlength="255"
                            value="{{ old('suspicious_url') }}" placeholder="https://example.com"
                            class="@error('suspicious_url') is-invalid @enderror">

                        @error('suspicious_url')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="suspicious_phone">
                            <i class="fa-solid fa-phone me-2"></i>
                            Numéro de téléphone suspect
                        </label>

                        <input type="text" name="suspicious_phone" id="suspicious_phone" maxlength="30"
                            value="{{ old('suspicious_phone') }}" placeholder="+212 6 XX XX XX XX"
                            class="@error('suspicious_phone') is-invalid @enderror">

                        @error('suspicious_phone')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="suspicious_email">
                            <i class="fa-solid fa-envelope me-2"></i>
                            Adresse e-mail suspecte
                        </label>

                        <input type="email" name="suspicious_email" id="suspicious_email" maxlength="255"
                            value="{{ old('suspicious_email') }}" placeholder="example@email.com"
                            class="@error('suspicious_email') is-invalid @enderror">

                        @error('suspicious_email')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-divider"></div>

                {{-- Captures d'écran --}}
                <div class="form-section">
                    <h2>
                        <i class="fa-solid fa-images me-2"></i>
                        Captures d'écran
                    </h2>

                    <p>Ajoutez des preuves visuelles pour compléter votre signalement.</p>

                    <div class="upload-area">
                        <div class="form-group mb-0">

                            <label for="screenshots">
                                <i class="fa-solid fa-cloud-arrow-up me-2"></i>
                                Sélectionner des images
                            </label>

                            <input type="file" name="screenshots[]" id="screenshots" accept=".jpg,.jpeg,.png,.webp" multiple
                                class="@error('screenshots') is-invalid @enderror @error('screenshots.*') is-invalid @enderror">

                            <span class="form-hint">
                                Maximum 5 images. Formats : JPG, JPEG, PNG et WEBP.
                                Taille maximale : 5 Mo par image.
                            </span>

                            @error('screenshots')
                                <span class="form-error">{{ $message }}</span>
                            @enderror

                            @error('screenshots.*')
                                <span class="form-error">{{ $message }}</span>
                            @enderror

                            <div id="preview"></div>

                        </div>
                    </div>
                </div>

                {{-- Boutons d'action --}}
                <div class="form-actions">

                    <a href="{{ route('reports.index') }}" class="btn">
                        <i class="fa-solid fa-arrow-left me-2"></i>
                        Annuler
                    </a>

                    <button type="submit" class="btn">
                        <i class="fa-solid fa-paper-plane me-2"></i>
                        Envoyer le signalement
                    </button>

                </div>

            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Afficher un aperçu des images sélectionnées.
        const screenshotInput = document.getElementById('screenshots');
        const preview = document.getElementById('preview');

        screenshotInput.addEventListener('change', function () {

            preview.innerHTML = '';

            const files = Array.from(this.files);

            // Vérifier le nombre maximum de fichiers.
            if (files.length > 5) {
                alert('Vous pouvez sélectionner au maximum 5 images.');
                this.value = '';
                return;
            }

            // Vérifier le format et la taille des images.
            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            for (const file of files) {

                if (!allowedTypes.includes(file.type)) {
                    alert('Format invalide. Utilisez JPG, JPEG, PNG ou WEBP.');
                    this.value = '';
                    preview.innerHTML = '';
                    return;
                }

                if (file.size > 5 * 1024 * 1024) {
                    alert('Chaque image ne doit pas dépasser 5 Mo.');
                    this.value = '';
                    preview.innerHTML = '';
                    return;
                }
            }

            // Afficher les aperçus des images.
            files.forEach(file => {

                const image = document.createElement('img');
                const imageUrl = URL.createObjectURL(file);

                image.src = imageUrl;
                image.alt = 'Aperçu de la capture';

                image.onload = function () {
                    URL.revokeObjectURL(imageUrl);
                };

                preview.appendChild(image);
            });
        });
    </script>
@endpush