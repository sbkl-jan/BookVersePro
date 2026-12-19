<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EndToEndWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function makeBook(array $overrides = []): Book
    {
        $author = Author::create([
            'name' => $overrides['author'] ?? 'Robert C. Martin',
            'slug' => 'author-'.uniqid(),
        ]);
        $category = Category::create([
            'name' => $overrides['category'] ?? 'Programming',
            'slug' => 'category-'.uniqid(),
        ]);

        return Book::create(array_merge([
            'title' => 'Clean Code',
            'slug' => 'clean-code-'.uniqid(),
            'isbn' => '9780132350884',
            'description' => 'A practical guide to writing maintainable code.',
            'author_id' => $author->id,
            'category_id' => $category->id,
            'publisher' => 'Prentice Hall',
            'published_at' => '2008-08-01',
            'pages' => 464,
            'is_active' => true,
        ], $overrides));
    }

    public function test_guest_search_filter_and_detail_workflows(): void
    {
        $book = $this->makeBook();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Clean Code');

        $this->get(route('home', ['search' => 'Robert']))
            ->assertOk()
            ->assertSee('Clean Code');

        $this->get(route('home', ['category' => $book->category_id]))
            ->assertOk()
            ->assertSee('Clean Code');

        $this->get(route('home', ['search' => 'No such book']))
            ->assertOk()
            ->assertSee('No books found');

        $this->get(route('books.show', $book->slug))
            ->assertOk()
            ->assertSee('Clean Code')
            ->assertSee('9780132350884')
            ->assertSee('Prentice Hall');
    }

    public function test_registration_login_logout_profile_and_password_workflows(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Workflow User',
            'email' => 'workflow@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $user = User::where('email', 'workflow@example.com')->firstOrFail();
        $this->assertSame('active', $user->status);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post(route('login.store'), [
            'email' => 'workflow@example.com',
            'password' => 'password123',
        ])->assertRedirect();

        $this->put(route('profile.update'), [
            'name' => 'Updated User',
            'email' => 'workflow@example.com',
        ])->assertSessionHasNoErrors();

        $this->put(route('profile.password'), [
            'current_password' => 'password123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated User',
        ]);
    }

    public function test_reading_progress_favorites_and_duplicate_protection(): void
    {
        $book = $this->makeBook();
        $user = User::factory()->create(['status' => 'active']);

        $this->actingAs($user)
            ->post(route('reading-list.store', $book), ['status' => 'want_to_read'])
            ->assertRedirect();

        $this->actingAs($user)
            ->put(route('reading-progress.update', $book), [
                'current_page' => 465,
                'total_pages' => 464,
                'status' => 'currently_reading',
            ])
            ->assertSessionHasErrors('current_page');

        $this->actingAs($user)
            ->put(route('reading-progress.update', $book), [
                'current_page' => 100,
                'total_pages' => 300,
                'status' => 'currently_reading',
            ])
            ->assertSessionHasErrors('total_pages');

        $this->actingAs($user)
            ->put(route('reading-progress.update', $book), [
                'current_page' => 464,
                'total_pages' => 464,
                'status' => 'completed',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('book_user', [
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'completed',
            'current_page' => 464,
        ]);

        $this->actingAs($user)
            ->post(route('favorites.store', $book))
            ->assertRedirect();
        $this->actingAs($user)
            ->post(route('favorites.store', $book))
            ->assertRedirect();

        $this->assertSame(1, $user->favoriteRecords()->where('book_id', $book->id)->count());
    }

    public function test_inactive_books_cannot_be_added_to_reading_list_favorites_or_reviews(): void
    {
        $book = $this->makeBook(['is_active' => false]);
        $user = User::factory()->create(['status' => 'active']);

        $this->actingAs($user)
            ->post(route('reading-list.store', $book), ['status' => 'want_to_read'])
            ->assertNotFound();

        $this->actingAs($user)
            ->post(route('favorites.store', $book))
            ->assertNotFound();

        $this->actingAs($user)
            ->post(route('reviews.store', $book), [
                'rating' => 5,
                'comment' => 'This inactive book should not accept reviews.',
            ])
            ->assertNotFound();
    }

    public function test_review_create_edit_delete_and_moderation_workflows(): void
    {
        $book = $this->makeBook();
        $user = User::factory()->create(['status' => 'active']);

        $this->actingAs($user)
            ->post(route('reviews.store', $book), [
                'rating' => 5,
                'comment' => 'A very helpful and well-written book.',
            ])
            ->assertRedirect();

        $review = Review::where('user_id', $user->id)->firstOrFail();
        $this->assertFalse((bool) $review->is_approved);

        $this->actingAs($user)
            ->put(route('reviews.update', $review), [
                'rating' => 4,
                'comment' => 'Updated review text that remains useful.',
            ])
            ->assertSessionHasNoErrors();

        $admin = User::factory()->create(['is_admin' => true, 'status' => 'active']);
        $this->actingAs($admin)
            ->patch(route('admin.reviews.approve', $review))
            ->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'is_approved' => true,
            'rating' => 4,
        ]);

        $this->actingAs($user)
            ->delete(route('reviews.destroy', $review))
            ->assertRedirect();
        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    public function test_admin_book_category_user_and_review_management(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true, 'status' => 'active']);
        $user = User::factory()->create(['is_admin' => false, 'status' => 'active']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Application Analytics');

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Science',
                'description' => 'Science and technology books.',
            ])
            ->assertRedirect();
        $category = Category::where('name', 'Science')->firstOrFail();

        $author = Author::create(['name' => 'Science Author', 'slug' => 'science-author']);
        $this->actingAs($admin)
            ->post(route('admin.books.store'), [
                'title' => 'Science Book',
                'isbn' => '1234567890',
                'description' => 'A science book.',
                'author_id' => $author->id,
                'category_id' => $category->id,
                'published_at' => '2025-01-01',
                'publisher' => 'Science Press',
                'pages' => 200,
                'is_active' => true,
                'cover_image' => UploadedFile::fake()->create(
                    'cover.jpg',
                    100,
                    'image/jpeg'
                ),
            ])
            ->assertRedirect();
        $book = Book::where('title', 'Science Book')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.users.suspend', $user))
            ->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'status' => 'suspended']);

        $this->actingAs($admin)
            ->patch(route('admin.users.activate', $user))
            ->assertRedirect();

        $review = Review::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'rating' => 5,
            'comment' => 'A review pending administrator approval.',
            'is_approved' => false,
        ]);
        $this->actingAs($admin)
            ->patch(route('admin.reviews.approve', $review))
            ->assertRedirect();

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertSessionHasErrors('category');

        $this->actingAs($admin)
            ->delete(route('admin.books.destroy', $book))
            ->assertRedirect();
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_regular_user_cannot_access_admin_or_modify_other_users_data(): void
    {
        $owner = User::factory()->create(['status' => 'active']);
        $other = User::factory()->create(['status' => 'active']);
        $book = $this->makeBook();
        $review = Review::create([
            'user_id' => $owner->id,
            'book_id' => $book->id,
            'rating' => 4,
            'comment' => 'Owned by a different user.',
            'is_approved' => false,
        ]);

        $this->actingAs($other)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($other)
            ->put(route('reviews.update', $review), [
                'rating' => 1,
                'comment' => 'This must not update the owner review.',
            ])
            ->assertForbidden();

        $this->actingAs($other)
            ->delete(route('reviews.destroy', $review))
            ->assertForbidden();
    }
}
