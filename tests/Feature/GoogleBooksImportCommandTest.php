<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleBooksImportCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_import_creates_database_records(): void
    {
        Http::fake([
            'https://www.googleapis.com/books/v1/volumes*' => Http::response([
                'totalItems' => 1,
                'items' => [[
                    'id' => 'volume-success',
                    'volumeInfo' => [
                        'title' => 'Clean Architecture',
                        'authors' => ['Robert C. Martin'],
                        'description' => 'A guide to software architecture.',
                        'publisher' => 'Prentice Hall',
                        'publishedDate' => '2017',
                        'pageCount' => 432,
                        'language' => 'en',
                        'categories' => ['Computers'],
                        'industryIdentifiers' => [
                            ['type' => 'ISBN_13', 'identifier' => '9780134494166'],
                        ],
                    ],
                ]],
            ], 200),
        ]);

        config([
            'googlebooks.request_delay_ms' => 0,
            'googlebooks.retries' => 1,
        ]);

        $this->artisan('books:import-google', [
            '--limit' => 1,
            '--per-query' => 1,
        ])
            ->assertSuccessful();

        $this->assertDatabaseHas('authors', ['name' => 'Robert C. Martin']);
        $this->assertDatabaseHas('categories', ['name' => 'Computers']);
        $this->assertDatabaseHas('books', [
            'title' => 'Clean Architecture',
            'google_books_volume_id' => 'volume-success',
            'isbn' => '9780134494166',
            'language' => 'en',
            'is_active' => true,
        ]);
    }

    public function test_existing_volume_or_isbn_is_reported_as_duplicate(): void
    {
        $author = Author::create(['name' => 'Existing Author', 'slug' => 'existing-author']);
        $category = Category::create(['name' => 'Existing Category', 'slug' => 'existing-category']);
        Book::create([
            'title' => 'Existing Book',
            'slug' => 'existing-book',
            'google_books_volume_id' => 'volume-duplicate',
            'isbn' => '9780134494166',
            'author_id' => $author->id,
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        Http::fake([
            'https://www.googleapis.com/books/v1/volumes*' => Http::response([
                'totalItems' => 1,
                'items' => [[
                    'id' => 'volume-duplicate',
                    'volumeInfo' => [
                        'title' => 'Duplicate Book',
                        'authors' => ['Another Author'],
                        'industryIdentifiers' => [
                            ['type' => 'ISBN_13', 'identifier' => '9780134494166'],
                        ],
                    ],
                ]],
            ], 200),
        ]);

        config([
            'googlebooks.request_delay_ms' => 0,
            'googlebooks.retries' => 1,
        ]);

        $this->artisan('books:import-google', [
            '--limit' => 1,
            '--per-query' => 1,
        ])
            ->assertSuccessful()
            ->expectsOutputToContain('Duplicates');

        $this->assertDatabaseCount('books', 1);
    }

    public function test_api_failure_is_reported_and_does_not_import_records(): void
    {
        Http::fake([
            'https://www.googleapis.com/books/v1/volumes*' => Http::response(
                ['error' => 'Unavailable'],
                503
            ),
        ]);

        config([
            'googlebooks.request_delay_ms' => 0,
            'googlebooks.retries' => 1,
        ]);

        $this->artisan('books:import-google', [
            '--limit' => 1,
            '--per-query' => 1,
        ])
            ->assertFailed();

        $this->assertDatabaseCount('books', 0);
    }

    public function test_dry_run_does_not_write_records(): void
    {
        Http::fake([
            'https://www.googleapis.com/books/v1/volumes*' => Http::response([
                'totalItems' => 1,
                'items' => [[
                    'id' => 'volume-dry-run',
                    'volumeInfo' => [
                        'title' => 'Dry Run Book',
                        'authors' => ['Dry Run Author'],
                        'categories' => ['Computers'],
                    ],
                ]],
            ], 200),
        ]);

        config([
            'googlebooks.request_delay_ms' => 0,
            'googlebooks.retries' => 1,
        ]);

        $this->artisan('books:import-google', [
            '--limit' => 1,
            '--per-query' => 1,
            '--dry-run' => true,
        ])
            ->assertSuccessful();

        $this->assertDatabaseCount('books', 0);
        $this->assertDatabaseCount('authors', 0);
        $this->assertDatabaseCount('categories', 0);
    }
}
