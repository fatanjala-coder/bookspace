<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookReviewRequest;
use App\Http\Requests\UpdateBookReviewRequest;
use App\Models\Book;
use App\Models\BookReview;
use Illuminate\Http\RedirectResponse;

class BookReviewController extends Controller
{
    public function store(StoreBookReviewRequest $request, Book $book): RedirectResponse
    {
        $this->authorize('view', $book);

        $book->reviews()->create([
            'user_id' => $request->user()->id,
            ...$request->validated(),
        ]);

        return redirect()->route('books.show', $book)->with('success', 'Ulasan Anda berhasil ditambahkan.');
    }

    public function update(UpdateBookReviewRequest $request, Book $book, BookReview $review): RedirectResponse
    {
        abort_unless($review->book_id === $book->id, 404);
        $this->authorize('update', $review);

        $review->update($request->validated());

        return redirect()->route('books.show', $book)->with('success', 'Ulasan Anda berhasil diperbarui.');
    }

    public function destroy(Book $book, BookReview $review): RedirectResponse
    {
        abort_unless($review->book_id === $book->id, 404);
        $this->authorize('delete', $review);

        $review->delete();

        return redirect()->route('books.show', $book)->with('success', 'Ulasan Anda berhasil dihapus.');
    }
}
