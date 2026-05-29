<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'MyApp') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Geist:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ── Reset & Base ── */
        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Geist', system-ui, sans-serif;
            background: #F0EDE8;
            color: #1a1a1a;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Layout Shell ── */
        html, body { height: 100%; margin: 0; }
        .layout { display: flex; height: 100vh; overflow: hidden; }

        /* ════════════════════════════════
           SIDEBAR
        ════════════════════════════════ */
        .sidebar {
            width: 268px;
            flex-shrink: 0;
            background: #0A0F1E;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            height: 100vh;
        }

        /* subtle dot-grid texture */
        .sidebar::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 22px 22px;
            pointer-events: none;
        }

        /* warm glow top-left */
        .sidebar::after {
            content: '';
            position: absolute;
            top: -80px;
            left: -80px;
            width: 280px;
            height: 280px;
            background: radial-gradient(circle, rgba(196,160,100,0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        /* ── Logo ── */
        .sidebar-logo {
            padding: 28px 24px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            position: relative;
            z-index: 1;
        }

        .logo-lockup { display: flex; align-items: center; gap: 14px; }

        .logo-mark {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(196,160,100,0.25) 0%, rgba(196,160,100,0.08) 100%);
            border: 1px solid rgba(196,160,100,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .logo-mark span {
            font-family: 'Instrument Serif', serif;
            font-size: 20px;
            color: #C4A064;
            line-height: 1;
        }

        .logo-text h1 {
            font-family: 'Instrument Serif', serif;
            font-size: 19px;
            font-weight: 400;
            color: #F5F0E8;
            letter-spacing: -0.01em;
            margin: 0 0 2px;
            line-height: 1;
        }

        .logo-text p {
            font-size: 11px;
            color: rgba(255,255,255,0.35);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin: 0;
        }

        /* ── Nav ── */
        .sidebar-nav {
            flex: 1;
            padding: 20px 16px;
            position: relative;
            z-index: 1;
        }

        .nav-section-label {
            font-size: 10px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.22);
            padding: 0 12px;
            margin-bottom: 10px;
            margin-top: 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            text-decoration: none;
            transition: background 0.18s, color 0.18s;
            position: relative;
            margin-bottom: 2px;
        }

        .nav-item:not(.active):hover {
            background: rgba(255,255,255,0.05);
        }

        .nav-item.active {
            background: rgba(196,160,100,0.1);
            border: 1px solid rgba(196,160,100,0.18);
        }

        /* active indicator bar */
        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 20px;
            background: #C4A064;
            border-radius: 0 3px 3px 0;
        }

        .nav-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background 0.18s;
        }

        .nav-item:not(.active) .nav-icon {
            background: rgba(255,255,255,0.05);
        }

        .nav-item.active .nav-icon {
            background: rgba(196,160,100,0.15);
        }

        .nav-icon svg {
            width: 17px;
            height: 17px;
        }

        .nav-item:not(.active) .nav-icon svg { color: rgba(255,255,255,0.45); }
        .nav-item.active .nav-icon svg { color: #C4A064; }

        .nav-text h2 {
            font-size: 13.5px;
            font-weight: 500;
            margin: 0 0 1px;
            line-height: 1;
        }

        .nav-item:not(.active) .nav-text h2 { color: rgba(255,255,255,0.6); }
        .nav-item.active .nav-text h2 { color: #F5F0E8; }

        .nav-text p {
            font-size: 11px;
            margin: 0;
            line-height: 1;
        }

        .nav-item:not(.active) .nav-text p { color: rgba(255,255,255,0.25); }
        .nav-item.active .nav-text p { color: rgba(196,160,100,0.6); }

        /* ── User Card ── */
        .sidebar-user {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.06);
            position: relative;
            z-index: 1;
        }

        .user-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 14px;
            padding: 16px;
        }

        .user-info { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #C4A064, #8a6d3c);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 15px;
            color: #fff;
            flex-shrink: 0;
        }

        .user-meta small {
            display: block;
            font-size: 10px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            margin-bottom: 3px;
        }

        .user-meta strong {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: rgba(255,255,255,0.85);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 140px;
        }

        .btn-logout {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: rgba(220,60,60,0.12);
            border: 1px solid rgba(220,60,60,0.2);
            color: rgba(240,130,120,0.9);
            border-radius: 9px;
            padding: 10px;
            font-size: 13px;
            font-weight: 500;
            font-family: 'Geist', sans-serif;
            cursor: pointer;
            transition: background 0.18s, border-color 0.18s, color 0.18s;
        }

        .btn-logout:hover {
            background: rgba(220,60,60,0.22);
            border-color: rgba(220,60,60,0.35);
            color: #f08070;
        }

        .btn-logout svg { width: 15px; height: 15px; }

        /* ════════════════════════════════
           MAIN AREA
        ════════════════════════════════ */
        .main-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            height: 100vh;
            overflow-y: auto;
        }

        /* ── Topbar ── */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(240,237,232,0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0,0,0,0.07);
            padding: 0 36px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-left h1 {
            font-size: 17px;
            font-weight: 600;
            color: #1a1a1a;
            margin: 0 0 2px;
            letter-spacing: -0.01em;
        }

        .topbar-left p {
            font-size: 12px;
            color: #888;
            margin: 0;
        }

        .topbar-right { display: flex; align-items: center; gap: 10px; }

        .topbar-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #fff;
            border: 1px solid rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .topbar-btn:hover { border-color: rgba(0,0,0,0.15); box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .topbar-btn svg { width: 17px; height: 17px; color: #555; }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fff;
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: 12px;
            padding: 6px 12px 6px 6px;
        }

        .topbar-avatar {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #0A0F1E;
            color: #C4A064;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
        }

        .topbar-user-info h2 {
            font-size: 12.5px;
            font-weight: 600;
            color: #1a1a1a;
            margin: 0;
            line-height: 1.2;
        }

        .topbar-user-info p {
            font-size: 11px;
            color: #aaa;
            margin: 0;
        }

        /* ── Page Content ── */
        .page-content {
            padding: 32px 36px;
            flex: 1;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .topbar { padding: 0 20px; }
            .page-content { padding: 20px; }
        }
    </style>
</head>

<body>
<div class="layout">

    <!-- ════ SIDEBAR ════ -->
    <aside class="sidebar">

        <!-- Logo -->
        <div class="sidebar-logo">
            <div class="logo-lockup">
                <div class="logo-mark">
                    <span>M</span>
                </div>
                <div class="logo-text">
                    <h1>{{ config('app.name', 'MyApp') }}</h1>
                    <p>Student Management</p>
                </div>
            </div>
        </div>

        <!-- Nav -->
        <nav class="sidebar-nav">
            <p class="nav-section-label">Main Menu</p>

            <!-- Dashboard -->
            <a href="{{ route('dashboard.siswa') }}"
               class="nav-item {{ request()->routeIs('dashboard.siswa') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zm0 8a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1v-6zm-10 4a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1v-2z"/>
                    </svg>
                </div>
                <div class="nav-text">
                    <h2>Dashboard</h2>
                    <p>Overview siswa</p>
                </div>
            </a>

            <!-- Absensi -->
            <a href="{{ route('absensi.siswa') }}"
               class="nav-item {{ request()->routeIs('absensi.siswa') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <div class="nav-text">
                    <h2>Absensi</h2>
                    <p>Kehadiran siswa</p>
                </div>
            </a>

            <!-- Profil -->
            <a href="{{ route('profile.edit') }}"
               class="nav-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="nav-text">
                    <h2>Profil</h2>
                    <p>Pengaturan akun</p>
                </div>
            </a>
        </nav>

        <!-- User Card -->
        <div class="sidebar-user">
            <div class="user-card">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="user-meta">
                        <small>Login sebagai</small>
                        <strong>{{ Auth::user()->name }}</strong>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>

    </aside>

    <!-- ════ MAIN ════ -->
    <main class="main-area">

        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-left">
                <h1>Dashboard</h1>
                <p>Selamat datang kembali, {{ Auth::user()->name }}</p>
            </div>

            <div class="topbar-right">
                <button class="topbar-btn" aria-label="Notifikasi">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </button>

                <div class="topbar-user">
                    <div class="topbar-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="topbar-user-info">
                        <h2>{{ Auth::user()->name }}</h2>
                        <p>Siswa</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="page-content">
            @yield('content')
        </div>

    </main>

</div>
</body>
</html>