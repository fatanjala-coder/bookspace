@extends('layouts.app')

@section('title', 'My Books')
@section('subtitle', 'Kelola dan temukan buku dalam koleksi Anda')

@section('content')
    <div class="card mb-6 p-4 sm:p-5">
        <form method="GET" action="{{ route('books.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
            <div class="sm:col-span-2 lg:col-span-5">
                <label for="q" class="field-label">Cari Buku</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Judul atau penulis..."
                        class="field-input pl-10">
                </div>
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
                <label for="status" class="field-label">Status Membaca</label>
                <select id="status" name="status" class="field-input">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Book::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 sm:col-span-2 lg:col-span-2">
                <button type="submit" class="btn-primary flex-1">Filter</button>
                @if ($search || $category || $status)
                    <a href="{{ route('books.index') }}" class="btn-secondary" title="Reset filter">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="mb-4 flex items-center justify-between text-sm text-stone-500">
        <p>
            Menampilkan <span class="font-semibold text-ink">{{ $books->total() }}</span> buku
            @if ($search || $category || $status)
                <span>sesuai filter</span>
            @endif
        </p>
        <a href="{{ route('books.create') }}" class="font-semibold text-brand-600 hover:text-brand-700 sm:hidden">+ Tambah Buku</a>
    </div>

    @if ($books->isEmpty())
        <div class="card flex flex-col items-center justify-center px-6 py-16 text-center">
            <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
            </span>
            <h3 class="mt-4 font-display text-lg font-bold text-ink">
                {{ $search || $category || $status ? 'Tidak ada buku yang cocok' : 'Belum ada buku di koleksi' }}
            </h3>
            <p class="mt-1 max-w-sm text-sm text-stone-500">
                {{ $search || $category || $status ? 'Coba ubah kata kunci atau reset filter pencarian.' : 'Mulai tambahkan buku pertama Anda untuk membangun koleksi pribadi.' }}
            </p>
            @if ($search || $category || $status)
                <a href="{{ route('books.index') }}" class="btn-secondary mt-5">Reset Filter</a>
            @else
                <a href="{{ route('books.create') }}" class="btn-primary mt-5">Tambah Buku Pertama</a>
            @endif
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($books as $book)
                @include('books._card', ['book' => $book])
            @endforeach
        </div>

        <div class="mt-8">
            {{ $books->links() }}
        </div>
    @endif
@endsection
