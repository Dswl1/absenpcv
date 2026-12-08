# PCV Admin

Panel pengurus **Phos Creative Visual (PCV)** untuk mengelola data master anggota dan persiapan absensi berbasis QR Code / face recognition.

Cakupan saat ini: autentikasi, dashboard, master divisi, master anggota (termasuk QR Code dan foto wajah), jadwal kegiatan, serta laporan PDF. Pemindaian QR, face recognition, dan pencatatan kehadiran **belum** termasuk.

## Fitur

- Login/logout manual dengan proteksi seluruh halaman admin.
- Dashboard statistik anggota, anggota aktif, divisi, 5 anggota terbaru, dan banner sesi absensi aktif.
- CRUD divisi beserta jumlah anggotanya.
- CRUD anggota dengan nomor otomatis `PCV-YYYY-NNN`, QR token unik, dan upload foto wajah.
- CRUD jadwal kegiatan dengan kode otomatis `KGT-YYYY-NNN` dan buka/tutup sesi absensi.
- Laporan anggota, divisi, dan kegiatan dalam bentuk preview dan PDF A4.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 10, PHP 8.1+ |
| Frontend | Blade, Tailwind CSS 3, Vite 5 |
| Database | MySQL |
| PDF | barryvdh/laravel-dompdf |
| QR Code | simplesoftwareio/simple-qrcode |
| Tabel & dialog | DataTables, SweetAlert2 |

## Yang Perlu Disiapkan

- PHP 8.1 atau lebih baru dengan ekstensi `gd`, `dom`, `mbstring`, `fileinfo`, dan `pdo_mysql`.
- Composer 2.
- MySQL 5.7+ / 8.0.
- Node.js 18+ dan npm.
- Laragon/XAMPP opsional untuk lingkungan lokal.

## Setup Lokal

### 1. Clone dan install dependency

```bash
git clone https://github.com/Dswl1/absenpcv.git
cd absenpcv
composer install
```

### 2. Siapkan file environment

Windows:

```bash
copy .env.example .env
```

macOS/Linux:

```bash
cp .env.example .env
```

Sesuaikan bagian berikut di `.env`:

```dotenv
APP_NAME=PhosCreativeVisual
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=absensi_pcv
DB_USERNAME=root
DB_PASSWORD=
```

Jika memakai virtual host Laragon, ubah `APP_URL` sesuai alamat project, misalnya `http://absenpcv.test`.

### 3. Buat database

Lewat HeidiSQL/phpMyAdmin, atau:

```sql
CREATE DATABASE absensi_pcv CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Generate key, migrasi, dan seed

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

`storage:link` wajib dijalankan agar foto wajah dapat ditampilkan dari browser.

### 5. Install dan jalankan frontend

```bash
npm install
npm run dev
```

Untuk kebutuhan produksi atau jika tidak ingin menjalankan Vite terus-menerus:

```bash
npm run build
```

### 6. Jalankan aplikasi

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000`. Jika memakai Laragon, akses lewat virtual host project dan tetap jalankan `npm run dev` atau `npm run build`.

### 7. Login

Seeder membuat akun admin default:

| Email | Password |
|---|---|
| `admin@pcv.com` | `password123` |

Ganti password ini sebelum aplikasi dipakai di luar lingkungan lokal.

## Database dan Seeder

`php artisan migrate --seed` membuat:

- Akun admin `admin@pcv.com`.
- Divisi awal: Digital, Talent, Director, Berita.

Data yang tersimpan:

- `users` — akun pengurus.
- `divisis` — master divisi.
- `anggotas` — biodata anggota, `qr_token`, dan path foto wajah.
- `kegiatans` — jadwal dan status sesi absensi.

Foto wajah disimpan di `storage/app/public/wajah`. Menghapus divisi akan ikut menghapus anggota di database (cascade), tetapi file fotonya tidak ikut terhapus dari storage.

Untuk mengulang dari database kosong:

```bash
php artisan migrate:fresh --seed
```

Perintah ini **menghapus seluruh data** yang ada.

## Perintah Harian

| Perintah | Fungsi |
|---|---|
| `php artisan serve` | Menjalankan server lokal |
| `npm run dev` | Menjalankan Vite saat development |
| `npm run build` | Build asset untuk produksi |
| `php artisan migrate --seed` | Menjalankan migrasi dan seeder |
| `php artisan migrate:fresh --seed` | Reset database dan isi data awal |
| `php artisan storage:link` | Membuat tautan `public/storage` |
| `php artisan config:clear` | Menghapus cache config setelah mengubah `.env` |
| `php artisan test` | Menjalankan test |
| `vendor/bin/pint` | Merapikan format kode PHP |

## Testing

`phpunit.xml` memakai database MySQL terpisah. Buat dulu:

```sql
CREATE DATABASE absensi_pcv_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Lalu jalankan:

```bash
php artisan test
```

Test yang tersedia saat ini mencakup redirect root, halaman login, dan proteksi dashboard.

## Struktur Singkat

```
app/Http/Controllers/   Auth, Dashboard, Divisi, Anggota, Kegiatan, Laporan
app/Models/             User, Divisi, Anggota, Kegiatan
resources/views/        Tampilan Blade per modul
resources/js/app.js     DataTables, SweetAlert, sidebar
routes/web.php          Seluruh route admin
database/migrations/    Skema database
database/seeders/       Akun admin dan divisi awal
docs/                   PRD, panduan desain, dan black box testing
```

## Dokumentasi

- `docs/prd.md` — kebutuhan produk, batasan, dan skema data.
- `docs/design.md` — panduan tampilan dan komponen UI.
- `docs/blackbox-testing.md` — skenario dan hasil pengujian fungsional.

## Troubleshooting

| Gejala | Solusi |
|---|---|
| `Vite manifest not found` | Jalankan `npm run dev` atau `npm run build`. |
| Foto wajah tidak tampil | Jalankan `php artisan storage:link`. |
| QR Code gagal dirender | Aktifkan ekstensi `gd` di `php.ini`, lalu restart PHP/Laragon. |
| `could not find driver` | Aktifkan `pdo_mysql` di `php.ini`. |
| `Unknown database` | Buat database `absensi_pcv` terlebih dahulu. |
| Perubahan `.env` tidak terbaca | Jalankan `php artisan config:clear`. |
| Error permission di Linux | Pastikan `storage/` dan `bootstrap/cache/` dapat ditulis oleh web server. |

## Catatan Deploy

- Set `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` sesuai domain.
- Jalankan `composer install --no-dev --optimize-autoloader`, `npm ci`, lalu `npm run build`.
- Arahkan document root web server ke folder `public/`.
- Jalankan `php artisan migrate --force`, `php artisan storage:link`, dan `php artisan optimize`.
- Pastikan `storage/` dan `bootstrap/cache/` writable.
