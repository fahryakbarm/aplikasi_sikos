@extends('layouts.app')
@section('judul', 'Laporan Tunggakan')
@section('content')
<div class="card mb-4">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kamar</th>
                    <th>Penghuni</th>
                    <th>Periode</th>
                    <th>Jatuh tempo</th>
                    <th>Terlambat</th>
                    <th class="text-end">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoices as $i)
                    <tr>
                        <td class="fw-medium">{{ $i->lease->room->nomor }}</td>
                        <td>{{ $i->lease->resident->nama }}</td>
                        <td class="tabular-nums">{{ $i->periode }}</td>
                        <td class="tabular-nums text-muted">{{ $i->jatuh_tempo }}</td>
                        <td>
                            <span class="sikos-badge sikos-badge-danger tabular-nums">
                                {{ \Carbon\Carbon::parse($i->jatuh_tempo)->diffInDays(today()) }} hari
                            </span>
                        </td>
                        <td class="text-end tabular-nums fw-medium">Rp {{ number_format($i->jumlah, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada tunggakan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-body p-4 d-flex align-items-center justify-content-between">
        <span class="text-muted fw-medium">Total tunggakan</span>
        <span class="fs-4 fw-bold text-danger tabular-nums">Rp {{ number_format($total, 0, ',', '.') }}</span>
    </div>
</div>
@endsection
