@extends('layouts.app')
@section('judul', 'Log Notifikasi WhatsApp')
@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Tujuan</th>
                    <th>Jenis</th>
                    <th>Status</th>
                    <th>Percobaan</th>
                    <th>Galat</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $l)
                    <tr>
                        <td class="tabular-nums text-muted small">{{ $l->created_at }}</td>
                        <td class="tabular-nums fw-medium">{{ $l->tujuan }}</td>
                        <td>{{ str_replace('_', ' ', $l->jenis) }}</td>
                        <td><x-status :nilai="$l->status" /></td>
                        <td class="tabular-nums">{{ $l->jumlah_percobaan }}</td>
                        <td class="small text-muted">{{ $l->pesan_galat ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada log notifikasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
