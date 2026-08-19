<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Edit Book</h1>
            <p class="page-subtitle">Update the selected book record.</p>
        </div>
    </x-slot>

    <section class="mx-auto max-w-3xl space-y-6">
        @include('partials.alerts')

        <div class="gc-card">
            <form method="POST" action="{{ route('books.update', $book) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="input-label">Title</label>
                    <input
                        id="title"
                        type="text"
                        name="title"
                        value="{{ old('title', $book->title) }}"
                        class="input-field"
                        required
                    >
                </div>

                <div>
                    <label for="author" class="input-label">Author</label>
                    <input
                        id="author"
                        type="text"
                        name="author"
                        value="{{ old('author', $book->author) }}"
                        class="input-field"
                        pattern="[\p{L}\s\-.']+"
                        title="Only letters, spaces, hyphens, periods, and apostrophes are allowed."
                        required
                    >
                </div>

                <div>
                    <label for="isbn" class="input-label">ISBN</label>
                    <input
                        id="isbn"
                        type="text"
                        name="isbn"
                        value="{{ old('isbn', $book->isbn) }}"
                        class="input-field"
                        pattern="[\d\s\-]+"
                        minlength="10"
                        maxlength="50"
                        title="ISBN must contain only digits, spaces, and hyphens."
                    >
                </div>

                <div>
                    <label for="quantity" class="input-label">Quantity</label>
                    <input
                        id="quantity"
                        type="number"
                        name="quantity"
                        value="{{ old('quantity', $book->quantity) }}"
                        min="1"
                        class="input-field"
                        required
                    >
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <button type="submit" class="btn-primary">
                        Update Book
                    </button>

                    <a href="{{ route('books.index') }}" class="btn-soft">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </section>
</x-app-layout>