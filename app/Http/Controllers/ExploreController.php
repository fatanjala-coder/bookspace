<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExploreController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $author = trim((string) $request->query('author', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));
        $selectedGenres = $this->selectedGenres($request);

        $books = Book::public()
            ->with(['user:id,name,username,profile_photo_path', 'genres:id,name,slug'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->byTitle($search ?: null)
            ->byAuthor($author ?: null)
            ->when($selectedGenres !== [], fn ($query) => $query->hasGenres($selectedGenres))
            ->when($selectedGenres === [] && $category !== '', fn ($query) => $query->category($category))
            ->readingStatus($status ?: null)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $genres = Genre::orderBy('name')->get(['id', 'name', 'slug']);

        return view('explore.index', compact(
            'books', 'genres', 'search', 'author', 'category', 'status', 'selectedGenres'
        ));
    }

    private function selectedGenres(Request $request): array
    {
        $genres = $request->query('genres', []);

        return is_array($genres) ? array_values(array_filter(array_map('trim', $genres))) : [];
    }
}
