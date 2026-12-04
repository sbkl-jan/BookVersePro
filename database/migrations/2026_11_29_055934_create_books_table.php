
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();

            // Book information
            $table->string('title', 200);
            $table->string('slug')->unique();
            $table->string('isbn', 20)->nullable()->unique();

            $table->text('description')->nullable();

            // Book relationships
            $table->foreignId('author_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('category_id')
                ->constrained()
                ->restrictOnDelete();

            // Publication details
            $table->date('published_at')->nullable();
            $table->string('publisher')->nullable();
            $table->unsignedSmallInteger('pages')->nullable();

            // Book cover
            $table->string('cover_image')->nullable();

            // Book availability
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Search optimization
            $table->index('title');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
