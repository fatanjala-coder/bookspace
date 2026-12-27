<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SocialFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_profile_is_accessible_without_login(): void
    {
        $user = User::factory()->create([
            'name' => 'Alya Reader',
            'username' => 'alya',
            'bio' => 'Suka novel dan sejarah.',
        ]);

        Book::factory()->for($user)->public()->create(['title' => 'Buku Publik Alya']);
        Book::factory()->for($user)->create(['title' => 'Buku Privat Alya']);

        $this->get(route('users.show', $user))
            ->assertOk()
            ->assertSee('Alya Reader')
            ->assertSee('@alya')
            ->assertSee('Suka novel dan sejarah.')
            ->assertSee('Buku Publik Alya')
            ->assertDontSee('Buku Privat Alya')
            ->assertDontSee($user->email);
    }

    public function test_public_book_is_visible_and_private_book_is_not_accessible_to_others(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $public = Book::factory()->for($owner)->public()->create(['title' => 'Public Book']);
        $private = Book::factory()->for($owner)->create(['title' => 'Private Book']);

        $this->get(route('books.show', $public))
            ->assertOk()
            ->assertSee('Public Book')
            ->assertSee($owner->name)
            ->assertDontSee($owner->email);

        $this->actingAs($other)->get(route('books.show', $private))->assertForbidden();

        auth()->logout();

        $this->get(route('books.show', $private))->assertRedirect(route('login'));
    }

    public function test_explore_only_shows_public_books_and_supports_filters(): void
    {
        $owner = User::factory()->create(['username' => 'owner1']);
        Book::factory()->for($owner)->public()->create([
            'title' => 'Laravel Clean',
            'author' => 'Taylor',
            'category' => 'Teknologi',
            'reading_status' => Book::STATUS_FINISHED,
        ]);
        Book::factory()->for($owner)->public()->create([
            'title' => 'Sejarah Kota',
            'author' => 'Nadia',
            'category' => 'Sejarah',
            'reading_status' => Book::STATUS_READING,
        ]);
        Book::factory()->for($owner)->create([
            'title' => 'Rahasia Privat',
            'author' => 'Taylor',
            'category' => 'Teknologi',
            'reading_status' => Book::STATUS_FINISHED,
        ]);

        $this->get(route('explore'))
            ->assertOk()
            ->assertSee('Laravel Clean')
            ->assertSee('Sejarah Kota')
            ->assertDontSee('Rahasia Privat');

        $this->get(route('explore', ['q' => 'Laravel']))
            ->assertOk()->assertSee('Laravel Clean')->assertDontSee('Sejarah Kota');

        $this->get(route('explore', ['author' => 'Nadia']))
            ->assertOk()->assertSee('Sejarah Kota')->assertDontSee('Laravel Clean');

        $this->get(route('explore', ['category' => 'Teknologi']))
            ->assertOk()->assertSee('Laravel Clean')->assertDontSee('Sejarah Kota')->assertDontSee('Rahasia Privat');

        $this->get(route('explore', ['status' => Book::STATUS_READING]))
            ->assertOk()->assertSee('Sejarah Kota')->assertDontSee('Laravel Clean');
    }

    public function test_user_can_create_update_and_delete_own_review(): void
    {
        $owner = User::factory()->create();
        $reviewer = User::factory()->create();
        $book = Book::factory()->for($owner)->public()->create();

        $this->actingAs($reviewer)->post(route('books.reviews.store', $book), [
            'rating' => 5,
            'review' => 'Buku yang sangat bagus.',
        ])->assertRedirect(route('books.show', $book));

        $review = BookReview::firstOrFail();
        $this->assertDatabaseHas('book_reviews', [
            'id' => $review->id,
            'book_id' => $book->id,
            'user_id' => $reviewer->id,
            'rating' => 5,
        ]);

        $this->actingAs($reviewer)->put(route('books.reviews.update', [$book, $review]), [
            'rating' => 4,
            'review' => 'Setelah dibaca ulang, tetap bagus.',
        ])->assertRedirect(route('books.show', $book));

        $this->assertDatabaseHas('book_reviews', ['id' => $review->id, 'rating' => 4]);

        $this->actingAs($reviewer)->delete(route('books.reviews.destroy', [$book, $review]))
            ->assertRedirect(route('books.show', $book));

        $this->assertDatabaseMissing('book_reviews', ['id' => $review->id]);
    }

    public function test_user_cannot_modify_another_users_review(): void
    {
        $owner = User::factory()->create();
        $reviewer = User::factory()->create();
        $intruder = User::factory()->create();
        $book = Book::factory()->for($owner)->public()->create();
        $review = BookReview::create([
            'book_id' => $book->id,
            'user_id' => $reviewer->id,
            'rating' => 3,
            'review' => 'Cukup oke.',
        ]);

        $this->actingAs($intruder)->put(route('books.reviews.update', [$book, $review]), [
            'rating' => 1,
            'review' => 'Diubah paksa.',
        ])->assertForbidden();

        $this->actingAs($intruder)->delete(route('books.reviews.destroy', [$book, $review]))
            ->assertForbidden();

        $this->assertDatabaseHas('book_reviews', ['id' => $review->id, 'rating' => 3, 'review' => 'Cukup oke.']);
    }

    public function test_private_books_do_not_appear_on_public_bookshelf(): void
    {
        $user = User::factory()->create(['username' => 'shelfuser']);
        Book::factory()->for($user)->public()->create(['title' => 'Terlihat']);
        Book::factory()->for($user)->create(['title' => 'Tersembunyi']);

        $this->get(route('users.books', $user))
            ->assertOk()
            ->assertSee('Terlihat')
            ->assertDontSee('Tersembunyi');
    }

    public function test_book_visibility_defaults_to_private_on_create(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/books', [
            'title' => 'Buku Default',
            'author' => 'Penulis',
            'publisher' => 'Penerbit',
            'publication_year' => 2024,
            'category' => 'Fiksi',
            'reading_status' => Book::STATUS_UNREAD,
        ])->assertRedirect();

        $this->assertDatabaseHas('books', [
            'title' => 'Buku Default',
            'user_id' => $user->id,
            'visibility' => Book::VISIBILITY_PRIVATE,
        ]);
    }
}
