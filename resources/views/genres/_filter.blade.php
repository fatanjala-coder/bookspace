@php
    $selected = $selectedGenres ?? [];
@endphp
<div>
    <div class="flex flex-wrap items-center justify-between gap-2">
        <label class="field-label mb-0">Genre <span class="font-normal text-stone-400">(bisa pilih beberapa)</span></label>
        <span data-genre-filter-count class="text-xs font-semibold text-brand-700">{{ count($selected) }} dipilih</span>
    </div>
    <div class="mt-2 flex max-h-36 flex-wrap gap-1.5 overflow-y-auto rounded-xl border border-stone-200 bg-stone-50/60 p-2.5"
        data-genre-filter>
        @foreach (($genres ?? []) as $genre)
            @php
                $value = is_array($genre) ? ($genre['slug'] ?? $genre['name']) : $genre->slug;
                $label = is_array($genre) ? ($genre['name'] ?? $genre['slug']) : $genre->name;
            @endphp
            <label class="cursor-pointer">
                <input type="checkbox" name="genres[]" value="{{ $value }}" class="sr-only" data-genre-filter-checkbox
                    @checked(in_array($value, $selected, true))>
                <span class="genre-chip px-2.5 py-1 text-[11px]">{{ $label }}</span>
            </label>
        @endforeach
    </div>
    <p class="mt-1.5 text-[11px] text-stone-400">Buku yang cocok dengan salah satu genre terpilih akan ditampilkan.</p>
</div>
