@extends('layouts.app')
@section('judul', 'Kelola Tenant (Pemilik Kos)')
@section('content')
<div class="card mb-4">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="bi bi-building-add text-muted"></i>
        <span>Tambah Tenant</span>
    </div>
    <div class="card-body p-3 p-md-4">
        <form method="POST" action="{{ route('tenants.store') }}" autocomplete="off" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-4">
                <label for="ten-usaha" class="form-label">Nama usaha kos</label>
                <input id="ten-usaha" name="nama_usaha" class="form-control" placeholder="Contoh: Kos Anggrek" autocomplete="off" required>
            </div>
            <div class="col-md-4">
                <label for="ten-kontak" class="form-label">Kontak</label>
                <input id="ten-kontak" name="kontak" class="form-control" placeholder="08xxxxxxxxxx" autocomplete="off" required>
            </div>
            <div class="col-md-4">
                <label for="ten-pemilik" class="form-label">Nama pemilik</label>
                <input id="ten-pemilik" name="nama_pemilik" class="form-control" placeholder="Nama lengkap pemilik" autocomplete="off" required>
            </div>
            <div class="col-md-5">
                <label for="ten-email" class="form-label">Email pemilik</label>
                <input id="ten-email" name="email" type="email" class="form-control" placeholder="pemilik@email.com" autocomplete="off" required>
            </div>
            <div class="col-md-5">
                <label for="ten-password" class="form-label">Sandi awal (min. 8 karakter)</label>
                <input id="ten-password" name="password" type="password" class="form-control" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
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
                    <th>Nama usaha</th>
                    <th>Kontak</th>
                    <th>Kamar</th>
                    <th>Penghuni</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tenants as $t)
                    <tr>
                        <td class="fw-medium">{{ $t->nama_usaha }}</td>
                        <td class="tabular-nums text-muted">{{ $t->kontak }}</td>
                        <td class="tabular-nums">{{ $kamar[$t->id] ?? 0 }}</td>
                        <td class="tabular-nums">{{ $penghuni[$t->id] ?? 0 }}</td>
                        <td><x-status :nilai="$t->status" /></td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('tenants.status', $t) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm {{ $t->status === 'aktif' ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                    {{ $t->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data tenant.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
