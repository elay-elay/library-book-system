<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Edit User</h1>
            <p class="page-subtitle">
                Update account details, role, or password.
            </p>
        </div>
    </x-slot>

    <section class="space-y-6">
        @include('partials.alerts')

        <div class="table-card p-6">
            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="mb-2 block text-sm font-black text-green-950 dark:text-white">Name</label>
                    <input name="name" value="{{ old('name', $user->name) }}" pattern="[\p{L}\s\-.']+" title="Only letters, spaces, hyphens, periods, and apostrophes are allowed." required class="w-full rounded-xl border border-green-200 bg-white px-4 py-3 text-green-950 dark:border-green-800 dark:bg-green-950 dark:text-white">
                    @error('name')
                        <p class="mt-1 text-sm font-bold text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-black text-green-950 dark:text-white">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-green-200 bg-white px-4 py-3 text-green-950 dark:border-green-800 dark:bg-green-950 dark:text-white">
                    @error('email')
                        <p class="mt-1 text-sm font-bold text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-black text-green-950 dark:text-white">Role</label>
                    <select name="role" required class="w-full rounded-xl border border-green-200 bg-white px-4 py-3 text-green-950 dark:border-green-800 dark:bg-green-950 dark:text-white">
                        <option value="librarian" @selected(old('role', $user->role) === 'librarian')>Librarian</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                    </select>
                    @error('role')
                        <p class="mt-1 text-sm font-bold text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-black text-green-950 dark:text-white">New Password</label>
                    <input type="password" name="password" class="w-full rounded-xl border border-green-200 bg-white px-4 py-3 text-green-950 dark:border-green-800 dark:bg-green-950 dark:text-white">
                    <p class="mt-1 text-xs font-medium text-green-700 dark:text-green-100">
                        Leave blank if you do not want to change the password.
                    </p>
                    @error('password')
                        <p class="mt-1 text-sm font-bold text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-black text-green-950 dark:text-white">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="w-full rounded-xl border border-green-200 bg-white px-4 py-3 text-green-950 dark:border-green-800 dark:bg-green-950 dark:text-white">
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn-primary">
                        Save Changes
                    </button>

                    <a href="{{ route('admin.users.index') }}" class="btn-soft">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </section>
</x-app-layout>