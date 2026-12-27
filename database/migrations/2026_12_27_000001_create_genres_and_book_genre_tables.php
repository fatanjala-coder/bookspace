<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    private const DEFAULT_GENRES = [
        'Fiction', 'Fantasy', 'Romance', 'Mystery', 'Thriller', 'Horror',
        'Adventure', 'Science Fiction', 'Historical Fiction', 'Biography',
        'Self-Improvement', 'Psychology', 'Philosophy', 'History', 'Science',
        'Education', 'Business', 'Poetry', 'Religion', 'Graphic Novel',
        'Young Adult', 'Classic Literature',
    ];

    public function up(): void
    {
        Schema::create('genres', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 120)->unique();
            $table->timestamps();
        });

        Schema::create('book_genre', function (Blueprint $table) {
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->foreignId('genre_id')->constrained('genres')->cascadeOnDelete();
            $table->unique(['book_id', 'genre_id']);
            $table->index(['genre_id', 'book_id']);
        });

        $now = now();
        foreach (self::DEFAULT_GENRES as $name) {
            DB::table('genres')->insertOrIgnore([
                'name' => $name,
                'slug' => Str::slug($name),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Backfill legacy single-category values into the new many-to-many relation
        // without deleting books.category or any existing rows.
        DB::table('books')->whereNotNull('category')->orderBy('id')->chunkById(100, function ($books) use ($now) {
            foreach ($books as $book) {
                $name = trim((string) $book->category);
                if ($name === '') {
                    continue;
                }

                $slug = Str::slug(Str::ascii($name));
                if ($slug === '') {
                    continue;
                }

                $existing = DB::table('genres')->where('slug', $slug)->first();
                if ($existing) {
                    $genreId = $existing->id;
                } else {
                    $genreId = DB::table('genres')->insertGetId([
                        'name' => mb_substr($name, 0, 100),
                        'slug' => mb_substr($slug, 0, 120),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                DB::table('book_genre')->insertOrIgnore([
                    'book_id' => $book->id,
                    'genre_id' => $genreId,
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_genre');
        Schema::dropIfExists('genres');
    }
};
