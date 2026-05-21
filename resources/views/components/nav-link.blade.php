@props(['active'])

@php
$classes = ($active ?? false)
    ? 'inline-flex items-center rounded-xl bg-green-800 px-3 py-2 text-sm font-black text-white transition duration-150 ease-in-out'
    : 'inline-flex items-center rounded-xl px-3 py-2 text-sm font-black text-green-700 transition duration-150 ease-in-out hover:bg-green-50 hover:text-green-950 focus:bg-green-50 focus:text-green-950 focus:outline-none dark:text-green-100 dark:hover:bg-green-900/60 dark:hover:text-white dark:focus:bg-green-900/60';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>