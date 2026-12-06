@props(['item'])

@php
    $id = is_array($item) ? ($item['id'] ?? 1) : ($item->id ?? 1);
    $type = is_array($item) ? ($item['type'] ?? 'lost') : ($item->type ?? 'lost');
    $status = is_array($item) ? ($item['status'] ?? 'open') : ($item->status ?? 'open');
    $title = is_array($item) ? ($item['title'] ?? 'Untitled Item') : ($item->title ?? 'Untitled Item');
    $category = is_array($item) ? ($item['category'] ?? 'General') : ($item->category ?? 'General');
    $location = is_array($item) ? ($item['location'] ?? 'Campus') : ($item->location ?? 'Campus');
    $date = is_array($item) ? ($item['date'] ?? 'Today') : ($item->date ?? 'Today');
    $description = is_array($item) ? ($item['description'] ?? '') : ($item->description ?? '');
    $reference = is_array($item) ? ($item['reference'] ?? 'ITM-2026-0001') : ($item->reference ?? 'ITM-2026-0001');
    $verificationRequired = is_array($item) ? ($item['verification_required'] ?? false) : ($item->verification_required ?? false);
@endphp

<article class="card group flex flex-col overflow-hidden transition hover:-translate-y-0.5 hover:border-smiu-maroon-200 hover:shadow-md">
    <a href="{{ route('items.show', $id) }}" class="relative block aspect-[16/10] overflow-hidden bg-slate-100">
        <x-item-photo :item="$item" />

        <div class="absolute top-3 left-3 flex flex-wrap items-center gap-1.5">
            <x-status-badge :status="$type" />
            @if ($status !== 'open')
                <x-status-badge :status="$status" />
            @endif
        </div>

        @if ($verificationRequired)
            <span class="absolute right-3 bottom-3 inline-flex items-center gap-1 rounded-md bg-slate-900/80 px-2 py-1 text-[11px] font-medium text-white backdrop-blur-xs">
                <svg class="h-3 w-3 text-heritage-green-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                </svg>
                Verified Claim
            </span>
        @endif
    </a>

    <!-- Body -->
    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center justify-between gap-2 text-xs text-slate-500">
            <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 font-medium text-slate-700">{{ $category }}</span>
            <span class="font-mono text-[11px] font-medium text-slate-500">{{ $reference }}</span>
        </div>

        <h3 class="mt-3 line-clamp-1 text-base font-semibold text-slate-900 group-hover:text-smiu-maroon-700">
            <a href="{{ route('items.show', $id) }}">{{ $title }}</a>
        </h3>

        <p class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-slate-600">
            {{ $description }}
        </p>

        <div class="mt-4 space-y-1.5 border-t border-slate-100 pt-3.5 text-xs text-slate-500">
            <div class="flex items-center gap-1.5">
                <svg class="h-3.5 w-3.5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                </svg>
                <span class="truncate">{{ $location }}</span>
            </div>
            <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                    {{ $date }}
                </span>

                <a href="{{ route('items.show', $id) }}" class="font-semibold text-smiu-maroon-700 hover:text-smiu-maroon-800">
                    Details &rarr;
                </a>
            </div>
        </div>
    </div>
</article>
