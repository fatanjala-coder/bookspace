<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookReviewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiscoverUserController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('explore'));

Route::get('/explore', [ExploreController::class, 'index'])->name('explore');
Route::get('/discover', [DiscoverUserController::class, 'index'])->name('users.discover');
Route::get('/u/{user:username}', [PublicProfileController::class, 'show'])->name('users.show');
Route::get('/u/{user:username}/books', [PublicProfileController::class, 'bookshelf'])->name('users.books');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::match(['put', 'patch'], '/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::patch('/books/{book}/status', [BookController::class, 'updateStatus'])->name('books.status');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

    Route::post('/books/{book}/reviews', [BookReviewController::class, 'store'])->name('books.reviews.store');
    Route::put('/books/{book}/reviews/{review}', [BookReviewController::class, 'update'])->name('books.reviews.update');
    Route::delete('/books/{book}/reviews/{review}', [BookReviewController::class, 'destroy'])->name('books.reviews.destroy');

    Route::get('/admin/genres', [GenreController::class, 'index'])->name('admin.genres.index');
    Route::post('/admin/genres', [GenreController::class, 'store'])->name('admin.genres.store');
    Route::put('/admin/genres/{genre}', [GenreController::class, 'update'])->name('admin.genres.update');
    Route::delete('/admin/genres/{genre}', [GenreController::class, 'destroy'])->name('admin.genres.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Public book detail (controller enforces visibility; private books redirect guests to login / 403 for others).
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
