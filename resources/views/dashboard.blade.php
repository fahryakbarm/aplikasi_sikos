<h2>Dasbor</h2>
<p>Halo, {{ auth()->user()->name }} ({{ auth()->user()->peran }})</p>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Keluar</button>
</form>