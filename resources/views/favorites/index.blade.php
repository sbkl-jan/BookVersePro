@extends('layouts.app')

@section('title', 'Favorites | BookVerse Pro')

@section('content')
<div class="container">
    <h1>My Favorites</h1>

    @if(session('success'))
        <p style="color:#15803d;">{{ session('success') }}</p>
    @endif

    @if($books->count())
        <div class="book-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;margin-top:25px;">
            @foreach($books as $book)
                <div style="background:white;border:1px solid #e2e8f0;border-radius:12px;padding:20px;">
                    <h3><a href="{{ route('books.show', $book->slug) }}">{{ $book->title }}</a></h3>
                    <p>{{ $book->author->name }}</p>
                    <form method="POST" action="{{ route('favorites.destroy', $book) }}" style="margin-top:15px;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn" style="background:#dc2626;">Remove</button>
                    </form>
                </div>
            @endforeach
        </div>
        <div style="margin-top:25px;">{{ $books->links() }}</div>
    @else
        <div style="background:white;padding:35px;border-radius:10px;text-align:center;margin-top:25px;">
            <h3>No favorites yet.</h3>
            <p>Save books you want to revisit.</p>
            <a href="{{ route('home') }}" class="btn">Explore Books</a>
        </div>
    @endif
</div>
@endsection
