<?php

namespace App\Providers;

use App\Models\Book;
use App\Models\BookReview;
use App\Models\User;
use App\Policies\BookPolicy;
use App\Policies\BookReviewPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Book::class, BookPolicy::class);
        Gate::policy(BookReview::class, BookReviewPolicy::class);

        Gate::define('manage-genres', function (User $user): bool {
            $admins = array_map('strtolower', config('bookspace.admin_emails', []));

            return in_array(strtolower($user->email), $admins, true);
        });
    }
}
