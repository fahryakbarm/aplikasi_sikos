@extends('layouts.app')
@section('judul', 'Data Kamar')
@section('content')
<div class="card mb-4">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="bi bi-plus-circle text-muted"></i>
        <span>Tambah Kamar</span>
    </div>
    <div class="card-body p-3 p-md-4">
        <form method="POST" action="{{ route('rooms.store') }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-4">
                <label for="room-property" class="form-label">Properti</label>
                <select id="room-property" name="property_id" class="form-select" required>
                    @foreach ($properties as $p) <option value="{{ $p->id }}">{{ $p->nama }}</option> @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="room-nomor" class="form-label">Nomor kamar</label>
                <input id="room-nomor" name="nomor" class="form-control" placeholder="Contoh: A-01" required>
            </div>
            <div class="col-md-3">
                <label for="room-tarif" class="form-label">Tarif per bulan (Rp)</label>
                <input id="room-tarif" name="tarif" type="number" min="0" class="form-control" placeholder="Contoh: 850000" required>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Properti</th>
                    <th>Nomor</th>
                    <th>Tarif</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rooms as $room)
                    <tr>
                        <td>{{ $room->property->nama }}</td>
                        <td class="fw-medium">{{ $room->nomor }}</td>
                        <td class="tabular-nums">Rp {{ number_format($room->tarif, 0, ',', '.') }}</td>
                        <td><x-status :nilai="$room->status" /></td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('rooms.destroy', $room) }}" onsubmit="return confirm('Hapus kamar ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data kamar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
