<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Inventaris Kampus')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #172554;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 7px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 260px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 17px 22px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 22px;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 23px;
        }

        .content-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .sidebar .brand span,
            .sidebar .menu-text,
            .sidebar small {
                display: none;
            }

            .sidebar a {
                text-align: center;
                padding: 13px 5px;
            }

            .sidebar a i {
                margin: 0;
                font-size: 20px;
            }

            .main-content {
                margin-left: 75px;
                padding: 15px;
            }
        }

        @media print {
            body {
                background-color: white;
            }

            .sidebar,
            .topbar,
            .no-print {
                display: none !important;
            }

            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #dee2e6 !important;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar no-print">

        <div class="brand">
            <i class="bi bi-box-seam"></i>
            <span>INVENTARIS LAB</span>
        </div>

        <small class="text-secondary">MENU UTAMA</small>

        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid"></i>
            <span class="menu-text">Dashboard</span>
        </a>

        <a href="{{ route('barang.index') }}" class="{{ request()->routeIs('barang.*') ? 'active' : '' }}">
            <i class="bi bi-box"></i>
            <span class="menu-text">Data Barang</span>
        </a>

        <a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i>
            <span class="menu-text">Kategori Barang</span>
        </a>

        <a href="{{ route('lokasi.index') }}" class="{{ request()->routeIs('lokasi.*') ? 'active' : '' }}">
            <i class="bi bi-geo-alt"></i>
            <span class="menu-text">Lokasi Barang</span>
        </a>

        <hr class="border-secondary">

        <small class="text-secondary">TRANSAKSI</small>

        <a href="{{ route('mutasi.index') }}" class="{{ request()->routeIs('mutasi.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i>
            <span class="menu-text">Mutasi Barang</span>
        </a>

        <a href="{{ route('peminjaman.index') }}" class="{{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i>
            <span class="menu-text">Peminjaman</span>
        </a>

        <hr class="border-secondary">

        <small class="text-secondary">LAINNYA</small>

        <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <span class="menu-text">Laporan Inventaris</span>
        </a>

        @can('manage-users')
            <a href="{{ route('pengguna.index') }}" class="{{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span class="menu-text">Pengguna</span>
            </a>
        @endcan

    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- NAVBAR -->
        <div class="topbar d-flex justify-content-between align-items-center no-print">

            <div>
                <h5 class="mb-0 fw-bold">@yield('page-title', 'Dashboard')</h5>
                <small class="text-muted">Sistem Informasi Inventaris Barang Kampus/Lab</small>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-circle fs-3 text-primary"></i>
                    <div>
                        <strong>{{ auth()->user()->name ?? 'Pengguna' }}</strong>
                        <div class="text-muted small">{{ auth()->user()->role ?? 'Petugas' }}</div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </button>
                </form>
            </div>

        </div>

        <!-- CONTENT -->
        @yield('content')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</html>
