<h2>Kontrak Sewa</h2>
<a href="/dashboard">Kembali</a>
@foreach ($errors->all() as $e) <p style="color:red">{{ $e }}</p> @endforeach

<form method="POST" action="{{ route('leases.store') }}">
    @csrf
    <select name="room_id" required>
        @foreach ($rooms as $room) <option value="{{ $room->id }}">{{ $room->nomor }}</option> @endforeach
    </select>
    <select name="resident_id" required>
        @foreach ($residents as $r) <option value="{{ $r->id }}">{{ $r->nama }}</option> @endforeach
    </select>
    Mulai <input type="date" name="tanggal_mulai" required>
    Selesai <input type="date" name="tanggal_selesai" required>
    <input type="number" name="deposit" min="0" value="0">
    <button>Buat kontrak</button>
</form>

@foreach ($leases as $lease)
    <p>{{ $lease->room->nomor }} | {{ $lease->resident->nama }} |
       {{ $lease->tanggal_mulai }} s.d. {{ $lease->tanggal_selesai }} | {{ $lease->status }}</p>

    @if ($lease->status === 'aktif')
        <form method="POST" action="{{ route('leases.extend', $lease) }}">
            @csrf @method('PATCH')
            <input type="date" name="tanggal_selesai" required>
            <button>Perpanjang</button>
        </form>
        <form method="POST" action="{{ route('leases.end', $lease) }}">
            @csrf @method('PATCH')
            <button>Akhiri</button>
        </form>
    @endif
@endforeach