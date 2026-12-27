<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenreRequest;
use App\Models\Genre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class GenreController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-genres');

        $genres = Genre::withCount([
            'books as total_books',
            'books as public_books' => fn ($query) => $query->public(),
        ])->orderBy('name')->paginate(20);

        return view('admin.genres.index', compact('genres'));
    }

    public function store(GenreRequest $request): RedirectResponse
    {
        $name = Genre::normalizeName((string) $request->validated('name'));

        Genre::create([
            'name' => $name,
            'slug' => Genre::slugFor($name),
        ]);

        return redirect()->route('admin.genres.index')
            ->with('success', 'Genre berhasil ditambahkan.');
    }

    public function update(GenreRequest $request, Genre $genre): RedirectResponse
    {
        $name = Genre::normalizeName((string) $request->validated('name'));

        $genre->update([
            'name' => $name,
            'slug' => Genre::slugFor($name),
        ]);

        return redirect()->route('admin.genres.index')
            ->with('success', 'Genre berhasil diperbarui.');
    }

    public function destroy(Genre $genre): RedirectResponse
    {
        Gate::authorize('manage-genres');

        if ($genre->books()->exists()) {
            return redirect()->route('admin.genres.index')
                ->with('error', 'Genre masih digunakan oleh buku dan tidak dapat dihapus.');
        }

        $genre->delete();

        return redirect()->route('admin.genres.index')
            ->with('success', 'Genre berhasil dihapus.');
    }
}
