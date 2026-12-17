<h2>Laporan Hunian</h2>
<a href="/dashboard">Kembali</a>

<table border="1" cellpadding="6">
    <tr><th>Properti</th><th>Total kamar</th><th>Terisi</th><th>Kosong</th><th>Tingkat hunian</th></tr>
    @foreach ($perProperti as $nama => $rooms)
        @php $terisi = $rooms->where('status', 'terisi')->count(); @endphp
        <tr>
            <td>{{ $nama }}</td>
            <td>{{ $rooms->count() }}</td>
            <td>{{ $terisi }}</td>
            <td>{{ $rooms->count() - $terisi }}</td>
            <td>{{ round($terisi / $rooms->count() * 100, 1) }}%</td>
        </tr>
    @endforeach
</table>