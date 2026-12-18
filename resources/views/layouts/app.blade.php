<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'SIKOS') - SIKOS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sikos-bg: #f4f6f8;
            --sikos-surface: #ffffff;
            --sikos-border: #e5e9f0;
            --sikos-primary: #1f6f78;
            --sikos-primary-hover: #185960;
            --sikos-primary-soft: #e7f3f4;
            --sikos-text: #1e293b;
            --sikos-muted: #64748b;
            --sikos-radius: 12px;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--sikos-bg);
            color: var(--sikos-text);
            -webkit-font-smoothing: antialiased;
        }

        /* Navbar */
        .sikos-navbar {
            background-color: var(--sikos-surface);
            border-bottom: 1px solid var(--sikos-border);
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
        }

        .sikos-brand {
            color: var(--sikos-primary) !important;
            font-weight: 700;
            letter-spacing: -0.02em;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sikos-brand-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background-color: var(--sikos-primary-soft);
            color: var(--sikos-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .sikos-navbar .nav-link {
            color: var(--sikos-muted);
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.45rem 0.8rem;
            border-radius: 8px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sikos-navbar .nav-link:hover {
            color: var(--sikos-text);
            background-color: #f1f5f9;
        }

        .sikos-navbar .nav-link.active {
            color: var(--sikos-primary);
            background-color: var(--sikos-primary-soft);
            font-weight: 600;
        }

        .sikos-navbar .dropdown-menu {
            border: 1px solid var(--sikos-border);
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            padding: 0.4rem;
        }

        .sikos-navbar .dropdown-item {
            border-radius: 6px;
            font-size: 0.88rem;
            padding: 0.45rem 0.75rem;
            color: var(--sikos-text);
        }

        .sikos-navbar .dropdown-item:hover,
        .sikos-navbar .dropdown-item.active {
            background-color: var(--sikos-primary-soft);
            color: var(--sikos-primary);
        }

        .sikos-user-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: var(--sikos-text);
            font-weight: 500;
        }

        .sikos-role-pill {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            background-color: var(--sikos-primary-soft);
            color: var(--sikos-primary);
            text-transform: capitalize;
        }

        /* Cards & Surfaces */
        .card {
            background-color: var(--sikos-surface);
            border: 1px solid var(--sikos-border);
            border-radius: var(--sikos-radius);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03), 0 4px 12px rgba(15, 23, 42, 0.025) !important;
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid var(--sikos-border);
            padding: 0.9rem 1.25rem;
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--sikos-text);
        }

        /* Buttons */
        .btn-primary {
            background-color: var(--sikos-primary);
            border-color: var(--sikos-primary);
            font-weight: 500;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--sikos-primary-hover);
            border-color: var(--sikos-primary-hover);
        }

        .btn-primary:disabled,
        .btn-primary.disabled {
            background-color: var(--sikos-primary);
            border-color: var(--sikos-primary);
            opacity: 0.55;
        }

        .btn-outline-primary {
            color: var(--sikos-primary);
            border-color: #b7d8dc;
            font-weight: 500;
        }

        .btn-outline-primary:hover {
            background-color: var(--sikos-primary);
            border-color: var(--sikos-primary);
            color: #ffffff;
        }

        .btn {
            border-radius: 8px;
        }

        .btn-sm {
            border-radius: 6px;
        }

        /* Forms */
        .form-control,
        .form-select {
            border-color: #d7dee6;
            border-radius: 8px;
            font-size: 0.92rem;
            color: var(--sikos-text);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--sikos-primary);
            box-shadow: 0 0 0 0.2rem rgba(31, 111, 120, 0.14);
        }

        .form-label {
            color: #475569;
            font-weight: 500;
            font-size: 0.85rem;
            margin-bottom: 0.35rem;
        }

        /* Tables */
        .table {
            font-size: 0.91rem;
            color: var(--sikos-text);
        }

        .table thead th {
            background-color: #f8fafc;
            color: var(--sikos-muted);
            font-weight: 600;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border-bottom: 1px solid var(--sikos-border);
            padding: 0.75rem 1rem;
        }

        .table tbody td {
            padding: 0.8rem 1rem;
            border-bottom-color: #f1f5f9;
            vertical-align: middle;
        }

        .table-striped > tbody > tr:nth-of-type(odd) > * {
            --bs-table-bg-type: #fafbfc;
        }

        .table-hover > tbody > tr:hover > * {
            --bs-table-bg-state: #f3f7f8;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Soft Status Badges */
        .sikos-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.76rem;
            font-weight: 600;
            padding: 0.3rem 0.65rem;
            border-radius: 999px;
            text-transform: capitalize;
            letter-spacing: 0.01em;
        }

        .sikos-badge-success {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .sikos-badge-warning {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .sikos-badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .sikos-badge-secondary {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        /* KPI Icon Box */
        .sikos-kpi-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .sikos-page-title {
            font-size: 1.45rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--sikos-text);
        }

        .progress {
            background-color: #e9eef3;
            border-radius: 999px;
            overflow: hidden;
        }

        .progress-bar {
            background-color: var(--sikos-primary);
        }
    </style>
</head>
<body>

@auth
@php $peran = auth()->user()->peran; @endphp
<nav class="navbar navbar-expand-lg sikos-navbar sticky-top mb-4">
    <div class="container">
        <a class="navbar-brand sikos-brand" href="/dashboard">
            <span class="sikos-brand-icon"><i class="bi bi-houses-fill"></i></span>
            <span>SIKOS</span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto gap-1 mt-2 mt-lg-0 ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">
                        <i class="bi bi-grid me-1"></i>Dasbor
                    </a>
                </li>

                @if ($peran === 'pemilik')
                    <li class="nav-item"><a class="nav-link {{ request()->is('properties*') ? 'active' : '' }}" href="/properties">Properti</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('rooms*') ? 'active' : '' }}" href="/rooms">Kamar</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('residents*') ? 'active' : '' }}" href="/residents">Penghuni</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('leases*') ? 'active' : '' }}" href="/leases">Kontrak</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('invoices*') ? 'active' : '' }}" href="/invoices">Tagihan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('notifikasi*') ? 'active' : '' }}" href="/notifikasi">Notifikasi</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->is('laporan*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Laporan</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item {{ request()->is('laporan/hunian') ? 'active' : '' }}" href="/laporan/hunian">Hunian</a></li>
                            <li><a class="dropdown-item {{ request()->is('laporan/pendapatan') ? 'active' : '' }}" href="/laporan/pendapatan">Pendapatan</a></li>
                            <li><a class="dropdown-item {{ request()->is('laporan/tunggakan') ? 'active' : '' }}" href="/laporan/tunggakan">Tunggakan</a></li>
                        </ul>
                    </li>
                @elseif ($peran === 'super_admin')
                    <li class="nav-item"><a class="nav-link {{ request()->is('admin/tenants*') ? 'active' : '' }}" href="/admin/tenants">Kelola Tenant</a></li>
                @elseif ($peran === 'penghuni')
                    <li class="nav-item"><a class="nav-link {{ request()->is('tagihan-saya*') ? 'active' : '' }}" href="/tagihan-saya">Tagihan Saya</a></li>
                @endif
            </ul>

            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                <span class="sikos-user-chip">
                    <i class="bi bi-person-circle text-secondary"></i>
                    <span>{{ auth()->user()->name }}</span>
                    <span class="sikos-role-pill">{{ str_replace('_', ' ', $peran) }}</span>
                </span>
                <form method="POST" action="{{ route('logout') }}" class="d-flex">
                    @csrf
                    <button class="btn btn-outline-secondary btn-sm px-3">
                        <i class="bi bi-box-arrow-right me-1"></i>Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
@endauth

<main class="container pb-5">
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-circle-fill mt-1"></i>
            <div>
                @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
            </div>
        </div>
    @endif

    @hasSection('judul')
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
            <h1 class="sikos-page-title mb-0">@yield('judul')</h1>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
