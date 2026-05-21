@props(['disabled' => false])

<input
    @disabled($disabled)
    {{ $attributes->merge(['class' => 'mt-1 block w-full rounded-xl border-green-300 bg-white text-green-950 shadow-sm transition focus:border-green-700 focus:ring-green-700 disabled:opacity-50 dark:border-green-900/60 dark:bg-green-950 dark:text-white dark:placeholder-green-200 dark:focus:border-green-400 dark:focus:ring-green-400']) }}
>