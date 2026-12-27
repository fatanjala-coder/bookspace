<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@bookspace.test'],
            [
                'name' => 'Demo Reader',
                'username' => 'demo_reader',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'bio' => 'Akun demo Bookspace.',
            ],
        );

        if ($user->books()->count() === 0) {
            Book::factory()
                ->count(12)
                ->for($user)
                ->create();
        }
    }
}
