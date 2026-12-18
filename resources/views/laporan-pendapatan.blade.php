@extends('layouts.app')
@section('judul', 'Laporan Pendapatan')
@section('content')
<div class="card mb-4">
    <div class="card-body p-3 p-md-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="lap-dari" class="form-label">Dari</label>
                <input id="lap-dari" type="date" name="dari" value="{{ $dari }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="lap-sampai" class="form-label">Sampai</label>
                <input id="lap-sampai" type="date" name="sampai" value="{{ $sampai }}" class="form-control">
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Waktu bayar</th>
                    <th>Kamar</th>
                    <th>Penghuni</th>
                    <th>Periode</th>
                    <th>Metode</th>
                    <th class="text-end">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $p)
                    <tr>
                        <td class="tabular-nums text-muted small">{{ $p->waktu_bayar }}</td>
                        <td class="fw-medium">{{ $p->invoice->lease->room->nomor }}</td>
                        <td>{{ $p->invoice->lease->resident->nama }}</td>
                        <td class="tabular-nums">{{ $p->invoice->periode }}</td>
                        <td><span class="sikos-badge sikos-badge-secondary">{{ $p->metode }}</span></td>
                        <td class="text-end tabular-nums fw-medium">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada pembayaran pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <div class="text-muted small fw-medium mb-1">Total Pendapatan</div>
            <div class="fs-4 fw-bold text-success tabular-nums">Rp {{ number_format($total, 0, ',', '.') }}</div>
        </div>
        <div class="d-flex flex-wrap gap-3">
            @foreach ($perMetode as $metode => $jumlah)
                <div class="px-3 py-2 rounded-3 border bg-light">
                    <div class="text-muted small text-capitalize">{{ $metode }}</div>
                    <div class="fw-semibold tabular-nums">Rp {{ number_format($jumlah, 0, ',', '.') }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
