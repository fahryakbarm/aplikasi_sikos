<h2>Data Penghuni</h2>
<a href="/dashboard">Kembali</a>
@foreach ($errors->all() as $e) <p style="color:red">{{ $e }}</p> @endforeach

<form method="POST" action="{{ route('residents.store') }}">
    @csrf
    <input name="nama" placeholder="Nama" required>
    <input name="email" type="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Sandi awal (min. 8)" required>
    <input name="telepon" placeholder="Telepon" required>
    <input name="identitas" placeholder="No. identitas (dummy)" required>
    <button>Tambah</button>
</form>

<ul>
    @foreach ($residents as $r)
        <li>{{ $r->nama }} - {{ $r->telepon }}</li>
    @endforeach
</ul>