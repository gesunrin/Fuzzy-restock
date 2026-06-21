<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Fuzzy Restock')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="{{ asset('css/app-custom.css') }}" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand-box">
            <div class="brand-icon"><i class="bi bi-box-seam"></i></div>
            <div>
                <div class="brand-title">Fuzzy Restock</div>
                <div class="brand-subtitle">Mamdani System</div>
            </div>
        </div>

        @auth
            <div class="user-box">
                <div class="small text-white-50">Login sebagai</div>
                <div class="fw-bold">{{ auth()->user()->name }}</div>
                <div class="small text-white-50">{{ auth()->user()->toko->nama_toko ?? 'Semua Toko' }}</div>
            </div>
        @endauth

        <nav class="nav flex-column sidebar-nav">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
            <a href="{{ route('prediksi.create') }}" class="nav-link {{ request()->routeIs('prediksi.*') ? 'active' : '' }}"><i class="bi bi-cpu"></i> Prediksi Restock</a>
            <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}"><i class="bi bi-box"></i> Data Barang</a>
            <a href="{{ route('stok.index') }}" class="nav-link {{ request()->routeIs('stok.*') ? 'active' : '' }}"><i class="bi bi-arrow-left-right"></i> Keluar Masuk Stok</a>
            <a href="{{ route('riwayat.index') }}" class="nav-link {{ request()->routeIs('riwayat.*') ? 'active' : '' }}"><i class="bi bi-clock-history"></i> Riwayat Prediksi</a>
            <a href="{{ route('aturan.index') }}" class="nav-link {{ request()->routeIs('aturan.*') ? 'active' : '' }}"><i class="bi bi-diagram-3"></i> Aturan Fuzzy</a>
            <a href="{{ route('grafik.index') }}" class="nav-link {{ request()->routeIs('grafik.*') ? 'active' : '' }}"><i class="bi bi-graph-up"></i> Grafik Fuzzy</a>
            <a href="{{ route('tentang.index') }}" class="nav-link {{ request()->routeIs('tentang.*') ? 'active' : '' }}"><i class="bi bi-info-circle"></i> Tentang Sistem</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="topbar">
            <div>
                <h1 class="page-title">@yield('page_title', 'Dashboard')</h1>
                <p class="page-subtitle mb-0">@yield('page_subtitle', 'Sistem prediksi restock barang menggunakan metode Fuzzy Mamdani.')</p>
            </div>
            <div class="topbar-actions">
                <div class="topbar-badge"><i class="bi bi-shop"></i> {{ auth()->user()->toko->nama_toko ?? 'Admin' }}</div>
                <div class="topbar-badge">{{ now()->format('d M Y') }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-danger rounded-pill"><i class="bi bi-box-arrow-right"></i> Logout</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm">
                <strong>Data belum valid.</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/fuzzy-charts.js') }}"></script>
@stack('scripts')
</body>
</html>
