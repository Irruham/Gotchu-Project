# Gotchu

Gotchu adalah aplikasi web untuk menemukan dan memesan layanan harian. Aplikasi ini menghubungkan pengguna dengan mitra penyedia jasa dan menyediakan panel admin untuk mengelola akun, pesanan, pembayaran, serta bukti pengerjaan.

## Fitur

- Katalog layanan dengan informasi dan tarif dasar.
- Registrasi pengguna dengan unggah foto verifikasi dan proses verifikasi admin.
- Pemesanan jasa, pemilihan jadwal, dan pembayaran melalui QRIS atau tunai.
- Portal pengguna untuk mengelola profil, melihat status dan riwayat pesanan, serta memberi ulasan.
- Portal mitra untuk menerima atau menolak pesanan, mengelola tugas, mengunggah bukti pengerjaan, dan melihat pendapatan.
- Panel admin untuk mengelola layanan dan akun, memverifikasi pembayaran dan bukti pengerjaan, serta memantau ulasan.
- Penyimpanan media privat untuk dokumen verifikasi, bukti pembayaran, dan bukti pengerjaan.

## Layanan bawaan

Seeder menyediakan empat layanan contoh: Jasa Joki Tugas, Jaga Hewan (Pet Care), Jasa Home Clean, dan Jasa Angkat & Antar Barang. Admin dapat mengelola data layanan melalui panel admin.

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel 13
- Composer
- Database SQLite atau MySQL/MariaDB

## Menjalankan di komputer lokal

1. Pasang dependensi PHP:

   ```bash
   composer install
   ```

2. Salin konfigurasi lingkungan dan buat application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Di Windows Command Prompt, gunakan `copy .env.example .env` sebagai pengganti perintah `cp`.

3. Atur koneksi database pada `.env`. Untuk SQLite, gunakan konfigurasi berikut dan pastikan file database tersedia:

   ```dotenv
   DB_CONNECTION=sqlite
   DB_DATABASE=database/database.sqlite
   ```

   Buat file `database/database.sqlite` jika belum ada. Untuk MySQL/MariaDB, atur `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai database Anda.

4. Buat tabel dan isi katalog layanan awal:

   ```bash
   php artisan migrate --seed
   ```

5. Jalankan server pengembangan:

   ```bash
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`.

## Akun dan peran

Pendaftaran mandiri membuat akun dengan peran **pengguna**. Akun baru menunggu verifikasi admin sebelum dapat memesan layanan. Akun **mitra** dan **admin** dikelola melalui sistem admin; seeder bawaan hanya mengisi data layanan dan tidak membuat akun demo.

Untuk membuat akun admin pertama secara manual setelah migrasi, buka Tinker:

```bash
php artisan tinker
```

Lalu jalankan (ganti data contoh dengan data Anda):

```php
App\Models\Pengguna::create([
    'nama_lengkap' => 'Admin Gotchu',
    'email' => 'admin@example.com',
    'password' => 'ganti-dengan-password-kuat',
    'no_hp' => '080000000000',
    'alamat' => 'Alamat admin',
    'role' => 'admin',
    'status_verifikasi' => 'terverifikasi',
    'status_akun' => 'aktif',
]);
```

Kolom password otomatis di-hash oleh model. Keluar dari Tinker dengan `exit`, lalu masuk melalui `/login`.

## Konfigurasi aplikasi

Variabel yang umum diatur pada `.env`:

- `APP_NAME`, `APP_ENV`, `APP_DEBUG`, dan `APP_URL` untuk identitas serta URL aplikasi. Matikan `APP_DEBUG` pada server publik.
- `DB_*` untuk koneksi database.
- `GOTCHU_JAM_BUKA` dan `GOTCHU_JAM_TUTUP` untuk jam operasional (default `08:00`–`16:00`, WIB).
- `GOTCHU_CS_WA`, `GOTCHU_EMAIL`, dan `GOTCHU_INSTAGRAM` untuk informasi kontak yang digunakan aplikasi.

Setelah mengubah konfigurasi di lingkungan produksi, jalankan `php artisan config:cache`.

## Struktur utama

```text
app/                 Model, controller, middleware, dan helper aplikasi
bootstrap/           Bootstrap Laravel
config/              Konfigurasi aplikasi
database/            Migrasi, factory, dan seeder
public/              Front controller dan aset publik
resources/views/     Tampilan Blade
routes/web.php       Rute web
storage/             Log dan berkas aplikasi
```


## Catatan penyimpanan berkas

Berkas unggahan sensitif disimpan pada disk privat dan dilayani melalui rute terproteksi setelah pemeriksaan akses. Pastikan direktori `storage` dapat ditulis oleh PHP pada server. Foto layanan bawaan dan aset statis berada di `public/images`.


