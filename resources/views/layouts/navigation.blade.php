<nav x-data="{ open: false }" class="sticky top-0 z-50 border-b border-green-200 bg-white/90 backdrop-blur dark:border-green-900/60 dark:bg-green-950/90">
@php
    $user = auth()->user();
    $isAdmin = $user->role === 'admin';

    $appName = config('app.name');

    $brandInitials = collect(explode(' ', $appName))
        ->filter()
        ->take(2)
        ->map(fn ($word) => strtoupper(substr($word, 0, 1)))
        ->implode('');

    $homeRoute = $isAdmin ? 'admin.dashboard' : 'librarian.dashboard';

    $navLinks = $isAdmin
        ? [
            ['label' => 'Admin Portal', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
            ['label' => 'Users', 'route' => 'admin.users.index', 'active' => 'admin.users.*'],
            ['label' => 'Books', 'route' => 'books.index', 'active' => 'books.*'],
            ['label' => 'Borrow / Return', 'route' => 'borrow-return.index', 'active' => 'borrow-return.*'],
            ['label' => 'History', 'route' => 'history.index', 'active' => 'history.*'],
        ]
        : [
            ['label' => 'Dashboard', 'route' => 'librarian.dashboard', 'active' => 'librarian.dashboard'],
            ['label' => 'Books', 'route' => 'books.index', 'active' => 'books.*'],
            ['label' => 'Borrow / Return', 'route' => 'borrow-return.index', 'active' => 'borrow-return.*'],
            ['label' => 'History', 'route' => 'history.index', 'active' => 'history.*'],
        ];
@endphp

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-20 flex-col gap-4 py-4 md:flex-row md:items-center md:justify-between md:py-0">
            <div class="flex items-center justify-between">
                <a href="{{ route($homeRoute) }}" class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-green-800 text-lg font-black text-white shadow-sm ring-2 ring-yellow-300">
                        {{ $brandInitials }}
                    </div>

                    <div>
                        <p class="text-sm font-black text-green-950 dark:text-white">
                            {{ $appName }}
                        </p>
                    </div>
                </a>

                <div class="flex items-center gap-2 md:hidden">
                    <button
                        type="button"
                        onclick="
                            document.documentElement.classList.toggle('dark');
                            localStorage.setItem('darkMode', document.documentElement.classList.contains('dark'));
                        "
                        class="btn-soft"
                    >
                        Theme
                    </button>

                    <button
                        @click="open = !open"
                        class="inline-flex items-center justify-center rounded-xl border border-green-200 bg-white p-2 text-green-800 transition hover:bg-green-50 dark:border-green-800 dark:bg-green-950 dark:text-green-100 dark:hover:bg-green-900"
                    >
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="hidden md:flex md:items-center md:gap-2">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="nav-item {{ request()->routeIs($link['active']) ? 'nav-item-active' : '' }}">
                        {{ __($link['label']) }}
                    </a>
                @endforeach
            </div>

            <div class="hidden md:flex md:items-center md:gap-3">
                <button
                    type="button"
                    onclick="
                        document.documentElement.classList.toggle('dark');
                        localStorage.setItem('darkMode', document.documentElement.classList.contains('dark'));
                    "
                    class="btn-soft"
                >
                   ☼
                </button>

                <div class="text-right">
                    <p class="text-sm font-black text-green-950 dark:text-white">
                        {{ $user->name }}
                    </p>
                    <p class="text-xs font-medium text-green-700 dark:text-green-100">
                        {{ ucfirst($user->role) }}
                    </p>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center rounded-xl border border-green-200 bg-white px-3 py-2 text-sm font-black text-green-800 transition hover:bg-green-50 dark:border-green-800 dark:bg-green-950 dark:text-green-100 dark:hover:bg-green-900">
                            <span>Account</span>

                            <svg class="ms-2 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>

        <div :class="{ 'block': open, 'hidden': !open }" class="hidden border-t border-green-100 pb-4 pt-4 md:hidden dark:border-green-900/60">
            <div class="grid gap-2">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="rounded-xl px-4 py-3 text-sm font-black transition
                        {{ request()->routeIs($link['active'])
                            ? 'bg-green-800 text-white'
                            : 'bg-white text-green-800 hover:bg-green-50 dark:bg-green-950 dark:text-green-100 dark:hover:bg-green-900'
                        }}">
                        {{ __($link['label']) }}
                    </a>
                @endforeach
            </div>

            <div class="mt-4 rounded-2xl border border-green-200 bg-green-50 p-4 dark:border-green-900/60 dark:bg-green-900/40">
                <p class="text-sm font-black text-green-950 dark:text-white">
                    {{ $user->name }}
                </p>
                <p class="text-xs font-medium text-green-700 dark:text-green-100">
                    {{ $user->email }}
                </p>
                <p class="text-xs font-bold text-green-700 dark:text-green-100">
                    {{ ucfirst($user->role) }}
                </p>

                <div class="mt-3 grid gap-2">
                    <a href="{{ route('profile.edit') }}" class="btn-soft">
                        Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="btn-dark w-full">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>