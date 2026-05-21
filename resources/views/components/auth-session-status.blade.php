@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-bold text-green-800 shadow-sm dark:border-green-900/60 dark:bg-green-900/40 dark:text-green-100']) }}>
        {{ $status }}
    </div>
@endif