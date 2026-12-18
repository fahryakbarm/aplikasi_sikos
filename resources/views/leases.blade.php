@extends('layouts.app')
@section('judul', 'Kontrak Sewa')
@section('content')
<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span class="d-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-plus text-muted"></i>
            <span>Buat Kontrak Baru</span>
        </span>
        @if ($rooms->isEmpty())
            <span class="text-muted small"><i class="bi bi-info-circle me-1"></i>Semua kamar sedang terisi.</span>
        @endif
    </div>
    <div class="card-body p-3 p-md-4">
        <form method="POST" action="{{ route('leases.store') }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-3">
                <label for="lease-room" class="form-label">Kamar (kosong)</label>
                <select id="lease-room" name="room_id" class="form-select" required>
                    @forelse ($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->nomor }}</option>
                    @empty
                        <option value="" disabled selected>Tidak ada kamar kosong</option>
                    @endforelse
                </select>
            </div>
            <div class="col-md-3">
                <label for="lease-resident" class="form-label">Penghuni</label>
                <select id="lease-resident" name="resident_id" class="form-select" required>
                    @foreach ($residents as $r) <option value="{{ $r->id }}">{{ $r->nama }}</option> @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="lease-start" class="form-label">Mulai</label>
                <input id="lease-start" type="date" name="tanggal_mulai" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label for="lease-end" class="form-label">Selesai</label>
                <input id="lease-end" type="date" name="tanggal_selesai" class="form-control" required>
            </div>
            <div class="col-md-1">
                <label for="lease-deposit" class="form-label">Deposit</label>
                <input id="lease-deposit" type="number" name="deposit" min="0" value="0" class="form-control">
            </div>
            <div class="col-md-1 d-grid">
                <button class="btn btn-primary" @disabled($rooms->isEmpty())>Buat</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kamar</th>
                    <th>Penghuni</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($leases as $lease)
                    <tr>
                        <td class="fw-medium">{{ $lease->room->nomor }}</td>
                        <td>{{ $lease->resident->nama }}</td>
                        <td class="tabular-nums text-muted">{{ $lease->tanggal_mulai }} s.d. {{ $lease->tanggal_selesai }}</td>
                        <td><x-status :nilai="$lease->status" /></td>
                        <td class="text-end">
                            @if ($lease->status === 'aktif')
                                <div class="d-inline-flex flex-wrap justify-content-end align-items-center gap-2">
                                    <form method="POST" action="{{ route('leases.extend', $lease) }}" class="d-inline-flex align-items-center gap-1">
                                        @csrf @method('PATCH')
                                        <input type="date" name="tanggal_selesai" class="form-control form-control-sm" style="width: 140px;" aria-label="Tanggal selesai baru" required>
                                        <button class="btn btn-outline-primary btn-sm text-nowrap">Perpanjang</button>
                                    </form>
                                    <form method="POST" action="{{ route('leases.end', $lease) }}" onsubmit="return confirm('Akhiri kontrak ini?')">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-outline-danger btn-sm text-nowrap">Akhiri</button>
                                    </form>
                                </div>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data kontrak sewa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
