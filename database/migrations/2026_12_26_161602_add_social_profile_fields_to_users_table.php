<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 30)->nullable()->unique();
            $table->string('bio', 280)->nullable();
            $table->string('profile_photo_path')->nullable();
        });

        // Backfill existing users with a unique username without touching any other data.
        DB::table('users')->orderBy('id')->chunkById(100, function ($users) {
            foreach ($users as $user) {
                if (! empty($user->username)) {
                    continue;
                }

                $base = Str::lower(Str::slug(Str::ascii((string) ($user->name ?: $user->email)), '_'));
                if ($base === '') {
                    $base = Str::lower(Str::before((string) $user->email, '@'));
                }
                $base = Str::substr((string) $base, 0, 24);
                if (Str::length($base) < 3) {
                    $base = 'reader_'.$user->id;
                }

                $candidate = $base;
                $suffix = 2;
                while (DB::table('users')->where('username', $candidate)->exists()) {
                    $candidate = Str::substr($base, 0, 24).'_'.$suffix++;
                }

                DB::table('users')->where('id', $user->id)->update(['username' => $candidate]);
            }
        });

        // Keep column nullable at schema level for cross-driver compatibility;
        // application validation requires username for all new/updated profiles.
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'bio', 'profile_photo_path']);
        });
    }
};
