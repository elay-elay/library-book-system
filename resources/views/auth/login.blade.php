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
                    Sign in to access your account.
                </p>
            </div>

            <x-auth-session-status class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm font-medium text-green-800 dark:bg-green-900/40 dark:text-green-100" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="input-label">Email</label>

                    <input
                        id="email"
                        class="input-field"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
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
                        autocomplete="current-password"
                    >

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between gap-4">
                    <label for="remember_me" class="flex items-center gap-2 text-sm font-medium text-green-700 dark:text-green-100">
                        <input
                            id="remember_me"
                            type="checkbox"
                            class="rounded border-green-300 text-green-700 shadow-sm focus:ring-green-600"
                            name="remember"
                        >

                        <span>Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a
                            class="text-sm font-black text-green-800 hover:text-green-950 dark:text-yellow-300 dark:hover:text-yellow-200"
                            href="{{ route('password.request') }}"
                        >
                            Forgot password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-primary w-full">
                    Log in
                </button>

                @if (Route::has('register'))
                    <p class="text-center text-sm text-green-700 dark:text-green-100">
                        No account yet?
                        <a
                            href="{{ route('register') }}"
                            class="font-black text-green-900 hover:text-green-700 dark:text-yellow-300 dark:hover:text-yellow-200"
                        >
                            Register here
                        </a>
                    </p>
                @endif
            </form>
        </div>
    </div>
</x-guest-layout>