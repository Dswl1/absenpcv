@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="space-y-5">
        <div>
            <h1 class="text-lg font-semibold text-slate-800">Ringkasan Komunitas</h1>
            <p class="mt-0.5 text-xs text-slate-500">Data master anggota dan divisi Phos Creative Visual.</p>
        </div>

        @if ($sesiAktif)
            <section class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-700">Sesi Absensi Aktif</p>
                        <p class="mt-0.5 text-sm font-semibold text-slate-800">{{ $sesiAktif->nama_kegiatan }}</p>
                        <p class="mt-0.5 text-xs text-emerald-800">
                            {{ $sesiAktif->lokasi }}
                            <span class="px-1 text-emerald-300">|</span>
                            {{ $sesiAktif->tanggal->locale('id')->translatedFormat('d M Y') }}
                            <span class="px-1 text-emerald-300">|</span>
                            Buka {{ substr($sesiAktif->jam_buka_absen, 0, 5) }}&ndash;{{ substr($sesiAktif->jam_tutup_absen, 0, 5) }}
                        </p>
                    </div>

                    <a href="{{ route('kegiatan.index') }}" class="inline-flex min-h-[38px] items-center rounded-md border border-emerald-300 bg-white px-3 text-xs font-medium text-emerald-700 transition hover:bg-emerald-100">
                        Lihat Jadwal
                    </a>
                </div>
            </section>
        @endif

        <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="rounded-lg border border-slate-200 bg-white p-4">
                <dt class="text-xs font-medium text-slate-500">Total Anggota</dt>
                <dd class="mt-1 text-xl font-semibold tabular-nums text-slate-800">{{ number_format($totalAnggota, 0, ',', '.') }}</dd>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-4">
                <dt class="text-xs font-medium text-slate-500">Anggota Aktif</dt>
                <dd class="mt-1 text-xl font-semibold tabular-nums text-emerald-700">{{ number_format($totalAnggotaAktif, 0, ',', '.') }}</dd>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-4">
                <dt class="text-xs font-medium text-slate-500">Total Divisi</dt>
                <dd class="mt-1 text-xl font-semibold tabular-nums text-slate-800">{{ number_format($totalDivisi, 0, ',', '.') }}</dd>
            </div>
        </dl>

        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white">
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-4 py-3">
                <div>
                    <h2 class="text-sm font-semibold text-slate-700">Anggota Terbaru</h2>
                    <p class="mt-0.5 text-[11px] text-slate-500">Lima anggota yang terakhir didaftarkan.</p>
                </div>

                @if (Route::has('anggota.index'))
                    <a href="{{ route('anggota.index') }}" class="shrink-0 rounded-md px-2 py-1 text-xs font-medium text-blue-600 transition hover:bg-blue-50">Lihat semua</a>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                        <tr>
                            <th scope="col" class="px-4 py-2.5">Anggota</th>
                            <th scope="col" class="px-4 py-2.5">Divisi</th>
                            <th scope="col" class="px-4 py-2.5">Status</th>
                            <th scope="col" class="px-4 py-2.5">Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                        @forelse ($anggotaTerbaru as $anggota)
                            <tr class="transition-colors hover:bg-blue-50/40">
                                <td class="px-4 py-2">
                                    <div class="flex items-center gap-2.5">
                                        @if ($anggota->foto_wajah && Storage::disk('public')->exists($anggota->foto_wajah))
                                            <img src="{{ Storage::url($anggota->foto_wajah) }}" alt="Foto {{ $anggota->nama_lengkap }}" width="32" height="32" class="h-8 w-8 shrink-0 rounded-full border border-slate-200 object-cover">
                                        @else
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-50 text-[11px] font-semibold text-blue-700">{{ Str::upper(Str::substr($anggota->nama_lengkap, 0, 1)) }}</span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="truncate font-medium text-slate-700">{{ $anggota->nama_lengkap }}</p>
                                            <p class="truncate text-[11px] text-slate-500">{{ $anggota->nomor_anggota }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-2 text-slate-600">{{ $anggota->divisi->nama_divisi }}</td>
                                <td class="whitespace-nowrap px-4 py-2">
                                    <span class="inline-flex items-center rounded-md border px-2 py-0.5 text-[11px] font-medium {{ $anggota->status === 'aktif' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                                        {{ ucfirst($anggota->status) }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-2 tabular-nums text-slate-500">{{ $anggota->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center">
                                    <p class="text-sm font-medium text-slate-700">Belum ada anggota</p>
                                    <p class="mt-1 text-xs text-slate-500">Data akan tampil di sini setelah anggota pertama ditambahkan.</p>
                                    @if (Route::has('anggota.create'))
                                        <a href="{{ route('anggota.create') }}" class="mt-3 inline-flex rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-blue-700">Tambah Anggota</a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
