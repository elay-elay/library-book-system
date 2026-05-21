<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Borrower History</h1>
            <p class="page-subtitle">Review past and current borrowing records.</p>
        </div>
    </x-slot>

    <section class="space-y-6">
        @include('partials.alerts')

        <div class="gc-card">
            <form method="GET" action="{{ route('history.index') }}" class="flex w-full flex-col gap-3 sm:flex-row lg:max-w-xl">
                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? request('search') }}"
                    placeholder="Search student or book"
                    class="input-field sm:flex-1"
                >

                <button type="submit" class="btn-dark">
                    Search
                </button>
            </form>
        </div>

        <div class="table-card">
            <div class="border-b border-green-200 p-6 dark:border-green-900/60">
                <h2 class="text-lg font-black text-green-950 dark:text-white">
                    History Records
                </h2>
                <p class="mt-1 text-sm font-medium text-green-700 dark:text-green-100">
                    Track borrowed, returned, and overdue records.
                </p>
            </div>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Book</th>
                            <th>Borrowed Date</th>
                            <th>Returned Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-green-100 dark:divide-green-900/60">
                        @forelse ($histories as $history)
                            <tr class="transition hover:bg-green-50 dark:hover:bg-green-900/40">
                                <td class="font-black">{{ $history->student->name ?? 'N/A' }}</td>
                                <td>{{ $history->book->title ?? 'N/A' }}</td>
                                <td>{{ $history->borrowed_at->format('M d, Y h:i A') }}</td>
                                <td>
                                    {{ $history->returned_at ? $history->returned_at->format('M d, Y h:i A') : 'Not yet returned' }}
                                </td>
                                <td>
                                    @if ($history->returned_at)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-black text-green-800 dark:bg-green-900 dark:text-green-100">
                                            Returned
                                        </span>
                                    @elseif ($history->due_date && $history->due_date->isPast())
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-black text-red-800 dark:bg-red-900/40 dark:text-red-100">
                                            Overdue
                                        </span>
                                    @else
                                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-black text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-100">
                                            Borrowed
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-green-700 dark:text-green-100">
                                    No history records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-green-100 p-4 dark:border-green-900/60">
                {{ $histories->links() }}
            </div>
        </div>
    </section>
</x-app-layout>