<h2>Dasbor</h2>
<p>Halo, {{ auth()->user()->name }} ({{ auth()->user()->peran }})</p>
<p><a href="/rooms">Data Kamar</a></p>
<p><a href="/residents">Data Penghuni</a></p>
<p><a href="/leases">Kontrak Sewa</a></p>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Keluar</button>
</form>