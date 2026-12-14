<h2>Data Kamar</h2>
<a href="/dashboard">Kembali</a>

@foreach ($errors->all() as $error)
    <p style="color:red">{{ $error }}</p>
@endforeach

<form method="POST" action="{{ route('rooms.store') }}">
    @csrf
    <select name="property_id">
        @foreach ($properties as $p)
            <option value="{{ $p->id }}">{{ $p->nama }}</option>
        @endforeach
    </select>
    <input name="nomor" placeholder="Nomor kamar" required>
    <input name="tarif" type="number" min="0" placeholder="Tarif" required>
    <button>Tambah</button>
</form>

<table border="1" cellpadding="6">
    <tr><th>Properti</th><th>Nomor</th><th>Tarif</th><th>Status</th><th>Aksi</th></tr>
    @foreach ($rooms as $room)
        <tr>
            <td>{{ $room->property->nama }}</td>
            <td>{{ $room->nomor }}</td>
            <td>Rp {{ number_format($room->tarif, 0, ',', '.') }}</td>
            <td>{{ $room->status }}</td>
            <td>
                <form method="POST" action="{{ route('rooms.destroy', $room) }}">
                    @csrf @method('DELETE')
                    <button>Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>