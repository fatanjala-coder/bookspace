<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;

    public const STATUS_UNREAD = 'unread';
    public const STATUS_READING = 'reading';
    public const STATUS_FINISHED = 'finished';

    // Social-facing names for the same three reading states.
    public const STATUS_WANT_TO_READ = self::STATUS_UNREAD;
    public const STATUS_CURRENTLY_READING = self::STATUS_READING;
    public const STATUS_READ = self::STATUS_FINISHED;

    public const STATUSES = [
        self::STATUS_UNREAD => 'Belum Dibaca',
        self::STATUS_READING => 'Sedang Dibaca',
        self::STATUS_FINISHED => 'Selesai Dibaca',
    ];

    public const SOCIAL_STATUSES = [
        self::STATUS_WANT_TO_READ => 'Want to Read',
        self::STATUS_CURRENTLY_READING => 'Currently Reading',
        self::STATUS_READ => 'Read',
    ];

    public const STATUS_BADGES = [
        self::STATUS_UNREAD => 'bg-slate-100 text-slate-700 ring-slate-200',
        self::STATUS_READING => 'bg-amber-100 text-amber-800 ring-amber-200',
        self::STATUS_FINISHED => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
    ];

    public const VISIBILITY_PRIVATE = 'private';
    public const VISIBILITY_PUBLIC = 'public';

    public const VISIBILITIES = [
        self::VISIBILITY_PRIVATE => 'Private',
        self::VISIBILITY_PUBLIC => 'Public',
    ];

    protected $fillable = [
        'user_id',
        'title',
        'author',
        'publisher',
        'publication_year',
        'isbn',
        'category',
        'description',
        'cover_path',
        'reading_status',
        'visibility',
    ];

    protected $attributes = [
        'visibility' => self::VISIBILITY_PRIVATE,
    ];

    protected function casts(): array
    {
        return [
            'publication_year' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(BookReview::class);
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_path
            ? Storage::disk('public')->url($this->cover_path)
            : null;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->reading_status] ?? self::STATUSES[self::STATUS_UNREAD];
    }

    public function getStatusDisplayLabelAttribute(): string
    {
        return self::SOCIAL_STATUSES[$this->reading_status] ?? self::SOCIAL_STATUSES[self::STATUS_WANT_TO_READ];
    }

    public function getIsPublicAttribute(): bool
    {
        return $this->visibility === self::VISIBILITY_PUBLIC;
    }

    /**
     * Resolve genre names (or existing IDs) to unique genre IDs and sync the pivot.
     * Also keeps the legacy books.category column aligned with the first genre.
     */
    public function syncGenres(array $genres): void
    {
        $ids = [];
        $names = [];

        foreach (Genre::resolveNames($genres) as $name) {
            $model = Genre::findOrCreateByName($name);
            $ids[$model->id] = $model->id;
            $names[$model->id] = $model->name;
        }

        $this->genres()->sync(array_values($ids));

        if ($ids !== []) {
            $firstId = array_key_first($names);
            $this->updateQuietly(['category' => $names[$firstId]]);
        }
    }

    public function scopePublic(Builder $query): Builder
    {
        return $query->where('visibility', self::VISIBILITY_PUBLIC);
    }

    /**
     * Match books that have at least one of the requested genres (OR semantics).
     * Accepts slugs, names, or legacy single category strings.
     */
    public function scopeHasGenres(Builder $query, array $genres): Builder
    {
        $genres = array_values(array_filter(array_map(
            fn ($value) => trim((string) $value),
            $genres
        )));

        if ($genres === []) {
            return $query;
        }

        $slugs = array_values(array_unique(array_filter(array_map(
            fn (string $value) => Genre::slugFor($value),
            $genres
        ))));

        return $query->distinct()->where(function (Builder $q) use ($slugs, $genres) {
            $q->whereHas('genres', fn (Builder $g) => $g->whereIn('genres.slug', $slugs));

            // Keep legacy books.category searchable even if a row was not backfilled.
            $q->orWhereIn('books.category', $genres);
        });
    }

    /**
     * Legacy single-category filter: matches pivot genres or legacy books.category.
     */
    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        if (! $category) {
            return $query;
        }

        $slug = Genre::slugFor($category);

        return $query->distinct()->where(function (Builder $q) use ($category, $slug) {
            $q->whereHas('genres', fn (Builder $g) => $g->where('genres.slug', $slug));
            $q->orWhere('books.category', $category);
        });
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        $like = '%'.addcslashes(trim($term), '%_\\').'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('title', 'like', $like)
                ->orWhere('author', 'like', $like);
        });
    }

    public function scopeByTitle(Builder $query, ?string $term): Builder
    {
        return $term ? $query->where('title', 'like', '%'.addcslashes(trim($term), '%_\\').'%') : $query;
    }

    public function scopeByAuthor(Builder $query, ?string $term): Builder
    {
        return $term ? $query->where('author', 'like', '%'.addcslashes(trim($term), '%_\\').'%') : $query;
    }

    public function scopeReadingStatus(Builder $query, ?string $status): Builder
    {
        return $status && array_key_exists($status, self::STATUSES)
            ? $query->where('reading_status', $status)
            : $query;
    }
}
