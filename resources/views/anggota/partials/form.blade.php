@php($anggota = $anggota ?? null)

<form method="POST" action="{{ $anggota ? route('anggota.update', $anggota) : route('anggota.store') }}" enctype="multipart/form-data" class="space-y-4 ">
    @csrf
    @if ($anggota)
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

        <div>
            <label for="divisi_id" class="mb-1 block text-xs font-medium text-slate-600">Divisi</label>
            <select
                id="divisi_id"
                name="divisi_id"
                required
                class="w-full rounded-md border bg-white px-2.5 py-1.5 text-sm focus:outline-none focus:ring-1 {{ $errors->has('divisi_id') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500' }}"
                @error('divisi_id') aria-invalid="true" aria-describedby="divisi_id-error" @enderror
            >
                <option value="">Pilih divisi</option>
                @foreach ($divisis as $divisi)
                    <option value="{{ $divisi->id }}" @selected((string) old('divisi_id', $anggota->divisi_id ?? '') === (string) $divisi->id)>{{ $divisi->nama_divisi }}</option>
                @endforeach
            </select>
            @error('divisi_id')
                <p id="divisi_id-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- <div>
            <span class="mb-1 block text-xs font-medium text-slate-600">Nomor Anggota</span>
            @if ($anggota)
                <p class="flex min-h-[34px] items-center rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-sm font-medium text-slate-700">{{ $anggota->nomor_anggota }}</p>
                <p class="mt-1 text-[11px] text-slate-500">Dibuat otomatis, tidak dapat diubah.</p>
            @else
                <p class="flex min-h-[34px] items-center rounded-md border border-dashed border-slate-300 bg-slate-50 px-2.5 py-1.5 text-sm text-slate-500">Dibuat otomatis saat disimpan</p>
            @endif
        </div> --}}

    <div>
        <label for="name" class="mb-1 block text-xs font-medium text-slate-600">Nama Lengkap</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $anggota->name ?? '') }}"
            maxlength="255"
            autocomplete="name"
            required
            class="w-full rounded-md border bg-white px-2.5 py-1.5 text-sm focus:outline-none focus:ring-1 {{ $errors->has('name') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500' }}"
            @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
        >
        @error('name')
            <p id="name-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    @if (! $anggota)
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="email" class="mb-1 block text-xs font-medium text-slate-600">Email Login</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required class="w-full rounded-md border bg-white px-2.5 py-1.5 text-sm focus:outline-none focus:ring-1 {{ $errors->has('email') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500' }}">
                @error('email')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="role" class="mb-1 block text-xs font-medium text-slate-600">Hak Akses</label>
                <select id="role" name="role" required class="w-full rounded-md border bg-white px-2.5 py-1.5 text-sm focus:outline-none focus:ring-1 {{ $errors->has('role') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500' }}">
                    <option value="anggota" @selected(old('role', 'anggota') === 'anggota')>Anggota</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                </select>
                @error('role')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="mb-1 block text-xs font-medium text-slate-600">Password</label>
                <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required class="w-full rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                @error('password')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password_confirmation" class="mb-1 block text-xs font-medium text-slate-600">Konfirmasi Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required class="w-full rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="jenis_kelamin" class="mb-1 block text-xs font-medium text-slate-600">Jenis Kelamin</label>
            <select
                id="jenis_kelamin"
                name="jenis_kelamin"
                required
                class="w-full rounded-md border bg-white px-2.5 py-1.5 text-sm focus:outline-none focus:ring-1 {{ $errors->has('jenis_kelamin') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500' }}"
                @error('jenis_kelamin') aria-invalid="true" aria-describedby="jenis_kelamin-error" @enderror
            >
                <option value="">Pilih</option>
                <option value="L" @selected(old('jenis_kelamin', $anggota->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
                <option value="P" @selected(old('jenis_kelamin', $anggota->jenis_kelamin ?? '') === 'P')>Perempuan</option>
            </select>
            @error('jenis_kelamin')
                <p id="jenis_kelamin-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="no_wa" class="mb-1 block text-xs font-medium text-slate-600">No. WA</label>
            <input
                id="no_wa"
                name="no_wa"
                type="tel"
                inputmode="tel"
                value="{{ old('no_wa', $anggota->no_wa ?? '') }}"
                placeholder="08xxxxxxxxxx"
                maxlength="20"
                autocomplete="off"
                required
                class="w-full rounded-md border bg-white px-2.5 py-1.5 text-sm focus:outline-none focus:ring-1 {{ $errors->has('no_wa') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500' }}"
                @error('no_wa') aria-invalid="true" aria-describedby="no_wa-error" @enderror
            >
            @error('no_wa')
                <p id="no_wa-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="status" class="mb-1 block text-xs font-medium text-slate-600">Status</label>
            <select
                id="status"
                name="status"
                required
                class="w-full rounded-md border bg-white px-2.5 py-1.5 text-sm focus:outline-none focus:ring-1 {{ $errors->has('status') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500' }}"
                @error('status') aria-invalid="true" aria-describedby="status-error" @enderror
            >
                <option value="aktif" @selected(old('status', $anggota->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $anggota->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
            @error('status')
                <p id="status-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="foto_wajah" class="mb-1 block text-xs font-medium text-slate-600">Foto Wajah</label>

            @if ($anggota && $anggota->foto_wajah && Storage::disk('public')->exists($anggota->foto_wajah))
                <div class="mb-2 flex items-center gap-2">
                    <img src="{{ Storage::url($anggota->foto_wajah) }}" alt="Foto {{ $anggota->nama_lengkap }}" width="36" height="36" class="h-9 w-9 rounded-full border border-slate-200 object-cover">
                    <span class="text-[11px] text-slate-500">Foto saat ini</span>
                </div>
            @endif

            <input
                id="foto_wajah"
                name="foto_wajah"
                type="file"
                accept="image/jpeg,image/png"
                class="block w-full text-xs text-slate-600 file:mr-2 file:rounded-md file:border-0 file:bg-blue-50 file:px-2.5 file:py-1.5 file:text-xs file:font-medium file:text-blue-700 hover:file:bg-blue-100"
                @error('foto_wajah') aria-invalid="true" aria-describedby="foto_wajah-error" @enderror
            >
            <p class="mt-1 text-[11px] text-slate-500">JPG/JPEG/PNG, maksimal 2 MB.{{ $anggota ? ' Kosongkan jika tidak diganti.' : '' }}</p>
            @error('foto_wajah')
                <p id="foto_wajah-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex items-center gap-2 border-t border-slate-100 pt-4">
        <button type="submit" class="inline-flex min-h-[38px] items-center rounded-md bg-blue-600 px-3 text-xs font-medium text-white transition hover:bg-blue-700">
            {{ $anggota ? 'Simpan Perubahan' : 'Simpan' }}
        </button>
        <a href="{{ route('anggota.index') }}" class="inline-flex min-h-[38px] items-center rounded-md border border-slate-300 bg-white px-3 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
            Batal
        </a>
    </div>
</form>
