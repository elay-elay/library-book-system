<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Book List</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.alerts')

            <div class="flex justify-between items-center mb-4">
                <form method="GET" action="{{ route('books.index') }}" class="flex gap-2">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Search title, author, ISBN"
                        class="border rounded px-3 py-2 w-80">
                    <button class="bg-gray-800 text-white px-4 py-2 rounded">Search</button>
                </form>

                <a href="{{ route('books.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Book</a>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-4 py-2 text-left">Title</th>
                            <th class="border px-4 py-2 text-left">Author</th>
                            <th class="border px-4 py-2 text-left">ISBN</th>
                            <th class="border px-4 py-2 text-left">Quantity</th>
                            <th class="border px-4 py-2 text-left">Available</th>
                            <th class="border px-4 py-2 text-left">Status</th>
                            <th class="border px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($books as $book)
                            <tr>
                                <td class="border px-4 py-2">{{ $book->title }}</td>
                                <td class="border px-4 py-2">{{ $book->author }}</td>
                                <td class="border px-4 py-2">{{ $book->isbn }}</td>
                                <td class="border px-4 py-2">{{ $book->quantity }}</td>
                                <td class="border px-4 py-2">{{ $book->available_quantity }}</td>
                                <td class="border px-4 py-2">
                                    {{ $book->available_quantity > 0 ? 'Available' : 'Unavailable' }}
                                </td>
                                <td class="border px-4 py-2">
                                    <div class="flex gap-2">
                                        <a href="{{ route('books.edit', $book) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">Edit</a>

                                        <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Delete this book?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-600 text-white px-3 py-1 rounded">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="border px-4 py-4 text-center text-gray-500">No books found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="p-4">
                    {{ $books->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>