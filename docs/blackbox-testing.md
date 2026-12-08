# Dokumen Black Box Testing

- **Aplikasi:** Phos Creative Visual (PCV) - Panel Pengurus
- **Metode:** Black Box Testing (pengujian melalui antarmuka tanpa melihat kode program)
- **Tanggal dokumen:** 8 Desember 2026
- **Tanggal eksekusi:** 8 Desember 2026, 09:27–09:35 WIB
- **Lingkungan eksekusi:** Windows, PHP 8.1.10, Laravel 10, Chrome 158 (1440×900 dan 390×844), server lokal
- **Lingkungan yang disarankan:** Chrome/Edge terbaru, layar desktop 1440px dan mobile 390px

---

## 1. Tujuan

Dokumen ini berisi skenario pengujian fungsional aplikasi dari sudut pandang pengguna. Setiap kasus menguji input, proses, dan hasil yang tampil di antarmuka, mencakup alur normal (positif), penanganan kesalahan (negatif), serta perlindungan akses.

## 2. Lingkup Pengujian

Modul yang diuji:

1. Autentikasi (login, logout, proteksi halaman)
2. Dashboard
3. Master Divisi
4. Master Anggota
5. Jadwal Kegiatan
6. Laporan (Anggota, Divisi, Kegiatan, PDF)
7. Umum (navigasi, DataTables, konfirmasi, tampilan responsif)

**Di luar lingkup:** pemindaian QR Code, face recognition, pencatatan absensi anggota, dan integrasi perangkat kamera (belum termasuk dalam batasan proyek saat ini).

## 3. Data Uji

Siapkan data berikut sebelum pengujian. Gunakan nama yang belum dipakai saat menguji validasi duplikat.

| Kode | Data | Keterangan |
|------|------|------------|
| U-01 | Email `admin@pcv.com`, password `password123` | Akun admin hasil seeder |
| D-01 | Divisi `Fotografi` | Divisi tanpa anggota (untuk uji hapus) |
| D-02 | Divisi `Videografi` | Divisi dengan 1 anggota (untuk uji hapus dan laporan) |
| A-01 | Nama `Budi Santoso`, L, `081211110001`, status Aktif, foto `foto-uji.jpg` | Foto JPG/PNG ukuran di bawah 2 MB |
| A-02 | Nama `Siti Aminah`, P, `081211110002`, status Nonaktif | Anggota divisi Videografi |
| K-01 | `Workshop Fotografi`, `Studio PCV`, tanggal hari ini, buka `08:00`, batas `08:15`, tutup `10:00`, status Draft | Untuk uji jadwal dan sesi aktif |
| K-02 | `Sharing Session`, `Ruang Humas`, tanggal besok, buka `13:00`, batas `13:30`, tutup `15:00` | Untuk uji daftar dan PDF |

**Catatan waktu:** aplikasi memakai zona waktu `Asia/Jakarta` (WIB). Uji sesi absensi aktif hanya valid jika tanggal kegiatan sama dengan hari ini dan waktu saat pengujian berada di antara jam buka dan jam tutup.

## 4. Cara Mencatat Hasil

Isi kolom **Status** dengan salah satu nilai:

- **Lulus** jika hasil aktual sama dengan hasil yang diharapkan.
- **Gagal** jika berbeda; tuliskan hasil aktual pada kolom catatan rekap.
- **Blocked** jika prasyarat tidak dapat dipenuhi.

Rekapitulasi akhir diisi setelah seluruh kasus dijalankan.

---

## 5. Skenario Pengujian

### 5.1 Autentikasi

