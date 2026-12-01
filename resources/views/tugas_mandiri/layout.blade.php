<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Inventory System')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; background: #f3f5f8; color: #1f2937; display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 245px;
            background: #111111;
            color: #d1d5db;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 14px;
            flex-shrink: 0;
        }
        .sidebar-brand { display: flex; align-items: center; gap: 12px; padding: 6px 10px 22px; border-bottom: 1px solid #262626; margin-bottom: 16px; }
        .sidebar-logo { width: 38px; height: 38px; border-radius: 10px; background: #facc15; color: #111111; font-weight: 800; display: flex; align-items: center; justify-content: center; font-size: 14px; }
        .sidebar-title { color: white; font-weight: 700; font-size: 15px; line-height: 1.2; }
        .sidebar-sub { color: #9ca3af; font-size: 11px; }

        .nav-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px; }
        .nav-link {
            display: flex; align-items: center; gap: 10px; padding: 11px 14px; border-radius: 10px;
            color: #d1d5db; text-decoration: none; font-size: 14px; font-weight: 500; transition: background 0.15s;
        }
        .nav-link:hover { background: #1f2937; color: white; }
        .nav-link.active { background: #facc15; color: #111111; font-weight: 700; }

        .sidebar-footer { border-top: 1px solid #262626; padding-top: 14px; font-size: 13px; }
        .user-info { padding: 0 10px 10px; color: #9ca3af; }
        .user-info b { color: white; display: block; font-size: 14px; }
        .btn-logout {
            width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid #374151;
            background: transparent; color: #f87171; font-size: 13px; font-weight: 600; cursor: pointer; text-align: left;
        }
        .btn-logout:hover { background: #1f2937; }

        /* Main Area */
        .main-content { flex: 1; padding: 28px 34px; overflow-x: auto; }
        .page-header { margin-bottom: 22px; }
        .page-header h1 { margin: 0 0 4px; font-size: 24px; color: #111827; }
        .page-header p { margin: 0; color: #6b7280; font-size: 14px; }

        .card { background: white; border-radius: 12px; padding: 20px 22px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); border: 1px solid #e5e7eb; margin-bottom: 22px; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; font-weight: 500; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; }

        @media print {
            .no-print, .sidebar { display: none !important; }
            body { background: white; display: block; }
            .main-content { padding: 0; }
            .card { box-shadow: none; border: none; padding: 0; }
        }
    </style>
    @yield('head')
</head>
<body>
    <aside class="sidebar no-print">
        <div>
            <div class="sidebar-brand">
                <div class="sidebar-logo">AG</div>
                <div>
                    <div class="sidebar-title">ARGHOST TCG</div>
                    <div class="sidebar-sub">Admin Panel (MySQL)</div>
                </div>
            </div>

            <ul class="nav-list">
                <li>
                    <a href="{{ url('/inventaris/admin') }}" class="nav-link {{ request()->is('inventaris/admin') ? 'active' : '' }}">
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/inventaris/admin/stok') }}" class="nav-link {{ request()->is('inventaris/admin/stok*') ? 'active' : '' }}">
                        <span>Produk &amp; Stok</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/inventaris/admin/atribut') }}" class="nav-link {{ request()->is('inventaris/admin/atribut*') ? 'active' : '' }}">
                        <span>Kategori &amp; Set</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/inventaris/admin/laporan') }}" class="nav-link {{ request()->is('inventaris/admin/laporan*') ? 'active' : '' }}">
                        <span>Laporan &amp; Export</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/laporan') }}" class="nav-link">
                        <span>Tugas Contoh (/laporan)</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <div class="user-info">
                <b>{{ auth()->user()->name ?? 'Admin' }}</b>
                <span>{{ strtoupper(auth()->user()->role ?? 'admin') }}</span>
            </div>
            <form method="POST" action="{{ url('/inventaris/logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Keluar (Logout)</button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        @if (session('success'))
            <div class="alert-success no-print">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert-error no-print">{{ $errors->first() }}</div>
        @endif

        @yield('content')

        <footer class="no-print" style="margin-top: 28px; padding-top: 14px; border-top: 1px solid #e5e7eb; font-size: 12px; color: #9ca3af; display: flex; justify-content: space-between;">
            <span>ARGHOST TCG &mdash; Sistem Manajemen Stok &amp; Laporan</span>
            <span>Laravel &amp; MySQL &bull; v1.0</span>
        </footer>
    </main>
</body>
</html>
