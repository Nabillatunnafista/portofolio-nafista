<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Nafista Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --bg:       #090c12;
            --surface: #111520;
            --card:     #151c28;
            --border:   rgba(255,255,255,0.07);
            --orange:   #f97316;
            --orange2: rgba(249,115,22,0.1);
            --white:    #eef0f4;
            --gray:     #a0aec0; /* Lebih cerah dari sebelumnya (#7a8494) */
            --muted:    #718096; /* Lebih cerah agar teks kecil terbaca (#3d4757) */
            --red:      #ef4444;
            --green:    #22c55e;
            --fhead:    'Syne', sans-serif;
            --fbody:    'DM Sans', sans-serif;
            --ease:     all 0.25s ease;
            --r:        10px;
            --sidebar: 240px;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { background: var(--bg); color: var(--white); font-family: var(--fbody); line-height: 1.6; display: flex; min-height: 100vh; }
        a { text-decoration: none; color: inherit; }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar); background: var(--surface); border-right: 1px solid var(--border);
            display: flex; flex-direction: column; position: fixed; top: 0; left: 0; height: 100vh; z-index: 50;
        }
        .sidebar-logo {
            padding: 1.5rem 1.25rem; border-bottom: 1px solid var(--border);
            font-family: var(--fhead); font-size: 1.3rem; font-weight: 800; color: var(--orange);
        }
        .sidebar-logo span { color: #fff; }
        .sidebar-label {
            font-size: 0.6rem; text-transform: uppercase; letter-spacing: 0.2em;
            color: var(--muted); padding: 1.25rem 1.25rem 0.5rem; font-weight: 700;
        }
        .sidebar-nav { flex: 1; overflow-y: auto; padding-bottom: 1rem; }
        .nav-item {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.7rem 1.25rem; color: var(--gray);
            font-size: 0.85rem; font-weight: 500; transition: var(--ease); border-left: 3px solid transparent;
        }
        .nav-item:hover { color: var(--white); background: rgba(255,255,255,0.04); }
        .nav-item.active { color: var(--orange); background: var(--orange2); border-left-color: var(--orange); }
        .nav-item i { width: 16px; text-align: center; font-size: 0.85rem; }
        .sidebar-footer { padding: 1rem 1.25rem; border-top: 1px solid var(--border); }
        .logout-btn {
            display: flex; align-items: center; gap: 0.75rem; width: 100%;
            background: none; border: 1px solid var(--border); border-radius: var(--r);
            padding: 0.6rem 1rem; color: var(--gray); font-size: 0.82rem; cursor: pointer;
            transition: var(--ease); font-family: var(--fbody);
        }
        .logout-btn:hover { border-color: var(--red); color: var(--red); }

        /* MAIN */
        .main-content { margin-left: var(--sidebar); flex: 1; display: flex; flex-direction: column; }
        .topbar {
            background: var(--surface); border-bottom: 1px solid var(--border);
            padding: 1rem 2rem; display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 40;
        }
        .topbar-title { font-family: var(--fhead); font-size: 1rem; font-weight: 700; }
        .topbar-user { font-size: 0.82rem; color: var(--gray); display: flex; align-items: center; gap: 0.5rem; }
        .topbar-user i { color: var(--orange); }
        .page-body { padding: 2rem; flex: 1; }

        /* CARDS */
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 14px; }
        .card-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-header h2 { font-family: var(--fhead); font-size: 1rem; font-weight: 700; }
        .card-body { padding: 1.5rem; }

        /* ALERTS */
        .alert { padding: 0.75rem 1rem; border-radius: 8px; font-size: 0.85rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem; }
        .alert-success { background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.25); color: #4ade80; }
        .alert-error   { background: rgba(239,68,68,0.1);  border: 1px solid rgba(239,68,68,0.25);  color: #f87171; }

        /* FORMS */
        .form-group { margin-bottom: 1.1rem; }
        .form-group label { display: block; font-size: 0.75rem; font-weight: 600; color: var(--gray); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.4rem; }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%; background: var(--surface); border: 1px solid var(--border);
            border-radius: 8px; padding: 0.7rem 0.9rem; color: var(--white);
            font-family: var(--fbody); font-size: 0.88rem; outline: none; resize: vertical; transition: var(--ease);
        }
        .form-group input:focus,
        .form-group textarea:focus { border-color: var(--orange); box-shadow: 0 0 0 3px rgba(249,115,22,0.1); }
        .form-error { font-size: 0.72rem; color: #f87171; margin-top: 0.3rem; display: block; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        /* BUTTONS */
        .btn { display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.6rem 1.2rem; border-radius: var(--r); font-family: var(--fhead); font-weight: 700; font-size: 0.82rem; cursor: pointer; transition: var(--ease); border: 2px solid transparent; }
        .btn-primary  { background: var(--orange); color: #fff; border-color: var(--orange); }
        .btn-primary:hover  { background: transparent; color: var(--orange); }
        .btn-ghost    { background: transparent; color: var(--white); border-color: var(--border); }
        .btn-ghost:hover    { border-color: var(--orange); color: var(--orange); }
        .btn-danger   { background: transparent; color: var(--red); border-color: rgba(239,68,68,0.3); }
        .btn-danger:hover   { background: rgba(239,68,68,0.1); }
        .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.75rem; }

        /* TABLE */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        th { text-align: left; padding: 0.75rem 1rem; font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.14em; color: var(--muted); font-weight: 700; border-bottom: 1px solid var(--border); }
        td { padding: 0.85rem 1rem; border-bottom: 1px solid var(--border); color: var(--white); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,0.02); }
        .badge { display: inline-flex; align-items: center; padding: 0.2rem 0.65rem; border-radius: 999px; font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; background: var(--orange2); color: var(--orange); border: 1px solid rgba(249,115,22,0.25); }

        /* STAT CARDS */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 2rem; }
        .stat-card { background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 1.25rem 1.5rem; display: flex; align-items: center; gap: 1rem; }
        .stat-icon { width: 44px; height: 44px; border-radius: 10px; background: var(--orange2); color: var(--orange); display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0; }
        .stat-label { font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.14em; color: var(--muted); font-weight: 700; }
        .stat-value { font-family: var(--fhead); font-size: 1.6rem; font-weight: 800; line-height: 1; }

        /* PAGE HEADER */
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; }
        .page-header h1 { font-family: var(--fhead); font-size: 1.4rem; font-weight: 800; }
        .page-header p { font-size: 0.82rem; color: var(--muted); margin-top: 0.15rem; }
        
        /* Custom Scrollbar untuk Chrome, Safari, dan Edge */
        ::-webkit-scrollbar {
            width: 8px; /* Lebar scrollbar */
        }

        ::-webkit-scrollbar-track {
            background: var(--bg); /* Warna jalur scrollbar disamakan dengan background */
        }

        ::-webkit-scrollbar-thumb {
            background: var(--muted); /* Warna batang scrollbar */
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--orange); /* Warna saat kursor di atas scrollbar */
        }

        /* Untuk Firefox */
        * {
            scrollbar-width: thin;
            scrollbar-color: var(--muted) var(--bg);
        }
        @media (max-width: 900px) {
            .stats-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 600px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; }
            .stats-grid { grid-template-columns: 1fr; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar">
    <div class="sidebar-logo">Nafista<span>.</span> <small style="font-size:0.6rem;color:var(--muted);display:block;font-family:var(--fbody);font-weight:400">Admin Panel</small></div>
    <nav class="sidebar-nav">
        <p class="sidebar-label">Menu</p>
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a href="{{ route('admin.profile.edit') }}" class="nav-item {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-circle"></i> Profil
        </a>

        <p class="sidebar-label">About / Portfolio</p>
        <a href="{{ route('admin.education.index') }}" class="nav-item {{ request()->routeIs('admin.education.*') ? 'active' : '' }}">
            <i class="fa-solid fa-graduation-cap"></i> Pendidikan
        </a>
        <a href="{{ route('admin.skill.index') }}" class="nav-item {{ request()->routeIs('admin.skill.*') ? 'active' : '' }}">
            <i class="fa-solid fa-code"></i> Keahlian
        </a>
        <a href="{{ route('admin.project.index') }}" class="nav-item {{ request()->routeIs('admin.project.*') ? 'active' : '' }}">
            <i class="fa-solid fa-diagram-project"></i> Proyek Aktif
        </a>
        <a href="{{ route('admin.contact.index') }}" class="nav-item {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}">
            <i class="fa-solid fa-envelope"></i> Pesan Masuk
        </a>

        <p class="sidebar-label">Lainnya</p>
        <a href="{{ route('home') }}" target="_blank" class="nav-item">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Website
        </a>
    </nav>
    <div class="sidebar-footer">
        <form id="logout-form" method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="logout-btn" onclick="confirmLogout(event)">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </div>
</aside>

{{-- MAIN --}}
<div class="main-content">
    <header class="topbar">
        <span class="topbar-title">@yield('title', 'Dashboard')</span>
        <span class="topbar-user">
            <i class="fa-solid fa-circle-user"></i>
            {{ Auth::user()->name ?? 'Admin' }}
        </span>
    </header>
    <main class="page-body">
        @if(session('success'))
            <div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</div>

{{-- JS KONFIRMASI --}}
<script>
    function confirmLogout(event) {
        event.preventDefault(); // Mencegah form langsung dikirim
        if (confirm("Apakah Anda yakin ingin keluar?")) {
            document.getElementById('logout-form').submit();
        }
    }
</script>

</body>
</html>