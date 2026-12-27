<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/** @extends Factory<\App\Models\User> */
class UserFactory extends Factory
{
    protected static ?string $password = null;

    public function definition(): array
    {
        $name = fake()->name();

        return [
            'name' => $name,
            'username' => static::uniqueUsername($name),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'bio' => fake()->optional(0.4)->sentence(),
            'profile_photo_path' => null,
        ];
    }

    private static function uniqueUsername(string $name): string
    {
        $base = Str::lower(Str::slug(Str::ascii($name), '_'));
        $base = Str::substr($base !== '' ? $base : 'reader', 0, 20);

        return $base.'_'.Str::lower(Str::random(6));
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
