<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicProfileController extends Controller
{
    public function show(User $user): View
    {
        $stats = $user->publicBooks()
            ->selectRaw('count(*) as total')
            ->selectRaw("sum(case when reading_status = 'finished' then 1 else 0 end) as read_count")
            ->selectRaw("sum(case when reading_status = 'reading' then 1 else 0 end) as reading_count")
            ->first();

        $books = $user->publicBooks()
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->latest()
            ->take(6)
            ->get();

        return view('users.public', [
            'profileUser' => $user,
            'books' => $books,
            'totalBooks' => (int) ($stats->total ?? 0),
            'readCount' => (int) ($stats->read_count ?? 0),
            'readingCount' => (int) ($stats->reading_count ?? 0),
        ]);
    }

    public function bookshelf(Request $request, User $user): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        $books = $user->publicBooks()
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->search($search ?: null)
            ->category($category ?: null)
            ->readingStatus($status ?: null)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = $user->publicBooks()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('users.bookshelf', [
            'profileUser' => $user,
            'books' => $books,
            'categories' => $categories,
            'search' => $search,
            'category' => $category,
            'status' => $status,
        ]);
    }

    public function __invoke(User $user): View
    {
        return $this->show($user);
    }
}
