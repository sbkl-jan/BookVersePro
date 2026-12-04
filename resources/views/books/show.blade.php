
@extends('layouts.app')

@section('title', $book->title . ' | BookVerse Pro')

@section('styles')

.book-details {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 40px;
    background: white;
    padding: 35px;
    border-radius: 15px;
}

.book-cover {
    background: #eef2ff;
    min-height: 380px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    color: #4338ca;
    font-size: 24px;
    font-weight: bold;
    text-align: center;
}

.book-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.book-info h1 {
    font-size: 32px;
    margin-bottom: 10px;
}

.book-info p {
    margin: 12px 0;
    color: #475569;
}

.book-description {
    margin-top: 25px;
}

.back-link {
    display: inline-block;
    margin-bottom: 25px;
    color: #4338ca;
    text-decoration: none;
}

@media(max-width: 700px) {
    .book-details {
        grid-template-columns: 1fr;
    }
}

@endsection

@section('content')

<div class="container">

    <a href="{{ route('home') }}" class="back-link">
        ← Back to Books
    </a>

    <div class="book-details">

        <div class="book-cover">
            @if($book->cover_image)
                <img src="{{ asset('storage/' . $book->cover_image) }}"
                     alt="{{ $book->title }}">
            @else
                {{ $book->title }}
            @endif
        </div>

        <div class="book-info">

            <h1>{{ $book->title }}</h1>

            <p><strong>Author:</strong> {{ $book->author->name }}</p>

            <p><strong>Category:</strong> {{ $book->category->name }}</p>

            <p><strong>ISBN:</strong> {{ $book->isbn ?? 'Not available' }}</p>

            <p><strong>Publisher:</strong> {{ $book->publisher ?? 'Not available' }}</p>

            <p><strong>Pages:</strong> {{ $book->pages ?? 'Not available' }}</p>

            <p>
                <strong>Published:</strong>
                {{ $book->published_at?->format('d M Y') ?? 'Not available' }}
            </p>

            <div class="book-description">
                <h3>About This Book</h3>

                <p>
                    {{ $book->description ?? 'No description available.' }}
                </p>
            </div>

            <div style="margin-top:25px;">

                @auth
                    <h3>Add to My Reading List</h3>

                    <form method="POST"
                        action="{{ route('reading-list.store', $book) }}"
                        style="margin-top:15px;">

                        @csrf

                        <select name="status"
                                required
                                style="padding:12px; border:1px solid #ddd; border-radius:7px;">

                            <option value="want_to_read">Want to Read</option>
                            <option value="currently_reading">Currently Reading</option>
                            <option value="completed">Completed</option>

                        </select>

                        <button type="submit" class="btn">
                            Save Book
                        </button>

                    </form>

                    <form method="POST"
                          action="{{ route('favorites.store', $book) }}"
                          style="margin-top:12px;">
                        @csrf
                        <button type="submit" class="btn">Add to Favorites</button>
                    </form>
                @else
                    <p>
                        <a href="{{ route('login') }}">Login</a>
                        to add this book to your reading list.
                    </p>
                @endauth

            </div>


        </div>

    </div>

</div>

<hr style="margin:35px 0;">

<section style="margin-top:30px;">

    <h2>Ratings & Reviews</h2>

    <p>
        Average Rating:
        <strong>
            {{ $averageRating ? number_format($averageRating, 1) : 'No ratings yet' }}
        </strong>
        @if($averageRating)
            / 5 ⭐
        @endif
    </p>

    {{-- Success message --}}
    @if(session('success'))
        <p style="color:green;">
            {{ session('success') }}
        </p>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
        <div style="color:red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Submit or edit review --}}
    @auth

        @if($myReview)

            <h3>Your Review</h3>

            <p>
                Status:
                {{ $myReview->is_approved ? 'Approved' : 'Pending Approval' }}
            </p>

            <form method="POST"
                  action="{{ route('reviews.update', $myReview) }}">

                @csrf
                @method('PUT')

                <label>Rating</label>

                <select name="rating" required>
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}"
                            {{ $myReview->rating == $i ? 'selected' : '' }}>
                            {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                        </option>
                    @endfor
                </select>

                <br><br>

                <label>Your Review</label>

                <textarea name="comment"
                          rows="4"
                          required
                          minlength="10"
                          maxlength="2000"
                          style="width:100%;">{{ $myReview->comment }}</textarea>

                <br><br>

                <button type="submit" class="btn">
                    Update Review
                </button>

            </form>

            <form method="POST"
                  action="{{ route('reviews.destroy', $myReview) }}"
                  style="margin-top:10px;"
                  onsubmit="return confirm('Are you sure you want to delete your review?');">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn">
                    Delete Review
                </button>

            </form>

        @else

            <h3>Write a Review</h3>

            <form method="POST"
                  action="{{ route('reviews.store', $book) }}">

                @csrf

                <label>Rating</label>

                <select name="rating" required>
                    <option value="">Select Rating</option>
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}">
                            {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                        </option>
                    @endfor
                </select>

                <br><br>

                <label>Your Review</label>

                <textarea name="comment"
                          rows="4"
                          minlength="10"
                          maxlength="2000"
                          required
                          placeholder="Share your thoughts about this book..."
                          style="width:100%;"></textarea>

                <br><br>

                <button type="submit" class="btn">
                    Submit Review
                </button>

            </form>

        @endif

    @else

        <p>
            <a href="{{ route('login') }}">Log in</a>
            to write a review.
        </p>

    @endauth

    <hr style="margin:25px 0;">

    {{-- Approved reviews --}}
    <h3>Reader Reviews</h3>

    @forelse($book->reviews as $review)

        <div style="background:white;
                    border:1px solid #e2e8f0;
                    border-radius:10px;
                    padding:18px;
                    margin:15px 0;">

            <h4>{{ $review->user->name }}</h4>

            <p>
                <strong>{{ $review->rating }} / 5 ⭐</strong>
            </p>

            <p>{{ $review->comment }}</p>

            <small>
                {{ $review->created_at->format('d M Y') }}
            </small>

        </div>

    @empty

        <p>No approved reviews yet. Be the first to review this book!</p>

    @endforelse

</section>


@endsection
