<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BorrowTransaction;
use App\Models\Student;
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
        $request->merge([
            'student_name' => preg_replace('/\s+/', ' ', trim((string) $request->student_name)),
            'student_number' => trim((string) $request->student_number),
            'course' => $request->filled('course') ? trim((string) $request->course) : null,
            'year_section' => $request->filled('year_section') ? trim((string) $request->year_section) : null,
            'remarks' => $request->filled('remarks') ? trim((string) $request->remarks) : null,
        ]);

        $request->validate([
            'student_name' => ['required', 'string', 'min:2', 'max:255', "regex:/^[\\p{L}\\s\\-.']+$/u", "not_regex:/^[\\s\\-.']+$/u"],
            'student_number' => ['required', 'string', 'max:255'],
            'course' => ['nullable', 'string', 'max:255'],
            'year_section' => ['nullable', 'string', 'max:255'],
            'book_id' => ['required', 'exists:books,id'],
            'due_date' => ['nullable', 'date'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ], [
            'student_name.required' => 'Please enter the student name.',
            'student_name.regex' => 'Student name may only contain letters, spaces, hyphens, periods, and apostrophes.',
            'student_name.not_regex' => 'Please enter a valid student name.',
            'student_name.min' => 'Student name must be at least 2 characters.',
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
            'processed_by' => auth()->id(),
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
