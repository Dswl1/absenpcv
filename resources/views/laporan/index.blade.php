@extends('layouts.app')

@php
    $judul = match ($jenis) {
        'divisi' => 'Laporan Divisi',
        'kegiatan' => 'Laporan Kegiatan',
        default => 'Laporan Anggota',
    };
    $deskripsi = match ($jenis) {
        'divisi' => 'Daftar divisi komunitas beserta jumlah anggotanya.',
        'kegiatan' => 'Filter jadwal kegiatan berdasarkan tanggal, lalu cetak sebagai PDF.',
        default => 'Filter data master anggota berdasarkan divisi, status, dan tanggal daftar.',
    };
    $jumlah = match ($jenis) {
        'divisi' => $daftarDivisi->count(),
        'kegiatan' => $kegiatans->count(),
        default => $anggotas->count(),
    };
    $labelJumlah = match ($jenis) {
        'divisi' => 'divisi',
        'kegiatan' => 'kegiatan',
        default => 'anggota',
    };
    $labelTanggal = match (true) {
        $tanggalAwal && $tanggalAkhir => $tanggalAwal->locale('id')->translatedFormat('d M Y') . ' - ' . $tanggalAkhir->locale('id')->translatedFormat('d M Y'),
        (bool) $tanggalAwal => 'Mulai ' . $tanggalAwal->locale('id')->translatedFormat('d M Y'),
        (bool) $tanggalAkhir => 'Sampai ' . $tanggalAkhir->locale('id')->translatedFormat('d M Y'),
        default => 'Semua Tanggal',
    };
    $filterAktif = match ($jenis) {
        'anggota' => (bool) ($divisi || $status !== '' || $tanggalAwal || $tanggalAkhir),
        'kegiatan' => (bool) ($tanggalAwal || $tanggalAkhir),
        default => false,
    };
@endphp

@section('title', $judul)

