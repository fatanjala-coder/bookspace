<?php

namespace App\Http\Controllers;

use App\Models\Book;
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

        $books = Book::public()
            ->with('user:id,name,username,profile_photo_path')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->byTitle($search ?: null)
            ->byAuthor($author ?: null)
            ->category($category ?: null)
            ->readingStatus($status ?: null)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Book::public()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('explore.index', compact(
            'books', 'categories', 'search', 'author', 'category', 'status'
        ));
    }
}
