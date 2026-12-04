
@extends('layouts.app')

@section('title', 'Admin Dashboard | BookVerse Pro')

@section('styles')
    .admin-dashboard {
        padding: 25px 0;
    }

    .admin-heading {
        margin-bottom: 25px;
    }

    .admin-heading h1 {
        color: #0f172a;
        margin-bottom: 8px;
    }

    .admin-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 20px;
    }

    .admin-card {
        display: block;
        background: white;
        padding: 22px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.04);
    }

    .admin-card h3 {
        color: #64748b;
        font-size: 15px;
        margin-bottom: 10px;
    }

    .admin-number {
        font-size: 30px;
        font-weight: bold;
        color: #4338ca;
    }

    .admin-section {
        background: white;
        padding: 22px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-top: 25px;
        overflow-x: auto;
    }

    .admin-section h2 {
        color: #0f172a;
        font-size: 21px;
        margin-bottom: 18px;
    }

    .admin-link {
        text-decoration: none;
        color: #1e293b;
        transition: 0.2s ease;
    }

    .admin-link:hover {
        transform: translateY(-4px);
        border-color: #4338ca;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .admin-link h3 {
        color: #4338ca;
        font-size: 17px;
    }

    .admin-link p {
        color: #64748b;
        margin: 0;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
    }

    .admin-table th,
    .admin-table td {
        padding: 12px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
    }

    .admin-table th {
        background: #f8fafc;
        color: #475569;
    }

    .admin-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-approved {
        background: #dcfce7;
        color: #166534;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .admin-muted {
        color: #64748b;
    }
@endsection

@section('content')
<div class="container admin-dashboard">

    <div class="admin-heading">
        <h1>Admin Dashboard</h1>
        <p>Welcome, {{ auth()->user()->name }}. Manage your BookVerse Pro application.</p>
    </div>

    {{-- Main Statistics --}}
    <div class="admin-grid">

        <div class="admin-card">
            <h3>Total Books</h3>
            <div class="admin-number">{{ $totalBooks }}</div>
        </div>

        <div class="admin-card">
            <h3>Total Users</h3>
            <div class="admin-number">{{ $totalUsers }}</div>
        </div>

        <div class="admin-card">
            <h3>Total Reviews</h3>
            <div class="admin-number">{{ $totalReviews }}</div>
        </div>

        <div class="admin-card">
            <h3>Pending Reviews</h3>
            <div class="admin-number">{{ $pendingReviews }}</div>
        </div>

    </div>

    {{-- Additional Statistics --}}
    <div class="admin-section">
        <h2>Application Analytics</h2>

        <div class="admin-grid">

            <div class="admin-card">
                <h3>Active Books</h3>
                <div class="admin-number">{{ $activeBooks }}</div>
            </div>

            <div class="admin-card">
                <h3>Inactive Books</h3>
                <div class="admin-number">{{ $inactiveBooks }}</div>
            </div>

            <div class="admin-card">
                <h3>Admin Users</h3>
                <div class="admin-number">{{ $adminUsers }}</div>
            </div>

            <div class="admin-card">
                <h3>Normal Users</h3>
                <div class="admin-number">{{ $normalUsers }}</div>
            </div>

            <div class="admin-card">
                <h3>Suspended Users</h3>
                <div class="admin-number">{{ $suspendedUsers }}</div>
            </div>

            <div class="admin-card">
                <h3>Approved Reviews</h3>
                <div class="admin-number">{{ $approvedReviews }}</div>
            </div>

            <div class="admin-card">
                <h3>Total Categories</h3>
                <div class="admin-number">{{ $totalCategories }}</div>
            </div>

        </div>
    </div>

    {{-- Management Center --}}
    <div class="admin-section">
        <h2>Management Center</h2>
        <p class="admin-muted">Manage every important part of BookVerse Pro.</p>

        <div class="admin-grid">

            <a href="{{ route('admin.books.index') }}" class="admin-card admin-link">
                <h3>📚 Manage Books</h3>
                <p>Add, edit, view and delete books.</p>
            </a>

            <a href="{{ route('admin.categories.index') }}" class="admin-card admin-link">
                <h3>🏷️ Manage Categories</h3>
                <p>Create and organize book categories.</p>
            </a>

            <a href="{{ route('admin.users.index') }}" class="admin-card admin-link">
                <h3>👥 Manage Users</h3>
                <p>View users and manage account status.</p>
            </a>

            <a href="{{ route('admin.reviews.index') }}" class="admin-card admin-link">
                <h3>⭐ Manage Reviews</h3>
                <p>Approve and moderate user reviews.</p>
            </a>

            <a href="{{ route('home') }}" class="admin-card admin-link">
                <h3>🌐 View Website</h3>
                <p>Visit the public BookVerse Pro website.</p>
            </a>

        </div>
    </div>

    {{-- Recent Books --}}
    <div class="admin-section">
        <h2>Recent Books</h2>

        @forelse($recentBooks as $book)
            <p>
                <strong>{{ $book->title }}</strong>
                <span class="admin-muted">
                    — {{ $book->created_at->format('d M Y') }}
                </span>
            </p>
        @empty
            <p class="admin-muted">No books available.</p>
        @endforelse
    </div>

    {{-- Recent Users --}}
    <div class="admin-section">
        <h2>Recent Users</h2>

        @forelse($recentUsers as $user)
            <p>
                <strong>{{ $user->name }}</strong>
                <span class="admin-muted">— {{ $user->email }}</span>
            </p>
        @empty
            <p class="admin-muted">No users registered yet.</p>
        @endforelse
    </div>

    {{-- Recent Reviews --}}
    <div class="admin-section">
        <h2>Recent Reviews</h2>

        @forelse($recentReviews as $review)
            <div style="padding:15px 0; border-bottom:1px solid #e5e7eb;">

                <strong>{{ $review->user->name ?? 'Unknown User' }}</strong>
                reviewed
                <strong>{{ $review->book->title ?? 'Deleted Book' }}</strong>

                <p>Rating: {{ $review->rating }}/5</p>

                <p>
                    Status:
                    @if($review->is_approved)
                        <span class="admin-status status-approved">Approved</span>
                    @else
                        <span class="admin-status status-pending">Pending</span>
                    @endif
                </p>

            </div>
        @empty
            <p class="admin-muted">No reviews submitted yet.</p>
        @endforelse
    </div>

</div>
@endsection
