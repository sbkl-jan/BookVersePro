
@extends('layouts.app')

@section('title', 'User Details | BookVerse Pro')

@section('content')
<div style="max-width:900px;margin:40px auto;padding:25px;">

    <h1>User Details</h1>

    <div style="background:white;border:1px solid #e5e7eb;border-radius:12px;padding:25px;margin-top:20px;">

        <h2>{{ $user->name }}</h2>

        <p><strong>Email:</strong> {{ $user->email }}</p>

        <p>
            <strong>Role:</strong>
            {{ $user->is_admin ? 'Administrator' : 'Normal User' }}
        </p>

        <p>
            <strong>Status:</strong>
            {{ ucfirst($user->status) }}
        </p>

        <p>
            <strong>Registered:</strong>
            {{ $user->created_at?->format('d M Y') }}
        </p>

        <hr>

        <h3>Activity Summary</h3>

        <p><strong>Total Reviews:</strong> {{ $user->reviews_count }}</p>

        <p><strong>Reading List Books:</strong> {{ $user->reading_list_count }}</p>

        <p><strong>Favorite Books:</strong> {{ $user->favorite_books_count }}</p>

        <a href="{{ route('admin.users.index') }}"
           style="display:inline-block;margin-top:20px;padding:10px 18px;background:#1e293b;color:white;text-decoration:none;border-radius:6px;">
            Back to Users
        </a>

    </div>
</div>
@endsection
