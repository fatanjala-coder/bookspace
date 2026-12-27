<a href="{{ route('books.show', $book) }}"
    class="card group flex flex-col p-4 transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-card">
    <div class="flex gap-4">
        @include('books._cover', ['book' => $book, 'size' => 'md'])
        <div class="flex min-w-0 flex-1 flex-col">
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="status-badge w-fit {{ \App\Models\Book::STATUS_BADGES[$book->reading_status] ?? '' }}">
                    {{ $book->status_label }}
                </span>
                @if (($book->visibility ?? 'private') === 'public')
                    <span class="rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-semibold text-brand-700 ring-1 ring-brand-100">Public</span>
                @endif
            </div>
            <h3 class="mt-2.5 line-clamp-2 font-display text-base font-bold leading-snug text-ink group-hover:text-brand-700">
                {{ $book->title }}
            </h3>
            <p class="mt-1 line-clamp-1 text-sm text-stone-500">{{ $book->author }}</p>
            <div class="mt-auto pt-3">
                @include('genres._badges', ['book' => $book, 'limit' => 3, 'linked' => false])
            </div>
        </div>
    </div>
    @if ($book->description)
        <p class="mt-3 line-clamp-2 border-t border-stone-100 pt-3 text-xs leading-relaxed text-stone-500">
            {{ $book->description }}
        </p>
    @endif
</a>
