<h2>Laporan Tunggakan</h2>
<a href="/dashboard">Kembali</a>

<table border="1" cellpadding="6">
    <tr><th>Kamar</th><th>Penghuni</th><th>Periode</th><th>Jatuh tempo</th><th>Terlambat</th><th>Jumlah</th></tr>
    @foreach ($invoices as $i)
        <tr>
            <td>{{ $i->lease->room->nomor }}</td>
            <td>{{ $i->lease->resident->nama }}</td>
            <td>{{ $i->periode }}</td>
            <td>{{ $i->jatuh_tempo }}</td>
            <td>{{ \Carbon\Carbon::parse($i->jatuh_tempo)->diffInDays(today()) }} hari</td>
            <td>Rp {{ number_format($i->jumlah, 0, ',', '.') }}</td>
        </tr>
    @endforeach
</table>

<p><strong>Total tunggakan: Rp {{ number_format($total, 0, ',', '.') }}</strong></p>