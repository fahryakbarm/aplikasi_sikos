@extends('layouts.app')
@section('judul', 'Data Penghuni')
@section('content')
<div class="card mb-4">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="bi bi-person-plus text-muted"></i>
        <span>Tambah Penghuni</span>
    </div>
    <div class="card-body p-3 p-md-4">
        <form method="POST" action="{{ route('residents.store') }}" autocomplete="off" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-4">
                <label for="res-nama" class="form-label">Nama lengkap</label>
                <input id="res-nama" name="nama" class="form-control" placeholder="Nama penghuni" autocomplete="off" required>
            </div>
            <div class="col-md-4">
                <label for="res-email" class="form-label">Email</label>
                <input id="res-email" name="email" type="email" class="form-control" placeholder="email@penghuni.com" autocomplete="off" required>
            </div>
            <div class="col-md-4">
                <label for="res-password" class="form-label">Sandi awal (min. 8 karakter)</label>
                <input id="res-password" name="password" type="password" class="form-control" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
            </div>
            <div class="col-md-5">
                <label for="res-telepon" class="form-label">Telepon</label>
                <input id="res-telepon" name="telepon" class="form-control" placeholder="08xxxxxxxxxx" autocomplete="off" required>
            </div>
            <div class="col-md-5">
                <label for="res-identitas" class="form-label">No. identitas</label>
                <input id="res-identitas" name="identitas" class="form-control" placeholder="No. identitas (dummy)" autocomplete="off" required>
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
                    <th>Telepon</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($residents as $r)
                    <tr>
                        <td class="fw-medium">{{ $r->nama }}</td>
                        <td class="tabular-nums text-muted">{{ $r->telepon }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="text-center text-muted py-4">Belum ada data penghuni.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
