# Design System & UI Guidelines
**Aplikasi:** Phos Creative Visual (PCV)
**Konsep:** Minimalist, Clean, Compact, Corporate-Creative
**Skema Warna:** Kombinasi Biru & Putih

---

## 1. Prinsip Desain Utama
1. **Minimalist & Clean:** Hindari dekorasi berlebihan, bayangan (shadow) yang terlalu tebal, atau gradien mencolok. Gunakan whitespace (ruang kosong) yang bersih.
2. **Compact Sizing (Ukuran Komponen Tidak Besar):**
   * Gunakan ukuran font, padding, margin, tombol, dan input yang ringkas (compact).
   * Jangan membuat kartu (card), header, atau tombol yang terlalu tinggi/gemuk. Tampilan harus padat informasi namun tetap rapi seperti dashboard admin modern yang efisien.
3. **Basic Blade Templating:**
   * Gunakan struktur Blade standar (`@extends('layouts.app')`, `@section('content')`, `@include('partials.sidebar')`).
   * Hindari penggunaan Blade Component (`<x-button>`, `<x-input>`) yang berlapis-lapis agar kode HTML/Tailwind langsung terlihat jelas dan mudah dimodifikasi.

---

## 2. Palet Warna (Tailwind CSS)
* **Background Utama (Canvas):** `bg-slate-50` (Putih keabu-abuan sangat lembut agar mata tidak cepat lelah)
* **Background Kartu / Kontainer / Sidebar:** `bg-white` dengan border tipis `border-slate-200`
* **Warna Primer (Brand Blue):**
  * Utama: `bg-blue-600` / `text-blue-600`
  * Hover: `hover:bg-blue-700`
  * Aksen Lembut (Badge/Active Menu): `bg-blue-50` dengan teks `text-blue-700` dan border `border-blue-200`
* **Warna Teks:**
  * Judul / Teks Utama: `text-slate-800`
  * Teks Sekunder / Label: `text-slate-500`
* **Warna Status & Aksi:**
  * Aktif / Sukses: `bg-emerald-50 text-emerald-700 border-emerald-200`
  * Nonaktif / Hapus: `bg-rose-50 text-rose-700 border-rose-200` (Tombol hapus: `text-rose-600 hover:bg-rose-50`)
  * Edit: `text-amber-600 hover:bg-amber-50`

---

## 3. Tipografi & Skala Ukuran (Compact Scale)
Gunakan font sans-serif bawaan Tailwind (`font-sans`, seperti Inter atau System UI).
* **Judul Halaman (`<h1>`):** `text-lg font-semibold text-slate-800` (Jangan gunakan `text-2xl` atau `text-3xl`)
* **Sub-judul / Judul Card (`<h2>`):** `text-sm font-semibold text-slate-700`
* **Teks Body & Tabel:** `text-xs` atau `text-sm` (Prioritaskan `text-sm` untuk konten umum dan `text-xs` untuk tabel agar muat banyak kolom secara rapi)
* **Label Form:** `text-xs font-medium text-slate-600 mb-1 block`

---

## 4. Spesifikasi Komponen UI (Compact)

### A. Layout Utama (`layouts/app.blade.php`)
* Menggunakan Flexbox layar penuh (`min-h-screen flex bg-slate-50`).
* **Sidebar Kiri:** Lebar tetap `w-56` (224px), background `bg-white`, border kanan `border-r border-slate-200`.
  * Bagian atas sidebar: Logo teks sederhana **"PCV Admin"** dengan aksen kotak biru kecil (`bg-blue-600 text-white px-2 py-0.5 rounded text-xs font-bold`).
  * Menu navigasi vertikal dengan padding ringkas: `px-3 py-2 text-sm rounded-md`.
  * Menu aktif menggunakan class: `bg-blue-50 text-blue-600 font-medium`.
  * Menu non-aktif menggunakan class: `text-slate-600 hover:bg-slate-50 hover:text-slate-900`.
* **Area Konten Kanan:** `flex-1 flex flex-col`.
  * **Topbar:** Tinggi `h-12` (48px), `bg-white border-b border-slate-200 px-6 flex items-center justify-between`. Berisi judul halaman di kiri, serta nama pengurus login & tombol Logout kecil di kanan.
  * **Main Content:** Padding `p-5` atau `p-6`.

### B. Tombol (Buttons)
Gunakan ukuran ringkas (`px-3 py-1.5 text-xs font-medium rounded-md transition`):
* **Primary Button:** `bg-blue-600 text-white hover:bg-blue-700 px-3 py-1.5 text-xs font-medium rounded-md`
* **Secondary / Batal Button:** `bg-white text-slate-600 border border-slate-300 hover:bg-slate-50 px-3 py-1.5 text-xs font-medium rounded-md`
* **Action Icon/Text di Tabel:** Gunakan tautan teks kecil atau tombol mini `px-2 py-1 text-xs rounded`.

### C. Form & Input
* **Text Input & Select:** `w-full px-2.5 py-1.5 text-sm bg-white border border-slate-300 rounded-md focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500`
* **Form Container:** Batasi lebar form agar tidak terlalu melar di layar lebar, misalnya `max-w-xl bg-white border border-slate-200 rounded-lg p-5`.

### D. Tabel Data (Tables)
* Bungkus tabel dalam `bg-white border border-slate-200 rounded-lg overflow-hidden`.
* **Table Header (`<thead>`):** `bg-slate-50 border-b border-slate-200 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider`. Padding sel: `px-4 py-2.5`.
* **Table Body (`<tbody>`):** `divide-y divide-slate-100 text-xs text-slate-700`. Padding sel: `px-4 py-2` (ringkas secara vertikal). Hover baris: `hover:bg-blue-50/40`.
* **Foto Wajah di Tabel:** Thumbnail bulat/kotak kecil ukuran `w-8 h-8 rounded-full object-cover border border-slate-200`.

### E. Halaman Login (`auth/login.blade.php`)
* Layout terpusat di tengah layar: `min-h-screen flex items-center justify-center bg-slate-50 px-4`.
* Card login ringkas: `w-full max-w-sm bg-white border border-slate-200 rounded-lg p-6`.
* Header login: Judul **"Phos Creative Visual"** (`text-base font-bold text-blue-600`) dan subjudul **"Masuk ke Panel Pengurus"** (`text-xs text-slate-500`).

---

## 5. Layout Laporan PDF (`laporan/pdf.blade.php`)
* Jangan gunakan Tailwind CDN di file khusus PDF (karena DomPDF lebih stabil dengan CSS standar/inline).
* Gunakan font `Helvetica` atau `Arial`, ukuran `10pt` untuk isi tabel, dan `14pt` untuk judul kop.
* Warna header tabel PDF: Biru tua/cerah profesional (`#1d4ed8`) dengan teks putih (`#ffffff`), border tabel tipis (`1px solid #cbd5e1`), dan padding sel `6px`.