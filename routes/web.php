<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowReturnController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('auth')->get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if (auth()->user()->role === 'librarian') {
        return redirect()->route('librarian.dashboard');
    }

    abort(403, 'Unauthorized');
})->name('dashboard');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', AdminUserController::class)->except(['show']);
    });

Route::middleware(['auth', 'role:librarian'])->group(function () {
    Route::get('/librarian/dashboard', [DashboardController::class, 'index'])->name('librarian.dashboard');
});

Route::middleware(['auth', 'role:admin,librarian'])->group(function () {
    Route::resource('books', BookController::class)->except(['show']);

    Route::get('/borrow-return', [BorrowReturnController::class, 'index'])->name('borrow-return.index');
    Route::post('/borrow-return/borrow', [BorrowReturnController::class, 'storeBorrow'])->name('borrow-return.storeBorrow');
    Route::post('/borrow-return/return/{id}', [BorrowReturnController::class, 'returnBook'])->name('borrow-return.return');

    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';