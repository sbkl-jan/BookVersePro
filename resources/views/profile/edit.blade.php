@extends('layouts.app')

@section('title', 'Profile | BookVerse Pro')

@section('content')
<div class="container" style="max-width:700px;">
    <h1>Account Profile</h1>

    @if(session('success'))
        <p style="color:#15803d;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div style="color:#b91c1c;">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" style="background:white;padding:25px;border-radius:12px;margin:20px 0;">
        @csrf
        @method('PUT')
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width:100%;padding:12px;margin:6px 0 16px;">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="width:100%;padding:12px;margin:6px 0 16px;">
        <button type="submit" class="btn">Update Profile</button>
    </form>

    <form method="POST" action="{{ route('profile.password') }}" style="background:white;padding:25px;border-radius:12px;">
        @csrf
        @method('PUT')
        <h2>Change Password</h2>
        <label>Current Password</label>
        <input type="password" name="current_password" required style="width:100%;padding:12px;margin:6px 0 16px;">
        <label>New Password</label>
        <input type="password" name="password" required minlength="8" style="width:100%;padding:12px;margin:6px 0 16px;">
        <label>Confirm New Password</label>
        <input type="password" name="password_confirmation" required minlength="8" style="width:100%;padding:12px;margin:6px 0 16px;">
        <button type="submit" class="btn">Change Password</button>
    </form>
</div>
@endsection
