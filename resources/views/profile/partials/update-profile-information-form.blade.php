<section class="space-y-6">
    <header>
        <h2 class="text-lg font-black text-green-950 dark:text-white">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm font-medium text-green-700 dark:text-green-100">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" />

            <x-text-input
                id="name"
                name="name"
                type="text"
                :value="old('name', $user->name)"
                pattern="[\p{L}\s\-.']+"
                title="Only letters, spaces, hyphens, periods, and apostrophes are allowed."
                required
                autofocus
                autocomplete="name"
            />

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />

            <x-text-input
                id="email"
                name="email"
                type="email"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
            />

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 rounded-2xl border border-yellow-200 bg-yellow-50 p-4 text-sm font-medium text-yellow-800 dark:border-yellow-900/50 dark:bg-yellow-900/30 dark:text-yellow-100">
                    <p>
                        {{ __('Your email address is unverified.') }}
                    </p>

                    <button
                        form="send-verification"
                        class="mt-2 text-sm font-black text-green-800 underline underline-offset-4 transition hover:text-green-950 dark:text-yellow-300 dark:hover:text-yellow-200"
                    >
                        {{ __('Click here to re-send the verification email.') }}
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-3 rounded-xl bg-green-100 px-4 py-3 text-sm font-black text-green-800 dark:bg-green-900/50 dark:text-green-100">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <x-primary-button>
                {{ __('Save') }}
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-black text-green-700 dark:text-green-100"
                >
                    {{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>