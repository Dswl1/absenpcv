@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold text-slate-800">Tambah Anggota</h1>
                <p class="mt-0.5 text-xs text-slate-500">Daftarkan anggota baru beserta foto wajahnya.</p>
            </div>

            <a href="{{ route('anggota.index') }}" class="inline-flex min-h-[38px] items-center rounded-md border border-slate-300 bg-white px-3 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
                Kembali
            </a>
        </div>

        @if ($divisis->isEmpty())
            <div class="max-w-xl rounded-md border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-700">
                Belum ada divisi.
                <a href="{{ route('divisi.create') }}" class="font-medium underline">Tambahkan divisi</a>
                terlebih dahulu sebelum mendaftarkan anggota.
            </div>
        @endif

        <div class="w-full rounded-lg border border-slate-200 bg-white p-5">
            @include('anggota.partials.form')
        </div>
    </div>
@endsection
