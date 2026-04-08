<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Book;
use App\Models\BorrowTransaction;
use Illuminate\Http\Request;

class BorrowReturnController extends Controller
{
    public function index()
    {
        $books = Book::where('available_quantity', '>', 0)->get();

        $currentBorrows = BorrowTransaction::with(['student', 'book'])
            ->whereNull('returned_at')
            ->latest()
            ->paginate(10);

        return view('borrow-return.index', compact('books', 'currentBorrows'));
    }

    public function storeBorrow(Request $request)
    {
        $request->validate([
            'student_name' => ['required', 'string', 'max:255'],
            'student_number' => ['required', 'string', 'max:255'],
            'course' => ['nullable', 'string', 'max:255'],
            'year_section' => ['nullable', 'string', 'max:255'],
            'book_id' => ['required', 'exists:books,id'],
            'due_date' => ['nullable', 'date'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->available_quantity <= 0) {
            return back()->with('error', 'This book is currently unavailable.')->withInput();
        }

        $student = Student::firstOrCreate(
            ['student_number' => $request->student_number],
            [
                'name' => $request->student_name,
                'course' => $request->course,
                'year_section' => $request->year_section,
            ]
        );

        if (! $student->wasRecentlyCreated) {
            $student->update([
                'name' => $request->student_name,
                'course' => $request->course,
                'year_section' => $request->year_section,
            ]);
        }

        BorrowTransaction::create([
            'student_id' => $student->id,
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'due_date' => $request->due_date ?: null,
            'remarks' => $request->remarks,
            'status' => 'borrowed',
        ]);

        $book->decrement('available_quantity');

        return redirect()->route('borrow-return.index')->with('success', 'Borrow transaction recorded successfully.');
    }

    public function returnBook($id)
    {
        $transaction = BorrowTransaction::with('book')->findOrFail($id);

        if ($transaction->returned_at) {
            return redirect()->route('borrow-return.index')->with('error', 'This book has already been returned.');
        }

        $transaction->update([
            'returned_at' => now(),
            'status' => 'returned',
        ]);

        $transaction->book->increment('available_quantity');

        return redirect()->route('borrow-return.index')->with('success', 'Book returned successfully.');
    }
}