
<!DOCTYPE html>
<html lang="fr">

<head>
    <!-- Définir l'encodage des caractères -->
    <meta charset="UTF-8">

    <!-- Adapter la page aux différentes tailles d'écran -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Titre de la page -->
    <title>@yield('title', 'Dashboard') | ScamAlert Admin</title>

    <!-- Importer Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        /* ==========================================
           1. VARIABLES ET COULEURS PRINCIPALES
        ========================================== */

        :root {
            --bg-main: #080D20;
            --bg-sidebar: #0D1530;
            --bg-card: #111E40;
            --bg-card-hover: #17264D;

            --primary: #8B5CF6;
            --secondary: #A855F7;
            --cyan: #22D3EE;
            --pink: #EC4899;

            --text-main: #F8FAFC;
            --text-muted: #94A3B8;

            --border-color: rgba(148, 163, 184, 0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: var(--bg-main);
            color: var(--text-main);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* ==========================================
           2. STRUCTURE PRINCIPALE
        ========================================== */

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ==========================================
           3. SIDEBAR
        ========================================== */

        .sidebar {
            width: 260px;
            min-width: 260px;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 8px 35px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--cyan));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
        }

        .logo-text {
            font-size: 21px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .logo-text span {
            color: var(--secondary);
        }

        .menu-label {
            color: var(--text-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 20px 10px 12px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 10px;
            color: var(--text-muted);
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .sidebar-menu a i {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-menu a:hover {
            background: rgba(139, 92, 246, 0.12);
            color: white;
            transform: translateX(4px);
        }

        .sidebar-menu a.active {
            background: linear-gradient(100deg, #7139D8, #9333EA);
            color: white;
            box-shadow: 0 5px 18px rgba(139, 92, 246, 0.25);
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 18px 10px 5px;
            border-top: 1px solid var(--border-color);
        }

        .sidebar-footer p {
            color: var(--text-muted);
            font-size: 12px;
            line-height: 1.6;
        }

        /* ==========================================
           4. ZONE PRINCIPALE ET NAVBAR
        ========================================== */

        .main-area {
            flex: 1;
            min-width: 0;
        }

        .navbar {
            height: 80px;
            background: rgba(13, 21, 48, 0.85);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .navbar-welcome h2 {
            font-size: 19px;
            font-weight: 600;
        }

        .navbar-welcome p {
            color: var(--text-muted);
            font-size: 12px;
            margin-top: 5px;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .notification-btn {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-main);
            cursor: pointer;
            font-size: 16px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--pink));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .user-info p {
            font-size: 13px;
            font-weight: 600;
        }

        .user-info span {
            color: var(--text-muted);
            font-size: 11px;
        }

        /* ==========================================
           5. CONTENU DES PAGES ADMIN
        ========================================== */

        .content {
            padding: 35px;
        }

        /* ==========================================
           6. RESPONSIVE DESIGN
        ========================================== */

        @media (max-width: 900px) {
            .sidebar {
                width: 220px;
                min-width: 220px;
            }

            .content {
                padding: 25px;
            }

            .navbar {
                padding: 0 25px;
            }
        }

        @media (max-width: 650px) {
            .admin-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 100%;
                padding: 15px;
            }

            .sidebar-logo {
                padding-bottom: 15px;
            }

            .sidebar-menu {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .sidebar-menu a {
                padding: 10px;
                font-size: 12px;
            }

            .menu-label,
            .sidebar-footer {
                display: none;
            }

            .navbar {
                height: auto;
                min-height: 75px;
                padding: 15px;
            }

            .content {
                padding: 18px;
            }

            .user-info {
                display: none;
            }
        }
    </style>

    <!-- Styles supplémentaires des pages enfants -->
    @stack('styles')

</head>

<body>

    <div class="admin-wrapper">

        <!-- ==========================================
             7. SIDEBAR : MENU LATÉRAL
        ========================================== -->

        <aside class="sidebar">

            <!-- Logo de la plateforme -->
            <div class="sidebar-logo">

                <div class="logo-icon">
                    <i class="fas fa-shield-halved"></i>
                </div>

                <div class="logo-text">
                    Scam<span>Alert</span>
                </div>

            </div>

            <!-- Groupe Principal -->
            <p class="menu-label">Principal</p>

            <nav class="sidebar-menu">

                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Utilisateurs -->
                <a href="{{ route('admin.users.index') }}"
                   class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>Utilisateurs</span>
                </a>

                <!-- Signalements -->
                <a href="{{ route('admin.reports.index') }}"
                   class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-triangle-exclamation"></i>
                    <span>Signalements</span>
                </a>

            </nav>

            <!-- Groupe Gestion -->
            <p class="menu-label">Gestion</p>

            <nav class="sidebar-menu">

                <!-- Conseils -->
                <a href="{{ route('admin.tips.index') }}"
                   class="{{ request()->routeIs('admin.tips.*') ? 'active' : '' }}">
                    <i class="fas fa-lightbulb"></i>
                    <span>Conseils</span>
                </a>

                <!-- Catégories -->
                <a href="{{ route('admin.categories.index') }}"
                   class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fas fa-layer-group"></i>
                    <span>Catégories</span>
                </a>

                <!-- Paramètres -->
                <a href="{{ route('admin.settings.index') }}"
                   class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="fas fa-gear"></i>
                    <span>Paramètres</span>
                </a>

            </nav>

            <!-- Informations en bas de la sidebar -->
            <div class="sidebar-footer">

                <p>
                    <i class="fas fa-shield-alt"></i>
                    ScamAlert Admin
                </p>

                <p>Security Management Platform</p>

                <p>© 2026 - Tous droits réservés</p>

            </div>

        </aside>

        <!-- ==========================================
             8. ZONE PRINCIPALE
        ========================================== -->

        <div class="main-area">

            <!-- Navbar -->
            <header class="navbar">

                <div class="navbar-welcome">

                    <h2>@yield('page-heading', 'Dashboard')</h2>

                    <p>Bienvenue dans votre espace d'administration.</p>

                </div>

                <!-- Informations administrateur -->
                <div class="navbar-user">

                    <button class="notification-btn" type="button">
                        <i class="fas fa-bell"></i>
                    </button>

                    <div class="user-avatar">
                        A
                    </div>

                    <div class="user-info">
                        <p>Administrateur</p>
                        <span>Admin Account</span>
                    </div>

                </div>

            </header>

            <!-- Contenu de la page -->
            <main class="content">

                @yield('content')

            </main>

        </div>

    </div>

    <!-- Scripts supplémentaires des pages enfants -->
    @stack('scripts')

</body>
</html>
