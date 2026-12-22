@props([
    'item',
])

@php
    $title = is_array($item) ? ($item['title'] ?? 'Reported item') : ($item->title ?? 'Reported item');
    $storedImage = is_array($item) ? ($item['image'] ?? null) : ($item->image ?? null);
    $image = $storedImage && !str_starts_with($storedImage, '/images/demo/')
        ? $storedImage
        : null;
@endphp

@if ($image)
    <img data-item-photo
         src="{{ $image }}"
         alt="{{ $title }}"
         class="absolute inset-0 h-full w-full object-cover"
         loading="lazy"
         decoding="async">
@endif
<div data-item-photo-fallback class="{{ $image ? 'hidden' : '' }} absolute inset-0 flex items-center justify-center bg-slate-100 px-4 text-center text-xs font-medium text-slate-500">
    Photograph unavailable
</div>
