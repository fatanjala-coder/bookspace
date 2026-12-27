<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiscoverUserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $users = User::query()
            ->select(['id', 'name', 'username', 'bio', 'profile_photo_path', 'created_at'])
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.addcslashes($search, '%_\\').'%';

                $query->where(function ($inner) use ($like) {
                    $inner->where('username', 'like', $like)
                        ->orWhere('name', 'like', $like);
                });
            })
            ->withCount([
                'books as public_books_count' => fn ($query) => $query->where('visibility', Book::VISIBILITY_PUBLIC),
                'books as finished_books_count' => fn ($query) => $query
                    ->where('visibility', Book::VISIBILITY_PUBLIC)
                    ->where('reading_status', Book::STATUS_FINISHED),
            ])
            ->orderByDesc('public_books_count')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('users.discover', compact('users', 'search'));
    }
}
