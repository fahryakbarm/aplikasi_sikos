<h2>Dasbor</h2>
<p>Halo, {{ auth()->user()->name }} ({{ auth()->user()->peran }})</p>

@if (auth()->user()->peran === 'pemilik')
    <p><a href="/rooms">Data Kamar</a></p>
    <p><a href="/residents">Data Penghuni</a></p>
    <p><a href="/leases">Kontrak Sewa</a></p>
    <p><a href="/invoices">Tagihan</a></p>
@elseif (auth()->user()->peran === 'penghuni')
    <p><a href="/tagihan-saya">Tagihan Saya</a></p>
@endif

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Keluar</button>
</form>