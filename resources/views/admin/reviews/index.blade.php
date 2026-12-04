
@extends('layouts.app')

@section('title', 'Manage Reviews | BookVerse Pro')

@section('styles')
    .review-container {
        max-width: 1100px;
        margin: 35px auto;
    }

    .review-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 18px;
    }

    .review-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .approve-btn, .delete-btn {
        border: none;
        padding: 9px 14px;
        border-radius: 6px;
        cursor: pointer;
        color: white;
    }

    .approve-btn {
        background: #15803d;
    }

    .delete-btn {
        background: #dc2626;
    }

    .pending-label {
        color: #b45309;
        font-weight: bold;
    }

    .approved-label {
        color: #15803d;
        font-weight: bold;
    }
@endsection

@section('content')
<div class="review-container">

    <h1>Manage Reviews</h1>
    <p>Review and moderate user-submitted book reviews.</p>

    <div class="review-card">
        <h3>Total Pending Reviews: {{ $pendingReviews }}</h3>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7;color:#166534;padding:12px;margin-bottom:15px;border-radius:6px;">
            {{ session('success') }}
        </div>
    @endif

    @forelse($reviews as $review)
        <div class="review-card">

            <h3>{{ $review->book?->title ?? 'Book unavailable' }}</h3>

            <p>
                <strong>Reviewer:</strong>
                {{ $review->user?->name ?? 'User unavailable' }}
            </p>

            <p>
                <strong>Rating:</strong>
                {{ $review->rating }} / 5
            </p>

            <p>{{ $review->comment }}</p>

            <p>
                <strong>Status:</strong>

                @if($review->is_approved)
                    <span class="approved-label">Approved</span>
                @else
                    <span class="pending-label">Pending Approval</span>
                @endif
            </p>

            <div class="review-actions">

                @if(!$review->is_approved)
                    <form action="{{ route('admin.reviews.approve', $review) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="approve-btn">
                            Approve Review
                        </button>
                    </form>
                @endif

                <form action="{{ route('admin.reviews.destroy', $review) }}"
                      method="POST"
                      onsubmit="return confirm('Delete this review permanently?');">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="delete-btn">
                        Delete Review
                    </button>
                </form>

            </div>

        </div>
    @empty
        <div class="review-card">
            <p>No reviews have been submitted yet.</p>
        </div>
    @endforelse

    <div style="margin-top:20px;">
        {{ $reviews->links() }}
    </div>

</div>
@endsection