| ID | Skenario | Langkah / Input | Hasil yang Diharapkan | Status |
|----|----------|-----------------|------------------------|--------|
| AUTH-01 | Login berhasil | Buka `/login`, isi email dan password benar, klik **Masuk** | Masuk ke `/dashboard`, muncul pesan `Selamat datang, Admin PCV.` | Lulus |
| AUTH-02 | Login dengan password salah | Isi email benar dan password salah, klik **Masuk** | Tetap di halaman login, muncul pesan `Email atau password salah.` | Lulus |
| AUTH-03 | Login dengan email tidak terdaftar | Isi email yang belum terdaftar dan password apa pun, klik **Masuk** | Tetap di halaman login, muncul pesan `Email atau password salah.` | Lulus |
| AUTH-04 | Login dengan field kosong | Kosongkan email dan password, klik **Masuk** | Form tidak terkirim dan browser menandai field wajib. Jika validasi browser dilewati, muncul `Email wajib diisi.` dan `Password wajib diisi.` | Lulus |
| AUTH-05 | Format email tidak valid | Isi email `admin`, password benar, klik **Masuk** | Form tidak terkirim dan browser menandai format email. Jika validasi browser dilewati, muncul `Format email tidak valid.` | Lulus |
| AUTH-06 | Proteksi halaman untuk tamu | Tanpa login, buka `/dashboard`, `/divisi`, `/anggota`, `/kegiatan`, dan `/laporan` | Semua diarahkan ke `/login` | Lulus |
| AUTH-07 | Logout | Login, klik **Logout**, konfirmasi **Keluar** | Kembali ke `/login` dengan pesan `Anda telah keluar.` | Lulus |
| AUTH-08 | Halaman login saat sudah masuk | Login, lalu buka `/login` | Dialihkan ke `/dashboard` | Lulus |

### 5.2 Dashboard

Prasyarat: login sebagai admin.

| ID | Skenario | Langkah / Input | Hasil yang Diharapkan | Status |
|----|----------|-----------------|------------------------|--------|
| DASH-01 | Ringkasan statistik | Buka `/dashboard` | Kartu **Total Anggota**, **Anggota Aktif**, dan **Total Divisi** tampil dan angkanya sesuai data | Lulus |
| DASH-02 | Daftar anggota terbaru | Buka `/dashboard` dengan lebih dari 5 anggota | Tabel **Anggota Terbaru** menampilkan maksimal 5 anggota terakhir beserta divisi, status, dan tanggal terdaftar | Lulus |
| DASH-03 | Banner sesi aktif | Buat kegiatan hari ini dengan status **Dibuka** dan waktu saat ini di dalam rentang absen, lalu buka `/dashboard` | Banner **Sesi Absensi Aktif** tampil berisi nama kegiatan, lokasi, tanggal, jam buka–tutup, dan tombol **Lihat Jadwal** | Lulus |
| DASH-04 | Banner tidak tampil | Tutup sesi kegiatan (atau gunakan tanggal lain), lalu buka `/dashboard` | Banner sesi aktif tidak ditampilkan | Lulus |

### 5.3 Master Divisi

Prasyarat: login sebagai admin.

| ID | Skenario | Langkah / Input | Hasil yang Diharapkan | Status |
|----|----------|-----------------|------------------------|--------|
| DIV-01 | Daftar divisi | Buka `/divisi` | Tabel menampilkan **Nama Divisi**, **Anggota**, dan **Aksi**; jumlah anggota sesuai; tidak ada kolom kode divisi | Lulus |
| DIV-02 | Pencarian tabel | Ketik sebagian nama divisi pada kolom **Cari** DataTables | Baris disaring sesuai kata kunci | Lulus |
| DIV-03 | Tambah divisi berhasil | Buka `/divisi/create`, isi nama `Fotografi`, klik **Simpan** | Kembali ke daftar divisi dengan pesan `Divisi berhasil ditambahkan.` dan divisi baru tampil | Lulus |
| DIV-04 | Nama divisi kosong | Kosongkan nama divisi, klik **Simpan** | Form tidak terkirim dan field ditandai wajib. Jika validasi browser dilewati, muncul `Nama divisi wajib diisi.` | Lulus |
| DIV-05 | Nama divisi duplikat | Tambah divisi dengan nama yang sudah ada, klik **Simpan** | Tetap di form, muncul `Nama divisi sudah digunakan.` | Lulus |
| DIV-06 | Edit nama divisi | Klik **Edit**, ubah nama, klik **Simpan Perubahan** | Kembali ke daftar dengan pesan `Divisi berhasil diperbarui.` dan nama baru tampil | Lulus |
| DIV-07 | Simpan nama sendiri saat edit | Buka edit, biarkan nama tetap sama, klik **Simpan Perubahan** | Perubahan berhasil tanpa error duplikat | Lulus |
| DIV-08 | Edit menjadi nama divisi lain | Ubah nama menjadi nama divisi lain yang sudah ada, klik **Simpan Perubahan** | Tetap di form, muncul `Nama divisi sudah digunakan.` | Lulus |
| DIV-09 | Hapus divisi tanpa anggota | Klik **Hapus** pada divisi tanpa anggota, konfirmasi **Hapus** | Divisi hilang dari daftar dengan pesan `Divisi berhasil dihapus.` | Lulus |
| DIV-10 | Peringatan hapus divisi beranggota | Klik **Hapus** pada divisi yang memiliki anggota | SweetAlert menampilkan peringatan bahwa semua anggota pada divisi tersebut ikut terhapus; klik **Batal** tidak mengubah data | Lulus |
| DIV-11 | Hapus divisi beranggota | Ulangi DIV-10 dan klik **Hapus** | Divisi dan anggotanya terhapus, daftar anggota berkurang sesuai | Lulus |

