@extends('layouts.app')

@section('title', 'Edit Book')
@section('subtitle', 'Perbarui informasi buku dalam koleksi Anda')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('books.show', $book) }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-stone-500 hover:text-brand-600">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            Kembali ke Detail Buku
        </a>

        <div class="card p-5 sm:p-8">
            <h2 class="font-display text-xl font-bold text-ink">Edit Informasi Buku</h2>
            <p class="mt-1 text-sm text-stone-500">{{ $book->title }}</p>

            <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data" class="mt-6">
                @csrf
                @method('PUT')
                @include('books._form', ['book' => $book, 'categories' => $categories])

                <div class="mt-7 flex flex-wrap items-center justify-end gap-3 border-t border-stone-100 pt-5">
                    <a href="{{ route('books.show', $book) }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
