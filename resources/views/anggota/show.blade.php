@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold text-slate-800">Detail Anggota</h1>
                <p class="mt-0.5 text-xs text-slate-500">Profil lengkap dan QR Code anggota.</p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('anggota.index') }}" class="inline-flex min-h-[38px] items-center rounded-md border border-slate-300 bg-white px-3 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
                    Kembali
                </a>
                <a href="{{ route('anggota.edit', $anggota) }}" class="inline-flex min-h-[38px] items-center rounded-md bg-blue-600 px-3 text-xs font-medium text-white transition hover:bg-blue-700">
                    Edit
                </a>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            <section class="rounded-lg border border-slate-200 bg-white p-5 lg:col-span-2">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    @if ($anggota->foto_wajah && Storage::disk('public')->exists($anggota->foto_wajah))
                        <img src="{{ Storage::url($anggota->foto_wajah) }}" alt="Foto {{ $anggota->nama_lengkap }}" width="96" height="96" class="h-24 w-24 shrink-0 rounded-lg border border-slate-200 object-cover">
                    @else
                        <span class="flex h-24 w-24 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-2xl font-semibold text-blue-700">{{ Str::upper(Str::substr($anggota->nama_lengkap, 0, 1)) }}</span>
                    @endif

                    <div class="min-w-0">
                        <h2 class="truncate text-base font-semibold text-slate-800">{{ $anggota->nama_lengkap }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $anggota->nomor_anggota }}</p>
                        <span class="mt-2 inline-flex items-center rounded-md border px-2 py-0.5 text-[11px] font-medium {{ $anggota->status === 'aktif' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                            {{ ucfirst($anggota->status) }}
                        </span>
                    </div>
                </div>

                <dl class="mt-5 grid gap-x-6 gap-y-3 border-t border-slate-100 pt-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs text-slate-500">Divisi</dt>
                        <dd class="mt-0.5 text-sm font-medium text-slate-700">{{ $anggota->divisi->nama_divisi }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Jenis Kelamin</dt>
                        <dd class="mt-0.5 text-sm text-slate-700">{{ $anggota->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">No. WA</dt>
                        <dd class="mt-0.5 text-sm text-slate-700">{{ $anggota->no_wa }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Terdaftar</dt>
                        <dd class="mt-0.5 text-sm text-slate-700">{{ $anggota->created_at->format('d/m/Y') }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-5">
                <h2 class="text-sm font-semibold text-slate-700">QR Code Anggota</h2>
                <p class="mt-0.5 text-xs text-slate-500">Tunjukkan QR ini untuk keperluan absensi.</p>

                <div class="qr-code mx-auto mt-4 w-48 rounded-md border border-slate-200 bg-white p-3" role="img" aria-label="QR Code {{ $anggota->nama_lengkap }}">
                    {!! $qrCode !!}
                </div>

                <p class="mt-3 break-all text-center font-mono text-[11px] text-slate-500">{{ $anggota->qr_token }}</p>
            </section>
        </div>
    </div>
@endsection
