@extends('layouts.app')
@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="w-100" style="max-width: 410px;">
        <div class="text-center mb-4">
            <div class="sikos-brand-icon mx-auto mb-3" style="width: 48px; height: 48px; font-size: 1.45rem; border-radius: 12px;">
                <i class="bi bi-houses-fill"></i>
            </div>
            <h1 class="h3 fw-bold mb-1" style="color: var(--sikos-primary); letter-spacing: -0.02em;">SIKOS</h1>
            <p class="text-muted small mb-0">Sistem Informasi Manajemen Rumah Kos</p>
        </div>

        <div class="card">
            <div class="card-body p-4 p-sm-4">
                <h2 class="h6 fw-semibold mb-3 text-center">Masuk ke akun Anda</h2>
                <form method="POST" action="/login">
                    @csrf
                    <div class="mb-3">
                        <label for="login-email" class="form-label">Email</label>
                        <input id="login-email" type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label for="login-password" class="form-label">Kata sandi</label>
                        <input id="login-password" type="password" name="password" class="form-control" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                    </div>
                    <button class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
