<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Add Book</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow">
                @include('partials.alerts')

                <form method="POST" action="{{ route('books.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block mb-1">Title</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="block mb-1">Author</label>
                        <input type="text" name="author" value="{{ old('author') }}" class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="block mb-1">ISBN</label>
                        <input type="text" name="isbn" value="{{ old('isbn') }}" class="w-full border rounded px-3 py-2">
                    </div>

                    <div>
                        <label class="block mb-1">Quantity</label>
                        <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="flex gap-3">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
                        <a href="{{ route('books.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>