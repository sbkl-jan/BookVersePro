
@extends('layouts.app')

@section('title', 'Add Category | BookVerse Pro')

@section('content')
<div style="max-width:700px;margin:40px auto;padding:25px;background:white;border:1px solid #e5e7eb;border-radius:12px;">

    <h1>Add New Category</h1>
    <p>Create a category to organize books.</p>

    @if($errors->any())
        <div style="background:#fee2e2;color:#991b1b;padding:12px;margin:15px 0;border-radius:6px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf

        <div style="margin-bottom:20px;">
            <label for="name"><strong>Category Name</strong></label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Example: Programming"
                required
                style="width:100%;padding:12px;margin-top:8px;border:1px solid #cbd5e1;border-radius:6px;"
            >
        </div>

        <div style="margin-bottom:20px;">
            <label for="description"><strong>Description</strong></label>

            <textarea
                id="description"
                name="description"
                rows="5"
                placeholder="Describe this category..."
                style="width:100%;padding:12px;margin-top:8px;border:1px solid #cbd5e1;border-radius:6px;"
            >{{ old('description') }}</textarea>
        </div>

        <button type="submit"
                style="background:#1e293b;color:white;padding:12px 20px;border:0;border-radius:6px;cursor:pointer;">
            Create Category
        </button>

        <a href="{{ route('admin.categories.index') }}"
           style="margin-left:12px;color:#475569;text-decoration:none;">
            Cancel
        </a>
    </form>

</div>
@endsection
