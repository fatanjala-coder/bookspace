<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'bio',
        'profile_photo_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }

    public function publicBooks(): HasMany
    {
        return $this->hasMany(Book::class)->where('visibility', Book::VISIBILITY_PUBLIC);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(BookReview::class);
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        return $this->profile_photo_path
            ? Storage::disk('public')->url($this->profile_photo_path)
            : null;
    }

    public static function generateUniqueUsername(string $source): string
    {
        $base = Str::lower(Str::slug(Str::ascii($source), '_'));
        $base = Str::substr($base, 0, 24);

        if (Str::length($base) < 3) {
            $base = 'reader';
        }

        $candidate = $base;
        $suffix = 2;

        while (static::where('username', $candidate)->exists()) {
            $candidate = Str::substr($base, 0, 24).'_'.$suffix++;
        }

        return $candidate;
    }
}
