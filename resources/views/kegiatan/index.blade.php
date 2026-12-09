@extends('layouts.app')

@section('title', 'Jadwal Kegiatan')

@section('content')
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold text-slate-800">Jadwal Kegiatan</h1>
                <p class="mt-0.5 text-xs text-slate-500">Kelola jadwal dan kontrol pembukaan sesi absensi.</p>
            </div>

            <a href="{{ route('kegiatan.create') }}" class="inline-flex min-h-[38px] items-center rounded-md bg-blue-600 px-3 text-xs font-medium text-white transition hover:bg-blue-700">
                Tambah Kegiatan
            </a>
        </div>

        @if ($kegiatans->isEmpty())
            <div class="rounded-lg border border-slate-200 bg-white px-4 py-10 text-center">
                <p class="text-sm font-medium text-slate-700">Belum ada jadwal kegiatan</p>
                <p class="mt-1 text-xs text-slate-500">Tambahkan kegiatan pertama untuk mulai mengatur sesi absensi.</p>
                <a href="{{ route('kegiatan.create') }}" class="mt-3 inline-flex min-h-[38px] items-center rounded-md bg-blue-600 px-3 text-xs font-medium text-white transition hover:bg-blue-700">
                    Tambah Kegiatan
                </a>
            </div>
        @else
            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white">
                <div class="overflow-x-auto">
                    <table data-datatable class="min-w-full">
                        <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                            <tr>
                                <th scope="col" class="px-4 py-2.5">Kegiatan</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5">Jadwal</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5">Status Sesi</th>
                                <th scope="col" data-orderable="false" class="px-4 py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                            @foreach ($kegiatans as $kegiatan)
                                <tr class="transition-colors hover:bg-blue-50/40">
                                    <td class="px-4 py-2">
                                        <p class="font-medium text-slate-700">{{ $kegiatan->nama_kegiatan }}</p>
                                        <p class="mt-0.5 text-[11px] text-slate-500">
                                            {{ $kegiatan->kode_kegiatan }}
                                            <span class="px-1 text-slate-300">|</span>
                                            {{ $kegiatan->lokasi }}
                                        </p>
                                        <p class="mt-0.5 text-[11px] text-slate-500">Admin pembuat: {{ $kegiatan->creator?->name ?? 'Tidak tercatat' }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2">
                                        <p class="font-medium text-slate-700">{{ $kegiatan->tanggal->locale('id')->translatedFormat('d M Y') }}</p>
                                        <p class="mt-1 flex flex-wrap gap-x-2.5 gap-y-0.5 text-[11px] text-slate-500">
                                            <span>Buka <strong class="font-medium text-slate-700">{{ substr($kegiatan->jam_buka_absen, 0, 5) }}</strong></span>
                                            <span>Batas Telat <strong class="font-medium text-slate-700">{{ substr($kegiatan->batas_terlambat, 0, 5) }}</strong></span>
                                            <span>Tutup <strong class="font-medium text-slate-700">{{ substr($kegiatan->jam_tutup_absen, 0, 5) }}</strong></span>
                                        </p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2">
                                        <span @class([
                                            'inline-flex items-center rounded-md border px-2 py-0.5 text-[11px] font-medium',
                                            'border-emerald-200 bg-emerald-50 text-emerald-700' => $kegiatan->status_sesi === 'dibuka',
                                            'border-rose-200 bg-rose-50 text-rose-700' => $kegiatan->status_sesi === 'ditutup',
                                            'border-slate-200 bg-slate-50 text-slate-600' => $kegiatan->status_sesi === 'draft',
                                        ])>
                                            {{ ucfirst($kegiatan->status_sesi) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="flex flex-wrap items-center justify-end gap-1">
                                            <form method="POST" action="{{ route('kegiatan.status', $kegiatan) }}" data-confirm-toggle data-confirm-title="{{ $kegiatan->status_sesi === 'dibuka' ? 'Tutup sesi absensi?' : 'Buka sesi absensi?' }}" data-confirm-text="{{ $kegiatan->status_sesi === 'dibuka' ? 'Sesi absensi untuk ' . $kegiatan->nama_kegiatan . ' akan ditutup.' : 'Sesi absensi untuk ' . $kegiatan->nama_kegiatan . ' akan dibuka.' }}" data-confirm-button="{{ $kegiatan->status_sesi === 'dibuka' ? 'Tutup Sesi' : 'Buka Sesi' }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex min-h-[36px] items-center rounded-md px-2 text-xs font-medium transition {{ $kegiatan->status_sesi === 'dibuka' ? 'text-rose-600 hover:bg-rose-50' : 'text-emerald-700 hover:bg-emerald-50' }}">
                                                    {{ $kegiatan->status_sesi === 'dibuka' ? 'Tutup Sesi' : 'Buka Sesi' }}
                                                </button>
                                            </form>

                                            <a href="{{ route('kegiatan.edit', $kegiatan) }}" class="inline-flex min-h-[36px] items-center rounded-md px-2 text-xs font-medium text-amber-600 transition hover:bg-amber-50">
                                                Edit
                                            </a>

                                            <form method="POST" action="{{ route('kegiatan.destroy', $kegiatan) }}" data-confirm-delete data-confirm-title="Hapus kegiatan?" data-confirm-text="Jadwal {{ $kegiatan->nama_kegiatan }} akan dihapus permanen.">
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
