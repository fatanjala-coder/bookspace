@extends('layouts.public')

@section('title', $profileUser->name.' — Bookshelf')

@section('content')
    <a href="{{ route('users.show', $profileUser) }}" class="mb-5 inline-flex items-center gap-1.5 text-sm font-medium text-stone-500 hover:text-brand-600">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
        Kembali ke Profil
    </a>

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-3xl font-bold text-ink">Bookshelf {{ $profileUser->name }}</h1>
            <p class="mt-1 text-sm text-stone-500">Koleksi buku public milik {{ '@'.$profileUser->username }}.</p>
        </div>
        <p class="text-sm text-stone-500"><span class="font-semibold text-ink">{{ $books->total() }}</span> buku public</p>
    </div>

    <div class="card mb-6 p-4 sm:p-5">
        <form method="GET" action="{{ route('users.books', $profileUser) }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-5">
                <label for="q" class="field-label">Cari Buku</label>
                <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Judul atau penulis..." class="field-input">
            </div>
            <div class="lg:col-span-3">
                <label for="category" class="field-label">Kategori</label>
                <select id="category" name="category" class="field-input">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" class="field-input">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Book::SOCIAL_STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 lg:col-span-2">
                <button type="submit" class="btn-primary flex-1">Filter</button>
                @if ($search || $category || $status)
                    <a href="{{ route('users.books', $profileUser) }}" class="btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    @if ($books->isEmpty())
        <div class="card px-6 py-14 text-center">
            <p class="font-display text-lg font-bold text-ink">Tidak ada buku public yang cocok</p>
            <p class="mt-1 text-sm text-stone-500">Coba ubah filter pencarian.</p>
        </div>
    @else
        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($books as $book)
                <div class="card flex h-full flex-col overflow-hidden transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-card">
                    <div class="flex gap-4 p-4">
                        @include('books._cover', ['book' => $book, 'size' => 'md'])
                        <div class="min-w-0 flex-1">
                            <span class="status-badge w-fit {{ \App\Models\Book::STATUS_BADGES[$book->reading_status] ?? '' }}">{{ $book->status_display_label }}</span>
                            <h2 class="mt-2 line-clamp-2 font-display text-base font-bold leading-snug text-ink">{{ $book->title }}</h2>
                            <p class="mt-1 line-clamp-1 text-sm text-stone-500">{{ $book->author }}</p>
                            <p class="mt-2 text-xs text-stone-400">{{ $book->category }} · {{ $book->publication_year }}</p>
                        </div>
                    </div>
                    <div class="mt-auto flex items-center justify-between gap-3 border-t border-stone-100 px-4 py-3">
                        <span class="text-xs text-amber-600">★ {{ $book->reviews_avg_rating ? number_format((float) $book->reviews_avg_rating, 1) : '—' }}</span>
                        <a href="{{ route('books.show', $book) }}" class="btn-secondary px-3 py-1.5 text-xs">Read More</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">{{ $books->links() }}</div>
    @endif
@endsection
