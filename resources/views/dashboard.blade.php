<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">
                Monitor book inventory, borrowing activity, and recent transactions.
            </p>
        </div>
    </x-slot>

    <section class="space-y-6">
        @include('partials.alerts')

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div class="stat-card">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="stat-label">Total Books</p>
                        <p class="stat-value">{{ $totalBooks }}</p>
                    </div>

                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-green-100 text-3xl shadow-sm dark:bg-green-900/60">
                        📚
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="stat-label">Available Books</p>
                        <p class="stat-value text-green-700 dark:text-green-300">{{ $availableBooks }}</p>
                    </div>

                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-yellow-100 text-3xl shadow-sm dark:bg-yellow-900/30">
                        ✔
                    </div>
                </div>
            </div>

            <div class="stat-card sm:col-span-2 lg:col-span-1">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="stat-label">Currently Borrowed</p>
                        <p class="stat-value text-yellow-600 dark:text-yellow-300">{{ $borrowedBooks }}</p>
                    </div>

                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-green-100 text-3xl shadow-sm dark:bg-green-900/60">
                        🔖
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-3">
            <a href="{{ route('books.index') }}" class="btn-primary">
                Manage Books
            </a>

            <a href="{{ route('borrow-return.index') }}" class="btn-gold">
                Borrow / Return
            </a>

            <a href="{{ route('history.index') }}" class="btn-dark">
                Borrower History
            </a>
        </div>

        <div class="table-card">
            <div class="border-b border-green-200 p-6 dark:border-green-900/60">
                <h2 class="text-lg font-black text-green-950 dark:text-white">
                    Recent Transactions
                </h2>
                <p class="mt-1 text-sm font-medium text-green-700 dark:text-green-100">
                    Latest borrowing and return activity from your records.
                </p>
            </div>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Book</th>
                            <th>Borrowed At</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-green-100 dark:divide-green-900/60">
                        @forelse ($recentTransactions as $transaction)
                            <tr class="transition hover:bg-green-50 dark:hover:bg-green-900/40">
                                <td class="font-black">
                                    {{ $transaction->student->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $transaction->book->title ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $transaction->borrowed_at ? $transaction->borrowed_at->format('M d, Y h:i A') : 'N/A' }}
                                </td>

                                <td>
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-black text-green-800 dark:bg-green-900 dark:text-green-100">
                                        {{ ucfirst($transaction->status ?? 'N/A') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-green-700 dark:text-green-100">
                                    No recent transactions yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-app-layout>