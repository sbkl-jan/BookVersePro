<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['author', 'category'])
            ->where('is_active', true);

        // Search by book title or author name
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('author', function ($authorQuery) use ($search) {
                        $authorQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // Sort books
        $sort = $request->input('sort', 'newest');
        if (! in_array($sort, ['newest', 'oldest'], true)) {
            $sort = 'newest';
        }

        if ($sort === 'oldest') {
            $query->oldest();
        } else {
            $query->latest();
        }

        $books = $query->paginate(12)->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('home', compact('books', 'categories'));
    }

    public function show(string $slug)
    {
        $book = Book::with([
            'author',
            'category',
            'reviews' => function ($query) {
                $query->where('is_approved', true)
                    ->with('user')
                    ->latest();
            },
        ])
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $myReview = auth()->check()
            ? $book->reviews()->where('user_id', auth()->id())->first()
            : null;

        $averageRating = $book->reviews->avg('rating');

        return view('books.show', compact(
            'book',
            'myReview',
            'averageRating'
        ));
    }
}
