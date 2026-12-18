@extends('layouts.app')
@section('judul', 'Data Properti')
@section('content')
<div class="card mb-4">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="bi bi-plus-circle text-muted"></i>
        <span>Tambah Properti</span>
    </div>
    <div class="card-body p-3 p-md-4">
        <form method="POST" action="{{ route('properties.store') }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-4">
                <label for="prop-nama" class="form-label">Nama properti</label>
                <input id="prop-nama" name="nama" class="form-control" placeholder="Contoh: Kos Melati" required>
            </div>
            <div class="col-md-6">
                <label for="prop-alamat" class="form-label">Alamat</label>
                <input id="prop-alamat" name="alamat" class="form-control" placeholder="Alamat lengkap properti" required>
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
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Jumlah kamar</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($properties as $p)
                    <tr>
                        <td class="fw-medium">{{ $p->nama }}</td>
                        <td class="text-muted">{{ $p->alamat }}</td>
                        <td class="tabular-nums">{{ $p->rooms_count }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('properties.destroy', $p) }}" onsubmit="return confirm('Hapus properti ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data properti.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
