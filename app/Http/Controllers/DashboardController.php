<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BorrowTransaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalBooks = Book::sum('quantity');
        $availableBooks = Book::sum('available_quantity');
        $borrowedBooks = BorrowTransaction::whereNull('returned_at')->count();

        $recentTransactions = BorrowTransaction::with(['student', 'book'])
            ->latest('borrowed_at')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalBooks',
            'availableBooks',
            'borrowedBooks',
            'recentTransactions'
        ));
    }
}