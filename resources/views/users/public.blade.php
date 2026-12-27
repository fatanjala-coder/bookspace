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
                        <p class="mt-1 text-xs text-stone-400">Bergabung {{ $profileUser->created_at->translatedFormat('d F Y') }}</p>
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
                    <p class="text-xs font-medium uppercase tracking-wide text-stone-400">Buku Publik</p>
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

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div>
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="font-display text-xl font-bold text-ink">Public Bookshelf</h2>
                        <p class="mt-1 text-sm text-stone-500">Koleksi buku publik milik {{ $profileUser->name }}.</p>
                    </div>
                    <a href="{{ route('users.books', $profileUser) }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
                </div>

                @if ($books->isEmpty())
                    <div class="card mt-4 flex flex-col items-center justify-center px-6 py-14 text-center">
                        <p class="font-display text-lg font-bold text-ink">Belum ada buku public</p>
                        <p class="mt-1 text-sm text-stone-500">Pengguna ini belum membagikan buku ke publik.</p>
                    </div>
                @else
                    <div class="mt-4 grid gap-5 sm:grid-cols-2">
                        @foreach ($books as $book)
                            <div class="card flex h-full flex-col overflow-hidden transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-card">
                                <div class="flex gap-4 p-4">
                                    @include('books._cover', ['book' => $book, 'size' => 'md'])
                                    <div class="min-w-0 flex-1">
                                        <span class="status-badge w-fit {{ \App\Models\Book::STATUS_BADGES[$book->reading_status] ?? '' }}">{{ $book->status_display_label }}</span>
                                        <h3 class="mt-2 line-clamp-2 font-display text-base font-bold leading-snug text-ink">{{ $book->title }}</h3>
                                        <p class="mt-1 line-clamp-1 text-sm text-stone-500">{{ $book->author }}</p>
                                        <div class="mt-2">
                                            @include('genres._badges', ['book' => $book, 'limit' => 3])
                                        </div>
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
            </div>

            <div class="card p-5 sm:p-6">
                <h2 class="font-display text-lg font-bold text-ink">Review Publik</h2>
                <p class="mt-1 text-sm text-stone-500">Ulasan yang dibagikan {{ $profileUser->name }} untuk buku publik.</p>

                @if ($reviews->isEmpty())
                    <p class="mt-4 text-sm text-stone-500">Belum ada review publik.</p>
                @else
                    <div class="mt-4 space-y-4">
                        @foreach ($reviews as $review)
                            <div class="rounded-xl border border-stone-100 bg-stone-50/60 p-4">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <a href="{{ route('books.show', $review->book) }}" class="text-sm font-semibold text-ink hover:text-brand-700">{{ $review->book->title }}</a>
                                        <p class="text-xs text-stone-400">{{ $review->book->author }} · {{ $review->created_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="flex items-center gap-1 text-amber-500" aria-label="Rating {{ $review->rating }} dari 5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="h-4 w-4 {{ $i <= $review->rating ? 'fill-current' : 'fill-stone-200 text-stone-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                </div>
                                <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-stone-600">{{ $review->review }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-5 sm:p-6">
                <h2 class="font-display text-lg font-bold text-ink">Aktivitas Membaca</h2>
                <p class="mt-1 text-sm text-stone-500">Aktivitas dari buku yang dibagikan secara publik.</p>

                @if ($activities->isEmpty())
                    <p class="mt-4 text-sm text-stone-500">Belum ada aktivitas publik.</p>
                @else
                    <div class="mt-4 space-y-3">
                        @foreach ($activities as $activity)
                            <a href="{{ route('books.show', $activity) }}" class="block rounded-xl border border-stone-100 px-3.5 py-3 transition hover:border-brand-200 hover:bg-brand-50/40">
                                <p class="line-clamp-1 text-sm font-semibold text-ink">{{ $activity->title }}</p>
                                <p class="mt-1 text-xs text-stone-500">
                                    <span class="font-medium {{ $activity->reading_status === \App\Models\Book::STATUS_FINISHED ? 'text-emerald-700' : 'text-amber-700' }}">
                                        {{ $activity->status_display_label }}
                                    </span>
                                    <span class="text-stone-300">·</span>
                                    {{ $activity->updated_at->diffForHumans() }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="card p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-stone-400">Tentang profil</p>
                <p class="mt-3 text-sm leading-relaxed text-stone-600">Halaman ini hanya menampilkan informasi publik. Buku private dan data pribadi seperti email tidak ditampilkan.</p>
                <a href="{{ route('users.books', $profileUser) }}" class="btn-secondary mt-4 w-full">Lihat Semua Buku Publik</a>
            </div>
        </div>
    </div>
@endsection
