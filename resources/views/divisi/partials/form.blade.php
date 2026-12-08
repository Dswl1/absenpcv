@php($divisi = $divisi ?? null)

<form method="POST" action="{{ $divisi ? route('divisi.update', $divisi) : route('divisi.store') }}" class="space-y-4">
    @csrf
    @if ($divisi)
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
        <label for="nama_divisi" class="mb-1 block text-xs font-medium text-slate-600">Nama Divisi</label>
        <input
            id="nama_divisi"
            name="nama_divisi"
            type="text"
            value="{{ old('nama_divisi', $divisi->nama_divisi ?? '') }}"
            placeholder="Fotografi"
            maxlength="255"
            autocomplete="off"
            required
            class="w-full rounded-md border bg-white px-2.5 py-1.5 text-sm focus:outline-none focus:ring-1 {{ $errors->has('nama_divisi') ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-500' }}"
            @error('nama_divisi') aria-invalid="true" aria-describedby="nama_divisi-error" @enderror
        >
        @error('nama_divisi')
            <p id="nama_divisi-error" class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-2 border-t border-slate-100 pt-4">
        <button type="submit" class="inline-flex min-h-[38px] items-center rounded-md bg-blue-600 px-3 text-xs font-medium text-white transition hover:bg-blue-700">
            {{ $divisi ? 'Simpan Perubahan' : 'Simpan' }}
        </button>
        <a href="{{ route('divisi.index') }}" class="inline-flex min-h-[38px] items-center rounded-md border border-slate-300 bg-white px-3 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
            Batal
        </a>
    </div>
</form>