### 5.4 Master Anggota

Prasyarat: login sebagai admin dan sudah ada minimal satu divisi.

| ID | Skenario | Langkah / Input | Hasil yang Diharapkan | Status |
|----|----------|-----------------|------------------------|--------|
| ANG-01 | Daftar anggota | Buka `/anggota` | Tabel menampilkan foto, nomor anggota, nama, divisi, status, dan tombol **Detail** | Lulus |
| ANG-02 | Cari berdasarkan nama | Isi kolom **Cari Anggota** dengan sebagian nama, klik **Terapkan** | Hanya anggota yang namanya cocok yang tampil | Lulus |
| ANG-03 | Cari berdasarkan nomor anggota | Cari menggunakan nomor `PCV-...` yang terdaftar | Anggota dengan nomor tersebut tampil | Lulus |
| ANG-04 | Filter divisi | Pilih salah satu divisi pada filter, klik **Terapkan** | Hanya anggota divisi tersebut yang tampil | Lulus |
| ANG-05 | Tambah anggota berhasil | Buka `/anggota/create`, pilih divisi, isi nama, jenis kelamin, No. WA, status, unggah foto valid, klik **Simpan** | Kembali ke daftar dengan pesan `Anggota berhasil ditambahkan.`; nomor otomatis berformat `PCV-YYYY-NNN` | Lulus |
| ANG-06 | Nomor anggota otomatis | Tambahkan dua anggota berturut-turut | Nomor berurutan, misalnya `PCV-2026-001` lalu `PCV-2026-002`; tidak ada input nomor manual di form | Lulus |
| ANG-07 | Field wajib kosong | Kosongkan divisi, nama, jenis kelamin, No. WA, dan status, klik **Simpan** | Form tidak terkirim dan browser menandai field wajib. Jika validasi browser dilewati, muncul pesan untuk setiap field yang wajib diisi | Lulus |
| ANG-08 | Foto wajah tidak diunggah | Isi semua field teks tanpa foto, klik **Simpan** | Muncul pesan `Foto wajah wajib diunggah.` | Lulus |
| ANG-09 | Format foto tidak didukung | Unggah file `.gif`, klik **Simpan** | Muncul pesan `Foto wajah harus berformat JPG, JPEG, atau PNG.` | Lulus |
| ANG-10 | Ukuran foto melebihi 2 MB | Unggah foto lebih dari 2 MB, klik **Simpan** | Muncul pesan `Ukuran foto wajah maksimal 2 MB.` | Lulus |
| ANG-11 | Detail dan QR Code | Klik **Detail** pada anggota | Profil lengkap, foto, nomor anggota, divisi, No. WA, status, dan QR Code tampil | Lulus |
| ANG-12 | Edit anggota tanpa ganti foto | Buka **Edit**, ubah nama/status, klik **Simpan Perubahan** | Data berubah, nomor anggota dan QR Code tetap sama, foto lama tetap tampil | Lulus |
| ANG-13 | Edit anggota dengan foto baru | Buka **Edit**, unggah foto baru, klik **Simpan Perubahan** | Foto pada halaman detail berubah menjadi foto baru | Lulus |
| ANG-14 | Hapus anggota | Klik **Hapus**, konfirmasi **Hapus** | Anggota hilang dari daftar dengan pesan `Anggota berhasil dihapus.` | Lulus |

