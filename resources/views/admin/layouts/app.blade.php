
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | ScamAlert Admin</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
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
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 78px;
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
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        /* ==============================
           MAIN STRUCTURE
        ============================== */

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ==============================
           SIDEBAR
        ============================== */

        .sidebar {
            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            padding: 22px 16px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
            overflow-y: auto;
            transition: width .3s ease, min-width .3s ease,
                        transform .3s ease, padding .3s ease;
            z-index: 300;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 8px 28px;
            white-space: nowrap;
            overflow: hidden;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            min-width: 40px;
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
            letter-spacing: .5px;
            transition: opacity .2s ease;
        }

        .logo-text span {
            color: var(--secondary);
        }

        /* SIDEBAR GROUPS */

        .sidebar-group {
            margin-bottom: 9px;
        }

        .menu-group-toggle {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 12px;
            border: none;
            border-radius: 10px;
            background: transparent;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            text-align: left;
            transition: all .25s ease;
        }

        .menu-group-toggle:hover {
            background: rgba(139, 92, 246, .10);
            color: white;
        }

        .menu-group-toggle .group-icon {
            width: 21px;
            text-align: center;
            font-size: 16px;
        }

        .menu-group-toggle .group-name {
            flex: 1;
            white-space: nowrap;
        }

        .menu-group-toggle .group-chevron {
            font-size: 11px;
            transition: transform .25s ease;
        }

        .sidebar-group.open .group-chevron {
            transform: rotate(180deg);
        }

        .sidebar-submenu {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            transition: grid-template-rows .3s ease, opacity .25s ease;
        }

        .sidebar-group.open .sidebar-submenu {
            grid-template-rows: 1fr;
            opacity: 1;
        }

        .sidebar-submenu-inner {
            overflow: hidden;
            min-height: 0;
            padding-left: 12px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding-top: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 11px 13px;
            border-radius: 9px;
            color: var(--text-muted);
            font-size: 13px;
            white-space: nowrap;
            transition: all .25s ease;
        }

        .sidebar-menu a i {
            width: 20px;
            min-width: 20px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-menu a:hover {
            background: rgba(139, 92, 246, .12);
            color: white;
            transform: translateX(3px);
        }

        .sidebar-menu a.active {
            background: linear-gradient(100deg, #7139D8, #9333EA);
            color: white;
            box-shadow: 0 5px 18px rgba(139, 92, 246, .20);
        }

        /* SIDEBAR FOOTER */

        .sidebar-footer {
            margin-top: auto;
            padding: 18px 10px 5px;
            border-top: 1px solid var(--border-color);
            white-space: nowrap;
        }

        .sidebar-footer p {
            color: var(--text-muted);
            font-size: 11px;
            line-height: 1.8;
        }

        /* ==============================
           COLLAPSED SIDEBAR - DESKTOP
        ============================== */

        body.sidebar-collapsed .sidebar {
            width: var(--sidebar-collapsed-width);
            min-width: var(--sidebar-collapsed-width);
            padding-left: 12px;
            padding-right: 12px;
        }

        body.sidebar-collapsed .logo-text,
        body.sidebar-collapsed .group-name,
        body.sidebar-collapsed .group-chevron,
        body.sidebar-collapsed .sidebar-submenu,
        body.sidebar-collapsed .sidebar-footer {
            display: none;
        }

        body.sidebar-collapsed .sidebar-logo {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }

        body.sidebar-collapsed .menu-group-toggle {
            justify-content: center;
            padding: 14px 8px;
        }

        body.sidebar-collapsed .sidebar-menu a {
            justify-content: center;
            padding: 13px 8px;
        }

        body.sidebar-collapsed .sidebar-menu a span {
            display: none;
        }

        body.sidebar-collapsed .sidebar-menu a i {
            font-size: 17px;
        }

        /* ==============================
           MAIN AREA
        ============================== */

        .main-area {
            flex: 1;
            min-width: 0;
            transition: margin .3s ease;
        }

        /* ==============================
           NAVBAR
        ============================== */

        .navbar {
            min-height: 80px;
            background: rgba(13, 21, 48, .90);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 12px 30px;
            position: relative;
            z-index: 200;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 17px;
            min-width: 0;
        }

        /* HAMBURGER BUTTON */

        .sidebar-toggle {
            width: 43px;
            height: 43px;
            min-width: 43px;
            border: 1px solid rgba(148, 163, 184, .25);
            border-radius: 11px;
            background: transparent;
            color: var(--text-main);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            transition: all .25s ease;
        }

        .sidebar-toggle:hover {
            background: rgba(139, 92, 246, .15);
            border-color: var(--primary);
            color: var(--cyan);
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

        /* ==============================
           NOTIFICATIONS
        ============================== */

        .notification-wrapper {
            position: relative;
        }

        .notification-btn {
            position: relative;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-main);
            cursor: pointer;
            font-size: 16px;
            transition: all .3s ease;
        }

        .notification-btn:hover,
        .notification-btn.active {
            background: var(--bg-card-hover);
            color: var(--cyan);
            border-color: rgba(34, 211, 238, .3);
        }

        .notification-badge {
            position: absolute;
            top: -7px;
            right: -7px;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 20px;
            background: #EF4444;
            color: white;
            font-size: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--bg-sidebar);
        }

        .notification-dropdown {
            position: absolute;
            top: calc(100% + 15px);
            right: 0;
            width: 370px;
            max-width: calc(100vw - 30px);
            background: #111E40;
            border: 1px solid rgba(148, 163, 184, .18);
            border-radius: 15px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, .45);
            overflow: hidden;
            display: none;
            z-index: 1000;
        }

        .notification-dropdown.show {
            display: block;
            animation: notificationAppear .2s ease;
        }

        @keyframes notificationAppear {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .notification-dropdown-header {
            padding: 17px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-color);
        }

        .notification-dropdown-header h3 {
            font-size: 14px;
            color: var(--text-main);
        }

        .notification-dropdown-header span {
            font-size: 10px;
            color: var(--cyan);
            background: rgba(34, 211, 238, .10);
            padding: 5px 8px;
            border-radius: 20px;
        }

        .notification-dropdown-list {
            max-height: 360px;
            overflow-y: auto;
        }

        .notification-dropdown-list::-webkit-scrollbar {
            width: 5px;
        }

        .notification-dropdown-list::-webkit-scrollbar-thumb {
            background: #37456B;
            border-radius: 10px;
        }

        .notification-dropdown-item {
            display: flex;
            gap: 12px;
            padding: 15px 17px;
            border-bottom: 1px solid var(--border-color);
            transition: .2s;
        }

        .notification-dropdown-item:hover {
            background: rgba(139, 92, 246, .09);
        }

        .notification-dropdown-item.unread {
            background: rgba(139, 92, 246, .07);
            border-left: 3px solid var(--primary);
        }

        .dropdown-notification-icon {
            width: 36px;
            height: 36px;
            min-width: 36px;
            border-radius: 10px;
            background: rgba(139, 92, 246, .16);
            color: #A78BFA;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .dropdown-notification-content {
            flex: 1;
            min-width: 0;
        }

        .dropdown-notification-content h4 {
            color: var(--text-main);
            font-size: 12px;
            margin-bottom: 5px;
        }

        .dropdown-notification-content p {
            color: var(--text-muted);
            font-size: 11px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .dropdown-notification-time {
            display: block;
            color: #64748B;
            font-size: 10px;
            margin-top: 7px;
        }

        .notification-empty-dropdown {
            padding: 35px 20px;
            text-align: center;
        }

        .notification-empty-dropdown i {
            font-size: 25px;
            color: #64748B;
            margin-bottom: 12px;
        }

        .notification-empty-dropdown p {
            font-size: 12px;
            color: var(--text-muted);
        }

        .notification-dropdown-footer {
            padding: 13px 17px;
            border-top: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .notification-dropdown-footer a {
            text-align: center;
            color: var(--cyan);
            font-size: 12px;
            font-weight: 600;
        }

        .notification-dropdown-footer a:hover {
            color: #A5F3FC;
        }

        .mark-all-dropdown-form {
            width: 100%;
        }

        .mark-all-dropdown-btn {
            width: 100%;
            padding: 9px;
            border: 1px solid rgba(139, 92, 246, .25);
            background: rgba(139, 92, 246, .10);
            color: #C4B5FD;
            border-radius: 8px;
            font-size: 11px;
            cursor: pointer;
            transition: .3s;
        }

        .mark-all-dropdown-btn:hover {
            background: rgba(139, 92, 246, .20);
        }

        /* ==============================
           ADMIN PROFILE
        ============================== */

        .user-avatar {
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--pink));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
            color: white;
        }

        .user-info p {
            font-size: 13px;
            font-weight: 600;
        }

        .user-info span {
            color: var(--text-muted);
            font-size: 11px;
        }

        /* LOGOUT */

        .logout-form {
            margin: 0;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 15px;
            border: 1px solid rgba(239, 68, 68, .3);
            border-radius: 10px;
            background: rgba(239, 68, 68, .10);
            color: #F87171;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all .3s ease;
            white-space: nowrap;
        }

        .logout-btn:hover {
            background: #DC2626;
            color: white;
            border-color: #DC2626;
        }

        /* CONTENT */

        .content {
            padding: 35px;
            min-width: 0;
        }

        /* MOBILE OVERLAY */

        .sidebar-overlay {
            display: none;
        }

        /* ==============================
           RESPONSIVE
        ============================== */

        @media (max-width: 900px) {
            .content {
                padding: 25px;
            }

            .navbar {
                padding: 12px 20px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 270px;
                min-width: 270px;
                height: 100vh;
                transform: translateX(-100%);
                box-shadow: 10px 0 35px rgba(0, 0, 0, .35);
            }

            body.mobile-sidebar-open .sidebar {
                transform: translateX(0);
            }

            body.sidebar-collapsed .sidebar {
                width: 270px;
                min-width: 270px;
                padding: 22px 16px;
            }

            body.sidebar-collapsed .logo-text,
            body.sidebar-collapsed .group-name,
            body.sidebar-collapsed .group-chevron,
            body.sidebar-collapsed .sidebar-footer {
                display: initial;
            }

            body.sidebar-collapsed .sidebar-submenu {
                display: grid;
            }

            body.sidebar-collapsed .sidebar-logo {
                justify-content: flex-start;
            }

            body.sidebar-collapsed .menu-group-toggle {
                justify-content: flex-start;
            }

            body.sidebar-collapsed .sidebar-menu a {
                justify-content: flex-start;
            }

            body.sidebar-collapsed .sidebar-menu a span {
                display: inline;
            }

            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .55);
                z-index: 250;
            }

            body.mobile-sidebar-open .sidebar-overlay {
                display: block;
            }

            .navbar {
                min-height: 75px;
                padding: 12px 15px;
                gap: 10px;
            }

            .navbar-welcome h2 {
                font-size: 16px;
            }

            .navbar-welcome p {
                font-size: 10px;
            }

            .navbar-user {
                gap: 8px;
            }

            .user-info {
                display: none;
            }

            .logout-btn {
                padding: 10px 12px;
                font-size: 12px;
            }

            .content {
                padding: 18px;
            }

            .notification-dropdown {
                right: -90px;
            }
        }

        @media (max-width: 380px) {
            .navbar-left {
                gap: 9px;
            }

            .navbar-welcome p {
                display: none;
            }

            .notification-btn {
                width: 36px;
                height: 36px;
            }

            .notification-dropdown {
                right: -75px;
            }

            .logout-btn span {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->

    <aside class="sidebar" id="adminSidebar">

        <div class="sidebar-logo">
            <div class="logo-icon">
                <i class="fas fa-shield-halved"></i>
            </div>

            <div class="logo-text">
                Scam<span>Alert</span>
            </div>
        </div>

        <!-- GROUPE PRINCIPAL -->

        <div class="sidebar-group {{ request()->routeIs('admin.dashboard', 'admin.users.*', 'admin.reports.*', 'admin.intelligence.*') ? 'open' : '' }}">

            <button type="button"
                    class="menu-group-toggle"
                    aria-expanded="{{ request()->routeIs('admin.dashboard', 'admin.users.*', 'admin.reports.*', 'admin.intelligence.*') ? 'true' : 'false' }}">

                <i class="fas fa-layer-group group-icon"></i>
                <span class="group-name">Principal</span>
                <i class="fas fa-chevron-down group-chevron"></i>
            </button>

            <div class="sidebar-submenu">
                <div class="sidebar-submenu-inner">
                    <nav class="sidebar-menu">

                        <a href="{{ route('admin.dashboard') }}"
                           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-chart-pie"></i>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('admin.users.index') }}"
                           class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i>
                            <span>Utilisateurs</span>
                        </a>

                        <a href="{{ route('admin.reports.index') }}"
                           class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                            <i class="fas fa-triangle-exclamation"></i>
                            <span>Signalements</span>
                        </a>

                        <a href="{{ route('admin.intelligence.index') }}"
                           class="{{ request()->routeIs('admin.intelligence.*') ? 'active' : '' }}">
                            <i class="fas fa-brain"></i>
                            <span>Scam Intelligence</span>
                        </a>

                    </nav>
                </div>
            </div>
        </div>

        <!-- GROUPE GESTION -->

        <div class="sidebar-group {{ request()->routeIs('admin.tips.*', 'admin.categories.*', 'admin.notifications.*', 'admin.activity-logs.*', 'admin.settings.*') ? 'open' : '' }}">

            <button type="button"
                    class="menu-group-toggle"
                    aria-expanded="{{ request()->routeIs('admin.tips.*', 'admin.categories.*', 'admin.notifications.*', 'admin.activity-logs.*', 'admin.settings.*') ? 'true' : 'false' }}">

                <i class="fas fa-sliders group-icon"></i>
                <span class="group-name">Gestion</span>
                <i class="fas fa-chevron-down group-chevron"></i>
            </button>

            <div class="sidebar-submenu">
                <div class="sidebar-submenu-inner">
                    <nav class="sidebar-menu">

                        <a href="{{ route('admin.tips.index') }}"
                           class="{{ request()->routeIs('admin.tips.*') ? 'active' : '' }}">
                            <i class="fas fa-lightbulb"></i>
                            <span>Conseils</span>
                        </a>

                        <a href="{{ route('admin.categories.index') }}"
                           class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                            <i class="fas fa-layer-group"></i>
                            <span>Catégories</span>
                        </a>

                        <a href="{{ route('admin.notifications.index') }}"
                           class="{{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                            <i class="fas fa-bell"></i>
                            <span>Notifications</span>
                        </a>

                        <a href="{{ route('admin.activity-logs.index') }}"
                           class="{{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">
                            <i class="fas fa-clock-rotate-left"></i>
                            <span>Activity Logs</span>
                        </a>

                        <a href="{{ route('admin.settings.index') }}"
                           class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                            <i class="fas fa-gear"></i>
                            <span>Paramètres</span>
                        </a>

                    </nav>
                </div>
            </div>
        </div>

        <!-- SIDEBAR FOOTER -->

        <div class="sidebar-footer">
            <p>
                <i class="fas fa-shield-alt"></i>
                ScamAlert Admin
            </p>
            <p>Security Management Platform</p>
            <p>© 2026 - Tous droits réservés</p>
        </div>

    </aside>

    <!-- MOBILE OVERLAY -->

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN AREA -->

    <div class="main-area">

        <!-- NAVBAR -->

        <header class="navbar">

            <div class="navbar-left">

                <!-- HAMBURGER BUTTON -->

                <button type="button"
                        class="sidebar-toggle"
                        id="sidebarToggle"
                        aria-label="Ouvrir ou fermer le menu"
                        aria-expanded="true"
                        title="Menu">

                    <i class="fas fa-bars"></i>
                </button>

                <div class="navbar-welcome">
                    <h2>@yield('page-heading', 'Dashboard')</h2>
                    <p>Bienvenue dans votre espace d'administration.</p>
                </div>

            </div>

            <!-- ADMIN INFORMATION -->

            <div class="navbar-user">

                <!-- NOTIFICATIONS -->

                @php
                    $adminNotifications = auth()->user()
                        ->unreadNotifications()
                        ->latest()
                        ->take(5)
                        ->get();

                    $adminUnreadCount = auth()->user()
                        ->unreadNotifications()
                        ->count();
                @endphp

                <div class="notification-wrapper" id="notificationWrapper">

                    <button class="notification-btn"
                            id="notificationToggle"
                            type="button"
                            title="Notifications"
                            aria-label="Ouvrir les notifications"
                            aria-expanded="false"
                            aria-controls="notificationDropdown">

                        <i class="fas fa-bell"></i>

                        @if($adminUnreadCount > 0)
                            <span class="notification-badge">
                                {{ $adminUnreadCount > 99 ? '99+' : $adminUnreadCount }}
                            </span>
                        @endif

                    </button>

                    <!-- NOTIFICATION DROPDOWN -->

                    <div class="notification-dropdown" id="notificationDropdown">

                        <div class="notification-dropdown-header">
                            <h3>Notifications</h3>
                            <span>{{ $adminUnreadCount }} non lue(s)</span>
                        </div>

                        <div class="notification-dropdown-list">

                            @forelse($adminNotifications as $notification)

                                <form action="{{ route('admin.notifications.read', $notification->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="notification-dropdown-item unread"
                                            style="width:100%; text-align:left; border-top:0; border-right:0; border-bottom:1px solid var(--border-color); border-radius:0; cursor:pointer; background:transparent; color:inherit;">

                                        <div class="dropdown-notification-icon">
                                            <i class="fas fa-file-circle-exclamation"></i>
                                        </div>

                                        <div class="dropdown-notification-content">

                                            <h4>
                                                {{ $notification->data['title'] ?? 'Notification' }}
                                            </h4>

                                            <p>
                                                {{ $notification->data['message'] ?? 'Nouvelle activité sur ScamAlert.' }}
                                            </p>

                                            <span class="dropdown-notification-time">
                                                <i class="far fa-clock"></i>
                                                {{ $notification->created_at->diffForHumans() }}
                                            </span>

                                        </div>

                                    </button>

                                </form>

                            @empty

                                <div class="notification-empty-dropdown">
                                    <i class="far fa-bell-slash"></i>
                                    <p>Aucune nouvelle notification.</p>
                                </div>

                            @endforelse

                        </div>

                        <div class="notification-dropdown-footer">

                            @if($adminUnreadCount > 0)

                                <form action="{{ route('admin.notifications.read-all') }}"
                                      method="POST"
                                      class="mark-all-dropdown-form">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="mark-all-dropdown-btn">
                                        <i class="fas fa-check-double"></i>
                                        Tout marquer comme lu
                                    </button>

                                </form>

                            @endif

                            <a href="{{ route('admin.notifications.index') }}">
                                Voir toutes les notifications
                                <i class="fas fa-arrow-right"></i>
                            </a>

                        </div>

                    </div>

                </div>

                <!-- ADMIN AVATAR -->

                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="user-info">
                    <p>{{ auth()->user()->name }}</p>
                    <span>Admin Account</span>
                </div>

                <!-- LOGOUT -->

                <form action="{{ route('logout') }}"
                      method="POST"
                      class="logout-form">

                    @csrf

                    <button type="submit" class="logout-btn">
                        <i class="fas fa-right-from-bracket"></i>
                        <span>Déconnexion</span>
                    </button>

                </form>

            </div>

        </header>

        <!-- PAGE CONTENT -->

        <main class="content">
            @yield('content')
        </main>

    </div>

</div>

<!-- JAVASCRIPT -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ==========================
       SIDEBAR HAMBURGER
    ========================== */

    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarGroups = document.querySelectorAll('.sidebar-group');

    function isMobile() {
        return window.innerWidth <= 650;
    }

    function updateToggleIcon() {
        if (!sidebarToggle) return;

        const icon = sidebarToggle.querySelector('i');

        if (isMobile()) {
            icon.className = document.body.classList.contains('mobile-sidebar-open')
                ? 'fas fa-xmark'
                : 'fas fa-bars';
        } else {
            icon.className = document.body.classList.contains('sidebar-collapsed')
                ? 'fas fa-bars'
                : 'fas fa-bars';
        }

        sidebarToggle.setAttribute(
            'aria-expanded',
            document.body.classList.contains('mobile-sidebar-open') ||
            !document.body.classList.contains('sidebar-collapsed')
                ? 'true'
                : 'false'
        );
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {

            if (isMobile()) {
                document.body.classList.toggle('mobile-sidebar-open');
            } else {
                document.body.classList.toggle('sidebar-collapsed');
            }

            updateToggleIcon();
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function () {
            document.body.classList.remove('mobile-sidebar-open');
            updateToggleIcon();
        });
    }

    /* ==========================
       ACCORDION GROUPS
    ========================== */

    sidebarGroups.forEach(function (group) {

        const toggle = group.querySelector('.menu-group-toggle');

        if (!toggle) return;

        toggle.addEventListener('click', function () {

            if (document.body.classList.contains('sidebar-collapsed') && !isMobile()) {
                document.body.classList.remove('sidebar-collapsed');
                updateToggleIcon();
            }

            const isOpen = group.classList.toggle('open');

            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

        });

    });

    /* Close sidebar after choosing a link on mobile */

    document.querySelectorAll('.sidebar-menu a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (isMobile()) {
                document.body.classList.remove('mobile-sidebar-open');
                updateToggleIcon();
            }
        });
    });

    /* Close mobile sidebar if window becomes desktop */

    window.addEventListener('resize', function () {
        if (!isMobile()) {
            document.body.classList.remove('mobile-sidebar-open');
        }
        updateToggleIcon();
    });

    updateToggleIcon();


    /* ==========================
       NOTIFICATIONS DROPDOWN
    ========================== */

    const notificationToggle = document.getElementById('notificationToggle');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationWrapper = document.getElementById('notificationWrapper');

    if (notificationToggle && notificationDropdown && notificationWrapper) {

        notificationToggle.addEventListener('click', function (event) {

            event.stopPropagation();

            const isOpen = notificationDropdown.classList.toggle('show');

            notificationToggle.classList.toggle('active', isOpen);

            notificationToggle.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );

        });

        document.addEventListener('click', function (event) {

            if (!notificationWrapper.contains(event.target)) {

                notificationDropdown.classList.remove('show');
                notificationToggle.classList.remove('active');

                notificationToggle.setAttribute('aria-expanded', 'false');

            }

        });

        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape') {

                notificationDropdown.classList.remove('show');
                notificationToggle.classList.remove('active');

                notificationToggle.setAttribute('aria-expanded', 'false');

                document.body.classList.remove('mobile-sidebar-open');
                updateToggleIcon();

            }

        });

    }

});
</script>

@stack('scripts')

</body>
</html>
