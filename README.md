# Sistem Informasi Manajemen Rumah Kos Multi-Tenant

Aplikasi web untuk mengelola rumah kos bagi banyak pemilik (*multi-tenant*) dalam satu platform, dengan pembayaran nontunai melalui **Midtrans** dan notifikasi otomatis melalui **WhatsApp**.

Proyek ini adalah kode sumber skripsi **"Rancang Bangun Sistem Informasi Manajemen Rumah Kos Multi-Tenant Berbasis Web dengan Payment Gateway dan Notifikasi WhatsApp Menggunakan Metode Waterfall"** (Fahry Muhammad Akbar, Program Studi Sistem Informasi, Universitas Pamulang, 2026).

## Fitur

- Tiga peran pengguna: **Super Admin**, **Pemilik Kos**, dan **Penghuni**.
- Isolasi data antar-*tenant* (satu basis data, kolom `tenant_id`, *global scope* `BelongsToTenant`).
- Kelola properti, kamar, penghuni, dan kontrak sewa (perpanjang atau akhiri kontrak).
- Penerbitan tagihan periodik otomatis melalui penjadwal Laravel.
- Pembayaran daring lewat Midtrans Snap (*sandbox*) dengan *webhook* terverifikasi tanda tangan SHA-512, serta pencatatan pembayaran tunai.
- Notifikasi WhatsApp: tagihan terbit, pengingat jatuh tempo, dan konfirmasi pembayaran, lengkap dengan antrean, percobaan ulang, dan *log*.
- Dasbor dan laporan hunian, pendapatan, dan tunggakan.

## Kebutuhan Sistem

| Komponen | Versi yang dipakai saat pengembangan |
| --- | --- |
| PHP | 8.4 |
| Laravel | 13 |
| MySQL | 8.0 |
| Composer | 2.8 |
| Node.js dan npm | diperlukan bila aset *frontend* perlu di-*build* |
| Ngrok (atau penerus sejenis) | untuk menerima *webhook* Midtrans dari komputer lokal |

## Instalasi

```bash
# 1. Unduh kode
git clone https://github.com/USERNAME/NAMA-REPO.git
cd NAMA-REPO

# 2. Pasang dependensi
composer install
npm install && npm run build   # lewati jika repo tidak memakai build aset

# 3. Siapkan berkas lingkungan
cp .env.example .env
php artisan key:generate
```

Buat basis data kosong di MySQL (misalnya `kos_multitenant`), lalu isi `.env`:

```env
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kos_multitenant
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database

# Midtrans (lingkungan sandbox)
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false

# Gateway WhatsApp
WHATSAPP_ENDPOINT=
WHATSAPP_TOKEN=
```

> Nama variabel di atas menyesuaikan `config/services.php` dan `config/whatsapp.php`. Samakan dengan isi `.env.example` di repo ini bila ada perbedaan.

Jalankan migrasi dan data uji:

```bash
php artisan migrate --seed
```

Seeder membuat data **fiktif**: dua *tenant* (Kos Melati dan Kos Mawar), akun Super Admin, akun Pemilik Kos, properti, kamar, penghuni, kontrak, dan tagihan. Email dan kata sandi akun uji ada di `database/seeders` (atau tabel di bawah, bila sudah diisi).

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Super Admin | _isi dari seeder_ | _isi dari seeder_ |
| Pemilik Kos | _isi dari seeder_ | _isi dari seeder_ |
| Penghuni | _isi dari seeder_ | _isi dari seeder_ |

## Menjalankan Aplikasi

Aplikasi membutuhkan **tiga proses** yang berjalan bersamaan. Buka tiga terminal terpisah di folder proyek.

```bash
# Terminal 1: server aplikasi
php artisan serve

# Terminal 2: worker antrean (pengiriman WhatsApp)
php artisan queue:work

# Terminal 3: penjadwal (penagihan otomatis, pengingat, penandaan terlambat)
php artisan schedule:work
```

Buka **http://localhost:8000/login**.

Di lingkungan Laragon, aplikasi juga dapat diakses lewat domain virtual (misalnya `http://nama-proyek.test`).

> Tanpa `queue:work`, pesan WhatsApp hanya menumpuk di antrean dan tidak terkirim. Tanpa `schedule:work`, tagihan tidak terbit otomatis. Pada server produksi, ganti `schedule:work` dengan *cron* yang memanggil `php artisan schedule:run` setiap menit, dan jalankan `queue:work` lewat Supervisor.

## Cara Penggunaan

### 1. Super Admin

1. Masuk di `/login` dengan akun Super Admin.
2. **Dasbor** menampilkan jumlah *tenant* aktif, total kamar, total penghuni, dan tagihan bulan ini.
3. Buka **Kelola Tenant** (`/admin/tenants`) untuk menambah *tenant* baru (pemilik kos) atau mengaktifkan dan menonaktifkan *tenant*. Pengguna dari *tenant* nonaktif tidak dapat masuk.

### 2. Pemilik Kos

Urutan awal yang disarankan:

1. **Properti** (`/properties`): tambah bangunan kos.
2. **Kamar** (`/rooms`): tambah kamar beserta tipe, tarif, fasilitas, dan status. Nomor kamar harus unik per properti, dan kamar yang memiliki kontrak aktif tidak dapat dihapus.
3. **Penghuni** (`/residents`): tambah profil penghuni. Akun login penghuni dibuat bersamaan. Nomor telepon dipakai untuk notifikasi WhatsApp.
4. **Kontrak Sewa** (`/leases`): pilih kamar yang tersedia, penghuni, periode sewa, dan deposit. Status kamar otomatis menjadi terisi. Kontrak dapat **diperpanjang** atau **diakhiri**, dan saat diakhiri kamar kembali tersedia serta tagihan tidak terbit lagi.
5. **Tagihan** (`/invoices`): pantau seluruh tagihan dan status pembayarannya. Untuk penghuni yang membayar tunai, klik **Catat tunai** pada tagihan terkait sehingga tagihan langsung berstatus lunas.
6. **Log Notifikasi** (`/notifikasi`): lihat riwayat pesan WhatsApp beserta status (menunggu, terkirim, gagal), jumlah percobaan, dan pesan galat.
7. **Laporan**: `/laporan/hunian`, `/laporan/pendapatan` (dapat difilter per periode), dan `/laporan/tunggakan`.

