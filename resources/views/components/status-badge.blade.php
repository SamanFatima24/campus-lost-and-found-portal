@props([
    'status' => 'open',
])

@php
    $normalized = strtolower(str_replace(' ', '_', (string) $status));

    $map = [
        'lost' => ['label' => 'Lost', 'classes' => 'bg-rose-50 text-rose-700 ring-rose-600/20', 'dot' => 'bg-rose-500'],
        'found' => ['label' => 'Found', 'classes' => 'bg-heritage-green-50 text-heritage-green-700 ring-heritage-green-600/20', 'dot' => 'bg-heritage-green-500'],
        'open' => ['label' => 'Open', 'classes' => 'bg-sky-50 text-sky-700 ring-sky-600/20', 'dot' => 'bg-sky-500'],
        'pending' => ['label' => 'Pending Review', 'classes' => 'bg-amber-50 text-amber-800 ring-amber-600/20', 'dot' => 'bg-amber-500'],
        'under_review' => ['label' => 'Under Review', 'classes' => 'bg-sky-50 text-sky-700 ring-sky-600/20', 'dot' => 'bg-sky-500'],
        'more_info' => ['label' => 'More Info Requested', 'classes' => 'bg-sky-50 text-sky-700 ring-sky-600/20', 'dot' => 'bg-sky-500'],
        'approved' => ['label' => 'Approved', 'classes' => 'bg-heritage-green-50 text-heritage-green-700 ring-heritage-green-600/20', 'dot' => 'bg-heritage-green-500'],
        'rejected' => ['label' => 'Rejected', 'classes' => 'bg-rose-50 text-rose-700 ring-rose-600/20', 'dot' => 'bg-rose-500'],
        'claimed' => ['label' => 'Claim In Progress', 'classes' => 'bg-amber-50 text-amber-800 ring-amber-600/20', 'dot' => 'bg-amber-500'],
        'returned' => ['label' => 'Returned', 'classes' => 'bg-heritage-green-50 text-heritage-green-700 ring-heritage-green-600/20', 'dot' => 'bg-heritage-green-500'],
        'resolved' => ['label' => 'Resolved', 'classes' => 'bg-heritage-green-50 text-heritage-green-700 ring-heritage-green-600/20', 'dot' => 'bg-heritage-green-500'],
        'archived' => ['label' => 'Archived', 'classes' => 'bg-slate-100 text-slate-600 ring-slate-500/20', 'dot' => 'bg-slate-400'],
        'active' => ['label' => 'Active', 'classes' => 'bg-heritage-green-50 text-heritage-green-700 ring-heritage-green-600/20', 'dot' => 'bg-heritage-green-500'],
        'inactive' => ['label' => 'Inactive', 'classes' => 'bg-slate-100 text-slate-600 ring-slate-500/20', 'dot' => 'bg-slate-400'],
    ];

    $meta = $map[$normalized] ?? [
        'label' => ucwords(str_replace('_', ' ', $normalized)),
        'classes' => 'bg-slate-100 text-slate-700 ring-slate-500/20',
        'dot' => 'bg-slate-400',
    ];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {$meta['classes']}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $meta['dot'] }}"></span>
    {{ $meta['label'] }}
</span>