### 5.5 Jadwal Kegiatan

Prasyarat: login sebagai admin.

| ID | Skenario | Langkah / Input | Hasil yang Diharapkan | Status |
|----|----------|-----------------|------------------------|--------|
| KEG-01 | Daftar kegiatan | Buka `/kegiatan` | Tabel menampilkan kode kegiatan, nama, lokasi, tanggal, jam buka/batas/tutup, status, dan aksi | Lulus |
| KEG-02 | Form tambah kegiatan | Buka `/kegiatan/create` | Kode kegiatan berstatus otomatis (tidak dapat diisi), petunjuk batas keterlambatan tampil, field waktu sejajar | Lulus |
| KEG-03 | Tambah kegiatan berhasil | Isi K-01, klik **Simpan** | Kembali ke daftar dengan pesan `Jadwal kegiatan berhasil ditambahkan.`; kode otomatis `KGT-YYYY-NNN` | Lulus |
| KEG-04 | Field wajib kosong | Kosongkan nama, lokasi, tanggal, dan jam, klik **Simpan** | Form tidak terkirim dan browser menandai field wajib. Jika validasi browser dilewati, muncul pesan wajib untuk setiap field | Lulus |
| KEG-05 | Batas sebelum jam buka | Isi jam buka `08:00` dan batas `07:30`, klik **Simpan** | Muncul pesan `Batas keterlambatan harus sama dengan atau setelah jam buka absen.` | Lulus |
| KEG-06 | Jam tutup sebelum batas | Isi batas `08:15` dan jam tutup `08:00`, klik **Simpan** | Muncul pesan `Jam tutup absen harus setelah batas keterlambatan.` | Lulus |
| KEG-07 | Batas sama dengan jam buka | Isi buka `08:00`, batas `08:00`, tutup `09:00`, klik **Simpan** | Jadwal berhasil disimpan | Lulus |
| KEG-08 | Edit kegiatan | Klik **Edit**, ubah nama/lokasi/jam, klik **Simpan Perubahan** | Kode kegiatan dan status sesi tidak berubah; pesan `Jadwal kegiatan berhasil diperbarui.` | Lulus |
| KEG-09 | Buka sesi | Klik **Buka Sesi** pada kegiatan berstatus Draft/Ditutup | Status menjadi **Dibuka** dengan pesan `Sesi absensi dibuka.` | Lulus |
| KEG-10 | Tutup sesi | Klik **Tutup Sesi** pada kegiatan berstatus Dibuka | Status menjadi **Ditutup** dengan pesan `Sesi absensi ditutup.` | Lulus |
| KEG-11 | Hapus kegiatan | Klik **Hapus**, konfirmasi **Hapus** | Kegiatan hilang dari daftar dengan pesan `Jadwal kegiatan berhasil dihapus.` | Lulus |

### 5.6 Laporan

Prasyarat: login sebagai admin, tersedia data anggota, divisi, dan kegiatan (gunakan D-01, D-02, A-01, A-02, K-01, K-02).

