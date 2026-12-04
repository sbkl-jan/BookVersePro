<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Support\Str;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categoryNames = [
            'Programming' => 'Software development, programming languages, and engineering.',
            'Fiction' => 'Novels and fictional stories.',
            'Science' => 'Science, technology, and scientific discovery.',
        ];

        $categories = [];
        foreach ($categoryNames as $name => $description) {
            $categories[$name] = Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $description]
            );
        }

        $authorDetails = [
            'Robert C. Martin' => 'Software engineer and author known for Clean Code.',
            'George Orwell' => 'English novelist and essayist.',
            'Carl Sagan' => 'Astronomer, planetary scientist, and science communicator.',
        ];

        $authors = [];
        foreach ($authorDetails as $name => $bio) {
            $authors[$name] = Author::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'bio' => $bio]
            );
        }

        $books = [
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'category' => 'Programming', 'isbn' => '9780132350884', 'description' => 'A handbook of agile software craftsmanship.', 'publisher' => 'Prentice Hall', 'published_at' => '2008-08-01', 'pages' => 464],
            ['title' => '1984', 'author' => 'George Orwell', 'category' => 'Fiction', 'isbn' => '9780451524935', 'description' => 'A dystopian novel set in a totalitarian society.', 'publisher' => 'Signet Classics', 'published_at' => '1949-06-08', 'pages' => 328],
            ['title' => 'Cosmos', 'author' => 'Carl Sagan', 'category' => 'Science', 'isbn' => '9780345539434', 'description' => 'An exploration of science, life, and the universe.', 'publisher' => 'Ballantine Books', 'published_at' => '1980-09-01', 'pages' => 384],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['slug' => Str::slug($book['title'])],
                [
                    'title' => $book['title'],
                    'isbn' => $book['isbn'],
                    'description' => $book['description'],
                    'author_id' => $authors[$book['author']]->id,
                    'category_id' => $categories[$book['category']]->id,
                    'publisher' => $book['publisher'],
                    'published_at' => $book['published_at'],
                    'pages' => $book['pages'],
                    'is_active' => true,
                ]
            );
        }
    }
}
