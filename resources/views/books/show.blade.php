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
    </div>
@endsection
