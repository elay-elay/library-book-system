<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Manage Users</h1>
            <p class="page-subtitle">
                Create, update, and remove admin or librarian accounts.
            </p>
        </div>
    </x-slot>

    <section class="space-y-6">
        @include('partials.alerts')

        <div class="flex justify-end">
            <a href="{{ route('admin.users.create') }}" class="btn-primary">
                Add New User
            </a>
        </div>

        <div class="table-card">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-green-100 dark:divide-green-900/60">
                        @forelse ($users as $user)
                            <tr>
                                <td class="font-black">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-black text-green-800 dark:bg-green-900 dark:text-green-100">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn-soft">
                                            Edit
                                        </a>

                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn-dark">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-green-700 dark:text-green-100">
                                    No users found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6">
                {{ $users->links() }}
            </div>
        </div>
    </section>
</x-app-layout>