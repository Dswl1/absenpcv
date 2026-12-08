<aside id="sidebar" class="fixed inset-y-0 p-2 left-0 z-40 flex w-56 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:static lg:translate-x-0" aria-label="Navigasi utama">
    <div class="flex h-12 shrink-0 items-center gap-2 border-b border-slate-200 px-4">
        <img src="{{ asset('assets/images/logo.webp') }}" alt="Logo PCV" class="w-8 h-8">
        <span class="text-sm font-semibold text-slate-800">Admin</span>
        <button type="button" data-sidebar-close aria-label="Tutup menu" class="-mr-2 ml-auto inline-flex h-11 w-11 items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 lg:hidden">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-2 py-3">
        <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif class="flex min-h-[44px] items-center rounded-md px-3 text-sm transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-50 font-medium text-blue-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            Dashboard
        </a>

        @if (Route::has('divisi.index'))
            <a href="{{ route('divisi.index') }}" @if (request()->routeIs('divisi.*')) aria-current="page" @endif class="flex min-h-[44px] items-center rounded-md px-3 text-sm transition-colors {{ request()->routeIs('divisi.*') ? 'bg-blue-50 font-medium text-blue-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                Data Divisi
            </a>
        @endif

        @if (Route::has('anggota.index'))
            <a href="{{ route('anggota.index') }}" @if (request()->routeIs('anggota.*')) aria-current="page" @endif class="flex min-h-[44px] items-center rounded-md px-3 text-sm transition-colors {{ request()->routeIs('anggota.*') ? 'bg-blue-50 font-medium text-blue-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                Data Anggota
            </a>
        @endif

        @if (Route::has('kegiatan.index'))
            <a href="{{ route('kegiatan.index') }}" @if (request()->routeIs('kegiatan.*')) aria-current="page" @endif class="flex min-h-[44px] items-center rounded-md px-3 text-sm transition-colors {{ request()->routeIs('kegiatan.*') ? 'bg-blue-50 font-medium text-blue-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                Jadwal Kegiatan
            </a>
        @endif

        @if (Route::has('laporan.index'))
            <a href="{{ route('laporan.index') }}" @if (request()->routeIs('laporan.*')) aria-current="page" @endif class="flex min-h-[44px] items-center rounded-md px-3 text-sm transition-colors {{ request()->routeIs('laporan.*') ? 'bg-blue-50 font-medium text-blue-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                Laporan
            </a>
        @endif
    </nav>

    <div class="border-t border-slate-200 px-4 py-3">
        <p class="text-[11px] font-medium text-slate-500">Panel Pengurus</p>
        <p class="mt-0.5 text-[11px] text-slate-500">Phos Creative Visual</p>
    </div>
</aside>