| ID | Skenario | Langkah / Input | Hasil yang Diharapkan | Status |
|----|----------|-----------------|------------------------|--------|
| LAP-01 | Laporan anggota default | Buka `/laporan` | Judul **Laporan Anggota**, pilihan **Jenis Laporan = Anggota**, filter Divisi dan Status tampil, seluruh anggota tampil | Lulus |
| LAP-02 | Filter divisi | Pilih divisi lalu klik **Terapkan** | Hanya anggota divisi tersebut yang tampil; keterangan filter dan jumlah anggota berubah | Lulus |
| LAP-03 | Filter status | Pilih status Aktif atau Nonaktif, klik **Terapkan** | Hanya anggota dengan status tersebut yang tampil | Lulus |
| LAP-04 | Kombinasi filter | Pilih divisi dan status sekaligus, klik **Terapkan** | Data yang tampil memenuhi kedua filter | Lulus |
| LAP-05 | Filter tidak ditemukan | Kombinasikan filter hingga tidak ada data | Tampil pesan `Tidak ada anggota yang cocok` dan tombol **Reset Filter** | Lulus |
| LAP-06 | Reset filter | Klik **Reset** setelah memakai filter | Kembali menampilkan seluruh anggota | Lulus |
| LAP-07 | Laporan divisi | Pilih **Jenis Laporan = Divisi**, klik **Terapkan** | Judul **Laporan Divisi**, tabel berisi nama divisi dan jumlah anggotanya, filter anggota tidak tampil | Lulus |
| LAP-08 | Laporan kegiatan | Pilih **Jenis Laporan = Kegiatan**, klik **Terapkan** | Judul **Laporan Kegiatan**, tabel berisi kode, nama, lokasi, tanggal, jam buka/batas/tutup, dan status sesi | Lulus |
| LAP-09 | Pindah jenis laporan | Berganti dari Divisi ke Kegiatan lalu ke Anggota | Isi preview dan judul berganti sesuai jenis; filter anggota muncul kembali hanya pada jenis Anggota | Lulus |
| LAP-10 | Parameter jenis tidak valid | Buka `/laporan?jenis=tidak-valid` | Halaman kembali menampilkan **Laporan Anggota** tanpa error | Lulus |
| LAP-11 | PDF anggota | Pilih filter anggota, klik **Cetak PDF** | PDF terbuka di tab baru, A4 portrait, berisi kop PCV, tanggal cetak WIB, keterangan filter, tabel anggota, total, dan tanda tangan pengurus | Lulus |
| LAP-12 | PDF divisi | Pilih jenis Divisi, klik **Cetak PDF** | PDF berjudul **Laporan Data Divisi**, berisi tabel nama divisi + jumlah anggota, total divisi, dan tanda tangan | Lulus |
| LAP-13 | PDF kegiatan | Pilih jenis Kegiatan, klik **Cetak PDF** | PDF berjudul **Laporan Data Jadwal Kegiatan**, berisi tabel jadwal lengkap dengan jam, status, total kegiatan, dan tanda tangan | Lulus |
| LAP-14 | Nama file PDF | Unduh/simpan PDF dari setiap jenis laporan | Nama file berformat `laporan-anggota-...pdf`, `laporan-divisi-...pdf`, atau `laporan-kegiatan-...pdf` | Lulus |
| LAP-15 | Laporan tanpa data | Gunakan divisi tanpa anggota dengan filter status, buka preview dan cetak PDF | Preview dan PDF menampilkan pesan data kosong, bukan error | Lulus |

### 5.7 Umum dan Tampilan

| ID | Skenario | Langkah / Input | Hasil yang Diharapkan | Status |
|----|----------|-----------------|------------------------|--------|
| UI-01 | Navigasi sidebar | Klik **Dashboard**, **Data Divisi**, **Data Anggota**, **Jadwal Kegiatan**, dan **Laporan** | Setiap halaman terbuka dan menu aktif ditandai warna biru | Lulus |
| UI-02 | Menu mobile | Buka aplikasi pada lebar 390px, klik ikon menu | Sidebar terbuka, dapat ditutup lewat overlay/tombol tutup | Lulus |
| UI-03 | Tabel pada layar kecil | Buka daftar dan laporan pada lebar 390px | Halaman tidak melebar; tabel yang lebar dapat digeser di dalam kontainernya | Lulus |
| UI-04 | Konfirmasi hapus | Klik **Hapus** pada data mana pun | SweetAlert muncul dengan tombol **Hapus** dan **Batal**; **Batal** tidak mengubah data | Lulus |
| UI-05 | Notifikasi berhasil | Lakukan tambah/edit/hapus data | Muncul notifikasi sukses otomatis (toast) sesuai pesan aksi | Lulus |
| UI-06 | Pencarian DataTables | Buka `/divisi`, `/anggota`, atau `/kegiatan`, gunakan kolom **Cari** | Data tersaring tanpa memuat ulang halaman | Lulus |

---

## 6. Rekapitulasi Hasil

