@props(['nilai'])
@php
    $warna = match ($nilai) {
        'lunas', 'terkirim', 'berhasil', 'aktif', 'terisi' => 'success',
        'belum_bayar', 'menunggu', 'pending' => 'warning',
        'terlambat', 'gagal', 'nonaktif' => 'danger',
        default => 'secondary',
    };
@endphp
<span class="sikos-badge sikos-badge-{{ $warna }}">{{ str_replace('_', ' ', $nilai) }}</span>
