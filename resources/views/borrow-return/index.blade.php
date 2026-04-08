<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Borrow / Return Form
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alerts --}}
            @include('partials.alerts')

            {{-- Borrow Form --}}
            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h3 class="text-lg font-semibold mb-4">Record Borrow Transaction</h3>

                <form method="POST" action="{{ route('borrow-return.storeBorrow') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf

                    <div>
                        <label class="block mb-1">Student Name</label>
                        <input type="text" name="student_name" value="{{ old('student_name') }}" class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div>
                        <label class="block mb-1">Student ID</label>
                        <input type="text" name="student_number" value="{{ old('student_number') }}" class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div>
                        <label class="block mb-1">Course</label>
                        <input type="text" name="course" value="{{ old('course') }}" class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="block mb-1">Year / Section</label>
                        <input type="text" name="year_section" value="{{ old('year_section') }}" class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="block mb-1">Book</label>
                        <select name="book_id" class="w-full border rounded px-3 py-2" required>
                            <option value="">Select book</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                    {{ $book->title }} (Available: {{ $book->available_quantity }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block mb-1">Due Date</label>
                        <input type="date" name="due_date" value="{{ old('due_date') }}" class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block mb-1">Remarks</label>
                        <input type="text" name="remarks" value="{{ old('remarks') }}" class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="md:col-span-2">
                        <button class="bg-green-600 text-white px-4 py-2 rounded">
                            Borrow Book
                        </button>
                    </div>
                </form>
            </div>

            {{-- Current Borrowed Books --}}
           <div class="bg-white p-6 rounded-lg shadow">
    <h3 class="text-lg font-semibold mb-4">Currently Borrowed Books</h3>

    <table class="min-w-full border">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2 text-left">Student ID</th>
                <th class="border px-4 py-2 text-left">Student Name</th>
                <th class="border px-4 py-2 text-left">Course</th>
                <th class="border px-4 py-2 text-left">Year / Section</th>
                <th class="border px-4 py-2 text-left">Book</th>
                <th class="border px-4 py-2 text-left">Borrowed At</th>
                <th class="border px-4 py-2 text-left">Due Date</th>
                <th class="border px-4 py-2 text-left">Remarks</th>
                <th class="border px-4 py-2 text-left">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($currentBorrows as $transaction)
                <tr>
                    <td class="border px-4 py-2">
                        {{ $transaction->student->student_number ?? 'N/A' }}
                    </td>

                    <td class="border px-4 py-2">
                        {{ $transaction->student->name ?? 'N/A' }}
                    </td>

                    <td class="border px-4 py-2">
                        {{ $transaction->student->course ?? 'N/A' }}
                    </td>

                    <td class="border px-4 py-2">
                        {{ $transaction->student->year_section ?? 'N/A' }}
                    </td>

                    <td class="border px-4 py-2">
                        {{ $transaction->book->title ?? 'N/A' }}
                    </td>

                    <td class="border px-4 py-2">
                        {{ $transaction->borrowed_at->format('M d, Y h:i A') }}
                    </td>

                    <td class="border px-4 py-2">
                        {{ $transaction->due_date ? \Carbon\Carbon::parse($transaction->due_date)->format('M d, Y') : 'N/A' }}
                    </td>

                    <td class="border px-4 py-2">
                        {{ $transaction->remarks ?? 'N/A' }}
                    </td>

                    <td class="border px-4 py-2">
                        <form method="POST" action="{{ route('borrow-return.return', $transaction->id) }}">
                            @csrf
                            <button class="bg-blue-600 text-white px-3 py-1 rounded">
                                Return
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="border px-4 py-4 text-center text-gray-500">
                        No active borrow records.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $currentBorrows->links() }}
    </div>
</div>
        </div>
    </div>
</x-app-layout>