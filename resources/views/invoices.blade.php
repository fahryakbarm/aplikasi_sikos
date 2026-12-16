<h2>Tagihan</h2>
<a href="/dashboard">Kembali</a>
@foreach ($errors->all() as $e) <p style="color:red">{{ $e }}</p> @endforeach

<table border="1" cellpadding="6">
    <tr><th>Periode</th><th>Kamar</th><th>Penghuni</th><th>Jumlah</th><th>Jatuh tempo</th><th>Status</th><th>Aksi</th></tr>
    @foreach ($invoices as $i)
        <tr>
            <td>{{ $i->periode }}</td>
            <td>{{ $i->lease->room->nomor }}</td>
            <td>{{ $i->lease->resident->nama }}</td>
            <td>Rp {{ number_format($i->jumlah, 0, ',', '.') }}</td>
            <td>{{ $i->jatuh_tempo }}</td>
            <td>{{ $i->status }}</td>
            <td>
                @if ($i->status !== 'lunas')
                    <form method="POST" action="{{ route('invoices.tunai', $i) }}">
                        @csrf
                        <button>Catat tunai</button>
                    </form>
                @endif
            </td>
        </tr>
    @endforeach
</table>