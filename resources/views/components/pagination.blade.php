@props([
    'currentPage' => 1,
    'totalPages' => 3,
    'totalItems' => 18,
])

<div class="mt-8 flex flex-col items-center justify-between gap-4 border-t border-slate-200 pt-6 sm:flex-row">
    <p class="text-xs text-slate-600">
        Showing page <span class="font-semibold text-slate-900">{{ $currentPage }}</span> of <span class="font-semibold text-slate-900">{{ $totalPages }}</span> ({{ $totalItems }} total items)
    </p>
    <nav class="inline-flex items-center gap-1" aria-label="Pagination">
        <a href="{{ request()->fullUrlWithQuery(['page' => max(1, $currentPage - 1)]) }}"
           class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-50 {{ $currentPage <= 1 ? 'pointer-events-none opacity-40' : '' }}">
            &larr; Previous
        </a>
        @for ($page = 1; $page <= $totalPages; $page++)
            <a href="{{ request()->fullUrlWithQuery(['page' => $page]) }}"
               class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $page === (int) $currentPage ? 'bg-smiu-maroon-700 text-white' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}">
                {{ $page }}
            </a>
        @endfor
        <a href="{{ request()->fullUrlWithQuery(['page' => min($totalPages, $currentPage + 1)]) }}"
           class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-50 {{ $currentPage >= $totalPages ? 'pointer-events-none opacity-40' : '' }}">
            Next &rarr;
        </a>
    </nav>
</div>
