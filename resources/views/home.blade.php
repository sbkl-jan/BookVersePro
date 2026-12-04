
@extends('layouts.app')

@section('title', 'Discover Books | BookVerse Pro')

@section('styles')
    .hero {
        background: #312e81;
        color: white;
        padding: 55px 40px;
        border-radius: 15px;
        margin-bottom: 40px;
    }

    .hero h1 {
        font-size: 38px;
        margin-bottom: 12px;
    }

    .hero p {
        color: #e0e7ff;
        margin-bottom: 20px;
    }

    .section-title {
        margin-bottom: 25px;
    }

    .book-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 24px;
    }

    .book-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        transition: transform 0.2s;
    }

    .book-card:hover {
        transform: translateY(-4px);
    }

    .book-cover {
        height: 220px;
        background: #eef2ff;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
        color: #4338ca;
        font-size: 18px;
        font-weight: bold;
        text-align: center;
        overflow: hidden;
    }

    .book-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .book-card h3 {
        margin-bottom: 8px;
    }

    .book-meta {
        color: #64748b;
        font-size: 14px;
    }

    .empty-message {
        background: white;
        padding: 35px;
        border-radius: 10px;
        text-align: center;
    }

    .pagination {
        margin-top: 30px;
    }

    @media (max-width: 600px) {
        .hero h1 {
            font-size: 27px;
        }

        .hero {
            padding: 30px 20px;
        }
    }
@endsection

@section('content')

<div class="container">

    <section class="hero">
        <h1>Discover Your Next Great Read</h1>

        <p>
            Explore books, discover authors, and build your personal reading journey.
        </p>

        <a href="#books" class="btn">Explore Books</a>
    </section>

    <section id="books">

        
<div class="section-title">
    <h2>Explore Our Books</h2>
    <p>Find something interesting to read.</p>
</div>

<form method="GET" action="{{ route('home') }}"
      style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:30px;">

    <input
        type="text"
        name="search"
        placeholder="Search books or authors..."
        value="{{ request('search') }}"
        style="padding:12px; flex:1; min-width:200px; border:1px solid #ddd; border-radius:7px;"
    >

    <select name="category"
            style="padding:12px; border:1px solid #ddd; border-radius:7px;">

        <option value="">All Categories</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ request('category') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach

    </select>

    <select name="sort"
            style="padding:12px; border:1px solid #ddd; border-radius:7px;">

        <option value="newest" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>
            Newest First
        </option>

        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>
            Oldest First
        </option>

    </select>

    <button type="submit" class="btn">Search</button>

</form>
        @if($books->count() > 0)

            <div class="book-grid">

                @foreach($books as $book)

                    <div class="book-card">

                        <div class="book-cover">

                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}"
                                     alt="{{ $book->title }}">
                            @else
                                {{ $book->title }}
                            @endif

                        </div>

                        <h3>
                            <a href="{{ route('books.show', $book->slug) }}">
                                {{ $book->title }}
                            </a>
                        </h3>

                        <p class="book-meta">
                            By {{ $book->author->name }}
                        </p>

                        <p class="book-meta">
                            {{ $book->category->name }}
                        </p>

                    </div>

                @endforeach

            </div>

            <div class="pagination">
                {{ $books->links() }}
            </div>

        @else

            <div class="empty-message">
                <h3>No books found.</h3>
                <p>Try another title, author, or category.</p>
                <a href="{{ route('home') }}">Clear Filters</a>
            </div>

        @endif

    </section>

</div>

@endsection
