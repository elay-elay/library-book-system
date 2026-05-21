@props(['active'])

@php
$classes = ($active ?? false)
    ? 'block w-full rounded-xl bg-green-800 px-4 py-3 text-start text-base font-black text-white transition duration-150 ease-in-out'
    : 'block w-full rounded-xl px-4 py-3 text-start text-base font-black text-green-800 transition duration-150 ease-in-out hover:bg-green-50 hover:text-green-950 focus:bg-green-50 focus:text-green-950 focus:outline-none dark:text-green-100 dark:hover:bg-green-900/60 dark:hover:text-white dark:focus:bg-green-900/60';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>