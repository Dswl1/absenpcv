# Product Requirements Document (PRD)
**Nama Aplikasi:** Phos Creative Visual (PCV) - Sistem Informasi Manajemen Anggota & Persiapan Absensi (Backend Master Data)
**Tech Stack:** Laravel (Latest), Blade Templating (Basic/Standard), Tailwind CSS (via CDN atau Vite), MySQL/SQLite.

---

## 1. Ringkasan Proyek & Batasan (Scope)
Aplikasi ini adalah sistem backend panel admin untuk komunitas **Phos Creative Visual (PCV)** yang nantinya akan mendukung sistem absensi berbasis QR Code dan Face Recognition.
**Batasan Pengerjaan Saat Ini (Strict Constraints):**
1. **Hanya Backend Data Master:** Tidak ada fitur transaksi absensi, tidak ada kamera scan wajah/QR di sisi front-end. Fokus penuh pada manajemen data master di panel admin.
2. **Database Wajib 3 Tabel:** Sistem hanya boleh menggunakan 3 tabel utama di database (`users`, `divisis`, `anggotas`), ditambah tabel bawaan sistem Laravel jika diperlukan (seperti `sessions` atau `migrations`).
3. **Autentikasi Manual:** Dilarang menggunakan starter kit seperti Laravel Breeze, Jetstream, atau Fortify. Gunakan kontroler autentikasi manual berbasis `Auth::attempt()`, `Session`, dan middleware `auth`.
4. **Output Akhir:** Pengerjaan harus mencakup modul cetak/export **Laporan Data Master** dalam format PDF.

---

## 2. Arsitektur Database (3 Tabel Utama)

### A. Tabel `users` (Pengurus / Admin Backend)
Menyimpan kredensial pengurus komunitas yang memiliki akses ke panel backend.
* `id` (BigInt, Primary Key, Auto Increment)
* `name` (String) - Nama pengurus
* `email` (String, Unique) - Email untuk login
* `password` (String) - Password terenkripsi (`Hash::make`)
* `timestamps` (`created_at`, `updated_at`)

### B. Tabel `divisis` (Master Divisi Komunitas)
Menyimpan kategori divisi atau bidang dalam komunitas PCV (contoh: Fotografi, Videografi, Desain Grafis, Editing, Humas).
* `id` (BigInt, Primary Key, Auto Increment)
* `nama_divisi` (String, Unique) - Nama divisi

### C. Tabel `anggotas` (Master Anggota Komunitas - Data QR & Face Recog)
Menyimpan biodata anggota serta data referensi unik untuk QR Code dan foto wajah.
* `id` (BigInt, Primary Key, Auto Increment)
* `divisi_id` (Foreign Key -> `divisis.id`, `onDelete('cascade')`)
* `nomor_anggota` (String, Unique) - Format otomatis/manual, misal: `PCV-2026-001`
* `nama_lengkap` (String)
* `jenis_kelamin` (Enum: `'L'`, `'P'`)
* `no_wa` (String)
* `qr_token` (String, Unique) - String acak/UUID unik yang di-generate otomatis saat data dibuat untuk dirender menjadi QR Code.
* `foto_wajah` (String) - Path file foto wajah anggota (disimpan di `storage/app/public/wajah`) sebagai master data face recognition.
* `status` (Enum: `'aktif'`, `'nonaktif'`, default: `'aktif'`)
* `timestamps` (`created_at`, `updated_at`)

**Relasi Eloquent:**
* `Divisi` `hasMany` `Anggota`
* `Anggota` `belongsTo` `Divisi`

---

## 3. Spesifikasi Fitur & Fungsionalitas

### Modul 1: Autentikasi Manual (`AuthController`)
* **Halaman Login (`/login`):** Form input `email` dan `password`. Jika sudah login, redirect ke `/dashboard`.
* **Proses Login (`POST /login`):** Validasi input, cek kredensial dengan `Auth::attempt()`, regenerasi session (`$request->session()->regenerate()`). Tampilkan pesan error jika gagal.
* **Proses Logout (`POST /logout`):** Hapus session (`Auth::logout()`, invalidate session, regenerate token), redirect ke `/login`.
* **Proteksi Route:** Semua route di bawah ini wajib dibungkus dalam `Route::middleware(['auth'])`.
* **Seeder Awal:** Sediakan `DatabaseSeeder` yang otomatis membuat 1 akun admin default (misal: `admin@pcv.com` / `password123`) dan beberapa data contoh divisi.

