
@extends('layouts.app')

@section('title', 'Manage Users | BookVerse Pro')

@section('styles')
    .users-container {
        max-width: 1100px;
        margin: 35px auto;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
        margin: 25px 0;
    }

    .stat-card {
        background: white;
        border: 1px solid #e5e7eb;
        padding: 20px;
        border-radius: 10px;
    }

    .users-table-wrapper {
        overflow-x: auto;
        background: white;
        border-radius: 10px;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
    }

    .users-table th,
    .users-table td {
        padding: 14px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
    }

    .users-table th {
        background: #f8fafc;
    }

    .role-admin {
        color: #7c3aed;
        font-weight: bold;
    }

    .role-user {
        color: #15803d;
        font-weight: bold;
    }
@endsection

@section('content')
<div class="users-container">

    <h1>Manage Users</h1>
    <p>View registered users and their account information.</p>

    <form action="{{ route('admin.users.index') }}" method="GET"
        style="display:flex;gap:12px;flex-wrap:wrap;margin:20px 0;">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search name or email"
            style="padding:10px;border:1px solid #cbd5e1;border-radius:6px;flex:1;min-width:200px;"
        >

        <select name="status"
                style="padding:10px;border:1px solid #cbd5e1;border-radius:6px;">
            <option value="">All Statuses</option>
            <option value="active" @selected(request('status') === 'active')>
                Active
            </option>
            <option value="suspended" @selected(request('status') === 'suspended')>
                Suspended
            </option>
        </select>

        <select name="role"
                style="padding:10px;border:1px solid #cbd5e1;border-radius:6px;">
            <option value="">All Roles</option>
            <option value="admin" @selected(request('role') === 'admin')>
                Administrators
            </option>
            <option value="user" @selected(request('role') === 'user')>
                Normal Users
            </option>
        </select>

        <button type="submit"
                style="padding:10px 18px;background:#1e293b;color:white;border:0;border-radius:6px;cursor:pointer;">
            Search
        </button>

        <a href="{{ route('admin.users.index') }}"
        style="padding:10px 18px;background:#e2e8f0;color:#1e293b;text-decoration:none;border-radius:6px;">
            Reset
        </a>
    </form>


    @if(session('success'))
        <div style="background:#dcfce7;color:#166534;padding:12px;margin-bottom:15px;border-radius:6px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Users</h3>
            <h2>{{ $totalUsers }}</h2>
        </div>

        <div class="stat-card">
            <h3>Administrators</h3>
            <h2>{{ $adminUsers }}</h2>
        </div>

        <div class="stat-card">
            <h3>Normal Users</h3>
            <h2>{{ $normalUsers }}</h2>
        </div>
    </div>

    <div class="users-table-wrapper">
        <table class="users-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Account Status</th>
                    <th>Registered On</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>

                        <td>
                            @if($user->is_admin)
                                <span class="role-admin">Administrator</span>
                            @else
                                <span class="role-user">Normal User</span>
                            @endif
                        </td>

                        <td>
                            @if($user->status === 'active')
                                <span style="color:#15803d;font-weight:bold;">Active</span>
                            @else
                                <span style="color:#dc2626;font-weight:bold;">Suspended</span>
                            @endif
                        </td>

                        <td>{{ $user->created_at?->format('d M Y') }}</td>

                        <td>
                            @if(!$user->is_admin && $user->id !== auth()->id())

                                @if($user->status === 'active')
                                    <form action="{{ route('admin.users.suspend', $user) }}"
                                          method="POST"
                                          onsubmit="return confirm('Suspend this user account?');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                style="background:#dc2626;color:white;padding:8px 12px;border:0;border-radius:5px;cursor:pointer;">
                                            Suspend
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.users.activate', $user) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                style="background:#15803d;color:white;padding:8px 12px;border:0;border-radius:5px;cursor:pointer;">
                                            Reactivate
                                        </button>
                                        <a href="{{ route('admin.users.show', $user) }}">
                                            View Details
                                        </a>
                                    </form>
                                @endif

                            @else
                                <span style="color:#64748b;">Protected</span>
                            @endif
                            <a href="{{ route('admin.users.show', $user) }}"
                               style="display:inline-block;margin-top:8px;">
                                View Details
                            </a>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;padding:25px;">
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $users->links() }}
    </div>

</div>
@endsection
