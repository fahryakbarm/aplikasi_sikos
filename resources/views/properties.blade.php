<h2>Data Properti</h2>
<a href="/dashboard">Kembali</a>
@foreach ($errors->all() as $e) <p style="color:red">{{ $e }}</p> @endforeach

<form method="POST" action="{{ route('properties.store') }}">
    @csrf
    <input name="nama" placeholder="Nama properti" required>
    <input name="alamat" placeholder="Alamat" required>
    <button>Tambah</button>
</form>

<table border="1" cellpadding="6">
    <tr><th>Nama</th><th>Alamat</th><th>Jumlah kamar</th><th>Aksi</th></tr>
    @foreach ($properties as $p)
        <tr>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->alamat }}</td>
            <td>{{ $p->rooms_count }}</td>
            <td>
                <form method="POST" action="{{ route('properties.destroy', $p) }}">
                    @csrf @method('DELETE')
                    <button>Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>