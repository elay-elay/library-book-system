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
                    {{ $appName }}
                </h1>

                <p class="mt-2 text-sm font-medium text-green-700 dark:text-green-100">
                    Create your account to access the system.
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="input-label">Full Name</label>

                    <input
                        id="name"
                        class="input-field"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        pattern="[\p{L}\s\-.']+"
                        title="Only letters, spaces, hyphens, periods, and apostrophes are allowed."
                        required
                        autofocus
                        autocomplete="name"
                    >

                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <label for="email" class="input-label">Email</label>

                    <input
                        id="email"
                        class="input-field"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                    >

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <label for="password" class="input-label">Password</label>

                    <input
                        id="password"
                        class="input-field"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                    >

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <label for="password_confirmation" class="input-label">Confirm Password</label>

                    <input
                        id="password_confirmation"
                        class="input-field"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                    >

                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <button type="submit" class="btn-primary w-full">
                    Register
                </button>

                <p class="text-center text-sm text-green-700 dark:text-green-100">
                    Already registered?
                    <a
                        href="{{ route('login') }}"
                        class="font-black text-green-900 hover:text-green-700 dark:text-yellow-300 dark:hover:text-yellow-200"
                    >
                        Log in here
                    </a>
                </p>
            </form>
        </div>
    </div>
</x-guest-layout>