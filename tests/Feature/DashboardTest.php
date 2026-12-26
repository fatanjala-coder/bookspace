<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_only_authenticated_users_statistics(): void
    {
        $user = User::factory()->create(['name' => 'Raka Pratama']);
        $other = User::factory()->create();

        Book::factory()->for($user)->withStatus(Book::STATUS_UNREAD)->create(['title' => 'Buku Belum Dibaca', 'created_at' => now()->subDays(3)]);
        Book::factory()->for($user)->withStatus(Book::STATUS_READING)->create(['title' => 'Buku Sedang Dibaca', 'created_at' => now()->subDays(2)]);
        Book::factory()->for($user)->withStatus(Book::STATUS_FINISHED)->create(['title' => 'Buku Selesai Dibaca', 'created_at' => now()]);
        Book::factory()->for($other)->create(['title' => 'Buku Milik Orang Lain']);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Raka')
            ->assertSee('Total Seluruh Buku')
            ->assertSee('Belum Dibaca')
            ->assertSee('Sedang Dibaca')
            ->assertSee('Selesai Dibaca')
            ->assertSee('Terakhir Ditambahkan')
            ->assertSee('Buku Selesai Dibaca')
            ->assertSee('Koleksi Terbaru')
            ->assertDontSee('Buku Milik Orang Lain');
    }

    public function test_dashboard_handles_empty_collection(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Koleksi masih kosong');
    }
}
