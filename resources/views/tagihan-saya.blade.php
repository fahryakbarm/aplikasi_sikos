<h2>Tagihan Saya</h2>
<a href="/dashboard">Kembali</a>

<table border="1" cellpadding="6">
    <tr><th>Periode</th><th>Kamar</th><th>Jumlah</th><th>Jatuh tempo</th><th>Status</th><th>Riwayat bayar</th></tr>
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
        </tr>
    @endforeach
</table>
<p><em>Tombol bayar online ditambahkan di tahap Midtrans.</em></p>