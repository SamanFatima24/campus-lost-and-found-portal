@props([
    'label',
    'value',
    'hint' => null,
    'tone' => 'smiu-maroon',
])

@php
    $tones = [
        'smiu-maroon' => 'bg-smiu-maroon-50 text-smiu-maroon-700',
        'heritage-green' => 'bg-heritage-green-50 text-heritage-green-700',
        'amber' => 'bg-amber-50 text-amber-700',
        'rose' => 'bg-rose-50 text-rose-700',
        'sky' => 'bg-sky-50 text-sky-700',
    ];
    $iconBg = $tones[$tone] ?? $tones['smiu-maroon'];
@endphp

<div class="card p-5">
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="text-xs font-medium text-slate-500">{{ $label }}</p>
            <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900 tabular-nums">{{ $value }}</p>
            @if ($hint)
                <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
            @endif
        </div>
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $iconBg }}">
            {{ $icon ?? '' }}
        </div>
    </div>
</div>
