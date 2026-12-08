<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-50 text-slate-800 antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-50 focus:rounded-md focus:bg-blue-600 focus:px-3 focus:py-2 focus:text-xs focus:font-medium focus:text-white">Lewati ke konten</a>

    <div class="min-h-screen lg:flex">
        @include('partials.sidebar')
        <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-slate-900/40 lg:hidden" aria-hidden="true"></div>

        <div class="flex min-h-screen min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex h-12 shrink-0 items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 sm:px-6">
                <div class="flex min-w-0 items-center gap-1">
                    <button type="button" data-sidebar-open aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false" class="-ml-2 inline-flex h-11 w-11 items-center justify-center rounded-md text-slate-600 transition hover:bg-slate-100 lg:hidden">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                    </button>
                    <p class="truncate text-sm font-semibold text-slate-700">@yield('title', 'Dashboard')</p>
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    <span class="hidden max-w-[12rem] truncate text-xs text-slate-500 sm:block">{{ auth()->user()->name }}</span>
                    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                        @csrf
                    </form>
                    <button type="submit" form="logout-form" data-logout class="inline-flex min-h-[44px] items-center rounded-md px-2.5 text-xs font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">Logout</button>
                </div>
            </header>

            <main id="main-content" tabindex="-1" class="flex-1 p-4 sm:p-5 lg:p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @if (session('success'))
        <span data-flash-success="{{ session('success') }}" hidden></span>
    @endif

    @if (session('error'))
        <span data-flash-error="{{ session('error') }}" hidden></span>
    @endif
</body>
</html>
