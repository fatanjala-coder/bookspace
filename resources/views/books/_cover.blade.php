@php
    $sizeClasses = match ($size ?? 'md') {
        'sm' => 'h-20 w-14 rounded-lg',
        'lg' => 'h-64 w-44 sm:h-72 sm:w-48 rounded-xl',
        default => 'h-44 w-32 rounded-xl',
    };
@endphp

@if ($book->cover_url)
    <img src="{{ $book->cover_url }}" alt="Cover {{ $book->title }}"
        class="{{ $sizeClasses }} shrink-0 object-cover shadow-soft ring-1 ring-ink/5">
@else
    <div class="{{ $sizeClasses }} relative flex shrink-0 flex-col items-center justify-center overflow-hidden bg-gradient-to-br from-brand-100 via-brand-50 to-warm-50 shadow-soft ring-1 ring-brand-100">
        <div class="absolute inset-y-0 left-0 w-1.5 bg-brand-600/70"></div>
        <svg class="h-7 w-7 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
        </svg>
        <span class="mt-2 line-clamp-2 max-w-[85%] px-1 text-center font-display text-[11px] font-bold leading-tight text-brand-800">
            {{ \Illuminate\Support\Str::limit($book->title, 28) }}
        </span>
    </div>
@endif