@section('content')
    <div class="space-y-4">
        <div>
            <h1 class="text-lg font-semibold text-slate-800">{{ $judul }}</h1>
            <p class="mt-0.5 text-xs text-slate-500">{{ $deskripsi }}</p>
        </div>

        <form method="GET" action="{{ route('laporan.index') }}" class="rounded-lg border border-slate-200 bg-white p-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-end">
                <div class="sm:w-44">
                    <label for="jenis" class="mb-1 block text-xs font-medium text-slate-600">Jenis Laporan</label>
                    <select id="jenis" name="jenis"
                        class="w-full rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <option value="anggota" @selected($jenis === 'anggota')>Anggota</option>
                        <option value="divisi" @selected($jenis === 'divisi')>Divisi</option>
                        <option value="kegiatan" @selected($jenis === 'kegiatan')>Kegiatan</option>
                    </select>
                </div>

                @if ($jenis !== 'divisi')
                    <div class="sm:w-44">
                        <label for="tanggal_awal" class="mb-1 block text-xs font-medium text-slate-600">Tanggal Awal</label>
                        <input id="tanggal_awal" name="tanggal_awal" type="date" value="{{ $tanggalAwal?->format('Y-m-d') }}"
                            class="w-full rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    </div>

                    <div class="sm:w-44">
                        <label for="tanggal_akhir" class="mb-1 block text-xs font-medium text-slate-600">Tanggal Akhir</label>
                        <input id="tanggal_akhir" name="tanggal_akhir" type="date" value="{{ $tanggalAkhir?->format('Y-m-d') }}"
                            class="w-full rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    </div>
                @endif

                @if ($jenis === 'anggota')
                    <div class="min-w-0 flex-1 sm:min-w-[12rem]">
                        <label for="divisi" class="mb-1 block text-xs font-medium text-slate-600">Divisi</label>
                        <select id="divisi" name="divisi"
                            class="w-full rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                            <option value="">Semua Divisi</option>
                            @foreach ($divisis as $item)
                                <option value="{{ $item->id }}" @selected($divisi?->id === $item->id)>{{ $item->nama_divisi }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:w-44">
                        <label for="status" class="mb-1 block text-xs font-medium text-slate-600">Status</label>
                        <select id="status" name="status"
                            class="w-full rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                            <option value="">Semua Status</option>
                            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
                        </select>
                    </div>
                @endif

                <div class="flex flex-wrap items-center gap-2">
                    <button type="submit"
                        class="inline-flex min-h-[38px] items-center rounded-md border border-slate-300 bg-white px-3 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
                        Terapkan
                    </button>

                    <button type="submit" formaction="{{ route('laporan.cetak') }}" formtarget="_blank"
                        class="inline-flex min-h-[38px] items-center rounded-md bg-blue-600 px-3 text-xs font-medium text-white transition hover:bg-blue-700">
                        Cetak PDF
                    </button>

                    @if ($filterAktif)
                        <a href="{{ route('laporan.index', ['jenis' => $jenis]) }}"
                            class="inline-flex min-h-[38px] items-center rounded-md px-2 text-xs font-medium text-slate-500 transition hover:bg-slate-50 hover:text-slate-700">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-4 py-3">
                <div>
                    <h2 class="text-sm font-semibold text-slate-700">Preview Data</h2>
                    <p class="mt-0.5 text-[11px] text-slate-500">
                        @if ($jenis === 'anggota')
                            Divisi: {{ $divisi?->nama_divisi ?? 'Semua Divisi' }}
                            <span class="px-1 text-slate-300">|</span>
                            Status: {{ $status === '' ? 'Semua Status' : ucfirst($status) }}
                            <span class="px-1 text-slate-300">|</span>
                            Tanggal Daftar: {{ $labelTanggal }}
                        @elseif ($jenis === 'divisi')
                            Seluruh data divisi beserta jumlah anggotanya.
                        @else
                            Tanggal Kegiatan: {{ $labelTanggal }}
                        @endif
                    </p>
                </div>

                <span
                    class="inline-flex items-center rounded-md border border-blue-200 bg-blue-50 px-2 py-0.5 text-[11px] font-medium text-blue-700">
                    {{ $jumlah }} {{ $labelJumlah }}
                </span>
            </div>

            <div class="overflow-x-auto">
                @if ($jenis === 'anggota')
                    <table class="min-w-full">
                        <thead
                            class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                            <tr>
                                <th scope="col" class="w-12 px-3 py-2.5 text-center">No</th>
                                <th scope="col" class="whitespace-nowrap px-3 py-2.5">Nomor Anggota</th>
                                <th scope="col" class="px-3 py-2.5">Nama Lengkap</th>
                                <th scope="col" class="whitespace-nowrap px-3 py-2.5">Divisi</th>
                                <th scope="col" class="whitespace-nowrap px-3 py-2.5 text-center">L/P</th>
                                <th scope="col" class="hidden whitespace-nowrap px-3 py-2.5 md:table-cell">No. WA</th>
                                <th scope="col" class="hidden whitespace-nowrap px-3 py-2.5 sm:table-cell">Tanggal Daftar</th>
                                <th scope="col" class="whitespace-nowrap px-3 py-2.5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                            @forelse ($anggotas as $anggota)
                                <tr class="transition-colors hover:bg-blue-50/40">
                                    <td class="px-3 py-2 text-center tabular-nums text-slate-500">{{ $loop->iteration }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-2 font-medium text-slate-700">
                                        {{ $anggota->nomor_anggota }}</td>
                                    <td class="px-3 py-2">{{ $anggota->nama_lengkap }}</td>
                                    <td class="whitespace-nowrap px-3 py-2 text-slate-600">
                                        {{ $anggota->divisi->nama_divisi }}</td>
                                    <td class="px-3 py-2 text-center text-slate-600">{{ $anggota->jenis_kelamin }}</td>
                                    <td class="hidden whitespace-nowrap px-3 py-2 text-slate-600 md:table-cell">
                                        {{ $anggota->no_wa }}</td>
                                    <td class="hidden whitespace-nowrap px-3 py-2 text-slate-600 sm:table-cell">
                                        {{ $anggota->created_at->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-2">
                                        <span
                                            class="inline-flex items-center rounded-md border px-2 py-0.5 text-[11px] font-medium {{ $anggota->status === 'aktif' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                                            {{ ucfirst($anggota->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-10 text-center">
                                        <p class="text-sm font-medium text-slate-700">
                                            {{ $filterAktif ? 'Tidak ada anggota yang cocok' : 'Belum ada anggota' }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $filterAktif ? 'Ubah atau reset filter untuk melihat data lainnya.' : 'Data akan tampil di sini setelah anggota pertama ditambahkan.' }}
                                        </p>
                                        @if ($filterAktif)
                                            <a href="{{ route('laporan.index', ['jenis' => 'anggota']) }}"
                                                class="mt-3 inline-flex min-h-[38px] items-center rounded-md border border-slate-300 bg-white px-3 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
                                                Reset Filter
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @elseif ($jenis === 'divisi')
                    <table class="min-w-full">
                        <thead
                            class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                            <tr>
                                <th scope="col" class="w-12 px-3 py-2.5 text-center">No</th>
                                <th scope="col" class="px-3 py-2.5">Nama Divisi</th>
                                <th scope="col" class="whitespace-nowrap px-3 py-2.5 text-center">Jumlah Anggota</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                            @forelse ($daftarDivisi as $item)
                                <tr class="transition-colors hover:bg-blue-50/40">
                                    <td class="px-3 py-2 text-center tabular-nums text-slate-500">{{ $loop->iteration }}
                                    </td>
                                    <td class="px-3 py-2 font-medium text-slate-700">{{ $item->nama_divisi }}</td>
                                    <td class="whitespace-nowrap px-3 py-2 text-center">
                                        <span
                                            class="inline-flex min-w-[1.5rem] items-center justify-center rounded-md border px-1.5 py-0.5 text-[11px] font-medium tabular-nums {{ $item->anggotas_count > 0 ? 'border-blue-200 bg-blue-50 text-blue-700' : 'border-slate-200 bg-slate-50 text-slate-500' }}">
                                            {{ $item->anggotas_count }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-10 text-center">
                                        <p class="text-sm font-medium text-slate-700">Belum ada divisi</p>
                                        <p class="mt-1 text-xs text-slate-500">Data akan tampil setelah divisi ditambahkan.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @else
                    <table class="min-w-full">
                        <thead
                            class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                            <tr>
                                <th scope="col" class="w-12 px-3 py-2.5 text-center">No</th>
                                <th scope="col" class="whitespace-nowrap px-3 py-2.5">Kode Kegiatan</th>
                                <th scope="col" class="px-3 py-2.5">Nama Kegiatan</th>
                                <th scope="col" class="hidden whitespace-nowrap px-3 py-2.5 lg:table-cell">Lokasi</th>
                                <th scope="col" class="whitespace-nowrap px-3 py-2.5">Tanggal</th>
                                <th scope="col" class="hidden whitespace-nowrap px-3 py-2.5 md:table-cell">Jam Buka
                                </th>
                                <th scope="col" class="hidden whitespace-nowrap px-3 py-2.5 md:table-cell">Batas
                                    Terlambat</th>
                                <th scope="col" class="hidden whitespace-nowrap px-3 py-2.5 md:table-cell">Jam Tutup
                                </th>
                                <th scope="col" class="whitespace-nowrap px-3 py-2.5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                            @forelse ($kegiatans as $item)
                                <tr class="transition-colors hover:bg-blue-50/40">
                                    <td class="px-3 py-2 text-center tabular-nums text-slate-500">{{ $loop->iteration }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-2 font-medium text-slate-700">
                                        {{ $item->kode_kegiatan }}</td>
                                    <td class="px-3 py-2">{{ $item->nama_kegiatan }}</td>
                                    <td class="hidden whitespace-nowrap px-3 py-2 text-slate-600 lg:table-cell">
                                        {{ $item->lokasi }}</td>
                                    <td class="whitespace-nowrap px-3 py-2 text-slate-600">
                                        {{ $item->tanggal->locale('id')->translatedFormat('d M Y') }}</td>
                                    <td class="hidden whitespace-nowrap px-3 py-2 text-slate-600 md:table-cell">
                                        {{ substr($item->jam_buka_absen, 0, 5) }}</td>
                                    <td class="hidden whitespace-nowrap px-3 py-2 text-slate-600 md:table-cell">
                                        {{ substr($item->batas_terlambat, 0, 5) }}</td>
                                    <td class="hidden whitespace-nowrap px-3 py-2 text-slate-600 md:table-cell">
                                        {{ substr($item->jam_tutup_absen, 0, 5) }}</td>
                                    <td class="whitespace-nowrap px-3 py-2">
                                        <span
                                            class="inline-flex items-center rounded-md border px-2 py-0.5 text-[11px] font-medium @if ($item->status_sesi === 'dibuka') border-emerald-200 bg-emerald-50 text-emerald-700 @elseif ($item->status_sesi === 'ditutup') border-rose-200 bg-rose-50 text-rose-700 @else border-slate-200 bg-slate-50 text-slate-600 @endif">
                                            {{ ucfirst($item->status_sesi) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-4 py-10 text-center">
                                        <p class="text-sm font-medium text-slate-700">
                                            {{ $filterAktif ? 'Tidak ada kegiatan yang cocok' : 'Belum ada jadwal kegiatan' }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $filterAktif ? 'Ubah atau reset filter untuk melihat data lainnya.' : 'Data akan tampil setelah jadwal kegiatan ditambahkan.' }}
                                        </p>
                                        @if ($filterAktif)
                                            <a href="{{ route('laporan.index', ['jenis' => 'kegiatan']) }}"
                                                class="mt-3 inline-flex min-h-[38px] items-center rounded-md border border-slate-300 bg-white px-3 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
                                                Reset Filter
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @endif
            </div>
        </section>
    </div>
@endsection
