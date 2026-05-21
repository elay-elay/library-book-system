<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">
                {{ __('Profile') }}
            </h1>
            <p class="page-subtitle">
                Manage your account details, password, and account settings.
            </p>
        </div>
    </x-slot>

    <section class="space-y-6">
        <div class="gc-card">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="gc-card">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="rounded-2xl border border-red-200 bg-white/95 p-6 shadow-sm transition duration-300 dark:border-red-900/50 dark:bg-green-950/80">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </section>
</x-app-layout>