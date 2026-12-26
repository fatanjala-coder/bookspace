<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $query = auth()->user()->books()->latest();

        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        $query->search($search ?: null)
            ->category($category ?: null)
            ->readingStatus($status ?: null);

        $books = $query->paginate(12)->withQueryString();

        $categories = auth()->user()->books()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('books.index', compact('books', 'categories', 'search', 'category', 'status'));
    }

    public function create(): View
    {
        $categories = $this->suggestedCategories();

        return view('books.create', compact('categories'));
    }

    public function store(StoreBookRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['cover', 'remove_cover']);
        $data['user_id'] = auth()->id();

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        $book = Book::create($data);

        return redirect()->route('books.show', $book)
            ->with('success', 'Buku berhasil ditambahkan ke koleksi Anda.');
    }

    public function show(Book $book): View
    {
        $this->authorize('view', $book);

        return view('books.show', compact('book'));
    }

    public function edit(Book $book): View
    {
        $this->authorize('update', $book);

        $categories = $this->suggestedCategories();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $this->authorize('update', $book);

        $data = $request->safe()->except(['cover', 'remove_cover']);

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

    private function suggestedCategories(): array
    {
        return auth()->user()->books()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();
    }
}
