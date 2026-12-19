<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class ReadingListController extends Controller
{
    // Display the logged-in user's reading list
    public function index()
    {
        $books = auth()->user()
            ->readingList()
            ->with(['author', 'category'])
            ->latest('book_user.created_at')
            ->paginate(12);

        return view('reading-list.index', compact('books'));
    }

    // Add a book to the reading list
    public function store(Request $request, Book $book)
    {
        abort_unless($book->is_active, 404);

        $validated = $request->validate([
            'status' => [
                'required',
                'in:want_to_read,currently_reading,completed',
            ],
        ]);

        $pivotData = [
            'status' => $validated['status'],
            'total_pages' => $book->pages,
        ];

        if ($validated['status'] === 'want_to_read') {
            $pivotData['current_page'] = 0;
            $pivotData['started_at'] = null;
            $pivotData['completed_at'] = null;
        } elseif ($validated['status'] === 'currently_reading') {
            $pivotData['started_at'] = now()->toDateString();
            $pivotData['completed_at'] = null;
        }

        if ($validated['status'] === 'completed' && $book->pages) {
            $pivotData['current_page'] = $book->pages;
            $pivotData['completed_at'] = now()->toDateString();
        }

        auth()->user()->readingList()->syncWithoutDetaching([
            $book->id => $pivotData,
        ]);

        return redirect()
            ->route('reading-list.index')
            ->with('success', 'Book added to your reading list.');
    }

    // Update reading progress
    public function updateProgress(Request $request, Book $book)
    {
        abort_unless($book->is_active, 404);

        $validated = $request->validate([
            'current_page' => ['required', 'integer', 'min:0'],
            'total_pages' => ['required', 'integer', 'min:1'],
            'status' => [
                'required',
                'in:want_to_read,currently_reading,completed',
            ],
        ]);

        if ($validated['current_page'] > $validated['total_pages']) {
            return back()
                ->withErrors([
                    'current_page' => 'Current page cannot exceed total pages.',
                ])
                ->withInput();
        }

        if ($book->pages && $validated['total_pages'] !== $book->pages) {
            return back()
                ->withErrors([
                    'total_pages' => "Total pages must match this book's published page count ({$book->pages}).",
                ])
                ->withInput();
        }

        $user = $request->user();

        $readingEntry = $user->readingList()
            ->where('books.id', $book->id)
            ->first();

        if (! $readingEntry) {
            abort(404, 'This book is not in your reading list.');
        }

        $pivotData = [
            'current_page' => $validated['current_page'],
            'total_pages' => $validated['total_pages'],
            'status' => $validated['status'],
        ];

        if ($validated['status'] === 'want_to_read') {
            $pivotData['current_page'] = 0;
            $pivotData['started_at'] = null;
            $pivotData['completed_at'] = null;
        } elseif ($validated['status'] === 'currently_reading') {
            $pivotData['started_at'] = now()->toDateString();
            $pivotData['completed_at'] = null;
        }

        if ($validated['status'] === 'completed') {
            $pivotData['current_page'] = $book->pages ?: $validated['total_pages'];
            $pivotData['total_pages'] = $book->pages ?: $validated['total_pages'];
            $pivotData['completed_at'] = now()->toDateString();
        }

        $user->readingList()->updateExistingPivot($book->id, $pivotData);

        return back()->with('success', 'Reading progress updated successfully.');
    }

    public function destroy(Request $request, Book $book)
    {
        $request->user()->readingList()->detach($book->id);

        return back()->with('success', 'Book removed from your reading list.');
    }
}
