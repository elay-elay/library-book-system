<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BorrowTransaction;
use App\Models\Student;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::whereIn('role', ['admin', 'librarian'])->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalLibrarians = User::where('role', 'librarian')->count();

        $totalBooks = Book::count();
        $availableBooks = Book::sum('available_quantity');
        $borrowedBooks = BorrowTransaction::whereNull('returned_at')->count();
        $returnedBooks = BorrowTransaction::whereNotNull('returned_at')->count();
        $totalStudents = Student::count();

        $overdueBooks = BorrowTransaction::whereNull('returned_at')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString())
            ->count();

        $recentUsers = User::whereIn('role', ['admin', 'librarian'])
            ->latest()
            ->take(5)
            ->get();

        $recentTransactions = BorrowTransaction::with(['student', 'book', 'processor'])
            ->latest()
            ->take(5)
            ->get();

        $lowStockBooks = Book::where('available_quantity', '<=', 2)
            ->orderBy('available_quantity')
            ->take(5)
            ->get();

        $overdueTransactions = BorrowTransaction::with(['student', 'book'])
            ->whereNull('returned_at')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString())
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalLibrarians',
            'totalBooks',
            'availableBooks',
            'borrowedBooks',
            'returnedBooks',
            'totalStudents',
            'overdueBooks',
            'recentUsers',
            'recentTransactions',
            'lowStockBooks',
            'overdueTransactions'
        ));
    }
}