### 3. Penghuni

1. Masuk dengan akun yang dibuat oleh pemilik kos. Halaman awal adalah **Tagihan Saya** (`/tagihan-saya`).
2. Lihat daftar tagihan dan riwayat pembayaran.
3. Klik **Bayar online** pada tagihan yang belum lunas. Jendela Midtrans Snap terbuka, lalu pilih metode pembayaran dan selesaikan.
4. Setelah pembayaran berhasil, status tagihan berubah menjadi **lunas** secara otomatis dan pesan konfirmasi WhatsApp dikirim.

## Alur Otomatis

| Waktu | Perintah | Fungsi |
| --- | --- | --- |
| Setiap hari 00.30 | `kos:mark-overdue` | Menandai tagihan yang lewat jatuh tempo sebagai terlambat |
| Setiap hari 06.00 | `kos:generate-invoices` | Menerbitkan tagihan 7 hari sebelum jatuh tempo, lalu mengirim WhatsApp tagihan terbit |
| Setiap hari 08.00 | `kos:send-reminders` | Mengirim pengingat 3 hari sebelum jatuh tempo untuk tagihan belum bayar |

Perintah dapat dijalankan manual untuk pengujian:

```bash
php artisan kos:generate-invoices
php artisan kos:send-reminders
php artisan kos:mark-overdue
```

Parameter (hari penerbitan, dan sebagainya) ada di `config/kos.php`. Pengiriman WhatsApp dicoba hingga 3 kali dengan jeda 1 dan 5 menit sebelum berstatus gagal.

## Menguji Pembayaran Midtrans (Sandbox)

1. Daftar akun Midtrans, lalu ambil **Server Key** dan **Client Key** dari lingkungan **Sandbox** dan isi ke `.env`.
2. Jalankan penerus agar *webhook* dapat menjangkau komputermu:
   ```bash
   ngrok http 8000
   ```
3. Di dasbor Midtrans Sandbox, buka **Settings → Configuration** dan isi **Payment Notification URL** dengan:
   ```
   https://<alamat-ngrok-kamu>/midtrans/notifikasi
   ```
4. Masuk sebagai penghuni, klik **Bayar online**, lalu selesaikan pembayaran memakai simulator pembayaran Midtrans Sandbox.
5. Status tagihan berubah menjadi lunas setelah *webhook* diterima (pada pengujian rata-rata kurang dari 3 detik).

Keamanan *webhook*: setiap notifikasi diverifikasi tanda tangan SHA-512, nominal dicocokkan, dan pemrosesan bersifat idempoten sehingga notifikasi ganda tidak mencatat pembayaran dua kali.

## Notifikasi WhatsApp

Pengiriman memakai antarmuka `WhatsAppGateway` (`app/Services`) dengan satu adaptor HTTP. Isi `WHATSAPP_ENDPOINT` dan `WHATSAPP_TOKEN` sesuai penyedia *gateway* yang dipakai. Untuk penggunaan produksi skala besar, disarankan membuat adaptor baru untuk WhatsApp Business Cloud API resmi tanpa mengubah logika bisnis.

Nomor telepon penghuni dinormalisasi ke format internasional (`08...` menjadi `628...`).

## Struktur Proyek (Ringkas)

```
app/
  Console/Commands/     perintah penagihan, pengingat, penandaan terlambat
  Http/Controllers/     Admin, Kos, Penghuni
  Http/Middleware/      EnsureRole
  Jobs/                 SendWhatsAppMessage
  Models/               model Eloquent, trait BelongsToTenant, scope TenantScope
  Policies/             pembatasan akses per data
  Services/             MidtransService, NotificationService, LeaseService, WhatsAppGateway
  Support/              TenantContext
config/                 kos.php, whatsapp.php, services.php
database/               migrations dan seeders
resources/views/        antarmuka Blade
routes/                 web.php, console.php
```

## Pengujian

Pengujian pada penelitian ini dilakukan dengan 55 skenario *black box*, 12 skenario isolasi data *tenant*, 6 skenario integrasi, dan kuesioner SUS (skor rata-rata 77,62) terhadap 20 responden. Rinciannya ada di Bab IV skripsi.

## Keterbatasan

- Pembayaran diuji hanya pada lingkungan **sandbox** Midtrans. Pencairan dana ke tiap pemilik kos belum dicakup.
- Biaya langganan platform dan paket langganan *tenant* belum dicakup.
- Isolasi data berada di lapisan aplikasi (MySQL tanpa *Row Level Security*), sehingga setiap model baru milik *tenant* wajib memakai trait `BelongsToTenant`.
- Seluruh data pada repo ini adalah data fiktif. Jangan memasukkan data pribadi asli.

## Keamanan

- Jangan pernah meng-*commit* berkas `.env` atau kunci Midtrans dan token WhatsApp.
- Kata sandi disimpan dalam bentuk *hash*, dan nomor identitas penghuni disimpan terenkripsi.

## Lisensi

Tentukan lisensi (misalnya MIT) atau tulis bahwa kode ini dibuat untuk keperluan akademik.
