<?php

namespace Tests\Unit;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_many_books_and_book_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $books = Book::factory()->count(3)->for($user)->create();

        $this->assertSame(3, $user->books()->count());
        $this->assertTrue($books->first()->user->is($user));
    }

    public function test_status_labels_are_defined_for_all_statuses(): void
    {
        $this->assertSame([
            'unread' => 'Belum Dibaca',
            'reading' => 'Sedang Dibaca',
            'finished' => 'Selesai Dibaca',
        ], Book::STATUSES);
    }

    public function test_deleting_user_cascades_to_books(): void
    {
        $user = User::factory()->create();
        Book::factory()->for($user)->create();

        $user->delete();

        $this->assertDatabaseCount('books', 0);
    }
}
