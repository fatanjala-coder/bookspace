<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="field-label">Judul Buku <span class="text-rose-500">*</span></label>
        <input id="title" name="title" type="text" value="{{ old('title', $book->title ?? '') }}" required maxlength="255"
            placeholder="Contoh: Laskar Pelangi" class="field-input @error('title') border-rose-400 @enderror">
        @error('title') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="author" class="field-label">Penulis <span class="text-rose-500">*</span></label>
        <input id="author" name="author" type="text" value="{{ old('author', $book->author ?? '') }}" required maxlength="255"
            placeholder="Nama penulis" class="field-input @error('author') border-rose-400 @enderror">
        @error('author') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="publisher" class="field-label">Penerbit <span class="text-rose-500">*</span></label>
        <input id="publisher" name="publisher" type="text" value="{{ old('publisher', $book->publisher ?? '') }}" required maxlength="255"
            placeholder="Nama penerbit" class="field-input @error('publisher') border-rose-400 @enderror">
        @error('publisher') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="publication_year" class="field-label">Tahun Terbit <span class="text-rose-500">*</span></label>
        <input id="publication_year" name="publication_year" type="number" min="1000" max="{{ date('Y') + 1 }}"
            value="{{ old('publication_year', $book->publication_year ?? '') }}" required
            placeholder="2024" class="field-input @error('publication_year') border-rose-400 @enderror">
        @error('publication_year') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="isbn" class="field-label">ISBN <span class="font-normal text-stone-400">(opsional)</span></label>
        <input id="isbn" name="isbn" type="text" value="{{ old('isbn', $book->isbn ?? '') }}" maxlength="20"
            placeholder="978-xxx-xx-xxxx-x" class="field-input @error('isbn') border-rose-400 @enderror">
        @error('isbn') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category" class="field-label">Kategori / Genre <span class="text-rose-500">*</span></label>
        <input id="category" name="category" type="text" list="category-suggestions"
            value="{{ old('category', $book->category ?? '') }}" required maxlength="100"
            placeholder="Fiksi, Teknologi, Sejarah..." class="field-input @error('category') border-rose-400 @enderror">
        <datalist id="category-suggestions">
            @foreach ($categories ?? [] as $cat)
                <option value="{{ $cat }}"></option>
            @endforeach
            <option value="Fiksi"></option>
            <option value="Novel"></option>
            <option value="Sejarah"></option>
            <option value="Pengembangan Diri"></option>
            <option value="Teknologi"></option>
            <option value="Filsafat"></option>
            <option value="Biografi"></option>
        </datalist>
        @error('category') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="reading_status" class="field-label">Status Membaca <span class="text-rose-500">*</span></label>
        <select id="reading_status" name="reading_status" required class="field-input @error('reading_status') border-rose-400 @enderror">
            @foreach (\App\Models\Book::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(old('reading_status', $book->reading_status ?? \App\Models\Book::STATUS_UNREAD) === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('reading_status') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="visibility" class="field-label">Visibilitas <span class="text-rose-500">*</span></label>
        <select id="visibility" name="visibility" required class="field-input @error('visibility') border-rose-400 @enderror">
            <option value="private" @selected(old('visibility', $book->visibility ?? \App\Models\Book::VISIBILITY_PRIVATE) === 'private')>Private — hanya Anda</option>
            <option value="public" @selected(old('visibility', $book->visibility ?? \App\Models\Book::VISIBILITY_PRIVATE) === 'public')>Public — tampil di profil & Explore</option>
        </select>
        <p class="mt-1.5 text-xs text-stone-400">Default: Private. Buku public bisa dilihat pengguna lain.</p>
        @error('visibility') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="field-label">Deskripsi Buku <span class="font-normal text-stone-400">(opsional)</span></label>
        <textarea id="description" name="description" rows="4" maxlength="5000"
            placeholder="Ringkasan singkat atau catatan tentang buku ini..."
            class="field-input @error('description') border-rose-400 @enderror">{{ old('description', $book->description ?? '') }}</textarea>
        @error('description') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="cover" class="field-label">Cover Buku <span class="font-normal text-stone-400">(opsional, JPG/PNG/WebP, maks. 2 MB)</span></label>
        <div class="flex flex-col gap-4 rounded-2xl border border-dashed border-stone-300 bg-stone-50/60 p-4 sm:flex-row sm:items-center">
            <div class="flex h-32 w-24 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white ring-1 ring-stone-200">
                <img id="cover-preview" src="{{ isset($book) && $book->cover_url ? $book->cover_url : '#' }}"
                    alt="Pratinjau cover" class="h-full w-full object-cover {{ isset($book) && $book->cover_url ? '' : 'hidden' }}">
                <span id="cover-placeholder" class="text-center text-[11px] text-stone-400 {{ isset($book) && $book->cover_url ? 'hidden' : '' }}">
                    <svg class="mx-auto h-6 w-6 text-stone-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z"/></svg>
                    <span class="mt-1 block">Tanpa cover</span>
                </span>
            </div>
            <div class="flex-1 space-y-2">
                <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp" data-cover-input
                    class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                <p class="text-xs text-stone-400">Pilih gambar untuk mengunggah cover baru.</p>
                @error('cover') <p class="field-error">{{ $message }}</p> @enderror

                @isset($book)
                    @if ($book->cover_path)
                        <label class="inline-flex items-center gap-2 pt-1 text-xs font-medium text-rose-600">
                            <input type="checkbox" name="remove_cover" value="1" class="h-4 w-4 rounded border-stone-300 text-rose-600 focus:ring-rose-500">
                            Hapus cover yang sudah ada
                        </label>
                    @endif
                @endisset
            </div>
        </div>
    </div>
</div>
