
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_user', function (Blueprint $table) {
            $table->id();

            // User and book relationships
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('book_id')
                ->constrained()
                ->cascadeOnDelete();

            // Reading information
            $table->enum('status', [
                'want_to_read',
                'currently_reading',
                'completed'
            ])->default('want_to_read');

            $table->unsignedSmallInteger('current_page')->default(0);
            $table->unsignedSmallInteger('total_pages')->nullable();

            $table->date('started_at')->nullable();
            $table->date('completed_at')->nullable();

            $table->timestamps();

            // Prevent duplicate entries
            $table->unique(['user_id', 'book_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_user');
    }
};
