<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $books = Book::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('books.index', compact('books', 'search'));
    }

    public function create(): View
    {
        return view('books.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'title' => trim((string) $request->title),
            'author' => preg_replace('/\s+/', ' ', trim((string) $request->author)),
            'isbn' => preg_replace('/\s+/', ' ', trim((string) $request->isbn)),
        ]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'min:2', 'max:255', "regex:/^[\\p{L}\\s\\-.']+$/u", "not_regex:/^[\\s\\-.']+$/u"],
            'isbn' => ['required', 'string', 'regex:/^[\d\s\-]+$/', 'min:10', 'max:50', 'unique:books,isbn'],
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'author.required' => 'Please enter the author name.',
            'author.regex' => 'Author name may only contain letters, spaces, hyphens, periods, and apostrophes.',
            'author.not_regex' => 'Please enter a valid author name.',
            'author.min' => 'Author name must be at least 2 characters.',
            'isbn.required' => 'Please enter the ISBN.',
            'isbn.regex' => 'ISBN must contain only digits, spaces, and hyphens.',
            'isbn.min' => 'ISBN must be at least 10 characters.',
            'isbn.max' => 'ISBN must not exceed 50 characters.',
        ]);

        $validated['available_quantity'] = $validated['quantity'];

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Book added successfully.');
    }

    public function edit(Book $book): View
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $request->merge([
            'title' => trim((string) $request->title),
            'author' => preg_replace('/\s+/', ' ', trim((string) $request->author)),
            'isbn' => preg_replace('/\s+/', ' ', trim((string) $request->isbn)),
        ]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'min:2', 'max:255', "regex:/^[\\p{L}\\s\\-.']+$/u", "not_regex:/^[\\s\\-.']+$/u"],
            'isbn' => ['required', 'string', 'regex:/^[\d\s\-]+$/', 'min:10', 'max:50', 'unique:books,isbn,'.$book->id],
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'author.required' => 'Please enter the author name.',
            'author.regex' => 'Author name may only contain letters, spaces, hyphens, periods, and apostrophes.',
            'author.not_regex' => 'Please enter a valid author name.',
            'author.min' => 'Author name must be at least 2 characters.',
            'isbn.required' => 'Please enter the ISBN.',
            'isbn.regex' => 'ISBN must contain only digits, spaces, and hyphens.',
            'isbn.min' => 'ISBN must be at least 10 characters.',
            'isbn.max' => 'ISBN must not exceed 50 characters.',
        ]);

        $borrowedCopies = $book->quantity - $book->available_quantity;

        if ($validated['quantity'] < $borrowedCopies) {
            return back()
                ->withErrors(['quantity' => 'Quantity cannot be lower than the number of copies currently borrowed.'])
                ->withInput();
        }

        $validated['available_quantity'] = $validated['quantity'] - $borrowedCopies;

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->quantity !== $book->available_quantity) {
            return back()->withErrors(['delete' => 'You cannot delete a book that still has borrowed copies.']);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
}
