<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class GenreMigrationTest extends TestCase
{
    use RefreshDatabase;

    private const MIGRATION = 'database/migrations/2026_12_27_000001_create_genres_and_book_genre_tables.php';

    public function test_legacy_books_category_is_backfilled_and_old_column_preserved(): void
    {
        Artisan::call('migrate:rollback', ['--path' => self::MIGRATION, '--force' => true]);
        $this->assertFalse(Schema::hasTable('genres'));
        $this->assertTrue(Schema::hasColumn('books', 'category'));

        $user = User::factory()->create();

        $canonical = Book::create([
            'user_id' => $user->id,
            'title' => 'Legacy Fantasy',
            'author' => 'Penulis A',
            'publisher' => 'Penerbit A',
            'publication_year' => 2010,
            'category' => 'Fantasy',
            'reading_status' => Book::STATUS_FINISHED,
        ]);

        $custom = Book::create([
            'user_id' => $user->id,
            'title' => 'Legacy Fiksi',
            'author' => 'Penulis B',
            'publisher' => 'Penerbit B',
            'publication_year' => 2012,
            'category' => 'Fiksi',
            'reading_status' => Book::STATUS_READING,
        ]);

        Artisan::call('migrate', ['--path' => self::MIGRATION, '--force' => true]);

        $this->assertTrue(Schema::hasTable('genres'));
        $this->assertTrue(Schema::hasTable('book_genre'));
        $this->assertTrue(Schema::hasColumn('books', 'category'));

        $canonical->refresh();
        $custom->refresh();

        $this->assertSame('Fantasy', $canonical->category);
        $this->assertSame('Fiksi', $custom->category);
        $this->assertSame(['Fantasy'], $canonical->genres()->pluck('name')->all());
        $this->assertSame(['Fiksi'], $custom->genres()->pluck('name')->all());
        $this->assertSame(23, Genre::count());
        $this->assertDatabaseCount('book_genre', 2);

        $this->get(route('explore', ['genres' => ['fantasy']]))
            ->assertOk()
            ->assertDontSee('Legacy Fantasy'); // private book stays hidden

        $canonical->update(['visibility' => Book::VISIBILITY_PUBLIC]);
        $this->get(route('explore', ['genres' => ['fantasy']]))
            ->assertOk()
            ->assertSee('Legacy Fantasy')
            ->assertDontSee('Legacy Fiksi');
    }
}
