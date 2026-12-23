<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - ScamAlert</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(ellipse at 15% 20%, rgba(34, 211, 238, .12), transparent 35%),
                radial-gradient(ellipse at 85% 80%, rgba(139, 92, 246, .13), transparent 35%),
                #080D19;
            color: #E5EDF8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            overflow-x: hidden;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 1000px;
            min-height: 540px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: rgba(17, 28, 48, .75);
            border: 1px solid rgba(148, 163, 184, .15);
            border-radius: 23px;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(0, 0, 0, .4);
            backdrop-filter: blur(20px);
        }

        /* Partie visuelle */

        .auth-visual {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 32px;
            background:
                radial-gradient(circle at 50% 45%, rgba(34, 211, 238, .18), transparent 50%),
                linear-gradient(145deg, #101E34, #0A1222);
            overflow: hidden;
        }

        .auth-visual::before,
        .auth-visual::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(34, 211, 238, .12);
            border-radius: 50%;
            width: 300px;
            height: 300px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .auth-visual::after {
            width: 400px;
            height: 400px;
        }

        .brand {
            position: relative;
            z-index: 2;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand i {
            color: #22D3EE;
            margin-right: 9px;
        }

        .brand span {
            color: #22D3EE;
        }

        .visual-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .shield-circle {
            width: 125px;
            height: 125px;
            margin: 0 auto 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: linear-gradient(145deg, rgba(34, 211, 238, .16), rgba(139, 92, 246, .12));
            border: 1px solid rgba(34, 211, 238, .35);
            box-shadow: 0 0 60px rgba(34, 211, 238, .15);
            animation: floating 4s ease-in-out infinite;
        }

        .shield-circle i {
            font-size: 60px;
            color: #22D3EE;
            filter: drop-shadow(0 0 18px rgba(34, 211, 238, .5));
        }

        .visual-content h1 {
            font-size: 26px;
            line-height: 1.4;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .visual-content h1 span {
            color: #22D3EE;
        }

        .visual-content p {
            color: #94A3B8;
            font-size: 13px;
            line-height: 1.8;
            max-width: 330px;
            margin: auto;
        }

        .visual-footer {
            position: relative;
            z-index: 2;
            color: #64748B;
            font-size: 10px;
            text-align: center;
        }

        /* Partie formulaire */

        .auth-form-side {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 42px;
        }

        .auth-form {
            width: 100%;
            max-width: 370px;
        }

        .form-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 11px;
            border-radius: 30px;
            background: rgba(34, 211, 238, .09);
            border: 1px solid rgba(34, 211, 238, .2);
            color: #22D3EE;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 17px;
        }

        .auth-form h2 {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .form-description {
            color: #94A3B8;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            color: #CBD5E1;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper>i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748B;
            font-size: 13px;
            pointer-events: none;
        }

        .input-wrapper input {
            width: 100%;
            height: 45px;
            padding: 0 15px 0 43px;
            border: 1px solid #293950;
            border-radius: 10px;
            background: rgba(8, 14, 27, .8);
            color: #E5EDF8;
            font-family: inherit;
            font-size: 12px;
            outline: none;
            transition: .25s ease;
        }

        .input-wrapper input::placeholder {
            color: #64748B;
        }

        .input-wrapper input:focus {
            border-color: #22D3EE;
            box-shadow: 0 0 0 3px rgba(34, 211, 238, .1);
        }

        .input-wrapper input.is-invalid {
            border-color: #F87171;
        }

        .error {
            display: block;
            color: #F87171;
            font-size: 10px;
            margin-top: 5px;
        }

        .alert-error,
        .alert-success {
            border-radius: 10px;
            padding: 9px 12px;
            margin-bottom: 14px;
            font-size: 11px;
        }

        .alert-error {
            background: rgba(248, 113, 113, .09);
            border: 1px solid rgba(248, 113, 113, .25);
            color: #FCA5A5;
        }

        .alert-error p {
            margin: 3px 0;
        }

        .alert-success {
            background: rgba(34, 197, 94, .09);
            border: 1px solid rgba(34, 197, 94, .25);
            color: #86EFAC;
        }

        /* Option se souvenir de moi */

        .remember-wrapper {
            margin: 0 0 16px;
        }

        .remember-wrapper label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #94A3B8;
            font-size: 11px;
            cursor: pointer;
        }

        .remember-wrapper input {
            accent-color: #22D3EE;
            cursor: pointer;
        }

        .submit-btn {
            width: 100%;
            height: 46px;
            margin-top: 5px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(110deg, #06B6D4, #0EA5E9);
            color: #04111F;
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .3s ease;
            box-shadow: 0 8px 25px rgba(6, 182, 212, .2);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(6, 182, 212, .35);
        }

        .submit-btn i {
            margin-left: 8px;
        }

        .auth-link {
            margin-top: 19px;
            text-align: center;
            color: #94A3B8;
            font-size: 11px;
        }

        .auth-link a {
            color: #22D3EE;
            font-weight: 700;
            text-decoration: none;
            margin-left: 4px;
        }

        .auth-link a:hover {
            color: #67E8F9;
            text-decoration: underline;
        }

        .security-note {
            margin-top: 22px;
            padding-top: 14px;
            border-top: 1px solid rgba(148, 163, 184, .12);
            text-align: center;
            color: #64748B;
            font-size: 9px;
        }

        .security-note i {
            color: #22D3EE;
            margin-right: 5px;
        }

        @keyframes floating {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* Responsive */

        @media (max-width: 800px) {
            body {
                padding: 20px 15px;
            }

            .auth-wrapper {
                max-width: 470px;
                min-height: auto;
                grid-template-columns: 1fr;
            }

            .auth-visual {
                min-height: 210px;
                padding: 20px;
            }

            .visual-content {
                margin-top: 15px;
            }

            .shield-circle {
                width: 65px;
                height: 65px;
                margin-bottom: 12px;
            }

            .shield-circle i {
                font-size: 30px;
            }

            .visual-content h1 {
                font-size: 19px;
                margin-bottom: 6px;
            }

            .visual-content p {
                font-size: 11px;
            }

            .visual-footer {
                margin-top: 18px;
            }

            .auth-form-side {
                padding: 28px 30px;
            }
        }

        @media (max-width: 420px) {
            .auth-form-side {
                padding: 25px 20px;
            }

            .auth-form h2 {
                font-size: 24px;
            }
        }

        /* Écrans avec faible hauteur */

        @media (max-height: 650px) and (min-width: 801px) {
            .auth-wrapper {
                min-height: 480px;
            }

            .auth-visual {
                padding: 23px;
            }

            .shield-circle {
                width: 100px;
                height: 100px;
                margin-bottom: 15px;
            }

            .shield-circle i {
                font-size: 48px;
            }

            .visual-content h1 {
                font-size: 23px;
            }

            .auth-form-side {
                padding: 20px 35px;
            }

            .form-description {
                margin-bottom: 15px;
            }

            .form-group {
                margin-bottom: 12px;
            }

            .security-note {
                margin-top: 15px;
                padding-top: 10px;
            }
        }
    </style>
</head>

<body>

    <div class="auth-wrapper">

        <section class="auth-visual">

            <div class="brand">
                <i class="fa-solid fa-shield-halved"></i>
                SCAM<span>ALERT</span>
            </div>

            <div class="visual-content">
                <div class="shield-circle">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>

                <h1>Votre sécurité numérique,<br><span>notre priorité.</span></h1>

                <p>
                    Rejoignez une communauté qui partage les alertes
                    et lutte contre les arnaques numériques.
                </p>
            </div>

            <div class="visual-footer">
                © {{ date('Y') }} ScamAlert — Protection numérique communautaire
            </div>

        </section>

        <section class="auth-form-side">

            <div class="auth-form">

                <span class="form-badge">
                    <i class="fa-solid fa-lock"></i>
                    ESPACE SÉCURISÉ
                </span>

                <h2>Bon retour !</h2>

                <p class="form-description">
                    Connectez-vous pour accéder à votre espace ScamAlert.
                </p>

                @if (session('error'))
                    <div class="alert-error" role="alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert-success">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert-error" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>
                                <i class="fa-solid fa-circle-exclamation"></i>
                                {{ $error }}
                            </p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email">Adresse e-mail</label>

                        <div class="input-wrapper">
                            <i class="fa-solid fa-envelope"></i>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                maxlength="255"
                                autocomplete="email"
                                placeholder="exemple@email.com"
                                class="@error('email') is-invalid @enderror"
                                required
                                autofocus
                            >
                        </div>

                        @error('email')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Mot de passe</label>

                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock"></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                autocomplete="current-password"
                                placeholder="Entrez votre mot de passe"
                                required
                            >
                        </div>

                        @error('password')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="remember-wrapper">
                        <label for="remember">
                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                                value="1"
                                {{ old('remember') ? 'checked' : '' }}
                            >
                            Se souvenir de moi
                        </label>
                    </div>

                    <button type="submit" class="submit-btn">
                        Se connecter
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                </form>

                <div class="auth-link">
                    Vous n'avez pas encore de compte ?
                    <a href="{{ route('register') }}">Créer un compte</a>
                </div>

                <div class="security-note">
                    <i class="fa-solid fa-shield-halved"></i>
                    Vos informations sont protégées et sécurisées.
                </div>

            </div>

        </section>

    </div>

</body>

</html>
