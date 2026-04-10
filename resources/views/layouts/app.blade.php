<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Tugas Nilai Fakhri') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif !important;
            box-sizing: border-box;
        }

        body {
            margin: 0 !important;
            min-height: 100vh !important;
            background-color: #f5f5f5 !important;
            color: #111111 !important;
        }

        .main-layout {
            display: flex !important;
            min-height: 100vh !important;
            overflow-x: hidden !important;
        }

        .sidebar {
            width: 260px !important;
            min-width: 260px !important;
            max-width: 260px !important;
            position: fixed !important;
            inset: 0 auto auto 0 !important;
            height: 100vh !important;
            background-color: #1a0000 !important;
            color: #ffffff !important;
            border-right: 1px solid #330000 !important;
            padding: 1.25rem 1rem !important;
            overflow-y: auto !important;
        }

        .sidebar h1,
        .sidebar p,
        .sidebar a,
        .sidebar .profile-card span,
        .sidebar .profile-card p {
            color: #ffffff !important;
        }

        .sidebar .logo-area {
            margin-bottom: 1.5rem !important;
            padding-bottom: 1rem !important;
            border-bottom: 1px solid #330000 !important;
        }

        .sidebar nav {
            display: flex !important;
            flex-direction: column !important;
            gap: 0.5rem !important;
        }

        .sidebar .menu-link {
            display: flex !important;
            align-items: center !important;
            gap: 0.75rem !important;
            padding: 0.9rem 1rem !important;
            border-radius: 1rem !important;
            text-decoration: none !important;
            background-color: #1a0000 !important;
            color: #ffffff !important;
            transition: background-color 0.2s ease !important;
        }

        .sidebar .menu-link:hover,
        .sidebar .menu-link:focus {
            background-color: #330000 !important;
            color: #ffffff !important;
        }

        .sidebar .menu-link.active {
            background-color: #330000 !important;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.08) !important;
        }

        .sidebar .menu-link svg {
            color: #ffffff !important;
            width: 24px !important;
            height: 24px !important;
        }

        .sidebar .profile-card {
            margin-top: 2rem !important;
            padding: 1rem !important;
            border: 1px solid #330000 !important;
            border-radius: 1rem !important;
            background-color: #1a0000 !important;
        }

        .sidebar .profile-card div {
            display: flex !important;
            align-items: center !important;
            gap: 0.75rem !important;
        }

        .sidebar .profile-badge {
            width: 48px !important;
            height: 48px !important;
            border-radius: 9999px !important;
            background-color: #ffffff !important;
            color: #1a0000 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-weight: 700 !important;
        }

        .page-content {
            margin-left: 260px !important;
            width: calc(100% - 260px) !important;
            min-height: 100vh !important;
            padding: 2rem !important;
            background-color: #f5f5f5 !important;
        }

        .btn-primary,
        button[type="submit"],
        .btn-primary a,
        button.btn-primary,
        .btn-primary button {
            background-color: #1a0000 !important;
            color: #ffffff !important;
            border: 1px solid #1a0000 !important;
            text-shadow: none !important;
        }

        .btn-edit,
        button.btn-edit,
        .btn-edit a {
            background-color: #D2691E !important;
            color: #ffffff !important;
            border: 1px solid #D2691E !important;
            text-shadow: none !important;
        }

        .btn-danger,
        button.btn-danger,
        .btn-danger a,
        .btn-delete,
        button.btn-delete {
            background-color: #8B0000 !important;
            color: #ffffff !important;
            border: 1px solid #8B0000 !important;
            text-shadow: none !important;
        }

        button,
        .btn-primary,
        .btn-edit,
        .btn-danger,
        button[type="submit"],
        .btn-primary a,
        .btn-edit a,
        .btn-danger a {
            color: #ffffff !important;
        }

        .btn-primary:hover,
        button[type="submit"]:hover,
        button.btn-primary:hover,
        .btn-primary a:hover {
            background-color: #330000 !important;
            color: #ffffff !important;
        }

        .btn-edit:hover,
        button.btn-edit:hover,
        .btn-edit a:hover {
            background-color: #A65612 !important;
            color: #ffffff !important;
        }

        .btn-danger:hover,
        button.btn-danger:hover,
        .btn-danger a:hover,
        .btn-delete:hover {
            background-color: #5F0000 !important;
            color: #ffffff !important;
        }

        /* General dark button overrides for Tailwind classes */
        a[class*="tambah"],
        button[class*="tambah"],
        a[class*="create"],
        button[class*="create"],
        a[href*="create"],
        a[href*="tambah"],
        button[type="submit"],
        .btn-primary,
        button.btn-primary,
        .btn-create,
        button.btn-create {
            background-color: #1a0000 !important;
            color: #ffffff !important;
            border: 1px solid #1a0000 !important;
            padding: 0.75rem 1rem !important;
            text-shadow: none !important;
        }

        a[class*="edit"],
        button[class*="edit"],
        .btn-edit,
        button.btn-edit,
        a[href*="edit"] {
            background-color: #D2691E !important;
            color: #ffffff !important;
            border: 1px solid #D2691E !important;
            padding: 0.75rem 1rem !important;
            text-shadow: none !important;
        }

        a[class*="hapus"],
        button[class*="hapus"],
        a[class*="delete"],
        button[class*="delete"],
        .btn-danger,
        .btn-delete,
        button.btn-danger,
        button.btn-delete,
        a[href*="delete"],
        a[href*="hapus"] {
            background-color: #8B0000 !important;
            color: #ffffff !important;
            border: 1px solid #8B0000 !important;
            padding: 0.75rem 1rem !important;
            text-shadow: none !important;
        }

        table a,
        table button,
        table .btn-primary,
        table .btn-edit,
        table .btn-danger,
        table .btn-delete {
            padding: 0.65rem 0.9rem !important;
            color: #ffffff !important;
            border-radius: 0.85rem !important;
        }

        button,
        a {
            color: #ffffff !important;
        }

        button.bg-white,
        a.bg-white,
        button.bg-maroon-50,
        a.bg-maroon-50,
        button.bg-gray-100,
        a.bg-gray-100 {
            background-color: #1a0000 !important;
            color: #ffffff !important;
            border-color: #1a0000 !important;
        }
    </style>