### Modul 2: Dashboard (`/dashboard`)
* Menampilkan ringkasan statistik komunitas dalam bentuk kartu ringkas:
  * Total Anggota Keseluruhan
  * Total Anggota Aktif
  * Total Divisi
* Menampilkan tabel ringkas 5 anggota terbaru yang didaftarkan.

### Modul 3: CRUD Master Divisi (`/divisi`)
* **Index:** Menampilkan tabel daftar divisi beserta jumlah anggota di tiap divisi (`withCount('anggotas')`).
* **Create & Store:** Form tambah divisi baru (`nama_divisi`).
* **Edit & Update:** Form ubah data divisi.
* **Destroy:** Hapus divisi (tampilkan konfirmasi sebelum hapus).

### Modul 4: CRUD Master Anggota (`/anggota`)
* **Index:** Tabel daftar anggota dilengkapi fitur pencarian (berdasarkan nama/nomor anggota) dan filter per divisi. Menampilkan thumbnail foto wajah, nomor anggota, nama, divisi, status, dan tombol modal/halaman detail untuk melihat QR Code.
* **Create & Store:**
  * Form input: Pilih Divisi, Nomor Anggota, Nama Lengkap, Jenis Kelamin, No. WA, Status, dan **Upload Foto Wajah** (validasi `image|mimes:jpg,jpeg,png|max:2048`).
  * **Backend Logic:** Otomatis men-generate `qr_token` unik (misal: `Str::uuid()`) dan menyimpan file foto ke `public/storage/wajah`.
* **Show / Detail QR (`/anggota/{id}`):** Menampilkan detail profil anggota beserta gambar **QR Code** yang di-render dari `qr_token` (gunakan package `simplesoftwareio/simple-qrcode` atau generator QR berbasis SVG/JS ringan).
* **Edit & Update:** Form ubah biodata anggota. Jika user mengupload foto wajah baru, hapus file foto lama dari storage sebelum menyimpan yang baru. `qr_token` tidak boleh berubah saat edit data.
* **Destroy:** Hapus record dari database dan hapus file foto wajah terkait dari storage.

### Modul 5: Laporan Data Master (`/laporan`)
* **Halaman Filter Laporan (`/laporan`):**
  * Pilihan **Jenis Laporan**: Anggota, Divisi, atau Kegiatan.
  * Untuk laporan anggota: filter berdasarkan **Divisi** (Semua Divisi / Divisi tertentu) dan **Status** (Semua / Aktif / Nonaktif).
  * Preview tabel data di layar sesuai jenis dan filter yang dipilih.
* **Export / Cetak PDF (`/laporan/cetak`):**
  * Menggunakan package `barryvdh/laravel-dompdf`.
  * Menghasilkan dokumen PDF siap cetak ukuran A4 berisi:
    * Header/Kop Komunitas: **Phos Creative Visual (PCV)**
    * Judul laporan & tanggal cetak
    * Tabel data sesuai jenis laporan: anggota, divisi beserta jumlah anggota, atau jadwal kegiatan beserta waktu absensi
    * Area tanda tangan pengurus di bagian kanan bawah.

---

## 4. Instruksi Eksekusi untuk AI Assistant
1. Kerjakan secara bertahap: Setup Migration & Seeder -> Setup Auth Manual -> Setup Layout Blade & Tailwind -> CRUD Divisi -> CRUD Anggota + QR -> Modul Laporan PDF.
2. Pastikan `php artisan storage:link` dijalankan atau dikonfigurasi agar foto wajah bisa tampil di browser.
3. Jangan gunakan JavaScript framework berat (Vue/React/Alpine kompleks). Gunakan Blade templating murni dan vanilla JS minimal hanya jika butuh konfirmasi hapus atau toggle modal.
4. Ikuti seluruh aturan visual yang tertulis pada file `DESAIN.md`.