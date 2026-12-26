<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — Bookspace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white">
    <div class="flex min-h-screen">
        <!-- Brand Panel -->
        <div class="relative hidden w-1/2 flex-col justify-between overflow-hidden bg-brand-800 p-12 text-white lg:flex">
            <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-brand-600/30 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-warm-400/20 blur-3xl"></div>

            <a href="{{ route('login') }}" class="relative flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 backdrop-blur">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                    </svg>
                </span>
                <span class="font-display text-2xl font-bold tracking-tight">Bookspace</span>
            </a>

            <div class="relative max-w-md">
                <span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-brand-100 ring-1 ring-white/20">Perpustakaan Pribadi Digital</span>
                <h2 class="mt-6 font-display text-4xl font-bold leading-tight">Setiap buku punya tempatnya sendiri.</h2>
                <p class="mt-4 text-base leading-relaxed text-brand-100/90">Catat koleksi, pantau progres membaca, dan temukan kembali cerita yang pernah Anda simpan — semua dalam satu ruang yang tenang.</p>

                <div class="mt-10 grid grid-cols-3 gap-4 rounded-2xl bg-white/10 p-5 ring-1 ring-white/15 backdrop-blur">
                    <div>
                        <p class="font-display text-2xl font-bold">CRUD</p>
                        <p class="mt-1 text-xs text-brand-100">Kelola koleksi</p>
                    </div>
                    <div>
                        <p class="font-display text-2xl font-bold">3 Status</p>
                        <p class="mt-1 text-xs text-brand-100">Pantau bacaan</p>
                    </div>
                    <div>
                        <p class="font-display text-2xl font-bold">100%</p>
                        <p class="mt-1 text-xs text-brand-100">Pribadi & aman</p>
                    </div>
                </div>
            </div>

            <p class="relative text-xs text-brand-200/70">&copy; {{ date('Y') }} Bookspace. Dibuat untuk para pembaca.</p>
        </div>

        <!-- Form Panel -->
        <div class="flex w-full items-center justify-center px-4 py-10 sm:px-8 lg:w-1/2">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-600 text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                    </span>
                    <span class="font-display text-xl font-bold text-ink">Bookspace</span>
                </div>

                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
