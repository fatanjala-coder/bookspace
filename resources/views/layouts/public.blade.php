<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Explore') — Bookspace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas">
    <header class="sticky top-0 z-30 border-b border-stone-200/70 bg-white/90 backdrop-blur-md">
        <div class="mx-auto flex h-20 max-w-7xl items-center gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('explore') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-600 text-white shadow-soft">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                    </svg>
                </span>
                <span class="font-display text-xl font-bold tracking-tight text-ink">Bookspace</span>
            </a>

            <nav class="ml-2 hidden items-center gap-1 md:flex">
                <a href="{{ route('explore') }}" class="rounded-xl px-3.5 py-2 text-sm font-medium {{ request()->routeIs('explore') ? 'bg-brand-50 text-brand-700' : 'text-stone-600 hover:bg-stone-50 hover:text-ink' }}">Explore Books</a>
                <a href="{{ route('users.discover') }}" class="rounded-xl px-3.5 py-2 text-sm font-medium {{ request()->routeIs('users.discover') ? 'bg-brand-50 text-brand-700' : 'text-stone-600 hover:bg-stone-50 hover:text-ink' }}">Discover Users</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-xl px-3.5 py-2 text-sm font-medium text-stone-600 hover:bg-stone-50 hover:text-ink">Dashboard</a>
                    <a href="{{ route('books.index') }}" class="rounded-xl px-3.5 py-2 text-sm font-medium text-stone-600 hover:bg-stone-50 hover:text-ink">My Books</a>
                @endauth
            </nav>

            <div class="ml-auto flex items-center gap-2">
                @auth
                    <a href="{{ route('users.show', auth()->user()) }}" class="btn-secondary hidden sm:inline-flex">My Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-secondary">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-secondary">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary">Daftar</a>
                @endauth
            </div>
        </div>
        <div class="border-t border-stone-100 px-4 py-2 md:hidden">
            <div class="mx-auto flex max-w-7xl items-center gap-2 overflow-x-auto">
                <a href="{{ route('explore') }}" class="rounded-lg px-3 py-1.5 text-sm font-medium {{ request()->routeIs('explore') ? 'bg-brand-50 text-brand-700' : 'text-stone-600' }}">Explore</a>
                <a href="{{ route('users.discover') }}" class="rounded-lg px-3 py-1.5 text-sm font-medium {{ request()->routeIs('users.discover') ? 'bg-brand-50 text-brand-700' : 'text-stone-600' }}">Discover</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-1.5 text-sm font-medium text-stone-600">Dashboard</a>
                    <a href="{{ route('books.index') }}" class="rounded-lg px-3 py-1.5 text-sm font-medium text-stone-600">My Books</a>
                    <a href="{{ route('users.show', auth()->user()) }}" class="rounded-lg px-3 py-1.5 text-sm font-medium text-stone-600">My Profile</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 flex items-center gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="px-6 pb-8 text-center text-xs text-stone-400">
        Bookspace &middot; Temukan bacaan, bagikan koleksi.
    </footer>
</body>
</html>
