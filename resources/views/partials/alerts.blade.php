@if (session('success'))
    <div class="mb-4 rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-bold text-green-800 shadow-sm dark:border-green-900/60 dark:bg-green-900/40 dark:text-green-100">
        {{ session('success') }}
    </div>
@endif

@if (session('status'))
    <div class="mb-4 rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-bold text-green-800 shadow-sm dark:border-green-900/60 dark:bg-green-900/40 dark:text-green-100">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-800 shadow-sm dark:border-red-900/60 dark:bg-red-900/30 dark:text-red-100">
        <ul class="list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif