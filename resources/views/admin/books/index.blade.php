
@extends('layouts.app')

@section('title', 'Manage Books | BookVerse Pro')

@section('styles')
    .admin-container {
        max-width: 1100px;
        margin: 30px auto;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
    }

    .book-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    .book-table th,
    .book-table td {
        padding: 14px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
    }

    .book-table th {
        background: #f8fafc;
    }

    .action-link {
        margin-right: 10px;
        text-decoration: none;
        color: #2563eb;
    }

    .delete-button {
        background: #dc2626;
        color: white;
        border: 0;
        padding: 7px 12px;
        border-radius: 5px;
        cursor: pointer;
    }

    .success-message {
        background: #dcfce7;
        color: #166534;
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 6px;
    }

    .status-active {
        color: #15803d;
        font-weight: bold;
    }

    .status-inactive {
        color: #dc2626;
        font-weight: bold;
    }

    .table-wrapper {
        overflow-x: auto;
        background: white;
        border-radius: 10px;
    }
@endsection

@section('content')
<div class="admin-container">

    <div class="admin-header">
        <div>
            <h1>Manage Books</h1>
            <p>View and manage all books in BookVerse Pro.</p>
        </div>

        <a href="{{ route('admin.books.create') }}"
           style="background:#2563eb;color:white;padding:11px 16px;border-radius:6px;text-decoration:none;">
            + Add New Book
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-wrapper">
        <table class="book-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td>{{ $book->id }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author?->name ?? 'N/A' }}</td>
                        <td>{{ $book->category?->name ?? 'N/A' }}</td>

                        <td>
                            @if($book->is_active)
                                <span class="status-active">Active</span>
                            @else
                                <span class="status-inactive">Inactive</span>
                            @endif
                        </td>

                        <td>
                            <a class="action-link"
                               href="{{ route('admin.books.edit', $book) }}">
                                Edit
                            </a>

                            <form action="{{ route('admin.books.destroy', $book) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Are you sure you want to delete this book?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-button">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:30px;">
                            No books found. Add your first book.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $books->links() }}
    </div>

</div>
@endsection
