
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#0b1020">

    <title>Connexion | ScamAlert</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ==========================================
           1. VARIABLES
        ========================================== */

        :root {
            --bg: #0b1020;
            --card: #151c32;
            --input: #0e1529;
            --primary: #7165f5;
            --cyan: #28c7d9;
            --text: #ffffff;
            --muted: #929bb2;
            --border: #303a55;
            --danger: #ff7777;
        }

        /* ==========================================
           2. RESET
        ========================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 35px 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Background decoration */

        body::before,
        body::after {
            content: "";
            position: fixed;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            filter: blur(110px);
            opacity: .14;
            pointer-events: none;
            z-index: 0;
        }

        body::before {
            background: #7165f5;
            top: -120px;
            left: -120px;
        }

        body::after {
            background: #25c7d9;
            bottom: -150px;
            right: -120px;
        }

        /* ==========================================
           3. LOGIN CONTAINER
        ========================================== */

        .login-container {
            width: 100%;
            max-width: 470px;

            background: rgba(21, 28, 50, .96);

            border: 1px solid rgba(255,255,255,.09);
            border-radius: 22px;

            padding: 42px;

            box-shadow:
                0 25px 70px rgba(0,0,0,.4),
                0 0 35px rgba(113,101,245,.05);

            position: relative;
            z-index: 1;

            animation: appear .65s ease;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ==========================================
           4. LOGO
        ========================================== */

        .logo {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo-icon {
            width: 72px;
            height: 72px;

            margin: 0 auto 17px;

            border-radius: 21px;

            background: linear-gradient(
                135deg,
                var(--primary),
                var(--cyan)
            );

            display: flex;
            align-items: center;
            justify-content: center;

            box-shadow: 0 8px 25px rgba(40,199,217,.2);
        }

        .logo-icon svg {
            width: 37px;
            height: 37px;
            stroke: white;
        }

        .logo h1 {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .logo h1 span {
            color: var(--cyan);
        }

        .logo p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 10px;
            line-height: 1.6;
        }

        /* ==========================================
           5. WELCOME SECTION
        ========================================== */

        .welcome {
            margin-bottom: 28px;
        }

        .welcome h2 {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .welcome p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        /* ==========================================
           6. ALERTS
        ========================================== */

        .alert-success {
            display: flex;
            align-items: center;
            gap: 10px;

            background: rgba(34,197,94,.10);
            border: 1px solid rgba(34,197,94,.30);

            color: #86efac;

            padding: 13px;
            border-radius: 10px;

            font-size: 13px;
            margin-bottom: 22px;
        }

        .alert-success svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        .alert-error {
            background: rgba(255, 119, 119, .09);
            border: 1px solid rgba(255, 119, 119, .25);

            color: #ff9999;

            padding: 13px;
            border-radius: 10px;

            font-size: 13px;
            margin-bottom: 20px;
        }

        /* ==========================================
           7. FORM
        ========================================== */

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;

            font-size: 13px;
            font-weight: 600;

            margin-bottom: 10px;
            color: #dce3f4;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);

            width: 19px;
            height: 19px;

            stroke: #77839d;
            pointer-events: none;

            transition: .25s;
        }

        .input-wrapper input {
            width: 100%;
            height: 54px;

            padding: 0 46px;

            background: var(--input);
            border: 1px solid var(--border);
            border-radius: 11px;

            color: white;
            font-family: inherit;
            font-size: 14px;

            outline: none;
            transition: .25s;
        }

        .input-wrapper input::placeholder {
            color: #66718a;
        }

        .input-wrapper input:hover {
            border-color: #465270;
        }

        .input-wrapper input:focus {
            border-color: var(--cyan);

            box-shadow:
                0 0 0 3px rgba(40,199,217,.10),
                0 0 20px rgba(40,199,217,.04);
        }

        .input-wrapper:focus-within .input-icon {
            stroke: var(--cyan);
        }

        .input-wrapper input.is-invalid {
            border-color: var(--danger);
        }

        /* Password visibility button */

        .password-toggle {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);

            background: transparent;
            border: none;

            color: #77839d;
            cursor: pointer;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 5px;
            transition: .2s;
        }

        .password-toggle:hover {
            color: var(--cyan);
        }

        .password-toggle svg {
            width: 19px;
            height: 19px;
        }

        .error {
            color: var(--danger);
            font-size: 12px;
            margin-top: 8px;
        }

        /* ==========================================
           8. REMEMBER ME
        ========================================== */

        .remember {
            display: flex;
            align-items: center;
            gap: 10px;

            margin-bottom: 25px;

            color: #aab4ca;
            font-size: 13px;

            cursor: pointer;
            width: fit-content;
        }

        .remember input {
            width: 16px;
            height: 16px;

            accent-color: var(--cyan);
            cursor: pointer;
        }

        /* ==========================================
           9. LOGIN BUTTON
        ========================================== */

        .login-btn {
            width: 100%;
            min-height: 54px;

            border: none;
            border-radius: 11px;

            background: linear-gradient(
                120deg,
                #7165f5,
                #25c7d9
            );

            color: white;

            font-family: inherit;
            font-size: 14px;
            font-weight: 700;

            cursor: pointer;
            position: relative;

            transition: .25s;
            overflow: hidden;
        }

        .login-btn:hover {
            transform: translateY(-2px);

            box-shadow:
                0 10px 25px rgba(40,199,217,.17);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .login-btn:disabled {
            opacity: .7;
            cursor: not-allowed;
            transform: none;
        }

        .btn-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-content svg {
            width: 18px;
            height: 18px;
        }

        .spinner {
            width: 17px;
            height: 17px;

            border: 2px solid rgba(255,255,255,.35);
            border-top-color: white;

            border-radius: 50%;

            display: none;
            animation: spin .7s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* ==========================================
           10. DIVIDER & FOOTER
        ========================================== */

        .security-note {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;

            color: #77839d;
            font-size: 11px;

            margin-top: 22px;
        }

        .security-note svg {
            width: 15px;
            height: 15px;
            stroke: var(--cyan);
        }

        .back-link {
            display: block;
            text-align: center;

            margin-top: 25px;

            color: var(--cyan);
            text-decoration: none;

            font-size: 13px;
            font-weight: 500;

            transition: .2s;
        }

        .back-link:hover {
            color: white;
        }

        .footer {
            text-align: center;

            margin-top: 30px;

            color: #77839d;
            font-size: 12px;
        }

        /* ==========================================
           11. RESPONSIVE
        ========================================== */

        @media (max-width: 520px) {
            body {
                padding: 20px 14px;
            }

            .login-container {
                padding: 32px 23px;
                border-radius: 18px;
            }

            .logo {
                margin-bottom: 30px;
            }

            .logo h1 {
                font-size: 27px;
            }

            .welcome h2 {
                font-size: 21px;
            }

            .input-wrapper input {
                height: 51px;
            }

            .login-btn {
                min-height: 52px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- ==========================================
         LOGO
    ========================================== -->

    <div class="logo">

        <div class="logo-icon">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>

                <path d="m9 12 2 2 4-4"/>

            </svg>

        </div>

        <h1>Scam<span>Alert</span></h1>

        <p>
            Plateforme intelligente de prévention des arnaques
        </p>

    </div>


    <!-- ==========================================
         WELCOME
    ========================================== -->

    <div class="welcome">

        <h2>Welcome Back!</h2>

        <p>
            Connectez-vous à votre compte pour accéder à votre espace sécurisé.
        </p>

    </div>


    <!-- ==========================================
         SUCCESS MESSAGE
    ========================================== -->

    @if (session('success'))

        <div class="alert-success">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>

                <path d="m9 11 3 3L22 4"/>

            </svg>

            <span>{{ session('success') }}</span>

        </div>

    @endif


    <!-- ==========================================
         GENERAL ERRORS
    ========================================== -->

    @if ($errors->any() && !$errors->has('email') && !$errors->has('password'))

        <div class="alert-error">
            Une erreur est survenue. Veuillez vérifier vos informations.
        </div>

    @endif


    <!-- ==========================================
         LOGIN FORM
    ========================================== -->

    <form method="POST"
          action="{{ route('login.submit') }}"
          id="loginForm">

        @csrf


        <!-- EMAIL -->

        <div class="form-group">

            <label for="email">
                Adresse e-mail
            </label>

            <div class="input-wrapper">

                <svg class="input-icon"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <rect x="3" y="5" width="18" height="14" rx="2"/>

                    <path d="m3 7 9 6 9-6"/>

                </svg>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="exemple@email.com"
                    autocomplete="username"
                    required
                    autofocus
                    class="@error('email') is-invalid @enderror"
                    aria-invalid="@error('email') true @else false @enderror"
                >

            </div>

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

        </div>


        <!-- PASSWORD -->

        <div class="form-group">

            <label for="password">
                Mot de passe
            </label>

            <div class="input-wrapper">

                <svg class="input-icon"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <rect x="3" y="11" width="18" height="11" rx="2"/>

                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>

                </svg>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Entrez votre mot de passe"
                    autocomplete="current-password"
                    required
                    class="@error('password') is-invalid @enderror"
                    aria-invalid="@error('password') true @else false @enderror"
                >

                <!-- Show / Hide Password -->

                <button
                    type="button"
                    class="password-toggle"
                    id="togglePassword"
                    aria-label="Afficher le mot de passe"
                    aria-pressed="false"
                >

                    <svg id="eyeIcon"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>

                        <circle cx="12" cy="12" r="3"/>

                    </svg>

                </button>

            </div>

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

        </div>


        <!-- REMEMBER ME -->

        <label class="remember">

            <input
                type="checkbox"
                name="remember"
                value="1"
                {{ old('remember') ? 'checked' : '' }}
            >

            <span>Se souvenir de moi</span>

        </label>


        <!-- SUBMIT BUTTON -->

        <button type="submit"
                class="login-btn"
                id="loginButton">

            <span class="btn-content" id="buttonContent">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>

                    <path d="m10 17 5-5-5-5"/>

                    <path d="M15 12H3"/>

                </svg>

                <span>Se connecter</span>

            </span>

            <span class="btn-content" id="loadingContent" style="display:none;">

                <span class="spinner" style="display:block;"></span>

                <span>Connexion en cours...</span>

            </span>

        </button>

    </form>


    <!-- ==========================================
         SECURITY NOTE
    ========================================== -->

    <div class="security-note">

        <svg viewBox="0 0 24 24"
             fill="none"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">

            <rect x="3" y="11" width="18" height="11" rx="2"/>

            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>

        </svg>

        <span>Connexion sécurisée à votre espace</span>

    </div>


    <!-- ==========================================
         BACK TO HOME
    ========================================== -->

    <a href="{{ route('home') }}" class="back-link">
        ← Retour à l'accueil
    </a>


    <!-- ==========================================
         FOOTER
    ========================================== -->

    <div class="footer">

        © {{ date('Y') }} ScamAlert. Tous droits réservés.

    </div>

</div>


<!-- ==========================================
     JAVASCRIPT
========================================== -->

<script>

    // Afficher ou masquer le mot de passe.

    const passwordInput = document.getElementById('password');

    const togglePassword = document.getElementById('togglePassword');

    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {

        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        togglePassword.setAttribute(
            'aria-label',
            isPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe'
        );

        togglePassword.setAttribute('aria-pressed', String(isPassword));

        eyeIcon.innerHTML = isPassword
            ? '<path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a14.8 14.8 0 0 1-3.1 3.9"/><path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.3 0 2.5-.3 3.5-.8"/>'
            : '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>';
    });


    // Afficher le chargement lors de l'envoi du formulaire.

    const loginForm = document.getElementById('loginForm');

    const loginButton = document.getElementById('loginButton');

    const buttonContent = document.getElementById('buttonContent');

    const loadingContent = document.getElementById('loadingContent');

    loginForm.addEventListener('submit', function () {

        if (!loginForm.checkValidity()) {
            return;
        }

        loginButton.disabled = true;

        buttonContent.style.display = 'none';

        loadingContent.style.display = 'flex';

    });

</script>

</body>
</html>
