<h2>Laporan Pendapatan</h2>
<a href="/dashboard">Kembali</a>
@foreach ($errors->all() as $e) <p style="color:red">{{ $e }}</p> @endforeach

<form method="GET">
    Dari <input type="date" name="dari" value="{{ $dari }}">
    Sampai <input type="date" name="sampai" value="{{ $sampai }}">
    <button>Tampilkan</button>
</form>

<table border="1" cellpadding="6">
    <tr><th>Waktu bayar</th><th>Kamar</th><th>Penghuni</th><th>Periode</th><th>Metode</th><th>Jumlah</th></tr>
    @foreach ($payments as $p)
        <tr>
            <td>{{ $p->waktu_bayar }}</td>
            <td>{{ $p->invoice->lease->room->nomor }}</td>
            <td>{{ $p->invoice->lease->resident->nama }}</td>
            <td>{{ $p->invoice->periode }}</td>
            <td>{{ $p->metode }}</td>
            <td>Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
        </tr>
    @endforeach
</table>

<p><strong>Total: Rp {{ number_format($total, 0, ',', '.') }}</strong></p>
@foreach ($perMetode as $metode => $jumlah)
    <p>{{ $metode }}: Rp {{ number_format($jumlah, 0, ',', '.') }}</p>
@endforeach