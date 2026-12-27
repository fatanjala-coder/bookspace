<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiscoverUsersTest extends TestCase
{
    use RefreshDatabase;

    public function test_discover_users_page_is_accessible_and_shows_public_info_only(): void
    {
        $user = User::factory()->create([
            'name' => 'Nadia Putri',
            'username' => 'nadiap',
            'bio' => 'Pembaca fiksi.',
            'email' => 'nadia-private@example.test',
        ]);
        Book::factory()->for($user)->public()->count(2)->create();
        Book::factory()->for($user)->public()->withStatus(Book::STATUS_FINISHED)->create();
        Book::factory()->for($user)->create(['title' => 'Harus Private']);

        $this->get(route('users.discover'))
            ->assertOk()
            ->assertSee('Discover Users')
            ->assertSee('Nadia Putri')
            ->assertSee('@nadiap')
            ->assertSee('Pembaca fiksi.')
            ->assertDontSee('nadia-private@example.test')
            ->assertDontSee('Harus Private');
    }

    public function test_discover_users_search_filters_by_username_or_name(): void
    {
        User::factory()->create(['name' => 'Alpha Reader', 'username' => 'alpha_reader']);
        User::factory()->create(['name' => 'Beta Reader', 'username' => 'beta_reader']);

        $this->get(route('users.discover', ['q' => 'alpha']))
            ->assertOk()
            ->assertSee('Alpha Reader')
            ->assertDontSee('Beta Reader');

        $this->get(route('users.discover', ['q' => 'Beta Reader']))
            ->assertOk()
            ->assertSee('Beta Reader')
            ->assertDontSee('Alpha Reader');
    }

    public function test_discover_users_shows_empty_state_when_not_found(): void
    {
        $this->get(route('users.discover', ['q' => 'tidakadauser']))
            ->assertOk()
            ->assertSee('Pengguna tidak ditemukan');
    }

    public function test_guest_can_open_another_users_public_profile(): void
    {
        $owner = User::factory()->create(['username' => 'ownerprofile', 'bio' => 'Bio publik']);
        $public = Book::factory()->for($owner)->public()->withStatus(Book::STATUS_FINISHED)->create(['title' => 'Buku Public']);
        Book::factory()->for($owner)->create(['title' => 'Buku Private']);

        $other = User::factory()->create(['name' => 'Other Owner']);
        $otherPublicBook = Book::factory()->for($other)->public()->create(['title' => 'Buku Publik Lain']);
        $otherPrivateBook = Book::factory()->for($other)->create(['title' => 'Buku Privat Lain']);

        BookReview::create([
            'book_id' => $otherPublicBook->id,
            'user_id' => $owner->id,
            'rating' => 5,
            'review' => 'Review publik.',
        ]);
        BookReview::create([
            'book_id' => $otherPrivateBook->id,
            'user_id' => $owner->id,
            'rating' => 1,
            'review' => 'Review privat.',
        ]);

        $this->get(route('users.show', $owner))
            ->assertOk()
            ->assertSee('ownerprofile')
            ->assertSee('Bio publik')
            ->assertSee('Buku Public')
            ->assertSee('Review publik.')
            ->assertDontSee('Review privat.')
            ->assertDontSee('Buku Private')
            ->assertDontSee('Buku Privat Lain')
            ->assertDontSee($owner->email)
            ->assertDontSee('Edit Profile');
    }

    public function test_profile_shows_edit_button_only_for_owner(): void
    {
        $owner = User::factory()->create(['username' => 'myprofile']);
        $other = User::factory()->create();

        $this->actingAs($owner)->get(route('users.show', $owner))
            ->assertOk()
            ->assertSee('Edit Profile');

        $this->actingAs($other)->get(route('users.show', $owner))
            ->assertOk()
            ->assertDontSee('Edit Profile');
    }

    public function test_discover_users_is_paginated(): void
    {
        User::factory()->count(13)->create();

        $this->get(route('users.discover'))
            ->assertOk()
            ->assertSee('?page=2');
    }

    public function test_user_cannot_change_another_users_username_or_profile(): void
    {
        $user = User::factory()->create(['username' => 'user_satu']);
        $other = User::factory()->create(['username' => 'user_dua', 'bio' => 'Bio asli']);

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => $user->name,
            'username' => 'user_dua',
            'email' => $user->email,
            'bio' => 'Bio paksaan',
        ])->assertSessionHasErrors(['username']);

        $this->assertSame('user_satu', $user->fresh()->username);
        $this->assertSame('user_dua', $other->fresh()->username);
        $this->assertSame('Bio asli', $other->fresh()->bio);
    }

    public function test_guest_cannot_update_profile(): void
    {
        $this->patch(route('profile.update'), [
            'name' => 'Tamu',
            'username' => 'tamu',
            'email' => 'tamu@example.test',
        ])->assertRedirect(route('login'));
    }
}