</head>
<body class="main-layout">
    <aside class="sidebar" style="background-color: #1a0000 !important; color: white !important;">
        <div class="logo-area">
            <h1 class="text-2xl font-bold" style="color: white !important;">Tugas Nilai</h1>
            <p class="text-sm text-white/80 mt-1" style="color: white !important;">Sistem Manajemen Nilai</p>
        </div>

        <nav style="background-color: #1a0000 !important; color: white !important;">
            <a href="{{ route('dashboard') }}" class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" style="color: white !important;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span style="color: white !important;">Dashboard</span>
            </a>
            <a href="{{ route('grades.index') }}" class="menu-link {{ request()->is('grades*') ? 'active' : '' }}" style="color: white !important;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <span style="color: white !important;">Kelas</span>
            </a>
            <a href="{{ route('students.index') }}" class="menu-link {{ request()->is('students*') ? 'active' : '' }}" style="color: white !important;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span style="color: white !important;">Siswa</span>
            </a>
            <a href="{{ route('teachers.index') }}" class="menu-link {{ request()->is('teachers*') ? 'active' : '' }}" style="color: white !important;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span style="color: white !important;">Guru</span>
            </a>
            <a href="{{ route('subjects.index') }}" class="menu-link {{ request()->is('subjects*') ? 'active' : '' }}" style="color: white !important;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 2 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 2 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 2 6.253v13"/></svg>
                <span style="color: white !important;">Mata Pelajaran</span>
            </a>
            <a href="{{ route('grade-teachers.index') }}" class="menu-link {{ request()->is('grade-teachers*') ? 'active' : '' }}" style="color: white !important;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <span style="color: white !important;">Guru - Kelas</span>
            </a>
            <a href="{{ route('subject-teachers.index') }}" class="menu-link {{ request()->is('subject-teachers*') ? 'active' : '' }}" style="color: white !important;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M8 12h8M10 18h4"/></svg>
                <span style="color: white !important;">Guru - Mapel</span>
            </a>
            <a href="{{ route('scores.index') }}" class="menu-link {{ request()->is('scores*') ? 'active' : '' }}" style="color: white !important;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-3-3v6m-7 3h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                <span style="color: white !important;">Nilai</span>
            </a>
        </nav>

        <div class="profile-card">
            <div class="profile-badge">{{ strtoupper(substr(auth()->user()->name ?? 'Admin', 0, 2)) }}</div>
            <div>
                <p class="text-white font-semibold text-sm" style="color: white !important;">{{ auth()->user()->name ?? 'Administrator' }}</p>
                <p class="text-xs text-white/80" style="color: white !important;">{{ auth()->user()->email ?? 'admin@example.com' }}</p>
            </div>
        </div>
    </aside>

    <main class="page-content">
        @yield('content')
    </main>
</body>
</html>
