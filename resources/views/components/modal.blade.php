@props([
    'id',
    'title' => 'Confirm Action',
    'subtitle' => null,
    'maxWidth' => 'max-w-lg',
])

<div id="{{ $id }}"
     data-modal
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs"
     role="dialog"
     aria-modal="true"
     aria-labelledby="{{ $id }}-title">
    <div class="w-full {{ $maxWidth }} overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xl">
        <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-6 py-4">
            <div>
                <h3 id="{{ $id }}-title" data-modal-dynamic-title class="text-base font-semibold text-slate-900">{{ $title }}</h3>
                <p data-modal-dynamic-subtitle class="mt-0.5 text-xs text-slate-500 {{ $subtitle ? '' : 'hidden' }}">{{ $subtitle }}</p>
            </div>
            <button type="button" data-modal-close class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600" aria-label="Close modal">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="px-6 py-5">
            {{ $slot }}
        </div>
    </div>
</div>
