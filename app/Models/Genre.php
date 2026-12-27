<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Genre extends Model
{
    /** @use HasFactory<\Database\Factories\GenreFactory> */
    use HasFactory;

    public const CANONICAL_GENRES = [
        'Fiction', 'Fantasy', 'Romance', 'Mystery', 'Thriller', 'Horror',
        'Adventure', 'Science Fiction', 'Historical Fiction', 'Biography',
        'Self-Improvement', 'Psychology', 'Philosophy', 'History', 'Science',
        'Education', 'Business', 'Poetry', 'Religion', 'Graphic Novel',
        'Young Adult', 'Classic Literature',
    ];

    protected $fillable = [
        'name',
        'slug',
    ];

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class);
    }

    public static function normalizeName(string $name): string
    {
        return trim(preg_replace('/\s+/', ' ', $name) ?? '');
    }

    public static function slugFor(string $name): string
    {
        return Str::slug(Str::ascii(static::normalizeName($name)));
    }

    /** @return array<int, string> */
    public static function resolveNames(array $genres): array
    {
        $names = [];

        foreach ($genres as $genre) {
            if (is_numeric($genre)) {
                $existing = static::find((int) $genre);
                if ($existing) {
                    $names[$existing->id] = $existing->name;
                }
                continue;
            }

            $name = static::normalizeName((string) $genre);
            if ($name !== '') {
                $names[] = $name;
            }
        }

        return array_values($names);
    }

    public static function findOrCreateByName(string $name): static
    {
        $name = static::normalizeName($name);
        $slug = static::slugFor($name);

        return static::firstOrCreate(
            ['slug' => $slug],
            ['name' => mb_substr($name, 0, 100), 'slug' => mb_substr($slug, 0, 120)],
        );
    }

    public function scopePublicOnly(Builder $query): Builder
    {
        return $query->whereHas('books', fn (Builder $books) => $books->public());
    }

    /** @return \Illuminate\Support\Collection<int, array{name: string, slug: string}> */
    public static function options(): \Illuminate\Support\Collection
    {
        return static::orderBy('name')->get(['id', 'name', 'slug'])
            ->map(fn (self $genre) => ['name' => $genre->name, 'slug' => $genre->slug])
            ->values();
    }
}
