<meta name="csrf-token" content="{{ csrf_token() }}">
<h2>Tagihan Saya</h2>
<a href="/dashboard">Kembali</a>
<p id="pesan" style="color:red"></p>

<table border="1" cellpadding="6">
    <tr><th>Periode</th><th>Kamar</th><th>Jumlah</th><th>Jatuh tempo</th><th>Status</th><th>Riwayat bayar</th><th>Aksi</th></tr>
    @foreach ($invoices as $i)
        <tr>
            <td>{{ $i->periode }}</td>
            <td>{{ $i->lease->room->nomor }}</td>
            <td>Rp {{ number_format($i->jumlah, 0, ',', '.') }}</td>
            <td>{{ $i->jatuh_tempo }}</td>
            <td>{{ $i->status }}</td>
            <td>
                @foreach ($i->payments->where('status', 'berhasil') as $p)
                    {{ $p->metode }}, {{ $p->waktu_bayar }}<br>
                @endforeach
            </td>
            <td>
                @if ($i->status !== 'lunas')
                    <button onclick="bayar({{ $i->id }})">Bayar online</button>
                @endif
            </td>
        </tr>
    @endforeach
</table>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
async function bayar(id) {
    const pesan = document.getElementById('pesan');
    pesan.textContent = '';

    const res = await fetch('/tagihan-saya/' + id + '/bayar', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            'Accept': 'application/json',
        },
    });

    if (!res.ok) {
        pesan.textContent = 'Tidak bisa memulai pembayaran.';
        return;
    }

    const data = await res.json();
    window.snap.pay(data.token, {
        onSuccess: () => location.reload(),
        onPending: () => location.reload(),
        onError: () => { pesan.textContent = 'Pembayaran gagal.'; },
    });
}
</script>