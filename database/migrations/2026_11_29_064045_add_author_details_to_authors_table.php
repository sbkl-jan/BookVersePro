<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('authors', function (Blueprint $table) {
            if (! Schema::hasColumn('authors', 'name')) {
                $table->string('name', 150);
            }
            if (! Schema::hasColumn('authors', 'slug')) {
                $table->string('slug')->unique();
            }
            if (! Schema::hasColumn('authors', 'bio')) {
                $table->text('bio')->nullable();
            }
            if (! Schema::hasColumn('authors', 'photo_path')) {
                $table->string('photo_path')->nullable();
            }
            if (! Schema::hasColumn('authors', 'website')) {
                $table->string('website')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('authors', function (Blueprint $table) {
            $table->dropUnique(['slug']);

            $table->dropColumn([
                'name',
                'slug',
                'bio',
                'photo_path',
                'website',
            ]);
        });
    }
};
