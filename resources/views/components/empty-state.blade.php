@props([
    'title' => 'Nothing found here yet',
    'description' => 'Try adjusting your search keywords or filters, or submit a new report.',
    'actionLabel' => null,
    'actionUrl' => null,
])

<div class="card flex flex-col items-center justify-center px-6 py-14 text-center">
    <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
    </div>
    <h3 class="mt-4 text-base font-semibold text-slate-900">{{ $title }}</h3>
    <p class="mt-1.5 max-w-md text-sm text-slate-600">{{ $description }}</p>

    @if ($actionLabel && $actionUrl)
        <a href="{{ $actionUrl }}" class="btn-primary mt-5">
            {{ $actionLabel }}
        </a>
    @endif
</div>
