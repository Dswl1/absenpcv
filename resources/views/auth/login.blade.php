<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk | PCV Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full items-center justify-center bg-slate-50 px-4 py-8 text-slate-800 antialiased">
    <main class="w-full max-w-sm">
        <div class="mb-5 flex flex-col items-center justify-center gap-2">
            <img src="{{ asset('assets/images/logo.webp') }}" alt="Logo PCV" class="w-24 h-24">
            <h1 class="text-2xl font-bold text-blue-600">Phos Creative Visual</h1>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-6">

            @if (session('success'))
                <span data-flash-success="{{ session('success') }}" hidden></span>
            @endif

            @if (session('error') || $errors->any())
                <span data-flash-error="{{ session('error') ?? $errors->first() }}" hidden></span>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-1 block text-xs font-medium text-slate-600">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @if ($errors->has('email')) aria-describedby="email-error" @endif class="block min-h-[44px] w-full rounded-md border bg-white px-2.5 py-2 text-sm text-slate-800 placeholder:text-slate-500 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 sm:min-h-0 sm:py-1.5 {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }}" placeholder="contoh@gmail.com">
                    @error('email')
                        <p id="email-error" class="mt-1 text-xs text-rose-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1 block text-xs font-medium text-slate-600">Password</label>
                    <input id="password" name="password" placeholder="••••••••" type="password" required autocomplete="current-password" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" @if ($errors->has('password')) aria-describedby="password-error" @endif class="block min-h-[44px] w-full rounded-md border bg-white px-2.5 py-2 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 sm:min-h-0 sm:py-1.5 {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-300' }}">
                    @error('password')
                        <p id="password-error" class="mt-1 text-xs text-rose-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="flex min-h-[44px] w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-xs font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:min-h-0 sm:py-1.5">
                    Masuk
                </button>
            </form>
        </div>

    </main>
</body>
</html>
