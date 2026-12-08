@extends('layouts.app')

@section('title', 'Data Anggota')

@section('content')
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold text-slate-800">Data Anggota</h1>
                <p class="mt-0.5 text-xs text-slate-500">Kelola biodata anggota, foto wajah, dan QR Code.</p>
            </div>

            <a href="{{ route('anggota.create') }}" class="inline-flex min-h-[38px] items-center rounded-md bg-blue-600 px-3 text-xs font-medium text-white transition hover:bg-blue-700">
                Tambah Anggota
            </a>
        </div>

        <form method="GET" action="{{ route('anggota.index') }}" class="rounded-lg border border-slate-200 bg-white p-3">
            <div class="flex flex-col  gap-2 sm:flex-row sm:items-end">
                <div class="sm:w-52">
                    <label for="divisi" class="mb-1 block text-xs font-medium text-slate-600">Divisi</label>
                    <select
                        id="divisi"
                        name="divisi"
                        class="w-full rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                    >
                        <option value="">Semua Divisi</option>
                        @foreach ($divisis as $divisi)
                            <option value="{{ $divisi->id }}" @selected($divisiId === $divisi->id)>{{ $divisi->nama_divisi }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="inline-flex min-h-[38px] items-center rounded-md bg-blue-600 px-3 text-xs font-medium text-white transition hover:bg-blue-700">
                        Terapkan
                    </button>

                    @if ($q !== '' || $divisiId > 0)
                        <a href="{{ route('anggota.index') }}" class="inline-flex min-h-[38px] items-center rounded-md border border-slate-300 bg-white px-3 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        @if ($anggotas->isEmpty())
            <div class="rounded-lg border border-slate-200 bg-white px-4 py-10 text-center">
                @if ($q !== '' || $divisiId > 0)
                    <p class="text-sm font-medium text-slate-700">Tidak ada anggota yang cocok</p>
                    <p class="mt-1 text-xs text-slate-500">Coba ubah kata kunci atau filter divisi.</p>
                    <a href="{{ route('anggota.index') }}" class="mt-3 inline-flex min-h-[38px] items-center rounded-md border border-slate-300 bg-white px-3 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
                        Reset Filter
                    </a>
                @else
                    <p class="text-sm font-medium text-slate-700">Belum ada anggota</p>
                    <p class="mt-1 text-xs text-slate-500">Tambahkan anggota pertama untuk mulai mengelola data komunitas.</p>
                    <a href="{{ route('anggota.create') }}" class="mt-3 inline-flex min-h-[38px] items-center rounded-md bg-blue-600 px-3 text-xs font-medium text-white transition hover:bg-blue-700">
                        Tambah Anggota
                    </a>
                @endif
            </div>
        @else
            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white">
                <div class="overflow-x-auto">
                    <table data-datatable class="min-w-full">
                        <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                            <tr>
                                <th scope="col" class="px-4 py-2.5">Anggota</th>
                                <th scope="col" class="hidden px-4 py-2.5 sm:table-cell">Divisi</th>
                                <th scope="col" class="hidden px-4 py-2.5 sm:table-cell">Status</th>
                                <th scope="col" data-orderable="false" class="px-4 py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                            @foreach ($anggotas as $anggota)
                                <tr class="transition-colors hover:bg-blue-50/40">
                                    <td class="px-4 py-2">
                                        <div class="flex items-center gap-2.5">
                                            @if ($anggota->foto_wajah && Storage::disk('public')->exists($anggota->foto_wajah))
                                                <img src="{{ Storage::url($anggota->foto_wajah) }}" alt="Foto {{ $anggota->nama_lengkap }}" width="32" height="32" class="h-8 w-8 shrink-0 rounded-full border border-slate-200 object-cover">
                                            @else
                                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-50 text-[11px] font-semibold text-blue-700">{{ Str::upper(Str::substr($anggota->nama_lengkap, 0, 1)) }}</span>
                                            @endif

                                            <div class="min-w-0">
                                                <a href="{{ route('anggota.show', $anggota) }}" class="block truncate font-medium text-slate-700 transition hover:text-blue-600">{{ $anggota->nama_lengkap }}</a>
                                                <p class="truncate text-[11px] text-slate-500">{{ $anggota->nomor_anggota }}</p>
                                                <p class="mt-0.5 flex flex-wrap items-center gap-1.5 text-[11px] text-slate-500 sm:hidden">
                                                    <span class="truncate">{{ $anggota->divisi->nama_divisi }}</span>
                                                    <span class="inline-flex items-center rounded border px-1 py-px text-[10px] font-medium {{ $anggota->status === 'aktif' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                                                        {{ ucfirst($anggota->status) }}
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="hidden whitespace-nowrap px-4 py-2 text-slate-600 sm:table-cell">{{ $anggota->divisi->nama_divisi }}</td>
                                    <td class="hidden whitespace-nowrap px-4 py-2 sm:table-cell">
                                        <span class="inline-flex items-center rounded-md border px-2 py-0.5 text-[11px] font-medium {{ $anggota->status === 'aktif' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                                            {{ ucfirst($anggota->status) }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('anggota.show', $anggota) }}" class="inline-flex min-h-[36px] items-center rounded-md px-2 text-xs font-medium text-blue-600 transition hover:bg-blue-50">
                                                Detail
                                            </a>
                                            <a href="{{ route('anggota.edit', $anggota) }}" class="inline-flex min-h-[36px] items-center rounded-md px-2 text-xs font-medium text-amber-600 transition hover:bg-amber-50">
                                                Edit
                                            </a>

                                            <form method="POST" action="{{ route('anggota.destroy', $anggota) }}" data-confirm-delete data-confirm-title="Hapus anggota?" data-confirm-text="Data {{ $anggota->nama_lengkap }} beserta foto wajahnya akan dihapus permanen.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex min-h-[36px] items-center rounded-md px-2 text-xs font-medium text-rose-600 transition hover:bg-rose-50">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>
@endsection
