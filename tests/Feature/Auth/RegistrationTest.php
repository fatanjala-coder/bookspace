<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get('/register')->assertOk()->assertSee('Buat akun baru');
    }

    public function test_new_user_can_register_with_hashed_password(): void
    {
        $response = $this->post('/register', [
            'name' => 'Raka Pratama',
            'email' => 'raka@example.com',
            'password' => 'secretpassword',
            'password_confirmation' => 'secretpassword',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'raka@example.com')->firstOrFail();
        $this->assertNotEquals('secretpassword', $user->password);
        $this->assertTrue(Hash::check('secretpassword', $user->password));
    }

    public function test_registration_requires_valid_data(): void
    {
        $this->post('/register', [])
            ->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
    }

    public function test_registration_requires_password_confirmation_and_minimum_length(): void
    {
        $this->post('/register', [
            'name' => 'Raka',
            'email' => 'raka@example.com',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ])->assertSessionHasErrors(['password']);

        $this->assertDatabaseMissing('users', ['email' => 'raka@example.com']);
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'raka@example.com']);

        $this->post('/register', [
            'name' => 'Raka Lain',
            'email' => 'raka@example.com',
            'password' => 'secretpassword',
            'password_confirmation' => 'secretpassword',
        ])->assertSessionHasErrors(['email']);
    }
}
