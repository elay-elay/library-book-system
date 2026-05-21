<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name') }}</title>

        <script>
            if (localStorage.getItem('darkMode') === 'true') {
                document.documentElement.classList.add('dark');
            }
        </script>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased">
        @php
            $appName = config('app.name');

            $brandInitials = collect(explode(' ', $appName))
                ->filter()
                ->take(2)
                ->map(fn ($word) => strtoupper(substr($word, 0, 1)))
                ->implode('');
        @endphp

        <main class="page-shell flex min-h-screen items-center justify-center px-4 py-10">
            <section class="mx-auto w-full max-w-5xl">
                <div class="gc-card overflow-hidden p-0">
                    <div class="grid gap-0 lg:grid-cols-[1.1fr_0.9fr]">
                        <div class="p-8 sm:p-10 lg:p-12">
                            <div class="mb-8 flex items-center gap-3">
                                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-green-800 text-xl font-black text-white shadow-sm ring-2 ring-yellow-300">
                                    {{ $brandInitials }}
                                </div>

                                <div>
                                    <p class="text-sm font-black text-green-950 dark:text-white">
                                        {{ $appName }}
                                    </p>
                                    <p class="text-xs font-medium text-green-700 dark:text-green-100">
                                        Book borrowing and records management
                                    </p>
                                </div>
                            </div>

                            <h1 class="max-w-2xl text-4xl font-black tracking-tight text-green-950 dark:text-white sm:text-5xl">
                                Manage borrowing records with a cleaner, faster workflow.
                            </h1>

                            <p class="mt-5 max-w-2xl text-base font-medium leading-7 text-green-700 dark:text-green-100">
                                Keep book records, borrowing transactions, returns, and history organized in one responsive system.
                            </p>

                            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="btn-primary">
                                        Go to Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn-primary">
                                        Log in
                                    </a>

                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="btn-soft">
                                            Register
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        </div>

                        <div class="border-t border-green-200 bg-green-800 p-8 text-white dark:border-green-900/60 lg:border-l lg:border-t-0">
                            <div class="flex h-full flex-col justify-between gap-8">
                                <div>
                                    <p class="text-sm font-black uppercase tracking-widest text-yellow-300">
                                        System Overview
                                    </p>

                                    <div class="mt-6 grid gap-4">
                                        <div class="rounded-2xl bg-white/10 p-5 ring-1 ring-white/15">
                                            <p class="text-3xl font-black">📚</p>
                                            <h2 class="mt-3 font-black">Book Inventory</h2>
                                            <p class="mt-1 text-sm text-green-50">
                                                Add, edit, search, and monitor book availability.
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-white/10 p-5 ring-1 ring-white/15">
                                            <p class="text-3xl font-black">🔖</p>
                                            <h2 class="mt-3 font-black">Borrow / Return</h2>
                                            <p class="mt-1 text-sm text-green-50">
                                                Record borrowing transactions and process returns.
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-white/10 p-5 ring-1 ring-white/15">
                                            <p class="text-3xl font-black">🕘</p>
                                            <h2 class="mt-3 font-black">History</h2>
                                            <p class="mt-1 text-sm text-green-50">
                                                Review past and active borrowing records.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <p class="text-xs font-medium text-green-100">
                                    Built with a responsive green theme and dark mode support.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>