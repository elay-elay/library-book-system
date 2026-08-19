<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Add User</h1>
            <p class="page-subtitle">
                Create a new admin or librarian account.
            </p>
        </div>
    </x-slot>

    <section class="space-y-6">
        @include('partials.alerts')

        <div class="table-card p-6">
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-black text-green-950 dark:text-white">Name</label>
                    <input name="name" value="{{ old('name') }}" pattern="[\p{L}\s\-.']+" title="Only letters, spaces, hyphens, periods, and apostrophes are allowed." required class="w-full rounded-xl border border-green-200 bg-white px-4 py-3 text-green-950 dark:border-green-800 dark:bg-green-950 dark:text-white">
                    @error('name')
                        <p class="mt-1 text-sm font-bold text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-black text-green-950 dark:text-white">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-green-200 bg-white px-4 py-3 text-green-950 dark:border-green-800 dark:bg-green-950 dark:text-white">
                    @error('email')
                        <p class="mt-1 text-sm font-bold text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-black text-green-950 dark:text-white">Role</label>
                    <select name="role" required class="w-full rounded-xl border border-green-200 bg-white px-4 py-3 text-green-950 dark:border-green-800 dark:bg-green-950 dark:text-white">
                        <option value="librarian" @selected(old('role') === 'librarian')>Librarian</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                    </select>
                    @error('role')
                        <p class="mt-1 text-sm font-bold text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-black text-green-950 dark:text-white">Password</label>
                    <input type="password" name="password" required class="w-full rounded-xl border border-green-200 bg-white px-4 py-3 text-green-950 dark:border-green-800 dark:bg-green-950 dark:text-white">
                    @error('password')
                        <p class="mt-1 text-sm font-bold text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-black text-green-950 dark:text-white">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-xl border border-green-200 bg-white px-4 py-3 text-green-950 dark:border-green-800 dark:bg-green-950 dark:text-white">
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn-primary">
                        Create User
                    </button>

                    <a href="{{ route('admin.users.index') }}" class="btn-soft">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </section>
</x-app-layout>
