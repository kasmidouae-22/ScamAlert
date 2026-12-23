
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | ScamAlert</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            min-height: 100svh;
            font-family: 'Segoe UI', sans-serif;
            color: #fff;
            background: #050817;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 22px 15px;
            position: relative;
            overflow-x: hidden;
        }

        .background {
            position: fixed;
            inset: 0;
            z-index: -5;
            background-image:
                linear-gradient(
                    90deg,
                    rgba(3, 6, 18, .55),
                    rgba(3, 6, 18, .30),
                    rgba(3, 6, 18, .55)
                ),
                linear-gradient(
                    180deg,
                    rgba(3, 6, 18, .28),
                    rgba(3, 6, 18, .18) 45%,
                    rgba(3, 6, 18, .65)
                ),
                url("https://images.hdqwalls.com/wallpapers/lake-nature-night-reflection-r1.jpg");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            transform: scale(1.02);
        }

        .overlay {
            position: fixed;
            inset: 0;
            z-index: -4;
            pointer-events: none;
            background:
                radial-gradient(
                    ellipse at 15% 55%,
                    rgba(85, 55, 180, .18),
                    transparent 45%
                ),
                radial-gradient(
                    ellipse at 85% 35%,
                    rgba(0, 145, 210, .13),
                    transparent 45%
                ),
                linear-gradient(
                    180deg,
                    rgba(3, 6, 18, .12),
                    rgba(3, 6, 18, .34)
                );
        }

        .stars {
            position: fixed;
            inset: 0;
            z-index: -3;
            pointer-events: none;
            opacity: .55;
            background-image:
                radial-gradient(1.5px 1.5px at 10% 15%, #fff, transparent),
                radial-gradient(1px 1px at 20% 40%, #dce7ff, transparent),
                radial-gradient(2px 2px at 35% 20%, #fff, transparent),
                radial-gradient(1px 1px at 60% 12%, #fff, transparent),
                radial-gradient(1.5px 1.5px at 75% 30%, #dce7ff, transparent),
                radial-gradient(1px 1px at 88% 18%, #fff, transparent),
                radial-gradient(1px 1px at 45% 75%, #fff, transparent);
            background-size: 370px 300px;
            animation: twinkle 5s ease-in-out infinite alternate;
        }

        @keyframes twinkle {
            from { opacity: .25; }
            to { opacity: .75; }
        }

        .shooting-star {
            position: fixed;
            width: 110px;
            height: 2px;
            background: linear-gradient(
                90deg,
                transparent,
                #a9baff,
                white
            );
            border-radius: 50%;
            transform: rotate(-35deg);
            opacity: 0;
            filter: drop-shadow(0 0 6px #9d83ff);
            z-index: -2;
            pointer-events: none;
            animation: shooting 9s linear infinite;
        }

        .shooting-star.one {
            top: 15%;
            left: 12%;
            animation-delay: 1s;
        }

        .shooting-star.two {
            top: 25%;
            left: 70%;
            animation-delay: 5s;
        }

        @keyframes shooting {
            0%, 75% {
                opacity: 0;
                transform: translate(0, 0) rotate(-35deg);
            }
            78% { opacity: 1; }
            90% {
                opacity: 0;
                transform: translate(200px, 130px) rotate(-35deg);
            }
            100% { opacity: 0; }
        }

        .login-wrapper {
            width: 100%;
            max-width: 410px;
            position: relative;
            z-index: 2;
            margin: auto;
            animation: appear 1.2s ease both;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card {
            padding: 27px 31px;
            border-radius: 22px;
            background: rgba(7, 12, 30, .88);
            border: 1px solid rgba(156, 139, 255, .30);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            box-shadow:
                0 20px 65px rgba(0, 0, 0, .55),
                0 0 35px rgba(105, 75, 220, .15);
        }

        .logo {
            width: 55px;
            height: 55px;
            margin: 0 auto 12px;
            border-radius: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #7046d8, #168bc8);
            box-shadow: 0 0 25px rgba(110, 75, 230, .35);
        }

        .logo svg {
            width: 31px;
            height: 31px;
        }

        .brand {
            text-align: center;
            font-size: 25px;
            font-weight: 800;
        }

        .brand span {
            color: #a78bfa;
        }

        .subtitle {
            text-align: center;
            color: #aab5ce;
            font-size: 12px;
            margin-top: 6px;
            margin-bottom: 23px;
        }

        .form-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .form-description {
            color: #aab5ce;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #d5dcf0;
            font-size: 13px;
            font-weight: 600;
        }

        .input-box {
            position: relative;
        }

        .input-box input {
            width: 100%;
            height: 48px;
            padding: 12px 45px;
            border-radius: 10px;
            border: 1px solid rgba(151, 164, 200, .25);
            background: rgba(4, 9, 24, .85);
            color: white;
            font-size: 13px;
            outline: none;
            transition: .3s;
        }

        .input-box input:focus {
            border-color: #8b70ed;
            box-shadow: 0 0 0 3px rgba(139, 112, 237, .12);
        }

        .input-box input::placeholder {
            color: #75819c;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #a18df5;
            font-size: 16px;
            pointer-events: none;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #a6b2cc;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5px;
            transition: .2s;
        }

        .toggle-password:hover {
            color: #b99cff;
        }

        .toggle-password svg {
            width: 19px;
            height: 19px;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 5px 0 19px;
            color: #c0c9dc;
            font-size: 12px;
        }

        .remember-row input {
            accent-color: #8b70ed;
            width: 15px;
            height: 15px;
        }

        .login-btn {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(110deg, #7046d8, #168bc8);
            color: white;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
            box-shadow: 0 7px 22px rgba(91, 70, 210, .22);
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(91, 70, 210, .4);
        }

        .alert {
            padding: 11px 13px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .alert-success {
            background: rgba(16, 185, 129, .12);
            color: #6ee7b7;
            border: 1px solid rgba(16, 185, 129, .25);
        }

        .alert-error {
            background: rgba(239, 68, 68, .12);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, .25);
        }

        .alert ul {
            padding-left: 18px;
        }

        .security-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            color: #9aa7c1;
            font-size: 10px;
            margin-top: 18px;
        }

        .security-note span {
            color: #5eead4;
        }

        .back-home {
            text-align: center;
            margin-top: 15px;
        }

        .back-home a {
            color: #b6a5ff;
            font-size: 12px;
            text-decoration: none;
            transition: .2s;
        }

        .back-home a:hover {
            color: #67d9ff;
        }

        .footer {
            text-align: center;
            color: #8793ad;
            font-size: 10px;
            margin-top: 16px;
        }

        @media (max-width: 480px) {
            body {
                padding: 18px 13px;
            }

            .login-card {
                padding: 25px 21px;
            }

            .background {
                background-position: center;
            }
        }

        @media (max-height: 760px) {
            body {
                align-items: flex-start;
            }

            .login-wrapper {
                margin: auto;
            }

            .login-card {
                padding-top: 19px;
                padding-bottom: 19px;
            }

            .subtitle {
                margin-bottom: 15px;
            }

            .form-description {
                margin-bottom: 14px;
            }

            .form-group {
                margin-bottom: 11px;
            }

            .security-note {
                margin-top: 12px;
            }

            .back-home {
                margin-top: 10px;
            }

            .footer {
                margin-top: 10px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <div class="background"></div>
    <div class="overlay"></div>
    <div class="stars"></div>

    <div class="shooting-star one"></div>
    <div class="shooting-star two"></div>

    <main class="login-wrapper">
        <div class="login-card">

            <div class="logo">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="white" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2L20 5V11C20 16 16.5 20 12 22
                             C7.5 20 4 16 4 11V5L12 2Z"/>
                    <path d="M9 12L11 14L15.5 9.5"/>
                </svg>
            </div>

            <div class="brand">Scam<span>Alert</span></div>
            <p class="subtitle">Votre sécurité numérique commence ici</p>

            <h1 class="form-title">Bienvenue !</h1>
            <p class="form-description">
                Connectez-vous à votre espace sécurisé.
            </p>

            {{-- Message de succès --}}
            @if (session('success'))
                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Message général : compte désactivé, etc. --}}
            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Messages de validation et erreurs de connexion --}}
            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Adresse e-mail</label>

                    <div class="input-box">
                        <span class="input-icon">✉</span>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="exemple@email.com"
                            autocomplete="email"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>

                    <div class="input-box">
                        <span class="input-icon">♙</span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Entrez votre mot de passe"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Afficher le mot de passe"
                            aria-pressed="false"
                        >
                            <svg id="eyeOpen" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>

                            <svg id="eyeClosed" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round"
                                 stroke-linejoin="round"
                                 style="display:none">
                                <path d="M3 3l18 18"/>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                <path d="M9.9 5.2A10.5 10.5 0 0 1 12 5
                                         c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3.1 3.8"/>
                                <path d="M6.2 6.2C3.5 8 2 12 2 12
                                         s3.6 7 10 7c1.5 0 2.8-.4 4-1"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <label class="remember-row">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    Se souvenir de moi
                </label>

                <button type="submit" class="login-btn">
                    Se connecter
                </button>
            </form>

            <div class="security-note">
                <span>●</span>
                Connexion sécurisée · ScamAlert
            </div>

            <div class="back-home">
                <a href="{{ route('home') }}">← Retour à l'accueil</a>
            </div>

            <div class="footer">
                © {{ date('Y') }} ScamAlert. Tous droits réservés.
            </div>

        </div>
    </main>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeOpen = document.getElementById('eyeOpen');
        const eyeClosed = document.getElementById('eyeClosed');

        togglePassword.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            eyeOpen.style.display = isHidden ? 'none' : 'block';
            eyeClosed.style.display = isHidden ? 'block' : 'none';

            togglePassword.setAttribute(
                'aria-label',
                isHidden ? 'Masquer le mot de passe' : 'Afficher le mot de passe'
            );

            togglePassword.setAttribute('aria-pressed', String(isHidden));
        });
    </script>

</body>
</html>
