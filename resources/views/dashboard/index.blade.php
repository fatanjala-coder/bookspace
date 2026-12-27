@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan koleksi buku Anda')

@section('content')
    <div class="mb-7 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm text-stone-500">Halo, <span class="font-semibold text-ink">{{ explode(' ', auth()->user()->name)[0] }}</span> 👋</p>
            <h2 class="mt-1 font-display text-2xl font-bold text-ink sm:text-3xl">Ruang Baca Anda</h2>
        </div>
        <a href="{{ route('books.index') }}" class="btn-secondary w-fit">
            Lihat Semua Buku
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
        </a>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <div class="card p-4 sm:p-5">
            <div class="flex items-start justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                </span>
                <span class="rounded-full bg-brand-50 px-2 py-0.5 text-[11px] font-semibold text-brand-700">Total</span>
            </div>
            <p class="mt-4 font-display text-3xl font-bold text-ink">{{ $totalBooks }}</p>
            <p class="mt-1 text-xs font-medium text-stone-500 sm:text-sm">Total Seluruh Buku</p>
        </div>

        <div class="card p-4 sm:p-5">
            <div class="flex items-start justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.75V16.5L12 14.25 7.5 16.5V3.75m9 0H18A2.25 2.25 0 0 1 20.25 6v12A2.25 2.25 0 0 1 18 20.25H6A2.25 2.25 0 0 1 3.75 18V6A2.25 2.25 0 0 1 6 3.75h1.5m9 0h-9"/></svg>
                </span>
                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">Belum</span>
            </div>
            <p class="mt-4 font-display text-3xl font-bold text-ink">{{ $unreadCount }}</p>
            <p class="mt-1 text-xs font-medium text-stone-500 sm:text-sm">Belum Dibaca</p>
        </div>

        <div class="card p-4 sm:p-5">
            <div class="flex items-start justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                </span>
                <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700">Proses</span>
            </div>
            <p class="mt-4 font-display text-3xl font-bold text-ink">{{ $readingCount }}</p>
            <p class="mt-1 text-xs font-medium text-stone-500 sm:text-sm">Sedang Dibaca</p>
        </div>

        <div class="card p-4 sm:p-5">
            <div class="flex items-start justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                </span>
                <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">{{ $completionRate }}%</span>
            </div>
            <p class="mt-4 font-display text-3xl font-bold text-ink">{{ $finishedCount }}</p>
            <p class="mt-1 text-xs font-medium text-stone-500 sm:text-sm">Selesai Dibaca</p>
        </div>
    </div>

    <!-- Visualizations -->
    <div class="mt-6 grid gap-4 lg:grid-cols-3">
        <!-- Status Donut -->
        <div class="card p-5 sm:p-6">
            <h3 class="font-display text-base font-bold text-ink">Distribusi Status</h3>
            <p class="mt-0.5 text-xs text-stone-500">Komposisi progres membaca</p>
            <div class="mt-5 flex items-center gap-6">
                <div class="relative h-36 w-36 shrink-0">
                    <svg class="h-36 w-36 -rotate-90" viewBox="0 0 140 140">
                        <circle cx="70" cy="70" r="54" fill="none" stroke="#F1EFEA" stroke-width="16"/>
                        @foreach ($donutSegments as $segment)
                            @if ($segment['length'] > 0)
                                <circle cx="70" cy="70" r="54" fill="none" stroke="{{ $segment['color'] }}" stroke-width="16"
                                    stroke-dasharray="{{ $segment['length'] }} {{ $circumference - $segment['length'] }}"
                                    stroke-dashoffset="{{ -$segment['offset'] }}"/>
                            @endif
                        @endforeach
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="font-display text-2xl font-bold text-ink">{{ $completionRate }}%</span>
                        <span class="text-[10px] font-medium uppercase tracking-wide text-stone-400">Selesai</span>
                    </div>
                </div>
                <ul class="flex-1 space-y-2.5 text-xs">
                    @foreach ($donutSegments as $segment)
                        <li class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2 text-stone-600">
                                <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $segment['color'] }}"></span>
                                {{ $segment['label'] }}
                            </span>
                            <span class="font-semibold text-ink">{{ $segment['count'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Monthly bar chart -->
        <div class="card p-5 sm:p-6">
            <h3 class="font-display text-base font-bold text-ink">Buku Ditambahkan</h3>
            <p class="mt-0.5 text-xs text-stone-500">6 bulan terakhir</p>
            <div class="mt-6 flex h-36 items-end justify-between gap-2">
                @foreach ($monthlyStats as $item)
                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-[11px] font-semibold text-stone-500">{{ $item['count'] ?: '' }}</span>
                        <div class="w-full max-w-8 rounded-t-lg bg-brand-500/85 transition hover:bg-brand-600"
                            style="height: {{ max(4, ($item['count'] / $maxMonthly) * 100) }}%"
                            title="{{ $item['long_label'] }}: {{ $item['count'] }} buku"></div>
                        <span class="text-[10px] font-medium text-stone-400">{{ $item['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Categories -->
        <div class="card p-5 sm:p-6">
            <h3 class="font-display text-base font-bold text-ink">Genre Favorit</h3>
            <p class="mt-0.5 text-xs text-stone-500">Genre terbanyak di koleksi</p>
            @if ($categoryStats->isEmpty())
                <p class="mt-8 text-center text-sm text-stone-400">Belum ada genre.</p>
            @else
                <div class="mt-5 space-y-3">
                    @foreach ($categoryStats as $name => $count)
                        <div>
                            <div class="flex justify-between text-xs">
                                <span class="font-medium text-stone-700">{{ $name }}</span>
                                <span class="font-semibold text-stone-500">{{ $count }}</span>
                            </div>
                            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-stone-100">
                                <div class="h-full rounded-full bg-warm-400" style="width: {{ $totalBooks ? round($count / $totalBooks * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Latest Added + Recent Books -->
    <div class="mt-6 grid gap-4 lg:grid-cols-5">
        <div class="card flex flex-col p-5 sm:p-6 lg:col-span-2">
            <div class="flex items-center justify-between">
                <h3 class="font-display text-base font-bold text-ink">Terakhir Ditambahkan</h3>
                <span class="rounded-full bg-warm-50 px-2.5 py-1 text-[11px] font-semibold text-warm-600">Baru</span>
            </div>

            @if ($latestBook)
                <div class="mt-5 flex flex-1 flex-col items-center text-center sm:flex-row sm:items-start sm:text-left">
                    @include('books._cover', ['book' => $latestBook, 'size' => 'md'])
                    <div class="mt-4 flex flex-1 flex-col sm:ml-4 sm:mt-0">
                        <span class="status-badge w-fit {{ \App\Models\Book::STATUS_BADGES[$latestBook->reading_status] ?? '' }}">
                            {{ $latestBook->status_label }}
                        </span>
                        <h4 class="mt-2.5 font-display text-lg font-bold text-ink">{{ $latestBook->title }}</h4>
                        <p class="text-sm text-stone-500">{{ $latestBook->author }}</p>
                        <p class="mt-2 text-xs text-stone-400">{{ $latestBook->publisher }} &middot; {{ $latestBook->publication_year }}</p>
                        <p class="mt-2 text-xs text-stone-400">Ditambahkan {{ $latestBook->created_at->translatedFormat('d F Y') }}</p>
                        <a href="{{ route('books.show', $latestBook) }}" class="btn-primary mt-auto w-fit pt-2 pb-2 text-xs">Lihat Detail</a>
                    </div>
                </div>
            @else
                <div class="flex flex-1 flex-col items-center justify-center py-10 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    </span>
                    <p class="mt-3 text-sm font-medium text-stone-600">Koleksi masih kosong</p>
                    <p class="mt-1 text-xs text-stone-400">Tambahkan buku pertama Anda sekarang.</p>
                    <a href="{{ route('books.create') }}" class="btn-primary mt-4 text-xs">Tambah Buku</a>
                </div>
            @endif
        </div>

        <div class="card p-5 sm:p-6 lg:col-span-3">
            <div class="flex items-center justify-between">
                <h3 class="font-display text-base font-bold text-ink">Koleksi Terbaru</h3>
                <a href="{{ route('books.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">Semua &rarr;</a>
            </div>

            @if ($recentBooks->isEmpty())
                <p class="py-12 text-center text-sm text-stone-400">Belum ada buku yang ditambahkan.</p>
            @else
                <ul class="mt-4 divide-y divide-stone-100">
                    @foreach ($recentBooks as $book)
                        <li>
                            <a href="{{ route('books.show', $book) }}" class="flex items-center gap-3 py-3 transition hover:bg-stone-50/70 sm:px-2 sm:rounded-xl">
                                @include('books._cover', ['book' => $book, 'size' => 'sm'])
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-ink">{{ $book->title }}</p>
                                    <p class="truncate text-xs text-stone-500">{{ $book->author }} &middot; {{ $book->genres->pluck('name')->join(', ') ?: $book->category }}</p>
                                    <p class="mt-0.5 text-[11px] text-stone-400">{{ $book->created_at->translatedFormat('d M Y') }}</p>
                                </div>
                                <span class="status-badge hidden sm:inline-flex {{ \App\Models\Book::STATUS_BADGES[$book->reading_status] ?? '' }}">
                                    {{ $book->status_label }}
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
