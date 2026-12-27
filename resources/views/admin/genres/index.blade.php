@extends('layouts.app')

@section('title', 'Kelola Genre')
@section('subtitle', 'Kelola katalog genre bersama untuk seluruh koleksi Bookspace')

@section('content')
    <div class="card mb-6 p-5 sm:p-6">
        <h2 class="font-display text-lg font-bold text-ink">Tambah Genre Baru</h2>
        <p class="mt-1 text-sm text-stone-500">Nama genre yang sama (tanpa memperhatikan huruf besar/kecil) tidak dapat diduplikasi.</p>
        <form method="POST" action="{{ route('admin.genres.store') }}" class="mt-4 flex flex-col gap-2 sm:flex-row">
            @csrf
            <input name="name" type="text" value="{{ old('name') }}" maxlength="100" required
                placeholder="Contoh: Science Fiction" class="field-input flex-1 @error('name') border-rose-400 @enderror">
            <button type="submit" class="btn-primary shrink-0">Tambah Genre</button>
        </form>
        @error('name') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="card overflow-hidden">
        <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4">
            <h2 class="font-display text-base font-bold text-ink">Daftar Genre</h2>
            <span class="text-xs text-stone-500">{{ $genres->total() }} genre</span>
        </div>

        @if ($genres->isEmpty())
            <p class="px-5 py-10 text-center text-sm text-stone-500">Belum ada genre.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50 text-xs font-semibold uppercase tracking-wide text-stone-500">
                        <tr>
                            <th class="px-5 py-3">Nama Genre</th>
                            <th class="px-5 py-3">Slug</th>
                            <th class="px-5 py-3">Total Buku</th>
                            <th class="px-5 py-3">Buku Public</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($genres as $genre)
                            <tr>
                                <td class="px-5 py-3 font-semibold text-ink">{{ $genre->name }}</td>
                                <td class="px-5 py-3 text-xs text-stone-500">{{ $genre->slug }}</td>
                                <td class="px-5 py-3 text-stone-600">{{ $genre->total_books }}</td>
                                <td class="px-5 py-3 text-stone-600">{{ $genre->public_books }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <form method="POST" action="{{ route('admin.genres.update', $genre) }}" class="flex items-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input name="name" type="text" value="{{ $genre->name }}" maxlength="100" required
                                                class="field-input w-40 py-1.5 text-xs">
                                            <button type="submit" class="btn-secondary px-3 py-1.5 text-xs">Simpan</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.genres.destroy', $genre) }}"
                                            data-confirm="Hapus genre {{ $genre->name }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger px-3 py-1.5 text-xs">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4">{{ $genres->links() }}</div>
        @endif
    </div>
@endsection
