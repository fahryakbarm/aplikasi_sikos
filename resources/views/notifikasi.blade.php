<h2>Log Notifikasi WhatsApp</h2>
<a href="/dashboard">Kembali</a>

<table border="1" cellpadding="6">
    <tr><th>Waktu</th><th>Tujuan</th><th>Jenis</th><th>Status</th><th>Percobaan</th><th>Galat</th></tr>
    @foreach ($logs as $l)
        <tr>
            <td>{{ $l->created_at }}</td>
            <td>{{ $l->tujuan }}</td>
            <td>{{ $l->jenis }}</td>
            <td>{{ $l->status }}</td>
            <td>{{ $l->jumlah_percobaan }}</td>
            <td>{{ $l->pesan_galat }}</td>
        </tr>
    @endforeach
</table>