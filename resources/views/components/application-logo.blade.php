@php
    $appName = config('app.name');

    $brandInitials = collect(explode(' ', $appName))
        ->filter()
        ->take(2)
        ->map(fn ($word) => strtoupper(substr($word, 0, 1)))
        ->implode('');
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center justify-center rounded-2xl bg-green-800 text-sm font-black text-white shadow-sm ring-2 ring-yellow-300']) }}>
    {{ $brandInitials }}
</div>