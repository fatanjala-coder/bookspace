<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenreTest extends TestCase
{
    use RefreshDatabase;

    private function bookPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Laskar Pelangi',
            'author' => 'Andrea Hirata',
            'publisher' => 'Bentang Pustaka',
            'publication_year' => 2005,
            'genres' => ['Fiction', 'Adventure'],
            'reading_status' => Book::STATUS_FINISHED,
            'visibility' => Book::VISIBILITY_PUBLIC,
        ], $overrides);
    }

    public function test_book_can_have_multiple_genres_and_all_are_shown_after_reload(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('books.store'), $this->bookPayload([
            'genres' => ['Fiction', 'Fantasy', 'Adventure'],
        ]))->assertRedirect();

        $book = Book::firstOrFail();
        $this->assertEqualsCanonicalizing(
            ['Fiction', 'Fantasy', 'Adventure'],
            $book->genres()->pluck('name')->all(),
        );
        $this->assertDatabaseCount('book_genre', 3);
        // Genres are stored only in the pivot table, never as CSV in books.
        $this->assertSame('Fiction', $book->category);
        $this->assertStringNotContainsString(',', (string) $book->category);

        $this->get(route('books.show', $book))
            ->assertOk()
            ->assertSee('Fiction')
            ->assertSee('Fantasy')
            ->assertSee('Adventure');

        $this->actingAs($user)->get(route('books.edit', $book))
            ->assertOk()
            ->assertSee('value="Fiction"', false)
            ->assertSee('value="Fantasy"', false)
            ->assertSee('value="Adventure"', false);
    }

    public function test_genres_are_reused_across_books_without_duplicates(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('books.store'), $this->bookPayload([
            'title' => 'Book One',
            'genres' => ['Mystery', 'Thriller'],
        ]))->assertRedirect();

        $this->actingAs($user)->post(route('books.store'), $this->bookPayload([
            'title' => 'Book Two',
            'genres' => ['Mystery', 'Romance'],
        ]))->assertRedirect();

        $this->assertSame(1, Genre::where('slug', 'mystery')->count());
        $this->assertSame(3, Genre::whereIn('slug', ['mystery', 'thriller', 'romance'])->count());
        $this->assertDatabaseCount('book_genre', 4);

        $mystery = Genre::where('slug', 'mystery')->firstOrFail();
        $this->assertSame(2, $mystery->books()->count());
    }

    public function test_duplicate_genres_are_not_created_for_case_or_whitespace_variants(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('books.store'), $this->bookPayload([
            'genres' => ['Science Fiction', ' science fiction ', 'SCIENCE FICTION', 'Mystery'],
        ]))->assertRedirect();

        $book = Book::firstOrFail();
        $this->assertEqualsCanonicalizing(['Science Fiction', 'Mystery'], $book->genres()->pluck('name')->all());
        $this->assertSame(1, Genre::where('slug', 'science-fiction')->count());
        $this->assertDatabaseCount('book_genre', 2);
    }

    public function test_user_can_add_and_remove_genres_on_edit(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->for($user)->withGenres(['Fiction', 'Romance'])->create([
            'title' => 'Edit Genres',
            'visibility' => Book::VISIBILITY_PUBLIC,
        ]);

        $this->assertEqualsCanonicalizing(['Fiction', 'Romance'], $book->genres()->pluck('name')->all());

        $this->actingAs($user)->put(route('books.update', $book), $this->bookPayload([
            'title' => 'Edit Genres',
            'genres' => ['Fiction', 'History', 'Biography'],
        ]))->assertRedirect(route('books.show', $book));

        $book->refresh();
        $this->assertEqualsCanonicalizing(['Fiction', 'History', 'Biography'], $book->genres()->pluck('name')->all());
        $this->assertDatabaseCount('book_genre', 3);
        $this->assertSame('Fiction', $book->category);

        $this->get(route('books.show', $book))
            ->assertOk()
            ->assertSee('History')
            ->assertSee('Biography')
            ->assertDontSee('>Romance<', false);
    }

    public function test_explore_supports_multi_genre_filter_without_duplicate_books_and_hides_private_books(): void
    {
        $owner = User::factory()->create(['username' => 'genresearcher']);
        $publicBoth = Book::factory()->for($owner)->public()->withGenres(['Fantasy', 'Adventure'])
            ->create(['title' => 'Both Genres Book']);
        $publicOne = Book::factory()->for($owner)->public()->withGenres(['Fantasy'])
            ->create(['title' => 'Only Fantasy Book']);
        $publicOther = Book::factory()->for($owner)->public()->withGenres(['Biography'])
            ->create(['title' => 'Biography Book']);
        Book::factory()->for($owner)->withGenres(['Fantasy', 'Adventure'])
            ->create(['title' => 'Private Fantasy Book']);

        $response = $this->get(route('explore', [
            'genres' => ['fantasy', 'adventure'],
        ]))->assertOk()
            ->assertSee('Both Genres Book')
            ->assertSee('Only Fantasy Book')
            ->assertDontSee('Biography Book')
            ->assertDontSee('Private Fantasy Book');

        $titles = $response->viewData('books')->pluck('title')->all();
        $this->assertCount(2, $titles);
        $this->assertCount(count(array_unique($titles)), $titles);

        // Combine genre filter with title/author search and reading status.
        $this->get(route('explore', [
            'q' => 'Only',
            'genres' => ['fantasy', 'adventure'],
            'status' => $publicOne->reading_status,
        ]))->assertOk()
            ->assertSee('Only Fantasy Book')
            ->assertDontSee('Both Genres Book');

        $this->get(route('explore', [
            'genres' => ['biography'],
        ]))->assertOk()
            ->assertSee('Biography Book')
            ->assertDontSee('Both Genres Book')
            ->assertDontSee('Only Fantasy Book');
    }

    public function test_public_bookshelf_shows_all_genres_and_filters_by_genre(): void
    {
        $user = User::factory()->create(['username' => 'shelfgenres']);
        Book::factory()->for($user)->public()->withGenres(['Fiction', 'Mystery', 'Thriller'])
            ->create(['title' => 'Shelf Multi Genre']);

        $this->get(route('users.books', $user))
            ->assertOk()
            ->assertSee('Shelf Multi Genre')
            ->assertSee('Fiction')
            ->assertSee('Mystery')
            ->assertSee('Thriller');

        $this->get(route('users.show', $user))
            ->assertOk()
            ->assertSee('Shelf Multi Genre')
            ->assertSee('Mystery');

        $this->get(route('users.books', $user).'?genres%5B%5D=mystery')
            ->assertOk()
            ->assertSee('Shelf Multi Genre');

        $this->get(route('users.books', $user).'?genres%5B%5D=poetry')
            ->assertOk()
            ->assertDontSee('Shelf Multi Genre');
    }

    public function test_genre_validation_prevents_empty_or_too_many_genres(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('books.store'), $this->bookPayload([
            'category' => null,
            'genres' => [],
        ]))->assertSessionHasErrors('genres');

        $this->actingAs($user)->post(route('books.store'), $this->bookPayload([
            'genres' => ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'],
        ]))->assertSessionHasErrors('genres');
    }

    public function test_admin_can_manage_genres_only_when_configured(): void
    {
        $admin = User::factory()->create(['email' => 'admin@bookspace.test']);
        $regular = User::factory()->create(['email' => 'reader@bookspace.test']);
        config(['bookspace.admin_emails' => ['admin@bookspace.test']]);

        $this->actingAs($regular)->get(route('admin.genres.index'))->assertForbidden();
        $this->actingAs($regular)->post(route('admin.genres.store'), ['name' => 'Nope'])->assertForbidden();

        $this->actingAs($admin)->get(route('admin.genres.index'))->assertOk();
        $this->actingAs($admin)->post(route('admin.genres.store'), ['name' => 'Cyberpunk'])
            ->assertRedirect(route('admin.genres.index'));
        $this->assertDatabaseHas('genres', ['name' => 'Cyberpunk', 'slug' => 'cyberpunk']);

        $this->actingAs($admin)->post(route('admin.genres.store'), ['name' => 'cyberpunk'])
            ->assertSessionHasErrors('name');

        $genre = Genre::where('slug', 'cyberpunk')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.genres.update', $genre), ['name' => 'Cyberpunk Classic'])
            ->assertRedirect(route('admin.genres.index'));
        $this->assertDatabaseHas('genres', ['id' => $genre->id, 'name' => 'Cyberpunk Classic']);

        $this->actingAs($admin)->delete(route('admin.genres.destroy', $genre))
            ->assertRedirect(route('admin.genres.index'));
        $this->assertDatabaseMissing('genres', ['id' => $genre->id]);
    }

    public function test_in_use_genre_cannot_be_deleted_by_admin(): void
    {
        $admin = User::factory()->create(['email' => 'admin@bookspace.test']);
        config(['bookspace.admin_emails' => ['admin@bookspace.test']]);

        $book = Book::factory()->for($admin)->withGenres(['Fiction'])->create();
        $genre = $book->genres()->firstOrFail();

        $this->actingAs($admin)->delete(route('admin.genres.destroy', $genre))
            ->assertRedirect(route('admin.genres.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('genres', ['id' => $genre->id]);
    }

    public function test_default_genre_catalog_is_available(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('books.create'))
            ->assertOk()
            ->assertSee('Fiction')
            ->assertSee('Fantasy')
            ->assertSee('Classic Literature')
            ->assertSee('0 genre dipilih');
    }
}
