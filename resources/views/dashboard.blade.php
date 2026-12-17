<h2>Dasbor</h2>
<p>Halo, {{ auth()->user()->name }} ({{ auth()->user()->peran }})</p>

@if (auth()->user()->peran === 'pemilik')
    <table border="1" cellpadding="8">
        <tr><td>Tingkat hunian</td><td>{{ $hunian }}% ({{ $kamarTerisi }} dari {{ $totalKamar }} kamar)</td></tr>
        <tr><td>Pendapatan bulan ini</td><td>Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</td></tr>
        <tr><td>Tunggakan</td><td>{{ $jumlahTunggakan }} tagihan, Rp {{ number_format($nilaiTunggakan, 0, ',', '.') }}</td></tr>
    </table>

    <h3>Menu</h3>
    <p><a href="/properties">Data Properti</a></p>
    <p><a href="/rooms">Data Kamar</a></p>
    <p><a href="/residents">Data Penghuni</a></p>
    <p><a href="/leases">Kontrak Sewa</a></p>
    <p><a href="/invoices">Tagihan</a></p>
    <p><a href="/notifikasi">Log Notifikasi</a></p>
    <p><a href="/laporan/hunian">Laporan Hunian</a></p>
    <p><a href="/laporan/pendapatan">Laporan Pendapatan</a></p>
    <p><a href="/laporan/tunggakan">Laporan Tunggakan</a></p>
    @elseif (auth()->user()->peran === 'super_admin')
    <table border="1" cellpadding="8">
        <tr><td>Jumlah tenant</td><td>{{ $jumlahTenant }} ({{ $tenantAktif }} aktif)</td></tr>
        <tr><td>Total kamar di platform</td><td>{{ $totalKamarPlatform }}</td></tr>
        <tr><td>Total penghuni di platform</td><td>{{ $totalPenghuniPlatform }}</td></tr>
        <tr><td>Tagihan bulan ini</td><td>{{ $tagihanBulanIni }}</td></tr>
    </table>
    <p><a href="/admin/tenants">Kelola Tenant</a></p>
    @elseif (auth()->user()->peran === 'penghuni')
        <p><a href="/tagihan-saya">Tagihan Saya</a></p>
    @endif

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Keluar</button>
</form>