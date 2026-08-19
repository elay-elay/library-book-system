<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Borrow / Return</h1>
            <p class="page-subtitle">Record borrowing activity and process returned books.</p>
        </div>
    </x-slot>

    <section class="space-y-6">
        @include('partials.alerts')

        <div class="gc-card">
            <div class="mb-6">
                <h2 class="text-lg font-black text-green-950 dark:text-white">
                    Record Borrow Transaction
                </h2>
                <p class="mt-1 text-sm font-medium text-green-700 dark:text-green-100">
                    Enter student and book details to create a borrowing record.
                </p>
            </div>

            <form method="POST" action="{{ route('borrow-return.storeBorrow') }}" class="grid grid-cols-1 gap-5 md:grid-cols-2">
                @csrf

                <div>
                    <label for="student_name" class="input-label">Student Name</label>
                    <input
                        id="student_name"
                        type="text"
                        name="student_name"
                        value="{{ old('student_name') }}"
                        class="input-field"
                        pattern="[\p{L}\s\-.']+"
                        title="Only letters, spaces, hyphens, periods, and apostrophes are allowed."
                        required
                    >
                </div>

                <div>
                    <label for="student_number" class="input-label">Student ID</label>
                    <input
                        id="student_number"
                        type="text"
                        name="student_number"
                        value="{{ old('student_number') }}"
                        class="input-field"
                        required
                    >
                </div>

                <div>
                    <label for="course" class="input-label">Course</label>
                    <input
                        id="course"
                        type="text"
                        name="course"
                        value="{{ old('course') }}"
                        class="input-field"
                    >
                </div>

                <div>
                    <label for="year_section" class="input-label">Year / Section</label>
                    <input
                        id="year_section"
                        type="text"
                        name="year_section"
                        value="{{ old('year_section') }}"
                        class="input-field"
                    >
                </div>

                <div>
                    <label for="book_id" class="input-label">Book</label>
                    <select id="book_id" name="book_id" class="input-field" required>
                        <option value="">Select book</option>

                        @foreach ($books as $book)
                            <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                {{ $book->title }} (Available: {{ $book->available_quantity }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="due_date" class="input-label">Due Date</label>
                    <input
                        id="due_date"
                        type="date"
                        name="due_date"
                        value="{{ old('due_date') }}"
                        class="input-field"
                    >
                </div>

                <div class="md:col-span-2">
                    <label for="remarks" class="input-label">Remarks</label>
                    <input
                        id="remarks"
                        type="text"
                        name="remarks"
                        value="{{ old('remarks') }}"
                        class="input-field"
                    >
                </div>

                <div class="md:col-span-2">
                    <button type="submit" class="btn-primary w-full sm:w-auto">
                        Borrow Book
                    </button>
                </div>
            </form>
        </div>

        <div class="table-card">
            <div class="border-b border-green-200 p-6 dark:border-green-900/60">
                <h2 class="text-lg font-black text-green-950 dark:text-white">
                    Currently Borrowed Books
                </h2>
                <p class="mt-1 text-sm font-medium text-green-700 dark:text-green-100">
                    Active borrowing records that are not yet returned.
                </p>
            </div>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Course</th>
                            <th>Year / Section</th>
                            <th>Book</th>
                            <th>Borrowed At</th>
                            <th>Due Date</th>
                            <th>Remarks</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-green-100 dark:divide-green-900/60">
                        @forelse ($currentBorrows as $transaction)
                            <tr class="transition hover:bg-green-50 dark:hover:bg-green-900/40">
                                <td>{{ $transaction->student->student_number ?? 'N/A' }}</td>
                                <td class="font-black">{{ $transaction->student->name ?? 'N/A' }}</td>
                                <td>{{ $transaction->student->course ?? 'N/A' }}</td>
                                <td>{{ $transaction->student->year_section ?? 'N/A' }}</td>
                                <td>{{ $transaction->book->title ?? 'N/A' }}</td>
                                <td>{{ $transaction->borrowed_at->format('M d, Y h:i A') }}</td>
                                <td>
                                    {{ $transaction->due_date ? \Carbon\Carbon::parse($transaction->due_date)->format('M d, Y') : 'N/A' }}
                                </td>
                                <td>{{ $transaction->remarks ?? 'N/A' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('borrow-return.return', $transaction->id) }}">
                                        @csrf

                                        <button type="submit" class="btn-gold px-3 py-1.5 text-xs">
                                            Return
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-10 text-center text-green-700 dark:text-green-100">
                                    No active borrow records.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-green-100 p-4 dark:border-green-900/60">
                {{ $currentBorrows->links() }}
            </div>
        </div>
    </section>
</x-app-layout>