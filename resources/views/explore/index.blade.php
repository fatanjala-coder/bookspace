@extends('layouts.public')

@section('title', 'Explore')

@section('content')
    <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <span class="inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 ring-1 ring-brand-100">Bookspace Community</span>
            <h1 class="mt-3 font-display text-3xl font-bold text-ink sm:text-4xl">Explore Public Books</h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-stone-500">Temukan buku yang dibagikan pembaca lain, lihat status bacanya, dan kunjungi bookshelf mereka.</p>
        </div>
        <p class="text-sm text-stone-500"><span class="font-semibold text-ink">{{ $books->total() }}</span> buku public ditemukan</p>
    </div>

    <div class="card mb-6 p-4 sm:p-5">
        <form method="GET" action="{{ route('explore') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-3">
                <label for="q" class="field-label">Judul Buku</label>
                <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Cari judul..." class="field-input">
            </div>
            <div class="lg:col-span-3">
                <label for="author" class="field-label">Penulis</label>
                <input id="author" name="author" type="search" value="{{ $author }}" placeholder="Cari penulis..." class="field-input">
            </div>
            <div class="lg:col-span-2">
                <label for="category" class="field-label">Kategori</label>
                <select id="category" name="category" class="field-input">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="status" class="field-label">Status Membaca</label>
                <select id="status" name="status" class="field-input">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Book::SOCIAL_STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 lg:col-span-2">
                <button type="submit" class="btn-primary flex-1">Cari</button>
                @if ($search || $author || $category || $status)
                    <a href="{{ route('explore') }}" class="btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    @if ($books->isEmpty())
        <div class="card flex flex-col items-center justify-center px-6 py-16 text-center">
            <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
            </span>
            <h2 class="mt-4 font-display text-lg font-bold text-ink">Belum ada buku public yang cocok</h2>
            <p class="mt-1 max-w-sm text-sm text-stone-500">Coba ubah filter, atau bagikan koleksi Anda dari halaman My Books.</p>
            @auth
                <a href="{{ route('books.index') }}" class="btn-primary mt-5">Kelola Koleksi Saya</a>
            @else
                <a href="{{ route('register') }}" class="btn-primary mt-5">Buat Akun & Bagikan Buku</a>
            @endauth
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
                    <div class="mt-auto border-t border-stone-100 px-4 py-3">
                        <div class="flex items-center justify-between gap-3">
                            <a href="{{ route('users.show', $book->user) }}" class="flex min-w-0 items-center gap-2 text-xs text-stone-500 hover:text-brand-700">
                                @if ($book->user->profile_photo_url)
                                    <img src="{{ $book->user->profile_photo_url }}" alt="{{ $book->user->name }}" class="h-6 w-6 rounded-full object-cover">
                                @else
                                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-100 text-[10px] font-bold text-brand-700">{{ strtoupper(substr($book->user->name, 0, 1)) }}</span>
                                @endif
                                <span class="truncate">{{ '@'.$book->user->username }}</span>
                            </a>
                            <span class="shrink-0 text-xs text-amber-600">★ {{ $book->reviews_avg_rating ? number_format((float) $book->reviews_avg_rating, 1) : '—' }}</span>
                        </div>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <a href="{{ route('books.show', $book) }}" class="btn-secondary px-3 py-1.5 text-xs">Read More</a>
                            <a href="{{ route('users.books', $book->user) }}" class="btn-secondary px-3 py-1.5 text-xs">Visit Bookshelf</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $books->links() }}
        </div>
    @endif
@endsection
