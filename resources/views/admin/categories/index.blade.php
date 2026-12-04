
@extends('layouts.app')

@section('title', 'Manage Categories | BookVerse Pro')

@section('content')
<div style="max-width:1100px;margin:40px auto;">

    <h1>Manage Categories</h1>
    <p>Organize books by category.</p>

    @if(session('success'))
        <div style="background:#dcfce7;color:#166534;padding:12px;margin:15px 0;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#fee2e2;color:#991b1b;padding:12px;margin:15px 0;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <a href="{{ route('admin.categories.create') }}"
       style="display:inline-block;background:#1e293b;color:white;padding:10px 16px;text-decoration:none;border-radius:6px;margin:15px 0;">
        Add Category
    </a>

    <div style="overflow-x:auto;background:white;border-radius:10px;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc;">
                    <th style="padding:14px;text-align:left;">ID</th>
                    <th style="padding:14px;text-align:left;">Name</th>
                    <th style="padding:14px;text-align:left;">Slug</th>
                    <th style="padding:14px;text-align:left;">Books</th>
                    <th style="padding:14px;text-align:left;">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td style="padding:14px;">{{ $category->id }}</td>
                        <td style="padding:14px;">{{ $category->name }}</td>
                        <td style="padding:14px;">{{ $category->slug }}</td>
                        <td style="padding:14px;">{{ $category->books_count }}</td>

                        <td style="padding:14px;">
                            <a href="{{ route('admin.categories.edit', $category) }}">
                                Edit
                            </a>

                            <form action="{{ route('admin.categories.destroy', $category) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Delete this category?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        style="color:#dc2626;border:0;background:none;cursor:pointer;">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:20px;text-align:center;">
                            No categories found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $categories->links() }}
    </div>

</div>
@endsection
