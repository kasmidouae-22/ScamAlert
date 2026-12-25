<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScamAlert | Ensemble contre les arnaques en ligne</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --bg: #030b19;
            --bg-light: #071528;
            --card: #0a1a2e;
            --cyan: #12d9f5;
            --blue: #0789e8;
            --text: #f1f7ff;
            --muted: #a5b5c9;
            --border: rgba(67, 192, 255, .15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: min(1140px, 90%);
            margin: auto;
        }

        /* NAVBAR */

        .navbar {
            height: 82px;
            background: rgba(3, 11, 25, .95);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(15px);
        }

        .nav-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 23px;
            font-weight: 800;
        }

        .logo i {
            color: var(--cyan);
            font-size: 29px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--cyan);
        }

        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            padding: 12px 21px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(120deg, var(--cyan), #079be9);
            color: #03111e;
            border: 1px solid var(--cyan);
            box-shadow: 0 5px 22px rgba(18, 217, 245, .12);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px rgba(18, 217, 245, .28);
        }

        .btn-outline {
            border: 1px solid var(--cyan);
            color: var(--cyan);
            background: transparent;
        }

        .btn-outline:hover {
            background: rgba(18, 217, 245, .1);
            transform: translateY(-3px);
        }

        /* BOUTON DECONNEXION */

        .logout-form {
            display: inline-flex;
            margin: 0;
        }

        .logout-link {
            background: transparent;
            border: 1px solid rgba(255, 90, 90, .5);
            color: #ff7777;
            padding: 9px 13px;
            border-radius: 7px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
            white-space: nowrap;
        }

        .logout-link:hover {
            background: rgba(255, 90, 90, .12);
            border-color: #ff7777;
            transform: translateY(-2px);
        }

        .mobile-menu {
            display: none;
            color: var(--cyan);
            font-size: 23px;
            background: none;
            border: none;
            cursor: pointer;
        }

        /* HERO */

        .hero {
            padding: 85px 0 65px;
            overflow: hidden;
            position: relative;
            background:
                radial-gradient(ellipse at 75% 45%, rgba(0, 133, 255, .13), transparent 38%),
                linear-gradient(180deg, #030b19, #041124);
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 55px;
        }

        .hero-label {
            color: var(--cyan);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 22px;
        }

        .hero-label::before {
            content: "";
            width: 25px;
            height: 2px;
            background: var(--cyan);
        }

        .hero h1 {
            font-size: clamp(37px, 4.4vw, 57px);
            line-height: 1.2;
            font-weight: 800;
            margin-bottom: 24px;
        }

        .hero h1 span {
            color: var(--cyan);
        }

        .hero-description {
            color: var(--muted);
            font-size: 15px;
            max-width: 480px;
            line-height: 1.9;
            margin-bottom: 30px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        .hero-trust {
            margin-top: 29px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--cyan);
            font-size: 12px;
        }

        .hero-visual {
            min-height: 390px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .shield-circle {
            width: 300px;
            height: 300px;
            border: 1px solid rgba(18, 217, 245, .25);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            box-shadow:
                0 0 45px rgba(0, 160, 255, .12),
                inset 0 0 40px rgba(0, 160, 255, .08);
        }

        .shield-circle::before,
        .shield-circle::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(18, 217, 245, .13);
            border-radius: 50%;
        }

        .shield-circle::before {
            inset: -25px;
        }

        .shield-circle::after {
            inset: -52px;
        }

        .main-shield {
            width: 180px;
            height: 210px;
            background: linear-gradient(145deg, #087cb5, #052b54);
            clip-path: polygon(50% 0%, 95% 19%, 90% 68%, 75% 87%, 50% 100%, 25% 87%, 10% 68%, 5% 19%);
            display: flex;
            justify-content: center;
            align-items: center;
            filter: drop-shadow(0 0 20px var(--cyan));
        }

        .main-shield i {
            color: var(--cyan);
            font-size: 75px;
            text-shadow: 0 0 25px var(--cyan);
        }

        .orbit-icon {
            position: absolute;
            width: 55px;
            height: 55px;
            border: 1px solid rgba(18, 217, 245, .4);
            background: #081b31;
            color: var(--cyan);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            font-size: 21px;
            box-shadow: 0 0 22px rgba(0, 170, 255, .1);
        }

        .orbit-one {
            top: 5%;
            left: 8%;
        }

        .orbit-two {
            top: 15%;
            right: 5%;
        }

        .orbit-three {
            bottom: 12%;
            left: 4%;
        }

        .orbit-four {
            bottom: 8%;
            right: 8%;
        }

        /* SECTIONS */

        .section {
            padding: 65px 0;
        }

        .section-heading {
            margin-bottom: 32px;
        }

        .section-heading h2 {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
        }

        .section-heading span {
            color: var(--cyan);
        }

        /* FEATURES */

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .feature-card {
            background: linear-gradient(145deg, #0a1c32, #071426);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 27px;
            transition: .3s;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            border-color: rgba(18, 217, 245, .55);
            box-shadow: 0 12px 35px rgba(0, 150, 255, .09);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 13px;
            background: rgba(18, 217, 245, .1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--cyan);
            font-size: 22px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* HOW IT WORKS */

        .steps-section {
            background: #061326;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .step-card {
            text-align: center;
            padding: 28px 20px;
            background: rgba(10, 28, 49, .65);
            border: 1px solid var(--border);
            border-radius: 14px;
        }

        .step-number {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(18, 217, 245, .12);
            border: 1px solid var(--cyan);
            color: var(--cyan);
            font-weight: 800;
            font-size: 18px;
        }

        .step-card h3 {
            font-size: 15px;
            margin-bottom: 10px;
        }

        .step-card p {
            color: var(--muted);
            font-size: 13px;
        }

        /* SCAM CATEGORIES */

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
        }

        .category-card {
            padding: 22px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 13px;
            transition: .3s;
        }

        .category-card:hover {
            border-color: var(--cyan);
            transform: translateY(-5px);
        }

        .category-card i {
            font-size: 24px;
            color: var(--cyan);
            margin-bottom: 17px;
        }

        .category-card h3 {
            font-size: 14px;
            margin-bottom: 10px;
        }

        .category-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            min-height: 65px;
        }

        .category-link {
            color: var(--cyan);
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
            margin-top: 15px;
        }

        /* SECURITY TIPS */

        .tips-box {
            display: grid;
            grid-template-columns: .8fr 1.2fr;
            gap: 45px;
            align-items: center;
            padding: 40px;
            background: linear-gradient(120deg, #0a2038, #071426);
            border: 1px solid var(--border);
            border-radius: 18px;
        }

        .tips-intro h2 {
            font-size: 27px;
            margin-bottom: 15px;
        }

        .tips-intro p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 23px;
        }

        .tips-list {
            display: grid;
            gap: 18px;
        }

        .tip-item {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            color: var(--muted);
            font-size: 13px;
        }

        .tip-item i {
            color: var(--cyan);
            font-size: 17px;
            margin-top: 2px;
        }

        /* CTA */

        .cta {
            text-align: center;
            padding: 65px 25px;
            background: radial-gradient(ellipse at center, rgba(0, 155, 255, .14), transparent 65%);
        }

        .cta h2 {
            font-size: 30px;
            margin-bottom: 14px;
        }

        .cta h2 span {
            color: var(--cyan);
        }

        .cta p {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 25px;
        }

        /* FOOTER */

        .footer {
            background: #020916;
            border-top: 1px solid var(--border);
            padding: 55px 0 20px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.3fr 1fr 1fr 1fr;
            gap: 35px;
            margin-bottom: 40px;
        }

        .footer-about p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 17px;
            max-width: 260px;
        }

        .footer-column h3 {
            font-size: 14px;
            margin-bottom: 19px;
        }

        .footer-column a,
        .footer-column p {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 11px;
            transition: .3s;
        }

        .footer-column a:hover {
            color: var(--cyan);
        }

        .social-links {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        .social-links a {
            width: 34px;
            height: 34px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background: #0d2035;
            color: var(--cyan);
        }

        .copyright {
            border-top: 1px solid var(--border);
            text-align: center;
            padding-top: 20px;
            color: #8395aa;
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .nav-links {
                gap: 13px;
            }

            .nav-links a {
                font-size: 11px;
            }

            .hero-content {
                gap: 20px;
            }

            .categories-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .navbar {
                height: 70px;
            }

            .mobile-menu {
                display: block;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                right: 0;
                padding: 22px 5%;
                background: #061326;
                border-bottom: 1px solid var(--border);
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }

            .nav-links.show {
                display: flex;
            }

            .nav-buttons {
                display: none;
            }

            .logout-form {
                width: 100%;
            }

            .logout-link {
                width: 100%;
                text-align: left;
            }

            .hero {
                padding: 60px 0 35px;
            }

            .hero-content {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 38px;
            }

            .hero-visual {
                min-height: 320px;
            }

            .shield-circle {
                width: 220px;
                height: 220px;
            }

            .main-shield {
                width: 135px;
                height: 160px;
            }

            .main-shield i {
                font-size: 55px;
            }

            .features-grid,
            .steps-grid,
            .categories-grid,
            .tips-box,
            .footer-grid {
                grid-template-columns: 1fr;
            }

            .tips-box {
                padding: 25px;
                gap: 25px;
            }

            .section {
                padding: 45px 0;
            }

            .cta h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container nav-content">

            <a href="{{ route('home') }}" class="logo">
                <i class="fa-solid fa-shield-halved"></i>
                <span>ScamAlert</span>
            </a>

            <nav class="nav-links" id="navLinks">
                <a href="#accueil" class="active">Accueil</a>
                <a href="#apropos">À propos</a>
                <a href="#categories">Arnaques</a>
                <a href="#conseils">Conseils</a>
                <a href="#contact">Contact</a>

                @auth
                    <form action="{{ route('logout') }}" method="POST" class="logout-form">
                        @csrf
                        <button type="submit" class="logout-link">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            Déconnexion
                        </button>
                    </form>
                @endauth
            </nav>

            <div class="nav-buttons">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline">
                        Se connecter
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-primary">
                        S'inscrire
                    </a>
                @else
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">
                            <i class="fa-solid fa-gauge-high"></i>
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('reports.index') }}" class="btn btn-outline">
                            <i class="fa-solid fa-user"></i>
                            Mon espace
                        </a>
                    @endif
                @endguest
            </div>

            <button class="mobile-menu" id="menuButton" aria-label="Ouvrir le menu">
                <i class="fa-solid fa-bars"></i>
            </button>

        </div>
    </header>


    <!-- HERO -->
    <section class="hero" id="accueil">
        <div class="container hero-content">

            <div class="hero-text">

                <div class="hero-label">
                    Plateforme de prévention numérique
                </div>

                <h1>
                    Ensemble contre
                    <span>les arnaques en ligne</span>
                </h1>

                <p class="hero-description">
                    Signalez les tentatives de fraude, partagez vos expériences
                    et contribuez à protéger la communauté contre les
                    escroqueries sur Internet.
                </p>

                <div class="hero-actions">

                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                                <i class="fa-solid fa-gauge-high"></i>
                                Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('reports.create') }}" class="btn btn-primary">
                                <i class="fa-solid fa-paper-plane"></i>
                                Signaler une arnaque
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i class="fa-solid fa-paper-plane"></i>
                            Signaler une arnaque
                        </a>
                    @endauth

                    <a href="#conseils" class="btn btn-outline">
                        <i class="fa-solid fa-shield-halved"></i>
                        Voir les conseils
                    </a>

                </div>

                <div class="hero-trust">
                    <i class="fa-solid fa-shield-halved"></i>
                    Votre sécurité, notre priorité.
                </div>

            </div>

            <div class="hero-visual">
                <div class="shield-circle">

                    <div class="main-shield">
                        <i class="fa-solid fa-exclamation"></i>
                    </div>

                    <div class="orbit-icon orbit-one">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>

                    <div class="orbit-icon orbit-two">
                        <i class="fa-solid fa-fish"></i>
                    </div>

                    <div class="orbit-icon orbit-three">
                        <i class="fa-solid fa-user-secret"></i>
                    </div>

                    <div class="orbit-icon orbit-four">
                        <i class="fa-solid fa-lock"></i>
                    </div>

                </div>
            </div>

        </div>
    </section>


    <!-- ABOUT -->
    <section class="section" id="apropos">
        <div class="container">

            <div class="section-heading">
                <h2>Pourquoi choisir <span>ScamAlert ?</span></h2>
                <p>Une plateforme pour signaler, analyser et prévenir les arnaques numériques.</p>
            </div>

            <div class="features-grid">

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-file-circle-exclamation"></i>
                    </div>
                    <h3>Signalement facile</h3>
                    <p>
                        Signalez rapidement une tentative d'arnaque
                        en partageant les informations nécessaires.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-magnifying-glass-chart"></i>
                    </div>
                    <h3>Analyse des risques</h3>
                    <p>
                        Chaque signalement peut faire l'objet d'une
                        analyse préliminaire afin d'identifier les risques.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h3>Protection collective</h3>
                    <p>
                        Partagez les informations utiles pour sensibiliser
                        et protéger les autres utilisateurs.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- HOW IT WORKS -->
    <section class="section steps-section">
        <div class="container">

            <div class="section-heading">
                <h2>Comment ça <span>marche ?</span></h2>
                <p>Trois étapes simples pour contribuer à la sécurité numérique.</p>
            </div>

            <div class="steps-grid">

                <div class="step-card">
                    <div class="step-number">01</div>
                    <h3>Créez votre compte</h3>
                    <p>Inscrivez-vous pour accéder à votre espace personnel.</p>
                </div>

                <div class="step-card">
                    <div class="step-number">02</div>
                    <h3>Signalez une arnaque</h3>
                    <p>Décrivez l'incident et ajoutez les informations disponibles.</p>
                </div>

                <div class="step-card">
                    <div class="step-number">03</div>
                    <h3>Suivez votre signalement</h3>
                    <p>Consultez son statut et les informations de traitement.</p>
                </div>

            </div>
        </div>
    </section>


    <!-- SCAM CATEGORIES -->
    <section class="section" id="categories">
        <div class="container">

            <div class="section-heading">
                <h2>Types d'arnaques <span>fréquentes</span></h2>
                <p>Apprenez à reconnaître les principales formes de fraude en ligne.</p>
            </div>

            <div class="categories-grid">

                <div class="category-card">
                    <i class="fa-solid fa-fish"></i>
                    <h3>Phishing</h3>
                    <p>
                        Tentatives de vol d'informations personnelles
                        à travers des liens frauduleux.
                    </p>
                    <a href="#conseils" class="category-link">En savoir plus →</a>
                </div>

                <div class="category-card">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <h3>Shopping Scam</h3>
                    <p>
                        Faux sites de vente en ligne qui encaissent
                        l'argent sans livrer les produits.
                    </p>
                    <a href="#conseils" class="category-link">En savoir plus →</a>
                </div>

                <div class="category-card">
                    <i class="fa-solid fa-gift"></i>
                    <h3>Faux Prix</h3>
                    <p>
                        Promesses de gains ou de cadeaux
                        qui cachent une tentative de fraude.
                    </p>
                    <a href="#conseils" class="category-link">En savoir plus →</a>
                </div>

                <div class="category-card">
                    <i class="fa-solid fa-user-secret"></i>
                    <h3>Usurpation d'identité</h3>
                    <p>
                        Utilisation frauduleuse de l'identité
                        d'une personne ou d'une entreprise.
                    </p>
                    <a href="#conseils" class="category-link">En savoir plus →</a>
                </div>

            </div>
        </div>
    </section>


    <!-- SECURITY TIPS -->
    <section class="section" id="conseils">
        <div class="container">

            <div class="tips-box">

                <div class="tips-intro">
                    <div class="hero-label">Restez vigilant</div>

                    <h2>Protégez-vous contre les arnaques.</h2>

                    <p>
                        Quelques bonnes habitudes peuvent vous aider
                        à protéger vos données et vos informations personnelles.
                    </p>

                    @guest
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            Rejoindre ScamAlert
                        </a>
                    @else
                        <a href="{{ route('reports.index') }}" class="btn btn-primary">
                            Mon espace
                        </a>
                    @endguest
                </div>

                <div class="tips-list">

                    <div class="tip-item">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Ne partagez jamais vos mots de passe ou codes confidentiels.</span>
                    </div>

                    <div class="tip-item">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Vérifiez toujours l'adresse URL avant de cliquer sur un lien.</span>
                    </div>

                    <div class="tip-item">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Méfiez-vous des offres trop belles pour être vraies.</span>
                    </div>

                    <div class="tip-item">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Évitez les paiements vers des sources inconnues ou non vérifiées.</span>
                    </div>

                    <div class="tip-item">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Activez la double authentification lorsque cela est possible.</span>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <!-- CTA -->
    <section class="cta">
        <div class="container">

            <h2>
                Ensemble, luttons contre les
                <span>arnaques en ligne.</span>
            </h2>

            <p>
                Votre signalement peut aider à protéger d'autres personnes.
                Rejoignez la communauté ScamAlert.
            </p>

            @guest
                <a href="{{ route('register') }}" class="btn btn-primary">
                    <i class="fa-solid fa-user-plus"></i>
                    Créer un compte
                </a>
            @else
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                        Accéder au dashboard
                    </a>
                @else
                    <a href="{{ route('reports.create') }}" class="btn btn-primary">
                        Signaler une arnaque
                    </a>
                @endif
            @endguest

        </div>
    </section>


    <!-- FOOTER -->
    <footer class="footer" id="contact">
        <div class="container">

            <div class="footer-grid">

                <div class="footer-about">
                    <a href="{{ route('home') }}" class="logo">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>ScamAlert</span>
                    </a>

                    <p>
                        Plateforme de signalement et de prévention
                        des arnaques en ligne. Ensemble pour un Internet plus sûr.
                    </p>

                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>

                <div class="footer-column">
                    <h3>Liens utiles</h3>
                    <a href="#accueil">Accueil</a>
                    <a href="#apropos">À propos</a>
                    <a href="#categories">Types d'arnaques</a>
                    <a href="#conseils">Conseils</a>
                </div>

                <div class="footer-column">
                    <h3>Ressources</h3>
                    <a href="#apropos">Comment ça marche ?</a>
                    <a href="#conseils">Conseils de sécurité</a>
                    <a href="{{ route('login') }}">Connexion</a>
                    <a href="{{ route('register') }}">Inscription</a>
                </div>

                <div class="footer-column">
                    <h3>Contact</h3>
                    <p><i class="fa-solid fa-envelope"></i> Contact ScamAlert</p>
                    <p><i class="fa-solid fa-location-dot"></i> Maroc</p>
                    <p><i class="fa-solid fa-shield-halved"></i> Votre sécurité, notre priorité</p>
                </div>

            </div>

            <div class="copyright">
                © {{ date('Y') }} ScamAlert. Tous droits réservés.
            </div>

        </div>
    </footer>


    <script>
        // Gérer l'ouverture du menu mobile.
        const menuButton = document.getElementById('menuButton');
        const navLinks = document.getElementById('navLinks');

        menuButton.addEventListener('click', function () {
            navLinks.classList.toggle('show');

            const icon = menuButton.querySelector('i');

            if (navLinks.classList.contains('show')) {
                icon.classList.replace('fa-bars', 'fa-xmark');
            } else {
                icon.classList.replace('fa-xmark', 'fa-bars');
            }
        });

        // Fermer le menu après avoir sélectionné un lien.
        document.querySelectorAll('.nav-links a').forEach(function (link) {
            link.addEventListener('click', function () {
                navLinks.classList.remove('show');

                const icon = menuButton.querySelector('i');
                icon.classList.replace('fa-xmark', 'fa-bars');
            });
        });
    </script>

</body>

</html>