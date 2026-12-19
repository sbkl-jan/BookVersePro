
@extends('layouts.app')

@section('title', 'Dashboard | BookVerse Pro')

@section('content')

<div class="container">

    <h1>Hello, {{ auth()->user()->name }}</h1>
    <p>Your reading journey starts here.</p>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;margin-top:25px;">
        <a href="{{ route('reading-list.index') }}" style="background:white;padding:20px;border-radius:10px;text-decoration:none;color:#1e293b;">
            <h3>Reading List</h3>
            <p>Track your books and progress.</p>
            <strong>{{ $readingCount }} {{ Str::plural('book', $readingCount) }}</strong>
        </a>
        <a href="{{ route('favorites.index') }}" style="background:white;padding:20px;border-radius:10px;text-decoration:none;color:#1e293b;">
            <h3>Favorites</h3>
            <p>View your saved books.</p>
            <strong>{{ $favoriteCount }} {{ Str::plural('book', $favoriteCount) }}</strong>
        </a>
        <a href="{{ route('profile.edit') }}" style="background:white;padding:20px;border-radius:10px;text-decoration:none;color:#1e293b;">
            <h3>Profile</h3>
            <p>Manage account and password.</p>
        </a>
        <div style="background:white;padding:20px;border-radius:10px;color:#1e293b;">
            <h3>Reviews</h3>
            <p>Your submitted reviews.</p>
            <strong>{{ $reviewCount }} {{ Str::plural('review', $reviewCount) }}</strong>
        </div>
    </div>

</div>

@endsection
