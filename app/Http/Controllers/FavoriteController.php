<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $books = $request->user()
            ->favoriteBooks()
            ->with(['author', 'category'])
            ->latest('favorites.created_at')
            ->paginate(12);

        return view('favorites.index', compact('books'));
    }

    public function store(Request $request, Book $book)
    {
        abort_unless($book->is_active, 404);

        $request->user()->favoriteBooks()->syncWithoutDetaching([$book->id]);

        return back()->with('success', 'Book added to favorites.');
    }

    public function destroy(Request $request, Book $book)
    {
        $request->user()->favoriteBooks()->detach($book->id);

        return back()->with('success', 'Book removed from favorites.');
    }
}
