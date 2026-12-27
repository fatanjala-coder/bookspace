<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Existing books stay private until their owner explicitly shares them.
            $table->string('visibility', 10)->default('private')->after('reading_status');

            $table->index(['visibility', 'created_at']);
            $table->index(['visibility', 'category']);
            $table->index(['visibility', 'reading_status']);
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropIndex(['visibility', 'created_at']);
            $table->dropIndex(['visibility', 'category']);
            $table->dropIndex(['visibility', 'reading_status']);
            $table->dropColumn('visibility');
        });
    }
};
