<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Peminjaman Barang') | ZiePinjam</title>
    <meta name="description" content="Sistem Manajemen Peminjaman Barang - ZiePinjam">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --primary:      #1a56db;
            --primary-dark: #1341a8;
            --primary-light:#eff6ff;
            --secondary:    #64748b;
            --success:      #059669;
            --warning:      #d97706;
            --danger:       #dc2626;
            --info:         #0891b2;
            --dark:         #0f172a;
            --dark-2:       #1e293b;
            --dark-3:       #334155;
            --surface:      #f8fafc;
            --border:       #e2e8f0;
            --text:         #1e293b;
            --text-muted:   #64748b;
            --sidebar-w:    260px;
            --header-h:     64px;
            --radius:       10px;
            --shadow:       0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.06);
            --shadow-md:    0 4px 6px -1px rgba(0,0,0,.1), 0 2px 4px -1px rgba(0,0,0,.06);
            --shadow-lg:    0 10px 15px -3px rgba(0,0,0,.1), 0 4px 6px -2px rgba(0,0,0,.05);
            --transition:   all .2s ease;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--surface);
            color: var(--text);
            line-height: 1.6;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--dark);
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: var(--transition);
        }

        .sidebar-brand {
            padding: 0 20px;
            height: var(--header-h);
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,.07);
            text-decoration: none;
        }

        .brand-icon {
            width: 36px; height: 36px;
            background: var(--primary);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 18px;
            flex-shrink: 0;
        }

        .brand-text { color: #fff; font-weight: 700; font-size: 16px; letter-spacing: .3px; }
        .brand-sub  { color: rgba(255,255,255,.4); font-size: 10px; font-weight: 400; display: block; line-height: 1; }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 12px 0;
        }
        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.1); border-radius: 4px; }

        .nav-section {
            padding: 16px 20px 6px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: rgba(255,255,255,.3);
        }

        .nav-item { display: block; }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            color: rgba(255,255,255,.6);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 0;
            transition: var(--transition);
            position: relative;
        }

        .nav-link i { font-size: 18px; width: 20px; text-align: center; }

        .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.06);
        }

        .nav-link.active {
            color: #fff;
            background: var(--primary);
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 3px;
            background: #93c5fd;
            border-radius: 0 3px 3px 0;
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,.07);
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            background: rgba(255,255,255,.05);
            border-radius: 10px;
        }

        .user-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
        }

        .user-name  { color: #fff;  font-size: 13px; font-weight: 600; }
        .user-role  { color: rgba(255,255,255,.4); font-size: 11px; text-transform: capitalize; }

        /* ── MAIN ── */
        .main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── TOPBAR ── */
        .topbar {
            position: sticky;
            top: 0;
            height: var(--header-h);
            background: #fff;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            z-index: 50;
            box-shadow: var(--shadow);
        }

        .topbar-left { display: flex; align-items: center; gap: 16px; }

        .page-title { font-size: 18px; font-weight: 700; color: var(--dark); }
        .page-breadcrumb { font-size: 12px; color: var(--text-muted); }
        .page-breadcrumb a { color: var(--primary); text-decoration: none; }

        .topbar-right { display: flex; align-items: center; gap: 12px; }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: #fee2e2;
            color: var(--danger);
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: var(--transition);
        }
        .btn-logout:hover { background: var(--danger); color: #fff; }

        /* ── CONTENT ── */
        .content { flex: 1; padding: 28px; }

        /* ── ALERTS ── */
        .alert {
            padding: 14px 18px;
            border-radius: var(--radius);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
            animation: slideDown .3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid var(--success); }
        .alert-danger  { background: #fee2e2; color: #991b1b; border-left: 4px solid var(--danger); }
        .alert-warning { background: #fef3c7; color: #92400e; border-left: 4px solid var(--warning); }

        /* ── CARDS ── */
        .card {
            background: #fff;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }

        .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title { font-size: 16px; font-weight: 700; color: var(--dark); }
        .card-body  { padding: 22px; }

        /* ── STAT CARDS ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: #fff;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 18px;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .stat-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }

        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .stat-icon.blue   { background: #eff6ff; color: var(--primary); }
        .stat-icon.green  { background: #d1fae5; color: var(--success); }
        .stat-icon.yellow { background: #fef3c7; color: var(--warning); }
        .stat-icon.red    { background: #fee2e2; color: var(--danger); }
        .stat-icon.cyan   { background: #e0f2fe; color: var(--info); }
        .stat-icon.purple { background: #f5f3ff; color: #7c3aed; }

        .stat-value { font-size: 28px; font-weight: 800; color: var(--dark); line-height: 1; }
        .stat-label { font-size: 13px; color: var(--text-muted); font-weight: 500; margin-top: 4px; }

        /* ── TABLE ── */
        .table-responsive { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }

        thead th {
            background: var(--surface);
            padding: 12px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--text-muted);
            border-bottom: 2px solid var(--border);
        }

        tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tbody tr:hover { background: #f8fafc; }
        tbody tr:last-child td { border-bottom: none; }

        /* ── BADGES ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-danger  { background: #fee2e2; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-info    { background: #e0f2fe; color: #075985; }
        .badge-primary { background: #eff6ff; color: #1e40af; }
        .badge-secondary{ background: #f1f5f9; color: var(--secondary); }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: var(--transition);
            white-space: nowrap;
        }

        .btn-primary  { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }

        .btn-success  { background: var(--success); color: #fff; }
        .btn-success:hover { background: #047857; }

        .btn-danger   { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: #b91c1c; }

        .btn-warning  { background: var(--warning); color: #fff; }
        .btn-warning:hover { background: #b45309; }

        .btn-secondary{ background: #f1f5f9; color: var(--text); border: 1px solid var(--border); }
        .btn-secondary:hover { background: #e2e8f0; }

        .btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 6px; }

        /* ── FORMS ── */
        .form-group { margin-bottom: 20px; }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 7px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text);
            background: #fff;
            transition: var(--transition);
            outline: none;
        }

        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(26,86,219,.15); }
        .form-control.is-invalid { border-color: var(--danger); }

        .invalid-feedback { color: var(--danger); font-size: 12px; margin-top: 5px; }

        select.form-control { appearance: none; background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: right 12px center; background-size: 14px; padding-right: 36px; }

        textarea.form-control { resize: vertical; min-height: 100px; }

        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

        /* ── PAGINATION ── */
        .pagination-wrap {
            padding: 16px 22px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: flex-end;
        }

        .pagination-wrap nav { display: flex; gap: 4px; }
        .pagination-wrap a, .pagination-wrap span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 8px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text);
            transition: var(--transition);
        }

        .pagination-wrap a:hover { background: var(--primary-light); border-color: var(--primary); color: var(--primary); }
        .pagination-wrap span[aria-current] { background: var(--primary); color: #fff; border-color: var(--primary); }

        /* ── ACTION BUTTONS in table ── */
        .actions { display: flex; gap: 6px; align-items: center; }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }
        .empty-state i { font-size: 48px; opacity: .3; display: block; margin-bottom: 12px; }
        .empty-state p { font-size: 15px; }

        /* ── CHECKBOX GROUP (for barang selection) ── */
        .checkbox-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 10px;
            max-height: 280px;
            overflow-y: auto;
            padding: 4px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
        }

        .checkbox-item:has(input:checked) {
            border-color: var(--primary);
            background: var(--primary-light);
        }

        .checkbox-item input[type="checkbox"] {
            width: 16px; height: 16px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .checkbox-item-text { font-size: 13px; font-weight: 500; }
        .checkbox-item-sub  { font-size: 11px; color: var(--text-muted); }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main { margin-left: 0; }
            .form-grid-2 { grid-template-columns: 1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-box-seam-fill"></i></div>
            <div>
                <div class="brand-text">ZiePinjam</div>
                <span class="brand-sub">Manajemen Barang</span>
            </div>
        </a>

        <nav class="sidebar-nav">
            <span class="nav-section">Main</span>
            <div class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </div>

            <span class="nav-section">Inventaris</span>
            <div class="nav-item">
                <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                    <i class="bi bi-tags-fill"></i> Kategori
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Barang
                </a>
            </div>

            <span class="nav-section">Transaksi</span>
            <div class="nav-item">
                <a href="{{ route('peminjaman.index') }}" class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i> Peminjaman
                </a>
            </div>

            @if(session('role') === 'admin')
            <span class="nav-section">Administrasi</span>
            <div class="nav-item">
                <a href="{{ route('user.index') }}" class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Manajemen User
                </a>
            </div>
            @endif
        </nav>

        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar">{{ strtoupper(substr(session('username', 'U'), 0, 1)) }}</div>
                <div>
                    <div class="user-name">{{ session('username') }}</div>
                    <div class="user-role">{{ session('role') }}</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main">
        <header class="topbar">
            <div class="topbar-left">
                <div>
                    <div class="page-title">@yield('page-title', 'Dashboard')</div>
                    <div class="page-breadcrumb">
                        <a href="{{ route('dashboard') }}">Home</a>
                        @hasSection('breadcrumb') / @yield('breadcrumb') @endif
                    </div>
                </div>
            </div>
            <div class="topbar-right">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </header>

        <main class="content">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="bi bi-x-circle-fill"></i> {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
