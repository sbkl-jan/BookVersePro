
@extends('layouts.app')

@section('title', 'Add New Book | BookVerse Pro')

@section('content')
<div style="max-width:800px;margin:35px auto;padding:25px;background:white;border-radius:12px;">

    <h1>Add New Book</h1>
    <p>Enter the book details below.</p>

    @if($errors->any())
        <div style="background:#fee2e2;color:#991b1b;padding:12px;margin:15px 0;border-radius:6px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom:15px;">
            <label>Book Title *</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   style="width:100%;padding:10px;margin-top:5px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>ISBN</label>
            <input type="text" name="isbn" value="{{ old('isbn') }}"
                   style="width:100%;padding:10px;margin-top:5px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Author *</label>
            <select name="author_id" required style="width:100%;padding:10px;margin-top:5px;">
                <option value="">Select Author</option>
                @foreach($authors as $author)
                    <option value="{{ $author->id }}" @selected(old('author_id') == $author->id)>
                        {{ $author->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom:15px;">
            <label>Category *</label>
            <select name="category_id" required style="width:100%;padding:10px;margin-top:5px;">
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom:15px;">
            <label>Description</label>
            <textarea name="description" rows="4"
                      style="width:100%;padding:10px;margin-top:5px;">{{ old('description') }}</textarea>
        </div>

        <div style="margin-bottom:15px;">
            <label>Publisher</label>
            <input type="text" name="publisher" value="{{ old('publisher') }}"
                   style="width:100%;padding:10px;margin-top:5px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Publication Date</label>
            <input type="date" name="published_at" value="{{ old('published_at') }}"
                   style="width:100%;padding:10px;margin-top:5px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Total Pages</label>
            <input type="number" name="pages" value="{{ old('pages') }}" min="1"
                   style="width:100%;padding:10px;margin-top:5px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Book Cover (JPG, PNG, WEBP; max 2 MB)</label>
            <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp">
        </div>

        <div style="margin-bottom:20px;">
            <label>
                <input type="checkbox" name="is_active" value="1"
                       @checked(old('is_active', true))>
                Make this book visible to readers
            </label>
        </div>

        <button type="submit"
                style="background:#2563eb;color:white;padding:12px 20px;border:0;border-radius:6px;cursor:pointer;">
            Save Book
        </button>

        <a href="{{ route('admin.books.index') }}"
           style="margin-left:12px;color:#475569;text-decoration:none;">
            Cancel
        </a>
    </form>
</div>
@endsection
