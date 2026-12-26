<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;

    public const STATUS_UNREAD = 'unread';
    public const STATUS_READING = 'reading';
    public const STATUS_FINISHED = 'finished';

    public const STATUSES = [
        self::STATUS_UNREAD => 'Belum Dibaca',
        self::STATUS_READING => 'Sedang Dibaca',
        self::STATUS_FINISHED => 'Selesai Dibaca',
    ];

    public const STATUS_BADGES = [
        self::STATUS_UNREAD => 'bg-slate-100 text-slate-700 ring-slate-200',
        self::STATUS_READING => 'bg-amber-100 text-amber-800 ring-amber-200',
        self::STATUS_FINISHED => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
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

    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        return $category ? $query->where('category', $category) : $query;
    }

    public function scopeReadingStatus(Builder $query, ?string $status): Builder
    {
        return $status && array_key_exists($status, self::STATUSES)
            ? $query->where('reading_status', $status)
            : $query;
    }
}
