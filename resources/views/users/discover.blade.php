@extends('layouts.public')

@section('title', 'Discover Users')

@section('content')
    <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <span class="inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 ring-1 ring-brand-100">Komunitas Bookspace</span>
            <h1 class="mt-3 font-display text-3xl font-bold text-ink sm:text-4xl">Discover Users</h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-stone-500">Temukan pembaca lain, lihat bookshelf publik mereka, dan dapatkan inspirasi bacaan baru.</p>
        </div>
        <p class="text-sm text-stone-500"><span class="font-semibold text-ink">{{ $users->total() }}</span> pengguna ditemukan</p>
    </div>

    <div class="card mb-6 p-4 sm:p-5">
        <form method="GET" action="{{ route('users.discover') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label for="q" class="field-label">Cari pengguna</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Cari berdasarkan username atau nama..." class="field-input pl-10">
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary">Cari</button>
                @if ($search)
                    <a href="{{ route('users.discover') }}" class="btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    @if ($users->isEmpty())
        <div class="card flex flex-col items-center justify-center px-6 py-16 text-center">
            <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-stone-100 text-stone-400">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
            </span>
            <h2 class="mt-4 font-display text-lg font-bold text-ink">Pengguna tidak ditemukan</h2>
            <p class="mt-1 max-w-sm text-sm text-stone-500">
                {{ $search ? 'Coba kata kunci lain. Pencarian hanya berdasarkan username atau nama tampilan.' : 'Belum ada pengguna yang bisa ditampilkan.' }}
            </p>
            @if ($search)
                <a href="{{ route('users.discover') }}" class="btn-secondary mt-5">Reset Pencarian</a>
            @endif
        </div>
    @else
        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($users as $person)
                <div class="card flex h-full flex-col p-5 transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-card">
                    <div class="flex items-start gap-4">
                        @if ($person->profile_photo_url)
                            <img src="{{ $person->profile_photo_url }}" alt="{{ $person->name }}" class="h-14 w-14 shrink-0 rounded-2xl object-cover ring-1 ring-stone-200">
                        @else
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-brand-100 font-display text-lg font-bold text-brand-700 ring-1 ring-brand-100">
                                {{ strtoupper(substr($person->name, 0, 1)) }}
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <h2 class="truncate font-display text-lg font-bold text-ink">{{ $person->name }}</h2>
                            <p class="truncate text-sm text-stone-500">{{ '@'.$person->username }}</p>
                        </div>
                    </div>

                    <p class="mt-4 line-clamp-2 min-h-[2.5rem] text-sm leading-relaxed text-stone-600">
                        {{ $person->bio ?: 'Belum ada bio.' }}
                    </p>

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="rounded-xl bg-stone-50 px-3 py-2.5 ring-1 ring-stone-100">
                            <p class="text-[11px] font-medium uppercase tracking-wide text-stone-400">Buku Publik</p>
                            <p class="mt-1 font-display text-xl font-bold text-ink">{{ $person->public_books_count }}</p>
                        </div>
                        <div class="rounded-xl bg-emerald-50 px-3 py-2.5 ring-1 ring-emerald-100">
                            <p class="text-[11px] font-medium uppercase tracking-wide text-emerald-700/70">Selesai Dibaca</p>
                            <p class="mt-1 font-display text-xl font-bold text-emerald-800">{{ $person->finished_books_count }}</p>
                        </div>
                    </div>

                    <div class="mt-5 flex items-center justify-between gap-3 border-t border-stone-100 pt-4">
                        <p class="text-xs text-stone-400">Gabung {{ $person->created_at->translatedFormat('M Y') }}</p>
                        <a href="{{ route('users.show', $person) }}" class="btn-primary px-3.5 py-2 text-xs">View Profile</a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $users->links() }}
        </div>
    @endif
@endsection