| Modul | Jumlah Kasus | Lulus | Gagal | Blocked | Catatan |
|-------|--------------|-------|-------|---------|---------|
| Autentikasi | 8 | 8 | 0 | 0 | Lulus |
| Dashboard | 4 | 4 | 0 | 0 | Lulus |
| Master Divisi | 11 | 11 | 0 | 0 | Lulus |
| Master Anggota | 14 | 14 | 0 | 0 | Lulus |
| Jadwal Kegiatan | 11 | 11 | 0 | 0 | Lulus |
| Laporan | 15 | 15 | 0 | 0 | Lulus |
| Umum dan Tampilan | 6 | 6 | 0 | 0 | Lulus |
| **Total** | **69** | **69** | **0** | **0** | **100%** |

---

## 7. Hasil Eksekusi

**Status akhir:** 69 dari 69 kasus **Lulus** (100%), tanpa kasus Gagal atau Blocked.

**Metode eksekusi:** pengujian melalui antarmuka HTTP (pengisian form, unggah berkas, tombol aksi, dan endpoint PDF) serta pengujian browser untuk interaksi JavaScript (DataTables, SweetAlert, toast, dan sidebar mobile). Data uji dibuat khusus, dipakai selama pengujian, lalu dibersihkan.

**Verifikasi utama yang dilakukan:**

- Login, logout, proteksi halaman, dan pengalihan pengguna yang sudah masuk.
- CRUD divisi, anggota, dan kegiatan, termasuk unggah foto, nomor anggota otomatis, dan kode kegiatan otomatis.
- Validasi field wajib, duplikat nama divisi, format/ukuran foto, serta urutan jam kegiatan.
- Buka/tutup sesi absensi dan banner sesi aktif pada dashboard.
- Statistik dashboard dan daftar lima anggota terbaru.
- Laporan anggota, divisi, dan kegiatan: filter, preview, PDF A4, kop PCV, tanggal cetak WIB, total, dan tanda tangan pengurus.
- Pencarian DataTables, konfirmasi hapus, toast, navigasi sidebar, sidebar mobile, dan lebar halaman 390px tanpa overflow.

**Catatan hasil:**

1. Validasi HTML5 (`required` dan `type=email`) mencegah pengiriman form kosong atau email tidak valid sebelum mencapai server. Pesan server pada AUTH-04, AUTH-05, DIV-04, ANG-07, dan KEG-04 diverifikasi dengan mengirim data form langsung; tidak ada data tidak valid yang tersimpan.
2. Berkas non-gambar seperti `.pdf` ditolak lebih awal dengan pesan `Foto wajah harus berupa gambar.` Berkas `.gif` menghasilkan pesan format sesuai kasus ANG-09.
3. Kasus laporan tanpa data (LAP-15) diuji memakai divisi tanpa anggota dengan filter status, tanpa mengosongkan database operasional.
4. Jam kegiatan untuk DASH-03 dan KEG-09 disesuaikan dengan waktu eksekusi agar sesi absensi berada dalam rentang aktif.
5. Seluruh data uji dibersihkan setelah eksekusi; jumlah divisi, anggota, dan kegiatan kembali seperti sebelum pengujian.

---

## 8. Catatan dan Batasan

1. Pengujian dilakukan hanya melalui antarmuka pengguna, tanpa memeriksa database secara langsung kecuali untuk konfirmasi data turunan (misalnya anggota ikut terhapus saat divisi dihapus).
2. Kasus sesi absensi aktif bergantung pada tanggal dan jam saat pengujian. Jika waktu pengujian di luar rentang absen, ubah jam kegiatan agar mencakup waktu saat ini.
3. Jadwal kegiatan yang melewati tengah malam (misalnya buka 23:00 dan tutup 00:30) tidak didukung karena validasi mengasumsikan kegiatan selesai pada hari yang sama.
4. Penghapusan divisi yang masih memiliki anggota akan menghapus anggota tersebut (cascade). Kasus DIV-10 dan DIV-11 memastikan penguji menyadari dampak ini.
5. Nomor anggota dan kode kegiatan dibuat otomatis oleh sistem; penguji tidak dapat mengisi atau mengubahnya secara manual.
6. Data uji dibersihkan setelah pengujian agar tidak mengganggu data operasional.
