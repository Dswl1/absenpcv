@php($kegiatan = $kegiatan ?? null)

<form method="POST" action="{{ $kegiatan ? route('kegiatan.update', $kegiatan) : route('kegiatan.store') }}" class="space-y-4">
    @csrf
    @if ($kegiatan)
        @method('PUT')
    @endif

    @if ($errors->any())
        <div role="alert" class="flex items-start gap-2 rounded-md border border-rose-200 bg-rose-50 px-3 py-2">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-rose-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" d="M12 8v5m0 3.5v.5M12 3l9 17H3l9-17Z" />
            </svg>
            <p class="text-xs font-medium text-rose-700">Periksa kembali data yang diisi.</p>
        </div>
    @endif

    @if ($kegiatan)
        <div class="rounded-md border border-slate-200 bg-slate-50 px-3 py-2">
            <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-slate-500">
                <span>Status sesi saat ini:</span>
                <span @class([
                    'inline-flex items-center rounded border px-1.5 py-px text-[10px] font-medium',
                    'border-emerald-200 bg-emerald-50 text-emerald-700' => $kegiatan->status_sesi === 'dibuka',
                    'border-rose-200 bg-rose-50 text-rose-700' => $kegiatan->status_sesi === 'ditutup',
                    'border-slate-200 bg-white text-slate-600' => $kegiatan->status_sesi === 'draft',
                ])>
                    {{ ucfirst($kegiatan->status_sesi) }}
                </span>
                <span>Ubah lewat tombol Buka/Tutup Sesi di daftar jadwal.</span>
            </div>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <span class="mb-1 block text-xs font-medium text-slate-600">Kode Kegiatan</span>
            @if ($kegiatan)
                <p class="flex min-h-[34px] items-center rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-sm font-medium text-slate-700">{{ $kegiatan->kode_kegiatan }}</p>
                <p class="mt-1 text-[11px] text-slate-500">Dibuat otomatis, tidak dapat diubah.</p>
            @else
                <p class="flex min-h-[34px] items-center rounded-md border border-dashed border-slate-300 bg-slate-50 px-2.5 py-1.5 text-sm text-slate-500">Dibuat otomatis saat disimpan</p>
            @endif
        </div>

        <div>
            <label for="nama_kegiatan" class="mb-1 block text-xs font-medium text-slate-600">Nama Kegiatan</label>
            <input
                id="nama_kegiatan"
                name="nama_kegiatan"
                type="text"
                value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan ?? '') }}"
                placeholder="Workshop Fotografi"
                maxlength="255"
                autocomplete="off"
                required
                class="w-full rounded-md border bg-white px-2.5 py-1.5 text-sm focus:outline-none focus:ring-1 {{ $errors->has('nama_kegiatan') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500' }}"
                @error('nama_kegiatan') aria-invalid="true" aria-describedby="nama_kegiatan-error" @enderror
            >
            @error('nama_kegiatan')
                <p id="nama_kegiatan-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="lokasi" class="mb-1 block text-xs font-medium text-slate-600">Lokasi</label>
            <input
                id="lokasi"
                name="lokasi"
                type="text"
                value="{{ old('lokasi', $kegiatan->lokasi ?? '') }}"
                placeholder="Studio PCV"
                maxlength="255"
                autocomplete="off"
                required
                class="w-full rounded-md border bg-white px-2.5 py-1.5 text-sm focus:outline-none focus:ring-1 {{ $errors->has('lokasi') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500' }}"
                @error('lokasi') aria-invalid="true" aria-describedby="lokasi-error" @enderror
            >
            @error('lokasi')
                <p id="lokasi-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="tanggal" class="mb-1 block text-xs font-medium text-slate-600">Tanggal</label>
            <input
                id="tanggal"
                name="tanggal"
                type="date"
                value="{{ old('tanggal', $kegiatan?->tanggal->format('Y-m-d')) }}"
                required
                class="w-full rounded-md border bg-white px-2.5 py-1.5 text-sm focus:outline-none focus:ring-1 {{ $errors->has('tanggal') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500' }}"
                @error('tanggal') aria-invalid="true" aria-describedby="tanggal-error" @enderror
            >
            @error('tanggal')
                <p id="tanggal-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div>
            <label for="jam_buka_absen" class="mb-1 block min-h-[2rem] text-xs font-medium text-slate-600">Jam Buka Absen</label>
            <input
                id="jam_buka_absen"
                name="jam_buka_absen"
                type="time"
                value="{{ old('jam_buka_absen', $kegiatan ? substr($kegiatan->jam_buka_absen, 0, 5) : '') }}"
                required
                class="w-full rounded-md border bg-white px-2.5 py-1.5 text-sm focus:outline-none focus:ring-1 {{ $errors->has('jam_buka_absen') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500' }}"
                @error('jam_buka_absen') aria-invalid="true" aria-describedby="jam_buka_absen-error" @enderror
            >
            @error('jam_buka_absen')
                <p id="jam_buka_absen-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="batas_terlambat" class="mb-1 block min-h-[2rem] text-xs font-medium text-slate-600">Batas Keterlambatan Maksimal</label>
            <input
                id="batas_terlambat"
                name="batas_terlambat"
                type="time"
                value="{{ old('batas_terlambat', $kegiatan ? substr($kegiatan->batas_terlambat, 0, 5) : '') }}"
                required
                aria-describedby="batas_terlambat-help"
                class="w-full rounded-md border bg-white px-2.5 py-1.5 text-sm focus:outline-none focus:ring-1 {{ $errors->has('batas_terlambat') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500' }}"
                @error('batas_terlambat') aria-invalid="true" @enderror
            >
            <p id="batas_terlambat-help" class="mt-1 text-[11px] leading-snug text-slate-500">Absen setelah jam ini dihitung terlambat. Harus sama dengan atau setelah jam buka, dan sebelum jam tutup.</p>
            @error('batas_terlambat')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="jam_tutup_absen" class="mb-1 block min-h-[2rem] text-xs font-medium text-slate-600">Jam Tutup Absen</label>
            <input
                id="jam_tutup_absen"
                name="jam_tutup_absen"
                type="time"
                value="{{ old('jam_tutup_absen', $kegiatan ? substr($kegiatan->jam_tutup_absen, 0, 5) : '') }}"
                required
                class="w-full rounded-md border bg-white px-2.5 py-1.5 text-sm focus:outline-none focus:ring-1 {{ $errors->has('jam_tutup_absen') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500' }}"
                @error('jam_tutup_absen') aria-invalid="true" aria-describedby="jam_tutup_absen-error" @enderror
            >
            @error('jam_tutup_absen')
                <p id="jam_tutup_absen-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex items-center gap-2 border-t border-slate-100 pt-4">
        <button type="submit" class="inline-flex min-h-[38px] items-center rounded-md bg-blue-600 px-3 text-xs font-medium text-white transition hover:bg-blue-700">
            {{ $kegiatan ? 'Simpan Perubahan' : 'Simpan' }}
        </button>
        <a href="{{ route('kegiatan.index') }}" class="inline-flex min-h-[38px] items-center rounded-md border border-slate-300 bg-white px-3 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
            Batal
        </a>
    </div>
</form>
