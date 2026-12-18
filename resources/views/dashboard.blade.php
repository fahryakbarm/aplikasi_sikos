@extends('layouts.app')
@section('judul', 'Dasbor')
@section('content')

@if (auth()->user()->peran === 'pemilik')
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Tingkat hunian</div>
                            <div class="fs-2 fw-bold tabular-nums">{{ $hunian }}%</div>
                        </div>
                        <div class="sikos-kpi-icon" style="background-color: var(--sikos-primary-soft); color: var(--sikos-primary);">
                            <i class="bi bi-door-open"></i>
                        </div>
                    </div>
                    <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar" style="width: {{ $hunian }}%"></div>
                    </div>
                    <small class="text-muted">{{ $kamarTerisi }} dari {{ $totalKamar }} kamar terisi</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Pendapatan bulan ini</div>
                            <div class="fs-2 fw-bold text-success tabular-nums">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
                        </div>
                        <div class="sikos-kpi-icon" style="background-color: #dcfce7; color: #166534;">
                            <i class="bi bi-wallet2"></i>
                        </div>
                    </div>
                    <small class="text-muted">Total pembayaran lunas bulan berjalan</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Tunggakan</div>
                            <div class="fs-2 fw-bold text-danger tabular-nums">Rp {{ number_format($nilaiTunggakan, 0, ',', '.') }}</div>
                        </div>
                        <div class="sikos-kpi-icon" style="background-color: #fee2e2; color: #991b1b;">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                    </div>
                    <small class="text-muted">{{ $jumlahTunggakan }} tagihan lewat jatuh tempo</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-lightning-charge text-muted"></i>
            <span>Akses Cepat</span>
        </div>
        <div class="card-body p-3 p-md-4">
            <div class="row g-2">
                <div class="col-6 col-md-4 col-lg-2"><a href="/properties" class="btn btn-outline-secondary w-100 py-2 small fw-medium"><i class="bi bi-building me-1"></i>Properti</a></div>
                <div class="col-6 col-md-4 col-lg-2"><a href="/rooms" class="btn btn-outline-secondary w-100 py-2 small fw-medium"><i class="bi bi-door-closed me-1"></i>Kamar</a></div>
                <div class="col-6 col-md-4 col-lg-2"><a href="/residents" class="btn btn-outline-secondary w-100 py-2 small fw-medium"><i class="bi bi-people me-1"></i>Penghuni</a></div>
                <div class="col-6 col-md-4 col-lg-2"><a href="/leases" class="btn btn-outline-secondary w-100 py-2 small fw-medium"><i class="bi bi-file-text me-1"></i>Kontrak</a></div>
                <div class="col-6 col-md-4 col-lg-2"><a href="/invoices" class="btn btn-outline-secondary w-100 py-2 small fw-medium"><i class="bi bi-receipt me-1"></i>Tagihan</a></div>
                <div class="col-6 col-md-4 col-lg-2"><a href="/laporan/hunian" class="btn btn-outline-secondary w-100 py-2 small fw-medium"><i class="bi bi-bar-chart me-1"></i>Laporan</a></div>
            </div>
        </div>
    </div>

@elseif (auth()->user()->peran === 'super_admin')
    <div class="row g-3 mb-4">
        @foreach ([
            ['Jumlah tenant', $jumlahTenant.' ('.$tenantAktif.' aktif)', 'bi-buildings', '#e7f3f4', '#1f6f78'],
            ['Total kamar di platform', $totalKamarPlatform, 'bi-door-open', '#e0f2fe', '#0369a1'],
            ['Total penghuni di platform', $totalPenghuniPlatform, 'bi-people', '#dcfce7', '#166534'],
            ['Tagihan bulan ini', $tagihanBulanIni, 'bi-receipt', '#fef3c7', '#92400e'],
        ] as [$label, $nilai, $ikon, $bg, $fg])
            <div class="col-md-6 col-lg-3">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-muted small fw-medium mb-1">{{ $label }}</div>
                                <div class="fs-3 fw-bold tabular-nums">{{ $nilai }}</div>
                            </div>
                            <div class="sikos-kpi-icon" style="background-color: {{ $bg }}; color: {{ $fg }};">
                                <i class="bi {{ $ikon }}"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="fw-semibold">Manajemen Tenant</div>
                <div class="text-muted small">Tambah pemilik kos baru atau kelola status aktif tenant di platform.</div>
            </div>
            <a href="/admin/tenants" class="btn btn-primary px-4">
                <i class="bi bi-sliders me-1"></i>Kelola Tenant
            </a>
        </div>
    </div>

@elseif (auth()->user()->peran === 'penghuni')
    <div class="card">
        <div class="card-body p-4 p-md-5 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h2 class="h5 fw-bold mb-1">Selamat datang, {{ auth()->user()->name }}</h2>
                <p class="text-muted mb-0">Pantau rincian tagihan sewa kamar dan lakukan pembayaran secara langsung.</p>
            </div>
            <a href="/tagihan-saya" class="btn btn-primary px-4 py-2">
                <i class="bi bi-receipt me-1"></i>Lihat tagihan saya
            </a>
        </div>
    </div>
@endif
@endsection
