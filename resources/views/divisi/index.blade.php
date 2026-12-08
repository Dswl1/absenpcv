@extends('layouts.app')

@section('title', 'Data Divisi')

@section('content')
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold text-slate-800">Data Divisi</h1>
                <p class="mt-0.5 text-xs text-slate-500">Kelola divisi dan lihat jumlah anggotanya.</p>
            </div>

            <a href="{{ route('divisi.create') }}" class="inline-flex min-h-[38px] items-center rounded-md bg-blue-600 px-3 text-xs font-medium text-white transition hover:bg-blue-700">
                Tambah Divisi
            </a>
        </div>

        @if ($divisis->isEmpty())
            <div class="rounded-lg border border-slate-200 bg-white px-4 py-10 text-center">
                <p class="text-sm font-medium text-slate-700">Belum ada divisi</p>
                <p class="mt-1 text-xs text-slate-500">Tambahkan divisi pertama untuk mengelompokkan anggota.</p>
                <a href="{{ route('divisi.create') }}" class="mt-3 inline-flex min-h-[38px] items-center rounded-md bg-blue-600 px-3 text-xs font-medium text-white transition hover:bg-blue-700">
                    Tambah Divisi
                </a>
            </div>
        @else
            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white">
                <div class="overflow-x-auto">
                    <table data-datatable class="min-w-full">
                        <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                            <tr>
                                <th scope="col" class="px-4 py-2.5">Nama Divisi</th>
                                <th scope="col" class="px-4 py-2.5 text-center">Anggota</th>
                                <th scope="col" data-orderable="false" class="px-4 py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                            @foreach ($divisis as $divisi)
                                <tr class="transition-colors hover:bg-blue-50/40">
                                    <td class="px-4 py-2 font-medium text-slate-700">{{ $divisi->nama_divisi }}</td>
                                    <td class="whitespace-nowrap px-4 py-2 text-center">
                                        <span class="inline-flex min-w-[1.5rem] items-center justify-center rounded-md border px-1.5 py-0.5 text-[11px] font-medium tabular-nums {{ $divisi->anggotas_count > 0 ? 'border-blue-200 bg-blue-50 text-blue-700' : 'border-slate-200 bg-slate-50 text-slate-500' }}">
                                            {{ $divisi->anggotas_count }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('divisi.edit', $divisi) }}" class="inline-flex min-h-[36px] items-center rounded-md px-2 text-xs font-medium text-amber-600 transition hover:bg-amber-50">
                                                Edit
                                            </a>

                                            <form method="POST" action="{{ route('divisi.destroy', $divisi) }}" data-confirm-delete data-name="{{ $divisi->nama_divisi }}" data-members="{{ $divisi->anggotas_count }}">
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
