<x-guest-layout>
    @php
        $appName = config('app.name');

        $brandInitials = collect(explode(' ', $appName))
            ->filter()
            ->take(2)
            ->map(fn ($word) => strtoupper(substr($word, 0, 1)))
            ->implode('');
    @endphp

    <div class="page-shell flex min-h-screen items-center justify-center px-4 py-10">
        <div class="form-card">
            <div class="mb-8 text-center">
                <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-3xl bg-green-800 text-3xl font-black text-white shadow-lg ring-4 ring-yellow-300/70">
                    {{ $brandInitials }}
                </div>

                <h1 class="text-3xl font-black tracking-tight text-green-950 dark:text-white">
                    Confirm Password
                </h1>

                <p class="mt-2 text-sm font-medium text-green-700 dark:text-green-100">
                    This is a secure area. Confirm your password before continuing.
                </p>
            </div>

            <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="password" class="input-label">Password</label>

                    <input
                        id="password"
                        class="input-field"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                    >

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <button type="submit" class="btn-primary w-full">
                    Confirm
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>