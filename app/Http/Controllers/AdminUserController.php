<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    
    public function index(Request $request)
    {
        $query = User::query();

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by account status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by role
        if ($request->role === 'admin') {
            $query->where('is_admin', true);
        } elseif ($request->role === 'user') {
            $query->where('is_admin', false);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        $totalUsers = User::count();
        $adminUsers = User::where('is_admin', true)->count();
        $normalUsers = User::where('is_admin', false)->count();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'adminUsers',
            'normalUsers'
        ));
    }


    
    public function suspend(Request $request, User $user)
    {
        // Prevent suspending administrator accounts.
        if ($user->is_admin) {
            abort(403, 'Administrator accounts cannot be suspended.');
        }

        // Prevent an administrator from suspending their own account.
        if ($user->id === $request->user()->id) {
            abort(403, 'You cannot suspend your own account.');
        }

        $user->status = 'suspended';
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User suspended successfully.');
    }

    public function activate(User $user)
    {
        // Administrator accounts should not be changed here.
        if ($user->is_admin) {
            abort(403, 'Administrator accounts cannot be modified here.');
        }

        $user->status = 'active';
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User activated successfully.');
    }

    public function show(User $user)
    {
        $user->loadCount([
            'reviews',
            'readingList',
            'favoriteBooks',
        ]);

        return view('admin.users.show', compact('user'));
    }
}
