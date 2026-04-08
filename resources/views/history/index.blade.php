<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Borrower History</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.alerts')

            <div class="mb-4">
                <form method="GET" action="{{ route('history.index') }}" class="flex gap-2">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Search student or book"
                        class="border rounded px-3 py-2 w-80">
                    <button class="bg-gray-800 text-white px-4 py-2 rounded">Search</button>
                </form>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-4 py-2 text-left">Student</th>
                            <th class="border px-4 py-2 text-left">Book</th>
                            <th class="border px-4 py-2 text-left">Borrowed Date</th>
                            <th class="border px-4 py-2 text-left">Returned Date</th>
                            <th class="border px-4 py-2 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($histories as $history)
                            <tr>
                                <td class="border px-4 py-2">{{ $history->student->name }}</td>
                                <td class="border px-4 py-2">{{ $history->book->title }}</td>
                                <td class="border px-4 py-2">{{ $history->borrowed_at->format('M d, Y h:i A') }}</td>
                                <td class="border px-4 py-2">
                                    {{ $history->returned_at ? $history->returned_at->format('M d, Y h:i A') : 'Not yet returned' }}
                                </td>
                                <td class="border px-4 py-2">
                                    @if ($history->returned_at)
                                        Returned
                                    @elseif ($history->due_date && $history->due_date->isPast())
                                        Overdue
                                    @else
                                        Borrowed
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="border px-4 py-4 text-center text-gray-500">No history records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="p-4">
                    {{ $histories->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>