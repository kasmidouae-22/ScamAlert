<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un signalement - ScamAlert</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        h1 {
            color: #2563eb;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        button {
            background: #2563eb;
            color: white;
            padding: 13px;
            border: none;
            border-radius: 6px;
            margin-top: 25px;
            width: 100%;
            cursor: pointer;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
        }

        .back {
            display: inline-block;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <a class="back" href="{{ route('reports.index') }}">
        ← Mes signalements
    </a>

    <h1>Créer un signalement</h1>

    <p>
        Signalez une activité suspecte pour aider à protéger
        les autres utilisateurs.
    </p>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reports.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label for="category_id">Catégorie *</label>

        <select name="category_id" id="category_id" required>
            <option value="">Choisir une catégorie</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label for="title">Titre *</label>

        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title') }}"
            maxlength="255"
            required
        >

        <label for="description">Description *</label>

        <textarea
            id="description"
            name="description"
            required
        >{{ old('description') }}</textarea>

        <label for="suspicious_url">URL suspecte</label>

        <input
            type="url"
            id="suspicious_url"
            name="suspicious_url"
            value="{{ old('suspicious_url') }}"
            placeholder="https://example.com"
        >

        <label for="suspicious_phone">Téléphone suspect</label>

        <input
            type="text"
            id="suspicious_phone"
            name="suspicious_phone"
            value="{{ old('suspicious_phone') }}"
        >

        <label for="suspicious_email">Email suspect</label>

        <input
            type="email"
            id="suspicious_email"
            name="suspicious_email"
            value="{{ old('suspicious_email') }}"
        >

        <label for="screenshots">Captures d'écran (Maximum 5)</label>

        <input
            type="file"
            id="screenshots"
            name="screenshots[]"
            accept=".jpg,.jpeg,.png,.webp"
            multiple
        >

        <button type="submit">
            Envoyer le signalement
        </button>

    </form>

</div>

</body>
</html>
