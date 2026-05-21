@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-black text-green-800 dark:text-green-100']) }}>
    {{ $value ?? $slot }}
</label>