<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function makeBook(): Book
    {
        $author = Author::create([
            'name' => 'Test Author',
            'slug' => 'test-author',
        ]);
        $category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
        ]);

        return Book::create([
            'title' => 'Test Book',
            'slug' => 'test-book',
            'author_id' => $author->id,
            'category_id' => $category->id,
            'pages' => 300,
            'is_active' => true,
        ]);
    }

    public function test_reading_list_favorites_and_review_are_owner_scoped(): void
    {
        $book = $this->makeBook();
        $owner = User::factory()->create(['status' => 'active']);
        $other = User::factory()->create(['status' => 'active']);

        $this->actingAs($owner)
            ->post(route('reading-list.store', $book), ['status' => 'currently_reading'])
            ->assertRedirect();

        $this->assertDatabaseHas('book_user', [
            'user_id' => $owner->id,
            'book_id' => $book->id,
            'status' => 'currently_reading',
        ]);

        $this->actingAs($owner)
            ->put(route('reading-progress.update', $book), [
                'current_page' => 50,
                'total_pages' => 300,
                'status' => 'currently_reading',
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($owner)
            ->post(route('favorites.store', $book))
            ->assertRedirect();
        $this->assertDatabaseHas('favorites', [
            'user_id' => $owner->id,
            'book_id' => $book->id,
        ]);

        $this->actingAs($owner)
            ->post(route('reviews.store', $book), [
                'rating' => 5,
                'comment' => 'An excellent book with useful lessons.',
            ])
            ->assertRedirect();

        $review = Review::where('user_id', $owner->id)->first();
        $this->assertFalse((bool) $review->is_approved);

        $this->actingAs($other)
            ->put(route('reviews.update', $review), [
                'rating' => 1,
                'comment' => 'This should not be allowed.',
            ])
            ->assertForbidden();
    }
}
