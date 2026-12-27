<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookReview;
use App\Models\Genre;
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
            ->with('genres:id,name,slug')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->latest()
            ->take(6)
            ->get();

        $reviews = BookReview::query()
            ->where('user_id', $user->id)
            ->whereHas('book', fn ($query) => $query->where('visibility', Book::VISIBILITY_PUBLIC))
            ->with(['book:id,title,author,reading_status,visibility,user_id'])
            ->latest()
            ->take(5)
            ->get();

        $activities = $user->publicBooks()
            ->select(['id', 'user_id', 'title', 'reading_status', 'updated_at'])
            ->latest('updated_at')
            ->take(6)
            ->get();

        return view('users.public', [
            'profileUser' => $user,
            'books' => $books,
            'reviews' => $reviews,
            'activities' => $activities,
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
        $selectedGenres = $this->selectedGenres($request);

        $books = $user->publicBooks()
            ->with('genres:id,name,slug')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->search($search ?: null)
            ->when($selectedGenres !== [], fn ($query) => $query->hasGenres($selectedGenres))
            ->when($selectedGenres === [] && $category !== '', fn ($query) => $query->category($category))
            ->readingStatus($status ?: null)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $genres = Genre::orderBy('name')->get(['id', 'name', 'slug']);

        return view('users.bookshelf', [
            'profileUser' => $user,
            'books' => $books,
            'genres' => $genres,
            'selectedGenres' => $selectedGenres,
            'search' => $search,
            'category' => $category,
            'status' => $status,
        ]);
    }

    public function __invoke(User $user): View
    {
        return $this->show($user);
    }

    private function selectedGenres(Request $request): array
    {
        $genres = $request->query('genres', []);

        return is_array($genres) ? array_values(array_filter(array_map('trim', $genres))) : [];
    }
}
