@extends('layouts.public')

@section('title', $profileUser->name)

@section('content')
    <div class="card overflow-hidden">
        <div class="h-28 bg-gradient-to-r from-brand-700 via-brand-600 to-brand-400 sm:h-36"></div>
        <div class="px-5 pb-6 sm:px-8">
            <div class="-mt-10 flex flex-col gap-4 sm:-mt-12 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex items-end gap-4">
                    @if ($profileUser->profile_photo_url)
                        <img src="{{ $profileUser->profile_photo_url }}" alt="{{ $profileUser->name }}" class="h-20 w-20 rounded-2xl border-4 border-white object-cover shadow-card sm:h-24 sm:w-24">
                    @else
                        <span class="flex h-20 w-20 items-center justify-center rounded-2xl border-4 border-white bg-brand-100 font-display text-2xl font-bold text-brand-700 shadow-card sm:h-24 sm:w-24">
                            {{ strtoupper(substr($profileUser->name, 0, 1)) }}
                        </span>
                    @endif
                    <div class="min-w-0 pb-1">
                        <h1 class="truncate font-display text-2xl font-bold text-ink sm:text-3xl">{{ $profileUser->name }}</h1>
                        <p class="text-sm text-stone-500">{{ '@'.$profileUser->username }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 pb-1">
                    <a href="{{ route('users.books', $profileUser) }}" class="btn-primary">Visit Bookshelf</a>
                    @auth
                        @if (auth()->id() === $profileUser->id)
                            <a href="{{ route('profile.edit') }}" class="btn-secondary">Edit Profile</a>
                        @endif
                    @endauth
                </div>
            </div>

            @if ($profileUser->bio)
                <p class="mt-5 max-w-3xl text-sm leading-relaxed text-stone-600">{{ $profileUser->bio }}</p>
            @endif

            <div class="mt-6 grid gap-3 sm:grid-cols-3">
                <div class="rounded-xl bg-stone-50 px-4 py-3 ring-1 ring-stone-100">
                    <p class="text-xs font-medium uppercase tracking-wide text-stone-400">Total Koleksi</p>
                    <p class="mt-1 font-display text-2xl font-bold text-ink">{{ $totalBooks }}</p>
                </div>
                <div class="rounded-xl bg-emerald-50 px-4 py-3 ring-1 ring-emerald-100">
                    <p class="text-xs font-medium uppercase tracking-wide text-emerald-700/70">Selesai Dibaca</p>
                    <p class="mt-1 font-display text-2xl font-bold text-emerald-800">{{ $readCount }}</p>
                </div>
                <div class="rounded-xl bg-amber-50 px-4 py-3 ring-1 ring-amber-100">
                    <p class="text-xs font-medium uppercase tracking-wide text-amber-700/70">Sedang Dibaca</p>
                    <p class="mt-1 font-display text-2xl font-bold text-amber-800">{{ $readingCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 flex items-center justify-between gap-4">
        <div>
            <h2 class="font-display text-xl font-bold text-ink">Public Bookshelf</h2>
            <p class="mt-1 text-sm text-stone-500">Buku yang dibagikan oleh {{ $profileUser->name }}.</p>
        </div>
        <a href="{{ route('users.books', $profileUser) }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
    </div>

    @if ($books->isEmpty())
        <div class="card mt-4 flex flex-col items-center justify-center px-6 py-14 text-center">
            <p class="font-display text-lg font-bold text-ink">Belum ada buku public</p>
            <p class="mt-1 text-sm text-stone-500">Pengguna ini belum membagikan buku ke publik.</p>
        </div>
    @else
        <div class="mt-4 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($books as $book)
                <div class="card flex h-full flex-col overflow-hidden transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-card">
                    <div class="flex gap-4 p-4">
                        @include('books._cover', ['book' => $book, 'size' => 'md'])
                        <div class="min-w-0 flex-1">
                            <span class="status-badge w-fit {{ \App\Models\Book::STATUS_BADGES[$book->reading_status] ?? '' }}">{{ $book->status_display_label }}</span>
                            <h3 class="mt-2 line-clamp-2 font-display text-base font-bold leading-snug text-ink">{{ $book->title }}</h3>
                            <p class="mt-1 line-clamp-1 text-sm text-stone-500">{{ $book->author }}</p>
                            <p class="mt-2 text-xs text-stone-400">{{ $book->category }}</p>
                        </div>
                    </div>
                    <div class="mt-auto flex items-center justify-between gap-3 border-t border-stone-100 px-4 py-3">
                        <span class="text-xs text-amber-600">★ {{ $book->reviews_avg_rating ? number_format((float) $book->reviews_avg_rating, 1) : '—' }}</span>
                        <a href="{{ route('books.show', $book) }}" class="btn-secondary px-3 py-1.5 text-xs">Read More</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
