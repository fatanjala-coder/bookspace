@php
    $selected = old('genres', $selectedGenres ?? []);
    $options = $genres ?? [];
@endphp
<div data-genre-selector class="space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <p class="text-xs text-stone-500">Pilih satu atau lebih genre untuk buku ini.</p>
        <span data-genre-count class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700">0 genre dipilih</span>
    </div>

    <div data-genre-selected class="flex flex-wrap gap-2 empty:hidden"></div>

    <div data-genre-options class="flex max-h-52 flex-wrap gap-2 overflow-y-auto rounded-xl border border-stone-200 bg-stone-50/60 p-3">
        @foreach ($options as $option)
            @php $name = is_array($option) ? $option['name'] : $option->name; @endphp
            <label class="cursor-pointer">
                <input type="checkbox" name="genres[]" value="{{ $name }}" class="sr-only" data-genre-checkbox
                    @checked(in_array($name, $selected, true))>
                <span class="genre-chip">{{ $name }}</span>
            </label>
        @endforeach
    </div>

    <div class="flex gap-2">
        <input type="text" data-genre-new maxlength="100" placeholder="Tambah genre baru..."
            class="field-input flex-1">
        <button type="button" data-genre-add class="btn-secondary shrink-0">Tambah</button>
    </div>

    @error('genres') <p class="field-error">{{ $message }}</p> @enderror
    @error('genres.*') <p class="field-error">{{ $message }}</p> @enderror
</div>
