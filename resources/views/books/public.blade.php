@extends('layouts.public')

@section('title', $book->title)

@section('content')
    <a href="{{ route('explore') }}" class="mb-5 inline-flex items-center gap-1.5 text-sm font-medium text-stone-500 hover:text-brand-600">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
        Kembali ke Explore
    </a>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card overflow-hidden lg:col-span-2">
            <div class="flex flex-col gap-6 p-5 sm:flex-row sm:p-8">
                @include('books._cover', ['book' => $book, 'size' => 'lg'])

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="status-badge {{ \App\Models\Book::STATUS_BADGES[$book->reading_status] ?? '' }}">
                            {{ $book->status_display_label }}
                        </span>
                        <span class="rounded-full bg-stone-100 px-2.5 py-1 text-xs font-medium text-stone-600">{{ $book->category }}</span>
                    </div>

                    <h1 class="mt-4 font-display text-2xl font-bold leading-tight text-ink sm:text-3xl">{{ $book->title }}</h1>
                    <p class="mt-2 text-base text-stone-600">oleh <span class="font-semibold text-ink">{{ $book->author }}</span></p>

                    <dl class="mt-6 grid grid-cols-2 gap-x-6 gap-y-4 border-y border-stone-100 py-5 text-sm sm:grid-cols-3">
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-stone-400">Penerbit</dt>
                            <dd class="mt-1 font-semibold text-ink">{{ $book->publisher }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-stone-400">Tahun Terbit</dt>
                            <dd class="mt-1 font-semibold text-ink">{{ $book->publication_year }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-stone-400">Kategori</dt>
                            <dd class="mt-1 font-semibold text-ink">{{ $book->category }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <h2 class="text-xs font-semibold uppercase tracking-wide text-stone-400">Deskripsi</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-stone-600">
                            {{ $book->description ?: 'Belum ada deskripsi untuk buku ini.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-stone-400">Dibagikan oleh</p>
                <div class="mt-4 flex items-center gap-3">
                    @if ($book->user->profile_photo_url)
                        <img src="{{ $book->user->profile_photo_url }}" alt="{{ $book->user->name }}" class="h-12 w-12 rounded-full object-cover">
                    @else
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-700">{{ strtoupper(substr($book->user->name, 0, 1)) }}</span>
                    @endif
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-ink">{{ $book->user->name }}</p>
                        <p class="truncate text-sm text-stone-500">{{ '@'.$book->user->username }}</p>
                    </div>
                </div>
                @if ($book->user->bio)
                    <p class="mt-3 text-sm leading-relaxed text-stone-600">{{ $book->user->bio }}</p>
                @endif
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('users.show', $book->user) }}" class="btn-secondary text-xs">View Profile</a>
                    <a href="{{ route('users.books', $book->user) }}" class="btn-secondary text-xs">Visit Bookshelf</a>
                </div>
            </div>

            @php $avgRating = $book->reviews_avg_rating ? number_format((float) $book->reviews_avg_rating, 1) : null; @endphp
            <div class="card p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-stone-400">Rating</p>
                <div class="mt-2 flex items-end gap-2">
                    <span class="font-display text-3xl font-bold text-ink">{{ $avgRating ?? '—' }}</span>
                    <span class="pb-1 text-sm text-stone-500">/ 5 · {{ $book->reviews_count }} ulasan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews -->
    <div class="mt-6 card p-5 sm:p-7">
        <h2 class="font-display text-lg font-bold text-ink">Review Buku</h2>
        <p class="mt-1 text-sm text-stone-500">Bagikan pendapat Anda tentang buku ini.</p>

        @auth
            @php $myReview = $book->reviews->firstWhere('user_id', auth()->id()); @endphp
            <div class="mt-5 rounded-xl border border-stone-200 bg-stone-50/70 p-4">
                <h3 class="text-sm font-semibold text-ink">{{ $myReview ? 'Edit Ulasan Anda' : 'Tulis Ulasan' }}</h3>
                <form method="POST" action="{{ $myReview ? route('books.reviews.update', [$book, $myReview]) : route('books.reviews.store', $book) }}" class="mt-3 space-y-3">
                    @csrf
                    @if ($myReview)
                        @method('PUT')
                    @endif
                    <div>
                        <label for="rating" class="field-label">Rating</label>
                        <select id="rating" name="rating" class="field-input max-w-xs @error('rating') border-rose-400 @enderror">
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" @selected((int) old('rating', $myReview->rating ?? 5) === $i)>{{ $i }} bintang</option>
                            @endfor
                        </select>
                        @error('rating') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="review" class="field-label">Ulasan</label>
                        <textarea id="review" name="review" rows="4" class="field-input @error('review') border-rose-400 @enderror" placeholder="Apa pendapat Anda tentang buku ini?" required>{{ old('review', $myReview->review ?? '') }}</textarea>
                        @error('review') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="submit" class="btn-primary">{{ $myReview ? 'Simpan Perubahan' : 'Kirim Review' }}</button>
                        @if ($myReview)
                            <button type="submit" form="delete-review-{{ $myReview->id }}" class="btn-secondary text-rose-600 hover:border-rose-200 hover:bg-rose-50" onclick="return confirm('Hapus ulasan Anda?')">Hapus Ulasan</button>
                        @endif
                    </div>
                </form>
                @if ($myReview)
                    <form id="delete-review-{{ $myReview->id }}" method="POST" action="{{ route('books.reviews.destroy', [$book, $myReview]) }}" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            </div>
        @else
            <div class="mt-5 rounded-xl border border-stone-200 bg-stone-50 px-4 py-4 text-sm text-stone-600">
                <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-700">Masuk</a> untuk menulis review.
            </div>
        @endauth

        <div class="mt-6 space-y-4">
            @forelse ($book->reviews as $review)
                <div class="rounded-xl border border-stone-100 p-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            @if ($review->user?->profile_photo_url)
                                <img src="{{ $review->user->profile_photo_url }}" alt="{{ $review->user->name }}" class="h-9 w-9 rounded-full object-cover">
                            @else
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">{{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}</span>
                            @endif
                            <div>
                                <a href="{{ $review->user ? route('users.show', $review->user) : '#' }}" class="text-sm font-semibold text-ink hover:text-brand-700">{{ $review->user->name ?? 'Pengguna' }}</a>
                                <p class="text-xs text-stone-400">{{ '@'.($review->user->username ?? 'user') }} · {{ $review->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1 text-amber-500" aria-label="Rating {{ $review->rating }} dari 5">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="h-4 w-4 {{ $i <= $review->rating ? 'fill-current' : 'fill-stone-200 text-stone-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                    </div>
                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-stone-600">{{ $review->review }}</p>
                </div>
            @empty
                <p class="text-sm text-stone-500">Belum ada review. Jadilah yang pertama.</p>
            @endforelse
        </div>
    </div>
@endsection
