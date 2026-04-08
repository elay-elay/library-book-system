<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Library Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.alerts')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-sm text-gray-500">Total Books</h3>
                    <p class="text-3xl font-bold">{{ $totalBooks }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-sm text-gray-500">Available Books</h3>
                    <p class="text-3xl font-bold text-green-600">{{ $availableBooks }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-sm text-gray-500">Currently Borrowed</h3>
                    <p class="text-3xl font-bold text-red-600">{{ $borrowedBooks }}</p>
                </div>
            </div>

            <div class="flex gap-3 mb-6">
                <a href="{{ route('books.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Manage Books</a>
                <a href="{{ route('borrow-return.index') }}" class="bg-green-600 text-white px-4 py-2 rounded">Borrow / Return</a>
                <a href="{{ route('history.index') }}" class="bg-gray-700 text-white px-4 py-2 rounded">Borrower History</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-4">Recent Transactions</h3>

                <table class="min-w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-4 py-2 text-left">Student</th>
                            <th class="border px-4 py-2 text-left">Book</th>
                            <th class="border px-4 py-2 text-left">Borrowed At</th>
                            <th class="border px-4 py-2 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentTransactions as $transaction)
                            <tr>
                                <td class="border px-4 py-2">{{ $transaction->student->name }}</td>
                                <td class="border px-4 py-2">{{ $transaction->book->title }}</td>
                                <td class="border px-4 py-2">{{ $transaction->borrowed_at->format('M d, Y h:i A') }}</td>
                                <td class="border px-4 py-2">{{ ucfirst($transaction->status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="border px-4 py-4 text-center text-gray-500">No recent transactions yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>