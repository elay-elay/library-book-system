<a {{ $attributes->merge(['class' => 'block w-full px-4 py-2.5 text-start text-sm font-bold leading-5 text-green-800 transition duration-150 ease-in-out hover:bg-green-50 focus:bg-green-50 focus:outline-none dark:text-green-100 dark:hover:bg-green-900/60 dark:focus:bg-green-900/60']) }}>
    {{ $slot }}
</a>