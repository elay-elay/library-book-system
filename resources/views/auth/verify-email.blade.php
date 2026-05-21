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
                    Verify Email
                </h1>

                <p class="mt-2 text-sm font-medium text-green-700 dark:text-green-100">
                    Check your email and click the verification link to continue.
                </p>
            </div>

            <div class="mb-5 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-800 dark:border-green-900/60 dark:bg-green-900/40 dark:text-green-100">
                Thanks for signing up. Before getting started, verify your email address using the link we sent to you.
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="mb-5 rounded-2xl border border-green-200 bg-green-100 p-4 text-sm font-black text-green-800 dark:border-green-900/60 dark:bg-green-900/50 dark:text-green-100">
                    A new verification link has been sent to your email address.
                </div>
            @endif

            <div class="grid gap-3">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf

                    <button type="submit" class="btn-primary w-full">
                        Resend Verification Email
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="btn-soft w-full">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>