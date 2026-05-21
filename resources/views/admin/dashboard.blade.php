<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Admin Portal</h1>
            <p class="page-subtitle">
                Manage users, monitor library activity, track books, and oversee borrowing performance.
            </p>
        </div>
    </x-slot>

    <section class="space-y-6">
        @include('partials.alerts')

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="stat-card">
                <p class="stat-label">Total Users</p>
                <p class="stat-value">{{ $totalUsers }}</p>
            </div>

            <div class="stat-card">
                <p class="stat-label">Admins</p>
                <p class="stat-value text-green-700 dark:text-green-300">{{ $totalAdmins }}</p>
            </div>

            <div class="stat-card">
                <p class="stat-label">Librarians</p>
                <p class="stat-value text-yellow-600 dark:text-yellow-300">{{ $totalLibrarians }}</p>
            </div>

            <div class="stat-card">
                <p class="stat-label">Registered Students</p>
                <p class="stat-value">{{ $totalStudents }}</p>
            </div>

            <div class="stat-card">
                <p class="stat-label">Total Book Titles</p>
                <p class="stat-value">{{ $totalBooks }}</p>
            </div>

            <div class="stat-card">
                <p class="stat-label">Available Copies</p>
                <p class="stat-value text-green-700 dark:text-green-300">{{ $availableBooks }}</p>
            </div>

            <div class="stat-card">
                <p class="stat-label">Currently Borrowed</p>
                <p class="stat-value text-yellow-600 dark:text-yellow-300">{{ $borrowedBooks }}</p>
            </div>

            <div class="stat-card">
                <p class="stat-label">Overdue Books</p>
                <p class="stat-value text-red-500">{{ $overdueBooks }}</p>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <a href="{{ route('admin.users.index') }}" class="btn-primary">
                Manage Users
            </a>

            <a href="{{ route('admin.users.create') }}" class="btn-gold">
                Add User
            </a>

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

        <div class="grid gap-5 lg:grid-cols-2">
            <div class="table-card">
                <div class="border-b border-green-200 p-6 dark:border-green-900/60">
                    <h2 class="text-lg font-black text-green-950 dark:text-white">
                        Recent Users
                    </h2>
                    <p class="mt-1 text-sm font-medium text-green-700 dark:text-green-100">
                        Latest admin and librarian accounts.
                    </p>
                </div>

                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-green-100 dark:divide-green-900/60">
                            @forelse ($recentUsers as $user)
                                <tr>
                                    <td class="font-black">{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-black text-green-800 dark:bg-green-900 dark:text-green-100">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-green-700 dark:text-green-100">
                                        No users found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="table-card">
                <div class="border-b border-green-200 p-6 dark:border-green-900/60">
                    <h2 class="text-lg font-black text-green-950 dark:text-white">
                        Recent Transactions
                    </h2>
                    <p class="mt-1 text-sm font-medium text-green-700 dark:text-green-100">
                        Latest borrowing and return records.
                    </p>
                </div>

                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Book</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-green-100 dark:divide-green-900/60">
                            @forelse ($recentTransactions as $transaction)
                                <tr>
                                    <td class="font-black">
                                        {{ $transaction->student->name ?? 'N/A' }}
                                    </td>
                                    <td>
                                        {{ $transaction->book->title ?? 'N/A' }}
                                    </td>
                                    <td>
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-black text-green-800 dark:bg-green-900 dark:text-green-100">
                                            {{ ucfirst($transaction->status ?? 'N/A') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-green-700 dark:text-green-100">
                                        No transactions found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="table-card">
                <div class="border-b border-green-200 p-6 dark:border-green-900/60">
                    <h2 class="text-lg font-black text-green-950 dark:text-white">
                        Low Stock Books
                    </h2>
                    <p class="mt-1 text-sm font-medium text-green-700 dark:text-green-100">
                        Books with 2 or fewer available copies.
                    </p>
                </div>

                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>Author</th>
                                <th>Available</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-green-100 dark:divide-green-900/60">
                            @forelse ($lowStockBooks as $book)
                                <tr>
                                    <td class="font-black">{{ $book->title }}</td>
                                    <td>{{ $book->author }}</td>
                                    <td>{{ $book->available_quantity }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-green-700 dark:text-green-100">
                                        No low stock books.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="table-card">
                <div class="border-b border-green-200 p-6 dark:border-green-900/60">
                    <h2 class="text-lg font-black text-green-950 dark:text-white">
                        Overdue Transactions
                    </h2>
                    <p class="mt-1 text-sm font-medium text-green-700 dark:text-green-100">
                        Borrowed books that passed the due date.
                    </p>
                </div>

                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Book</th>
                                <th>Due Date</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-green-100 dark:divide-green-900/60">
                            @forelse ($overdueTransactions as $transaction)
                                <tr>
                                    <td class="font-black">
                                        {{ $transaction->student->name ?? 'N/A' }}
                                    </td>
                                    <td>
                                        {{ $transaction->book->title ?? 'N/A' }}
                                    </td>
                                    <td>
                                        {{ $transaction->due_date ? $transaction->due_date->format('M d, Y') : 'No due date' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-green-700 dark:text-green-100">
                                        No overdue transactions.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>