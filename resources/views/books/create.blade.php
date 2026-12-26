@extends('layouts.app')

@section('title', 'Add New Book')
@section('subtitle', 'Tambahkan buku baru ke koleksi pribadi Anda')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('books.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-stone-500 hover:text-brand-600">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            Kembali ke My Books
        </a>

        <div class="card p-5 sm:p-8">
            <h2 class="font-display text-xl font-bold text-ink">Informasi Buku</h2>
            <p class="mt-1 text-sm text-stone-500">Isi detail buku yang ingin Anda simpan.</p>

            <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data" class="mt-6">
                @csrf
                @include('books._form', ['book' => null, 'categories' => $categories])

                <div class="mt-7 flex flex-wrap items-center justify-end gap-3 border-t border-stone-100 pt-5">
                    <a href="{{ route('books.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        Simpan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
