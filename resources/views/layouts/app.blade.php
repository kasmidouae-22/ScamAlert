<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'ScamAlert')</title>

    {{-- Jeton CSRF pour sécuriser les formulaires Laravel --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Chargement des polices utilisées dans le projet --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">

    {{-- Chargement de Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Chargement des icônes Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    {{-- Chargement du fichier CSS personnalisé de ScamAlert --}}
    @vite('resources/css/app.css')

    {{-- Permet d'ajouter des styles CSS spécifiques à chaque page --}}
    @stack('styles')
</head>

<body>

    {{-- Emplacement réservé à l'en-tête du site --}}
    <div id="siteHeader"></div>

    {{-- Contenu principal de la page --}}
    <main class="container py-4">

        {{-- Affichage d'un message de succès après une action --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Affichage d'un message d'erreur après une action --}}
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- Insertion du contenu spécifique à chaque page --}}
        @yield('content')

    </main>

    {{-- Chargement du JavaScript de Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Permet d'ajouter des scripts JavaScript spécifiques à chaque page --}}
    @stack('scripts')

</body>
</html>
