<?php

namespace App\Policies;

use App\Models\BookReview;
use App\Models\User;

class BookReviewPolicy
{
    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, BookReview $review): bool
    {
        return $review->user_id === $user->id;
    }

    public function delete(User $user, BookReview $review): bool
    {
        return $review->user_id === $user->id;
    }
}
