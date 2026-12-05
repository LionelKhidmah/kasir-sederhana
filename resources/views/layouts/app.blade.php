<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Kasir Sederhana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; color: #1e293b; font-size: .94rem; }
        .sidebar { position: fixed; inset: 0 auto 0 0; width: 232px; background: #1e293b; padding: 1.25rem 0; }
        .sidebar .brand { color: #fff; font-weight: 600; font-size: 1.05rem; padding: 0 1.5rem 1.25rem; border-bottom: 1px solid #334155; margin-bottom: .75rem; }
        .sidebar a { display: block; padding: .65rem 1.5rem; color: #cbd5e1; text-decoration: none; }
        .sidebar a i { margin-right: .6rem; }
        .sidebar a:hover, .sidebar a.active { background: #334155; color: #fff; }
        .content { margin-left: 232px; padding: 1.75rem; }
        .card { border: 1px solid #e2e8f0; border-radius: .5rem; box-shadow: 0 1px 2px rgba(15, 23, 42, .05); }
        .card-header { background: #fff; font-weight: 600; }
        .table th { color: #475569; font-weight: 600; background: #f8fafc; }
        .stat-value { font-size: 1.5rem; font-weight: 600; }
        .btn-primary { --bs-btn-bg: #334155; --bs-btn-border-color: #334155; --bs-btn-hover-bg: #1e293b; --bs-btn-hover-border-color: #1e293b; --bs-btn-active-bg: #0f172a; --bs-btn-active-border-color: #0f172a; --bs-btn-disabled-bg: #334155; --bs-btn-disabled-border-color: #334155; }
        .btn-outline-primary { --bs-btn-color: #334155; --bs-btn-border-color: #94a3b8; --bs-btn-hover-bg: #334155; --bs-btn-hover-border-color: #334155; --bs-btn-active-bg: #334155; }
        @media (max-width: 768px) { .sidebar { position: static; width: 100%; } .content { margin-left: 0; } }
        @media print { .sidebar, .no-print { display: none !important; } .content { margin: 0; padding: 0; } body { background: #fff; } .card { border: 0; box-shadow: none; } }
    </style>
</head>
<body>
    <nav class="sidebar">
        <div class="brand"><i class="bi bi-shop me-2"></i>Kasir Sederhana</div>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
        <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i>Data Barang</a>
        <a href="{{ route('transactions.create') }}" class="{{ request()->routeIs('transactions.create') ? 'active' : '' }}"><i class="bi bi-cart3"></i>Kasir</a>
        <a href="{{ route('reports.daily') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-text"></i>Laporan Harian</a>
    </nav>

    <main class="content">
        <h4 class="mb-4 fw-semibold no-print">@yield('title')</h4>

        @if (session('success')) <div class="alert alert-success no-print">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="alert alert-danger no-print">{{ session('error') }}</div> @endif
        @if ($errors->any())
            <div class="alert alert-danger no-print mb-3">
                <ul class="mb-0">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
