<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $selectedGenres = $this->selectedGenres($request);
        $status = trim((string) $request->query('status', ''));

        $books = auth()->user()->books()
            ->with('genres:id,name,slug')
            ->latest()
            ->search($search ?: null)
            ->when($selectedGenres !== [], fn ($query) => $query->hasGenres($selectedGenres))
            ->when($selectedGenres === [] && $category !== '', fn ($query) => $query->category($category))
            ->readingStatus($status ?: null)
            ->paginate(12)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
            'genres' => Genre::orderBy('name')->get(['id', 'name', 'slug']),
            'selectedGenres' => $selectedGenres,
            'search' => $search,
            'category' => $category,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('books.create', [
            'genres' => Genre::options(),
            'selectedGenres' => [],
        ]);
    }

    public function store(StoreBookRequest $request): RedirectResponse
    {
        $submittedGenres = $this->submittedGenres($request);
        $data = $request->safe()->except(['cover', 'remove_cover', 'genres']);
        $data['user_id'] = auth()->id();
        $data['visibility'] = $data['visibility'] ?? Book::VISIBILITY_PRIVATE;
        $data['category'] = $data['category'] ?? (Genre::resolveNames($submittedGenres)[0] ?? '');

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        $book = Book::create($data);
        $book->syncGenres($submittedGenres);

        return redirect()->route('books.show', $book)
            ->with('success', 'Buku berhasil ditambahkan ke koleksi Anda.');
    }

    public function show(Book $book): View|RedirectResponse
    {
        if (! auth()->check() && ! $book->isPublic) {
            return redirect()->route('login');
        }

        $this->authorize('view', $book);

        $book->load([
            'user:id,name,username,bio,profile_photo_path',
            'genres:id,name,slug',
            'reviews' => fn ($query) => $query->latest()->with('user:id,name,username,profile_photo_path'),
        ])->loadCount('reviews')->loadAvg('reviews', 'rating');

        return view($book->user_id === auth()->id() ? 'books.show' : 'books.public', compact('book'));
    }

    public function edit(Book $book): View
    {
        $this->authorize('update', $book);
        $book->load('genres:id,name,slug');

        return view('books.edit', [
            'book' => $book,
            'genres' => Genre::options(),
            'selectedGenres' => $book->genres->pluck('name')->all(),
        ]);
    }

    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $this->authorize('update', $book);

        $submittedGenres = $this->submittedGenres($request);
        $data = $request->safe()->except(['cover', 'remove_cover', 'genres']);
        $data['visibility'] = $data['visibility'] ?? $book->visibility;
        $data['category'] = $data['category'] ?? (Genre::resolveNames($submittedGenres)[0] ?? $book->category);

        if ($request->boolean('remove_cover') && $book->cover_path) {
            Storage::disk('public')->delete($book->cover_path);
            $data['cover_path'] = null;
        }

        if ($request->hasFile('cover')) {
            if ($book->cover_path) {
                Storage::disk('public')->delete($book->cover_path);
            }
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($data);
        $book->syncGenres($submittedGenres);

        return redirect()->route('books.show', $book)
            ->with('success', 'Informasi buku berhasil diperbarui.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $this->authorize('delete', $book);

        if ($book->cover_path) {
            Storage::disk('public')->delete($book->cover_path);
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus dari koleksi.');
    }

    public function updateStatus(Request $request, Book $book): RedirectResponse
    {
        $this->authorize('update', $book);

        $validated = $request->validate([
            'reading_status' => ['required', Rule::in(array_keys(Book::STATUSES))],
        ]);

        $book->update($validated);

        return back()->with('success', 'Status membaca berhasil diperbarui.');
    }

    private function submittedGenres(Request $request): array
    {
        $genres = $request->input('genres');

        if (is_array($genres) && $genres !== []) {
            return $genres;
        }

        $category = trim((string) $request->input('category', ''));

        return $category !== '' ? [$category] : [];
    }

    private function selectedGenres(Request $request): array
    {
        $genres = $request->query('genres', []);

        return is_array($genres) ? array_values(array_filter(array_map('trim', $genres))) : [];
    }
}
