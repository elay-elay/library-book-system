<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Book List</h1>
            <p class="page-subtitle">Manage book records, availability, and inventory status.</p>
        </div>
    </x-slot>

    <section class="space-y-6">
        @include('partials.alerts')

        <div class="gc-card">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <form method="GET" action="{{ route('books.index') }}" class="flex w-full flex-col gap-3 sm:flex-row lg:max-w-xl">
                    <input
                        type="text"
                        name="search"
                        value="{{ $search ?? request('search') }}"
                        placeholder="Search title, author, or ISBN"
                        class="input-field sm:flex-1"
                    >

                    <button type="submit" class="btn-dark">
                        Search
                    </button>
                </form>

                <a href="{{ route('books.create') }}" class="btn-primary">
                    Add Book
                </a>
            </div>
        </div>

        <div class="table-card">
            <div class="border-b border-green-200 p-6 dark:border-green-900/60">
                <h2 class="text-lg font-black text-green-950 dark:text-white">
                    Books
                </h2>
                <p class="mt-1 text-sm font-medium text-green-700 dark:text-green-100">
                    Review current inventory and manage book records.
                </p>
            </div>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>ISBN</th>
                            <th>Quantity</th>
                            <th>Available</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-green-100 dark:divide-green-900/60">
                        @forelse ($books as $book)
                            <tr class="transition hover:bg-green-50 dark:hover:bg-green-900/40">
                                <td class="font-black">{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->isbn ?? 'N/A' }}</td>
                                <td>{{ $book->quantity }}</td>
                                <td>{{ $book->available_quantity }}</td>
                                <td>
                                    @if ($book->available_quantity > 0)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-black text-green-800 dark:bg-green-900 dark:text-green-100">
                                            Available
                                        </span>
                                    @else
                                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-black text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-100">
                                            Unavailable
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('books.edit', $book) }}" class="btn-gold px-3 py-1.5 text-xs">
                                            Edit
                                        </a>

                                        <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Delete this book?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-red-600 px-3 py-1.5 text-xs font-black text-white transition hover:bg-red-700">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-green-700 dark:text-green-100">
                                    No books found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-green-100 p-4 dark:border-green-900/60">
                {{ $books->links() }}
            </div>
        </div>
    </section>
</x-app-layout>