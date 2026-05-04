<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Présence App')</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @yield('styles')
    <style>
        :root {
            --bg: #faf6f6ff;
            --surface: #FFFFFF;
            --border: #C8CDD1;
            --primary: #09C8EA;
            --primary-dark: #07A8C5;
            --primary-light: #E0F9FC;
            --success: #6ECC8E;
            --success-light: #F0FBF4;
            --danger: #E57373;
            --danger-light: #FDECEA;
            --text: #111111;
            --muted: #666666;
            --shadow: 0 2px 8px rgba(0,0,0,0.07);
            --radius-sm: 8px;
            --radius-md: 10px;
            --radius-lg: 12px;
            --sidebar-width: 250px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: var(--bg); font-family: 'DM Sans', sans-serif; color: var(--text); min-height: 100vh; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 200;
            box-shadow: 2px 0 8px rgba(0,0,0,0.04);
        }

        .sidebar-header {
            padding: 1.2rem 1.2rem 1rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }
        .sidebar-logo {
            width: 36px; height: 36px;
            background: var(--primary);
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(9,200,234,0.3);
        }
        .sidebar-app-name { font-size: 0.95rem; font-weight: 700; color: var(--text); }
        .sidebar-app-sub { font-size: 0.72rem; color: var(--muted); }

        .sidebar-nav { flex: 1; padding: 1rem 0.75rem; overflow-y: auto; }

        .nav-section-label {
            font-size: 0.68rem;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.5rem 0.5rem 0.4rem;
            margin-top: 0.5rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.65rem 0.75rem;
            border-radius: var(--radius-sm);
            text-decoration: none;
            color: var(--muted);
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.15s;
            margin-bottom: 0.1rem;
        }
        .nav-item:hover { background: var(--bg); color: var(--text); }
        .nav-item.active { background: var(--primary-light); color: var(--primary-dark); font-weight: 600; }
        .nav-item.active .nav-icon { color: var(--primary-dark); }
        .nav-icon { width: 18px; height: 18px; flex-shrink: 0; }

        .nav-badge {
            margin-left: auto;
            background: var(--danger);
            color: white;
            border-radius: 20px;
            padding: 0.1rem 0.5rem;
            font-size: 0.68rem;
            font-weight: 700;
        }

        .sidebar-footer {
            padding: 0.9rem 0.75rem;
            border-top: 1px solid var(--border);
        }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.6rem 0.5rem;
            margin-bottom: 0.5rem;
        }
        .user-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary-dark);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.75rem;
            flex-shrink: 0;
        }
        .user-info { overflow: hidden; }
        .user-name { font-size: 0.82rem; font-weight: 600; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-role { font-size: 0.72rem; color: var(--muted); }

        .btn-logout-sidebar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            padding: 0.6rem;
            border-radius: var(--radius-sm);
            border: 1px solid #FECACA;
            background: var(--danger-light);
            color: var(--danger);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-logout-sidebar:hover { background: var(--danger); color: white; border-color: var(--danger); }

        /* ===== MAIN CONTENT ===== */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .main-content { padding: 1.5rem 2rem; flex: 1; }

        /* ===== NAVBAR MOBILE ===== */
        .navbar-mobile {
            display: none;
            background: var(--primary);
            height: 56px;
            padding: 0 1rem;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 150;
        }
        .navbar-mobile-left { display: flex; align-items: center; gap: 0.6rem; }
        .navbar-mobile-logo { width: 30px; height: 30px; background: rgba(255,255,255,0.2); border-radius: 6px; display: flex; align-items: center; justify-content: center; }
        .navbar-mobile-title { font-size: 0.9rem; font-weight: 700; color: white; }
        .navbar-mobile-right { display: flex; align-items: center; gap: 0.6rem; }
        .mobile-avatar { width: 30px; height: 30px; border-radius: 50%; background: rgba(255,255,255,0.2); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.72rem; }
        .hamburger { background: none; border: none; cursor: pointer; color: white; display: flex; align-items: center; padding: 0.2rem; }

        /* ===== DRAWER MOBILE ===== */
        .drawer-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 300;
        }
        .drawer-overlay.open { display: block; }

        .drawer {
            position: fixed;
            top: 0; left: -100%;
            width: 260px;
            height: 100vh;
            background: var(--surface);
            z-index: 400;
            transition: left 0.25s ease;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }
        .drawer.open { left: 0; }

        .drawer-header {
            padding: 1.2rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .drawer-logo-row { display: flex; align-items: center; gap: 0.7rem; }
        .drawer-close { background: none; border: none; cursor: pointer; color: var(--muted); display: flex; align-items: center; }
        .drawer-nav { flex: 1; padding: 1rem 0.75rem; overflow-y: auto; }
        .drawer-footer { padding: 0.9rem 0.75rem; border-top: 1px solid var(--border); }
        .drawer-user { display: flex; align-items: center; gap: 0.7rem; padding: 0.5rem; margin-bottom: 0.75rem; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .navbar-mobile { display: flex; }
            .main-wrapper { margin-left: 0; }
            .main-content { padding: 1rem; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR DESKTOP -->
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
        </div>
        <div>
            <div class="sidebar-app-name">Présence App</div>
            <div class="sidebar-app-sub">Gestion de présence</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Principal</div>

        <a href="{{ route('dashboard.index') }}" class="nav-item {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            Dashboard
        </a>

        <a href="{{ route('attendance.point') }}" class="nav-item {{ request()->routeIs('attendance.point') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            Pointer ma présence
        </a>

        @if(auth()->user()->isAdminOrManager())
        <div class="nav-section-label">Gestion</div>

        <a href="{{ route('reports.index') }}" class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg>
            Rapports
        </a>
        @endif

        @if(auth()->user()->isAdmin())
        <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.index') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Employés
        </a>

        <a href="{{ route('users.pending') }}" class="nav-item {{ request()->routeIs('users.pending') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
            Demandes
            @php $pending = \App\Models\User::where('is_approved', false)->count(); @endphp
            @if($pending > 0)<span class="nav-badge">{{ $pending }}</span>@endif
        </a>

        <a href="{{ route('attendance.location') }}" class="nav-item {{ request()->routeIs('attendance.location') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/></svg>
            Localisation
        </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="user-avatar">{{ auth()->user()->first_name[0] }}{{ auth()->user()->last_name[0] }}</div>
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->full_name }}</div>
                <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
        <a href="{{ route('logout') }}" class="btn-logout-sidebar">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Déconnexion
        </a>
    </div>
</aside>

<!-- NAVBAR MOBILE -->
<div class="navbar-mobile">
    <div class="navbar-mobile-left">
        <div class="navbar-mobile-logo">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
        </div>
        <span class="navbar-mobile-title">Présence App</span>
    </div>
    <div class="navbar-mobile-right">
        <div class="mobile-avatar">{{ auth()->user()->first_name[0] }}{{ auth()->user()->last_name[0] }}</div>
        <button class="hamburger" onclick="toggleDrawer()">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
    </div>
</div>

<!-- DRAWER MOBILE -->
<div class="drawer-overlay" id="overlay" onclick="toggleDrawer()"></div>
<div class="drawer" id="drawer">
    <div class="drawer-header">
        <div class="drawer-logo-row">
            <div class="sidebar-logo">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            </div>
            <div>
                <div class="sidebar-app-name">Présence App</div>
                <div class="sidebar-app-sub">Gestion de présence</div>
            </div>
        </div>
        <button class="drawer-close" onclick="toggleDrawer()">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
        </button>
    </div>

    <nav class="drawer-nav">
        <div class="nav-section-label">Principal</div>
        <a href="{{ route('dashboard.index') }}" class="nav-item {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            Dashboard
        </a>
        <a href="{{ route('attendance.point') }}" class="nav-item {{ request()->routeIs('attendance.point') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            Pointer ma présence
        </a>

        @if(auth()->user()->isAdminOrManager())
        <div class="nav-section-label">Gestion</div>
        <a href="{{ route('reports.index') }}" class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg>
            Rapports
        </a>
        @endif

        @if(auth()->user()->isAdmin())
        <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.index') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Employés
        </a>
        <a href="{{ route('users.pending') }}" class="nav-item {{ request()->routeIs('users.pending') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
            Demandes
            @if($pending > 0)<span class="nav-badge">{{ $pending }}</span>@endif
        </a>
        <a href="{{ route('attendance.location') }}" class="nav-item {{ request()->routeIs('attendance.location') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/></svg>
            Localisation
        </a>
        @endif
    </nav>

    <div class="drawer-footer">
        <div class="drawer-user">
            <div class="user-avatar">{{ auth()->user()->first_name[0] }}{{ auth()->user()->last_name[0] }}</div>
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->full_name }}</div>
                <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
        <a href="{{ route('logout') }}" class="btn-logout-sidebar">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Déconnexion
        </a>
    </div>
</div>

<!-- CONTENU PRINCIPAL -->
<div class="main-wrapper">
    <div class="main-content">
        @yield('content')
    </div>
</div>

<script>
function toggleDrawer() {
    document.getElementById('drawer').classList.toggle('open');
    document.getElementById('overlay').classList.toggle('open');
}
</script>

@yield('scripts')

</body>
</html>