@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold text-slate-800">Edit Anggota</h1>
                <p class="mt-0.5 text-xs text-slate-500">Perbarui data anggota {{ $anggota->nama_lengkap }}.</p>
            </div>

            <a href="{{ route('anggota.index') }}" class="inline-flex min-h-[38px] items-center rounded-md border border-slate-300 bg-white px-3 text-xs font-medium text-slate-600 transition hover:bg-slate-50">
                Kembali
            </a>
        </div>

        <div class="max-w-xl rounded-lg border border-slate-200 bg-white p-5">
            @include('anggota.partials.form')
        </div>
    </div>
@endsection
