
@extends('layouts.app')

@section('title', 'My Reading List | BookVerse Pro')

@section('styles')
    .reading-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px;
    }

    .reading-card {
        background: white;
        padding: 22px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.04);
    }

    .status {
        display: inline-block;
        background: #eef2ff;
        color: #4338ca;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 13px;
        margin-top: 10px;
        text-transform: capitalize;
    }

    .book-link {
        display: inline-block;
        margin-top: 12px;
        color: #4338ca;
        text-decoration: none;
        font-weight: 600;
    }

    .progress-bar {
        width: 100%;
        height: 10px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        margin: 10px 0;
    }

    .progress-fill {
        height: 100%;
        background: #4338ca;
        border-radius: 10px;
    }

    .progress-form label {
        display: block;
        margin-top: 12px;
        font-weight: 600;
    }

    .progress-form input,
    .progress-form select {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
    }

    .progress-form button {
        margin-top: 15px;
        cursor: pointer;
    }

    .success-message {
        color: #15803d;
        background: #dcfce7;
        padding: 12px;
        border-radius: 8px;
        margin: 15px 0;
    }

    .error-message {
        color: #b91c1c;
        background: #fee2e2;
        padding: 12px;
        border-radius: 8px;
        margin: 15px 0;
    }

    .empty-state {
        background: white;
        padding: 30px;
        margin-top: 25px;
        border-radius: 12px;
        text-align: center;
    }
@endsection

@section('content')

<div class="container">

    <h1>My Reading List</h1>

    <p>Track the books you want to read and the books you have completed.</p>

    {{-- Success message --}}
    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="error-message">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Reading list --}}
    @if($books->count() > 0)

        <div class="reading-grid" style="margin-top:25px;">

            @foreach($books as $book)

                @php
                    $currentPage = $book->pivot->current_page ?? 0;
                    $totalPages = $book->pivot->total_pages ?? 0;

                    $percentage = $totalPages > 0
                        ? round(($currentPage / $totalPages) * 100)
                        : 0;
                @endphp

                <div class="reading-card">

                    {{-- Book information --}}
                    <h3>{{ $book->title }}</h3>

                    <p>
                        By {{ $book->author->name ?? 'Unknown Author' }}
                    </p>

                    <p>
                        {{ $book->category->name ?? 'Uncategorized' }}
                    </p>

                    {{-- Reading status --}}
                    <span class="status">
                        {{ str_replace('_', ' ', $book->pivot->status) }}
                    </span>

                    <p>
                        <a class="book-link"
                           href="{{ route('books.show', $book->slug) }}">
                            View Book Details
                        </a>
                    </p>

                    <hr style="margin:18px 0;">

                    {{-- Reading progress --}}
                    <h4>Reading Progress</h4>

                    @if($totalPages > 0)

                        <p>
                            {{ $currentPage }} / {{ $totalPages }} pages
                        </p>

                        <div class="progress-bar">
                            <div class="progress-fill"
                                 style="width: {{ min($percentage, 100) }}%;">
                            </div>
                        </div>

                        <p>
                            <strong>{{ $percentage }}% completed</strong>
                        </p>

                    @else

                        <p>No reading progress recorded yet.</p>

                    @endif

                    <hr style="margin:18px 0;">

                    {{-- Update progress form --}}
                    <h4>Update Reading Progress</h4>

                    <form method="POST"
                          action="{{ route('reading-progress.update', $book) }}"
                          class="progress-form">

                        @csrf
                        @method('PUT')

                        <label for="current_page_{{ $book->id }}">
                            Current Page
                        </label>

                        <input
                            type="number"
                            id="current_page_{{ $book->id }}"
                            name="current_page"
                            min="0"
                            max="{{ $totalPages ?: ($book->pages ?? '') }}"
                            value="{{ $currentPage }}"
                            required
                        >

                        <label for="total_pages_{{ $book->id }}">
                            Total Pages
                        </label>

                        <input
                            type="number"
                            id="total_pages_{{ $book->id }}"
                            name="total_pages"
                            min="1"
                            value="{{ $totalPages ?: ($book->pages ?? '') }}"
                            required
                        >

                        <label for="status_{{ $book->id }}">
                            Reading Status
                        </label>

                        <select
                            id="status_{{ $book->id }}"
                            name="status"
                            required
                        >

                            <option value="want_to_read"
                                {{ $book->pivot->status === 'want_to_read' ? 'selected' : '' }}>
                                Want to Read
                            </option>

                            <option value="currently_reading"
                                {{ $book->pivot->status === 'currently_reading' ? 'selected' : '' }}>
                                Currently Reading
                            </option>

                            <option value="completed"
                                {{ $book->pivot->status === 'completed' ? 'selected' : '' }}>
                                Completed
                            </option>

                        </select>

                        <button type="submit" class="btn">
                            Update Progress
                        </button>

                    </form>

                    <form method="POST"
                          action="{{ route('reading-list.destroy', $book) }}"
                          style="margin-top:10px;"
                          onsubmit="return confirm('Remove this book from your reading list?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn" style="background:#dc2626;">
                            Remove
                        </button>
                    </form>

                </div>

            @endforeach

        </div>

        {{-- Pagination --}}
        <div style="margin-top:25px;">
            {{ $books->links() }}
        </div>

    @else

        {{-- Empty reading list --}}
        <div class="empty-state">

            <h3>Your reading list is empty.</h3>

            <p>
                Explore books and save your first book to start tracking your reading.
            </p>

            <a href="{{ route('home') }}" class="btn">
                Explore Books
            </a>

        </div>

    @endif

</div>

@endsection
