@extends('layouts.app')

@section('title', 'Book Detail')
@section('subtitle', 'Detail buku dalam koleksi Anda')

@section('content')
    <a href="{{ route('books.index') }}" class="mb-5 inline-flex items-center gap-1.5 text-sm font-medium text-stone-500 hover:text-brand-600">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
        Kembali ke My Books
    </a>

    <div class="card overflow-hidden">
        <div class="flex flex-col gap-6 p-5 sm:flex-row sm:p-8 lg:gap-10">
            @include('books._cover', ['book' => $book, 'size' => 'lg'])

            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="status-badge {{ \App\Models\Book::STATUS_BADGES[$book->reading_status] ?? '' }}">
                        {{ $book->status_label }}
                    </span>
                    <span class="rounded-full bg-stone-100 px-2.5 py-1 text-xs font-medium text-stone-600">{{ $book->category }}</span>
                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $book->isPublic ? 'bg-brand-50 text-brand-700 ring-1 ring-brand-100' : 'bg-stone-100 text-stone-600' }}">
                        {{ $book->isPublic ? 'Public' : 'Private' }}
                    </span>
                </div>

                <h2 class="mt-4 font-display text-2xl font-bold leading-tight text-ink sm:text-3xl">{{ $book->title }}</h2>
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
                        <dt class="text-xs font-medium uppercase tracking-wide text-stone-400">ISBN</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $book->isbn ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-stone-400">Kategori</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $book->category }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-stone-400">Ditambahkan</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $book->created_at->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-stone-400">Terakhir Diubah</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $book->updated_at->translatedFormat('d F Y') }}</dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-stone-400">Deskripsi</h3>
                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-stone-600">
                        {{ $book->description ?: 'Belum ada deskripsi untuk buku ini.' }}
                    </p>
                </div>

                <!-- Quick status update -->
                <form method="POST" action="{{ route('books.status', $book) }}" class="mt-7 flex flex-wrap items-center gap-3 rounded-xl bg-stone-50 p-3.5">
                    @csrf
                    @method('PATCH')
                    <label for="reading_status" class="text-xs font-semibold text-stone-600">Ubah Status Membaca:</label>
                    <select id="reading_status" name="reading_status" data-auto-submit
                        class="rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-ink focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                        @foreach (\App\Models\Book::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($book->reading_status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="text-xs font-semibold text-brand-600 hover:text-brand-700">Simpan</button>
                    @error('reading_status') <p class="field-error">{{ $message }}</p> @enderror
                </form>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="{{ route('books.edit', $book) }}" class="btn-secondary">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/></svg>
                        Edit Buku
                    </a>
                    @if ($book->isPublic && auth()->user()->username)
                        <a href="{{ route('books.show', $book) }}" class="btn-secondary">Lihat Halaman Publik</a>
                    @endif
                    <form method="POST" action="{{ route('books.destroy', $book) }}"
                        data-confirm="Buku &quot;{{ $book->title }}&quot; akan dihapus permanen dari koleksi Anda. Tindakan ini tidak dapat dibatalkan."
                        data-confirm-title="Hapus Buku?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-secondary text-rose-600 hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79"/></svg>
                            Hapus Buku
                        </button>
                    </form>
                </div>
            </div>
        </div>

        @php
            $avgRating = $book->reviews_avg_rating ? number_format((float) $book->reviews_avg_rating, 1) : null;
        @endphp
        <div class="mt-6 card p-5 sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="font-display text-lg font-bold text-ink">Review & Rating</h3>
                    <p class="mt-1 text-sm text-stone-500">Ulasan untuk buku ini (terlihat publik jika buku public).</p>
                </div>
                <div class="text-sm text-stone-600">
                    <span class="font-semibold text-ink">{{ $book->reviews_count }}</span> ulasan
                    @if ($avgRating)
                        <span class="mx-1 text-stone-300">•</span>
                        <span class="font-semibold text-amber-600">★ {{ $avgRating }}</span>
                    @endif
                </div>
            </div>

            @if ($book->reviews->isEmpty())
                <p class="mt-4 text-sm text-stone-500">Belum ada review untuk buku ini.</p>
            @else
                <div class="mt-5 space-y-4">
                    @foreach ($book->reviews as $review)
                        <div class="rounded-xl border border-stone-100 bg-stone-50/60 p-4">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    @if ($review->user?->profile_photo_url)
                                        <img src="{{ $review->user->profile_photo_url }}" alt="{{ $review->user->name }}" class="h-9 w-9 rounded-full object-cover">
                                    @else
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">{{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}</span>
                                    @endif
                                    <div>
                                        <p class="text-sm font-semibold text-ink">{{ $review->user->name ?? 'Pengguna' }}</p>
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
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
