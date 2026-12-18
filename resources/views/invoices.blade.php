@extends('layouts.app')
@section('judul', 'Tagihan')
@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th>Kamar</th>
                    <th>Penghuni</th>
                    <th>Jumlah</th>
                    <th>Jatuh tempo</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoices as $i)
                    <tr>
                        <td class="tabular-nums">{{ $i->periode }}</td>
                        <td class="fw-medium">{{ $i->lease->room->nomor }}</td>
                        <td>{{ $i->lease->resident->nama }}</td>
                        <td class="tabular-nums fw-medium">Rp {{ number_format($i->jumlah, 0, ',', '.') }}</td>
                        <td class="tabular-nums text-muted">{{ $i->jatuh_tempo }}</td>
                        <td><x-status :nilai="$i->status" /></td>
                        <td class="text-end">
                            @if ($i->status !== 'lunas')
                                <form method="POST" action="{{ route('invoices.tunai', $i) }}" onsubmit="return confirm('Catat pembayaran tunai?')">
                                    @csrf
                                    <button class="btn btn-success btn-sm">
                                        <i class="bi bi-cash-coin me-1"></i>Catat tunai
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data tagihan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
