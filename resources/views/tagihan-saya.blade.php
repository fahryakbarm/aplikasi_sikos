@extends('layouts.app')
@section('judul', 'Tagihan Saya')
@section('content')
<div id="pesan" class="alert alert-danger border-0 shadow-sm rounded-3 d-none mb-4"></div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th>Kamar</th>
                    <th>Jumlah</th>
                    <th>Jatuh tempo</th>
                    <th>Status</th>
                    <th>Riwayat bayar</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoices as $i)
                    <tr>
                        <td class="tabular-nums">{{ $i->periode }}</td>
                        <td class="fw-medium">{{ $i->lease->room->nomor }}</td>
                        <td class="tabular-nums fw-medium">Rp {{ number_format($i->jumlah, 0, ',', '.') }}</td>
                        <td class="tabular-nums text-muted">{{ $i->jatuh_tempo }}</td>
                        <td><x-status :nilai="$i->status" /></td>
                        <td>
                            @forelse ($i->payments->where('status', 'berhasil') as $p)
                                <div class="small text-muted tabular-nums">{{ $p->metode }}, {{ $p->waktu_bayar }}</div>
                            @empty
                                <span class="text-muted small">—</span>
                            @endforelse
                        </td>
                        <td class="text-end">
                            @if ($i->status !== 'lunas')
                                <button class="btn btn-primary btn-sm" onclick="bayar({{ $i->id }})">
                                    <i class="bi bi-credit-card me-1"></i>Bayar online
                                </button>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada tagihan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
async function bayar(id) {
    const pesan = document.getElementById('pesan');
    pesan.classList.add('d-none');

    const res = await fetch('/tagihan-saya/' + id + '/bayar', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            'Accept': 'application/json',
        },
    });

    if (!res.ok) {
        pesan.textContent = 'Tidak bisa memulai pembayaran.';
        pesan.classList.remove('d-none');
        return;
    }

    const data = await res.json();
    window.snap.pay(data.token, {
        onSuccess: () => location.reload(),
        onPending: () => location.reload(),
        onError: () => {
            pesan.textContent = 'Pembayaran gagal.';
            pesan.classList.remove('d-none');
        },
    });
}
</script>
@endpush
