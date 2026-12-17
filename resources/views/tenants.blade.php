<h2>Kelola Tenant (Pemilik Kos)</h2>
<a href="/dashboard">Kembali</a>
@foreach ($errors->all() as $e) <p style="color:red">{{ $e }}</p> @endforeach

<h3>Tambah tenant</h3>
<form method="POST" action="{{ route('tenants.store') }}">
    @csrf
    <input name="nama_usaha" placeholder="Nama usaha kos" required>
    <input name="kontak" placeholder="Kontak" required>
    <input name="nama_pemilik" placeholder="Nama pemilik" required>
    <input name="email" type="email" placeholder="Email pemilik" required>
    <input name="password" type="password" placeholder="Sandi awal (min. 8)" required>
    <button>Tambah</button>
</form>

<table border="1" cellpadding="6">
    <tr><th>Nama usaha</th><th>Kontak</th><th>Kamar</th><th>Penghuni</th><th>Status</th><th>Aksi</th></tr>
    @foreach ($tenants as $t)
        <tr>
            <td>{{ $t->nama_usaha }}</td>
            <td>{{ $t->kontak }}</td>
            <td>{{ $kamar[$t->id] ?? 0 }}</td>
            <td>{{ $penghuni[$t->id] ?? 0 }}</td>
            <td>{{ $t->status }}</td>
            <td>
                <form method="POST" action="{{ route('tenants.status', $t) }}">
                    @csrf @method('PATCH')
                    <button>{{ $t->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>