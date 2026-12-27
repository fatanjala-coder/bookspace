@php
    $bookGenres = $book->genres ?? collect();
    $max = $limit ?? 3;
    $linked = $linked ?? true;
@endphp
@if ($bookGenres->isNotEmpty())
    <div class="flex flex-wrap gap-1">
        @foreach ($bookGenres->take($max) as $genre)
            @if ($linked)
                <a href="{{ route('explore', ['genres' => [$genre->slug]]) }}" class="genre-badge">{{ $genre->name }}</a>
            @else
                <span class="genre-badge">{{ $genre->name }}</span>
            @endif
        @endforeach
        @if ($bookGenres->count() > $max)
            <span class="genre-badge" title="{{ $bookGenres->pluck('name')->join(', ') }}">+{{ $bookGenres->count() - $max }}</span>
        @endif
    </div>
@elseif (! empty($book->category))
    <span class="genre-badge">{{ $book->category }}</span>
@endif
