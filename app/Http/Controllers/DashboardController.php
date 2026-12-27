<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $books = auth()->user()->books();

        $totalBooks = (clone $books)->count();
        $statusCounts = (clone $books)
            ->selectRaw('reading_status, count(*) as aggregate')
            ->groupBy('reading_status')
            ->pluck('aggregate', 'reading_status');

        $unreadCount = (int) $statusCounts->get(Book::STATUS_UNREAD, 0);
        $readingCount = (int) $statusCounts->get(Book::STATUS_READING, 0);
        $finishedCount = (int) $statusCounts->get(Book::STATUS_FINISHED, 0);
        $completionRate = $totalBooks > 0 ? (int) round($finishedCount / $totalBooks * 100) : 0;

        $latestBook = (clone $books)->with('genres:id,name,slug')->latest()->first();
        $recentBooks = (clone $books)->with('genres:id,name,slug')->latest()->take(5)->get();

        $categoryStats = DB::table('genres')
            ->join('book_genre', 'genres.id', '=', 'book_genre.genre_id')
            ->join('books', 'books.id', '=', 'book_genre.book_id')
            ->where('books.user_id', auth()->id())
            ->groupBy('genres.id', 'genres.name')
            ->orderByDesc('aggregate')
            ->limit(6)
            ->selectRaw('genres.name, count(*) as aggregate')
            ->pluck('aggregate', 'genres.name');

        $start = now()->subMonths(5)->startOfMonth();
        $monthlyCounts = (clone $books)
            ->where('created_at', '>=', $start)
            ->pluck('created_at')
            ->groupBy(fn ($date) => $date->format('Y-m'))
            ->map(fn ($group) => $group->count());

        $monthlyStats = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $key = $month->format('Y-m');
            $monthlyStats->push([
                'label' => $month->translatedFormat('M'),
                'long_label' => $month->translatedFormat('M Y'),
                'count' => (int) $monthlyCounts->get($key, 0),
            ]);
        }
        $maxMonthly = max(1, $monthlyStats->max('count'));

        $circumference = 2 * M_PI * 54;
        $donutSegments = collect([
            ['key' => Book::STATUS_UNREAD, 'count' => $unreadCount, 'color' => '#94A3B8'],
            ['key' => Book::STATUS_READING, 'count' => $readingCount, 'color' => '#E8A45D'],
            ['key' => Book::STATUS_FINISHED, 'count' => $finishedCount, 'color' => '#2F6B5F'],
        ])->reduce(function (array $segments, array $item) use ($totalBooks, $circumference) {
            $length = $totalBooks > 0 ? ($item['count'] / $totalBooks) * $circumference : 0;
            $offset = collect($segments)->sum('length');
            $segments[] = [
                'key' => $item['key'],
                'label' => Book::STATUSES[$item['key']],
                'count' => $item['count'],
                'color' => $item['color'],
                'length' => $length,
                'offset' => $offset,
            ];

            return $segments;
        }, []);

        return view('dashboard.index', compact(
            'totalBooks',
            'unreadCount',
            'readingCount',
            'finishedCount',
            'completionRate',
            'latestBook',
            'recentBooks',
            'categoryStats',
            'monthlyStats',
            'maxMonthly',
            'donutSegments',
            'circumference',
        ));
    }
}
