<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('categories')) {
            foreach ([
                'name' => fn (Blueprint $table) => $table->string('name', 100)->unique(),
                'slug' => fn (Blueprint $table) => $table->string('slug')->unique(),
                'description' => fn (Blueprint $table) => $table->text('description')->nullable(),
            ] as $column => $definition) {
                if (! Schema::hasColumn('categories', $column)) {
                    Schema::table('categories', fn (Blueprint $table) => $definition($table));
                }
            }
        }

        if (Schema::hasTable('books')) {
            foreach ([
                'title' => fn (Blueprint $table) => $table->string('title', 200),
                'slug' => fn (Blueprint $table) => $table->string('slug')->unique(),
                'isbn' => fn (Blueprint $table) => $table->string('isbn')->nullable()->unique(),
                'description' => fn (Blueprint $table) => $table->text('description')->nullable(),
                'published_at' => fn (Blueprint $table) => $table->date('published_at')->nullable(),
                'publisher' => fn (Blueprint $table) => $table->string('publisher')->nullable(),
                'pages' => fn (Blueprint $table) => $table->unsignedSmallInteger('pages')->nullable(),
                'cover_image' => fn (Blueprint $table) => $table->string('cover_image')->nullable(),
                'is_active' => fn (Blueprint $table) => $table->boolean('is_active')->default(true),
            ] as $column => $definition) {
                if (! Schema::hasColumn('books', $column)) {
                    Schema::table('books', fn (Blueprint $table) => $definition($table));
                }
            }
        }

        if (Schema::hasTable('book_user')) {
            foreach ([
                'status' => fn (Blueprint $table) => $table->enum('status', ['want_to_read', 'currently_reading', 'completed'])->default('want_to_read'),
                'current_page' => fn (Blueprint $table) => $table->unsignedSmallInteger('current_page')->default(0),
                'total_pages' => fn (Blueprint $table) => $table->unsignedSmallInteger('total_pages')->nullable(),
                'started_at' => fn (Blueprint $table) => $table->date('started_at')->nullable(),
                'completed_at' => fn (Blueprint $table) => $table->date('completed_at')->nullable(),
            ] as $column => $definition) {
                if (! Schema::hasColumn('book_user', $column)) {
                    Schema::table('book_user', fn (Blueprint $table) => $definition($table));
                }
            }
        }

        if (Schema::hasTable('reviews')) {
            foreach ([
                'rating' => fn (Blueprint $table) => $table->unsignedTinyInteger('rating'),
                'comment' => fn (Blueprint $table) => $table->text('comment')->nullable(),
                'is_approved' => fn (Blueprint $table) => $table->boolean('is_approved')->default(false),
            ] as $column => $definition) {
                if (! Schema::hasColumn('reviews', $column)) {
                    Schema::table('reviews', fn (Blueprint $table) => $definition($table));
                }
            }
        }
    }

    public function down(): void
    {
        // This compatibility migration makes legacy schemas match the original tables.
        // It intentionally does not remove data-bearing columns.
    }
};
