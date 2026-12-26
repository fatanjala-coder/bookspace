<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    private function validBookData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Laskar Pelangi',
            'author' => 'Andrea Hirata',
            'publisher' => 'Bentang Pustaka',
            'publication_year' => 2005,
            'isbn' => '978-979-1227-50-4',
            'category' => 'Fiksi',
            'description' => 'Cerita tentang persahabatan di Belitung.',
            'reading_status' => Book::STATUS_FINISHED,
        ], $overrides);
    }

    public function test_user_can_create_book_with_cover(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/books', $this->validBookData([
            'cover' => UploadedFile::fake()->image('cover.jpg', 400, 600),
        ]));

        $book = Book::firstOrFail();
        $response->assertRedirect(route('books.show', $book));
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'user_id' => $user->id,
            'title' => 'Laskar Pelangi',
            'reading_status' => Book::STATUS_FINISHED,
        ]);
        $this->assertNotNull($book->cover_path);
        Storage::disk('public')->assertExists($book->cover_path);
    }

    public function test_user_can_create_book_without_optional_fields(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/books', [
            'title' => 'Bumi Manusia',
            'author' => 'Pramoedya Ananta Toer',
            'publisher' => 'Hasta Mitra',
            'publication_year' => 1980,
            'category' => 'Sejarah',
            'reading_status' => Book::STATUS_UNREAD,
        ])->assertRedirect();

        $this->assertDatabaseHas('books', [
            'title' => 'Bumi Manusia',
            'isbn' => null,
            'description' => null,
            'cover_path' => null,
        ]);
    }

    public function test_book_creation_validates_all_required_fields(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/books', [])
            ->assertSessionHasErrors([
                'title', 'author', 'publisher', 'publication_year', 'category', 'reading_status',
            ]);
    }

    public function test_book_creation_validates_year_isbn_status_and_cover(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/books', $this->validBookData([
                'publication_year' => 500,
                'isbn' => 'invalid-isbn',
                'reading_status' => 'unknown',
                'cover' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
            ]))
            ->assertSessionHasErrors(['publication_year', 'isbn', 'reading_status', 'cover']);
    }

    public function test_book_creation_rejects_oversized_cover(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/books', $this->validBookData([
                'cover' => UploadedFile::fake()->image('big.jpg')->size(3000),
            ]))
            ->assertSessionHasErrors(['cover']);
    }

    public function test_index_only_shows_own_books(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        Book::factory()->for($owner)->create(['title' => 'Buku Saya']);
        Book::factory()->for($other)->create(['title' => 'Buku Orang Lain']);

        $this->actingAs($owner)->get('/books')
            ->assertOk()
            ->assertSee('Buku Saya')
            ->assertDontSee('Buku Orang Lain');
    }

    public function test_user_can_search_by_title_and_author(): void
    {
        $user = User::factory()->create();
        Book::factory()->for($user)->create(['title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata']);
        Book::factory()->for($user)->create(['title' => 'Sang Pemimpi', 'author' => 'Andrea Hirata']);
        Book::factory()->for($user)->create(['title' => 'Bumi Manusia', 'author' => 'Pramoedya Ananta Toer']);

        $this->actingAs($user)->get('/books?q=Laskar')
            ->assertOk()->assertSee('Laskar Pelangi')->assertDontSee('Bumi Manusia');

        $this->actingAs($user)->get('/books?q=Pramoedya')
            ->assertOk()->assertSee('Bumi Manusia')->assertDontSee('Laskar Pelangi');
    }

    public function test_user_can_filter_by_category_and_reading_status(): void
    {
        $user = User::factory()->create();
        Book::factory()->for($user)->create(['category' => 'Fiksi', 'reading_status' => Book::STATUS_UNREAD, 'title' => 'Buku A']);
        Book::factory()->for($user)->create(['category' => 'Sejarah', 'reading_status' => Book::STATUS_FINISHED, 'title' => 'Buku B']);
        Book::factory()->for($user)->create(['category' => 'Fiksi', 'reading_status' => Book::STATUS_FINISHED, 'title' => 'Buku C']);

        $this->actingAs($user)->get('/books?category=Fiksi')
            ->assertOk()->assertSee('Buku A')->assertSee('Buku C')->assertDontSee('Buku B');

        $this->actingAs($user)->get('/books?status=finished')
            ->assertOk()->assertSee('Buku B')->assertSee('Buku C')->assertDontSee('Buku A');

        $this->actingAs($user)->get('/books?category=Fiksi&status=finished')
            ->assertOk()->assertSee('Buku C')->assertDontSee('Buku A')->assertDontSee('Buku B');
    }

    public function test_books_are_paginated(): void
    {
        $user = User::factory()->create();
        Book::factory()->for($user)->create([
            'title' => 'Buku Paling Lama',
            'created_at' => now()->subDays(20),
            'updated_at' => now()->subDays(20),
        ]);

        for ($i = 1; $i <= 14; $i++) {
            Book::factory()->for($user)->create([
                'title' => 'Buku Nomor '.$i,
                'created_at' => now()->subDays(14 - $i),
                'updated_at' => now()->subDays(14 - $i),
            ]);
        }

        $this->actingAs($user)->get('/books')
            ->assertOk()
            ->assertDontSee('Buku Paling Lama')
            ->assertSee('?page=2');

        $this->actingAs($user)->get('/books?page=2')
            ->assertOk()
            ->assertSee('Buku Paling Lama');
    }

    public function test_user_can_view_own_book_detail(): void
    {
        $book = Book::factory()->for(User::factory()->create())->create([
            'title' => 'Detail Buku Saya',
            'description' => 'Deskripsi lengkap buku.',
        ]);

        $this->actingAs($book->user)->get(route('books.show', $book))
            ->assertOk()
            ->assertSee('Detail Buku Saya')
            ->assertSee('Deskripsi lengkap buku.');
    }

    public function test_user_can_update_book_and_replace_cover(): void
    {
        Storage::fake('public');
        $book = Book::factory()->for(User::factory()->create())->create([
            'cover_path' => 'covers/old.jpg',
        ]);
        UploadedFile::fake()->image('old.jpg')->storeAs('covers', 'old.jpg', 'public');

        $response = $this->actingAs($book->user)->put(route('books.update', $book), $this->validBookData([
            'title' => 'Judul Baru',
            'cover' => UploadedFile::fake()->image('new.png'),
        ]));

        $response->assertRedirect(route('books.show', $book));
        $book->refresh();
        $this->assertSame('Judul Baru', $book->title);
        $this->assertNotSame('covers/old.jpg', $book->cover_path);
        Storage::disk('public')->assertMissing('covers/old.jpg');
        Storage::disk('public')->assertExists($book->cover_path);
    }

    public function test_user_can_remove_existing_cover_on_update(): void
    {
        Storage::fake('public');
        $book = Book::factory()->for(User::factory()->create())->create([
            'cover_path' => 'covers/remove.jpg',
        ]);
        UploadedFile::fake()->image('remove.jpg')->storeAs('covers', 'remove.jpg', 'public');

        $this->actingAs($book->user)->put(route('books.update', $book), $this->validBookData([
            'remove_cover' => '1',
        ]))->assertRedirect();

        $book->refresh();
        $this->assertNull($book->cover_path);
        Storage::disk('public')->assertMissing('covers/remove.jpg');
    }

    public function test_user_can_delete_book_and_its_cover(): void
    {
        Storage::fake('public');
        $book = Book::factory()->for(User::factory()->create())->create([
            'cover_path' => 'covers/delete.jpg',
        ]);
        UploadedFile::fake()->image('delete.jpg')->storeAs('covers', 'delete.jpg', 'public');

        $this->actingAs($book->user)->delete(route('books.destroy', $book))
            ->assertRedirect(route('books.index'));

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
        Storage::disk('public')->assertMissing('covers/delete.jpg');
    }

    public function test_user_can_quickly_update_reading_status(): void
    {
        $book = Book::factory()->for(User::factory()->create())
            ->withStatus(Book::STATUS_UNREAD)->create();

        $this->actingAs($book->user)
            ->patch(route('books.status', $book), ['reading_status' => Book::STATUS_READING])
            ->assertRedirect();

        $this->assertSame(Book::STATUS_READING, $book->fresh()->reading_status);
    }

    public function test_user_cannot_access_or_modify_another_users_book(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $book = Book::factory()->for($owner)->create(['cover_path' => 'covers/secret.jpg']);

        $this->actingAs($intruder)->get(route('books.show', $book))->assertForbidden();
        $this->actingAs($intruder)->get(route('books.edit', $book))->assertForbidden();
        $this->actingAs($intruder)->put(route('books.update', $book), $this->validBookData())->assertForbidden();
        $this->actingAs($intruder)->patch(route('books.status', $book), ['reading_status' => Book::STATUS_READING])->assertForbidden();
        $this->actingAs($intruder)->delete(route('books.destroy', $book))->assertForbidden();

        $this->assertDatabaseHas('books', ['id' => $book->id, 'user_id' => $owner->id]);
    }

    public function test_guest_cannot_create_or_manage_books(): void
    {
        $book = Book::factory()->for(User::factory()->create())->create();

        $this->get('/books')->assertRedirect(route('login'));
        $this->get('/books/create')->assertRedirect(route('login'));
        $this->post('/books', $this->validBookData())->assertRedirect(route('login'));
        $this->get(route('books.show', $book))->assertRedirect(route('login'));
        $this->delete(route('books.destroy', $book))->assertRedirect(route('login'));
    }
}
