<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (! Schema::hasColumn('books', 'google_books_volume_id')) {
                $table->string('google_books_volume_id', 255)->nullable()->unique()->after('slug');
            }
            if (! Schema::hasColumn('books', 'language')) {
                $table->string('language', 10)->nullable()->after('pages');
            }
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (Schema::hasColumn('books', 'google_books_volume_id')) {
                $table->dropUnique(['google_books_volume_id']);
                $table->dropColumn('google_books_volume_id');
            }
            if (Schema::hasColumn('books', 'language')) {
                $table->dropColumn('language');
            }
        });
    }
};
