<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Book> */
class BookFactory extends Factory
{
    private const TITLES = [
        'Laskar Pelangi',
        'Bumi Manusia',
        'Sang Pemimpi',
        'Negeri 5 Menara',
        'Perahu Kertas',
        'Hujan',
        'Cantik Itu Luka',
        'Pulang',
        'Ayah',
        'Rantau 1 Muara',
        'The Pragmatic Programmer',
        'Clean Code',
        'Design Patterns',
        'Atomic Habits',
        'Deep Work',
        'Sapiens',
    ];

    private const AUTHORS = [
        'Andrea Hirata',
        'Pramoedya Ananta Toer',
        'Ahmad Fuadi',
        'Dee Lestari',
        'Eka Kurniawan',
        'Leila S. Chudori',
        'Robert C. Martin',
        'David Thomas',
        'James Clear',
        'Cal Newport',
        'Yuval Noah Harari',
    ];

    private const PUBLISHERS = [
        'Bentang Pustaka',
        'Hasta Mitra',
        'Gramedia Pustaka Utama',
        'Kepustakaan Populer Gramedia',
        'Mizan',
        'Prentice Hall',
        'Avery',
        'HarperCollins',
    ];

    private const CATEGORIES = [
        'Fiksi',
        'Novel',
        'Sejarah',
        'Pengembangan Diri',
        'Teknologi',
        'Filsafat',
        'Biografi',
    ];

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->unique()->randomElement(self::TITLES),
            'author' => fake()->randomElement(self::AUTHORS),
            'publisher' => fake()->randomElement(self::PUBLISHERS),
            'publication_year' => fake()->numberBetween(1995, (int) date('Y')),
            'isbn' => fake()->optional(0.6)->bothify('978-###-##-####-#'),
            'category' => fake()->randomElement(self::CATEGORIES),
            'description' => fake()->optional(0.8)->paragraph(2),
            'cover_path' => null,
            'reading_status' => fake()->randomElement(array_keys(Book::STATUSES)),
            'visibility' => Book::VISIBILITY_PRIVATE,
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Book $book): void {
            if ($book->genres()->exists() || ! $book->category) {
                return;
            }

            $genre = Genre::findOrCreateByName($book->category);
            $book->genres()->syncWithoutDetaching([$genre->id]);
        });
    }

    public function withGenres(array $names): static
    {
        return $this->afterCreating(function (Book $book) use ($names): void {
            $book->syncGenres($names);
        });
    }

    public function withStatus(string $status): static
    {
        return $this->state(fn (array $attributes) => [
            'reading_status' => $status,
        ]);
    }

    public function public(): static
    {
        return $this->state(fn (array $attributes) => [
            'visibility' => Book::VISIBILITY_PUBLIC,
        ]);
    }
}
