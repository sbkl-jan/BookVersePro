<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $activeBooks = Book::where('is_active', true)->count();
        $inactiveBooks = Book::where('is_active', false)->count();

        $totalUsers = User::count();
        $adminUsers = User::where('is_admin', true)->count();
        $normalUsers = User::where('is_admin', false)->count();
        $suspendedUsers = User::where('status', 'suspended')->count();

        $totalReviews = Review::count();
        $pendingReviews = Review::where('is_approved', false)->count();
        $approvedReviews = Review::where('is_approved', true)->count();

        $totalCategories = Category::count();

        $recentBooks = Book::with(['author', 'category'])->latest()->take(5)->get();
        $recentUsers = User::latest()->take(5)->get();

        $recentReviews = Review::with(['user', 'book'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBooks',
            'activeBooks',
            'inactiveBooks',
            'totalUsers',
            'adminUsers',
            'normalUsers',
            'suspendedUsers',
            'totalReviews',
            'pendingReviews',
            'approvedReviews',
            'totalCategories',
            'recentBooks',
            'recentUsers',
            'recentReviews'
        ));
    }
}
