@props([
    'item',
])

@php
    $title = is_array($item) ? ($item['title'] ?? 'Reported item') : ($item->title ?? 'Reported item');
    $reference = is_array($item) ? ($item['reference'] ?? null) : ($item->reference ?? null);
    $storedImage = is_array($item) ? ($item['image'] ?? null) : ($item->image ?? null);
    $demoPhotos = [
        'ITM-2026-0104' => 'images/items/laptop-sleeve.jpg',
        'ITM-2026-0103' => 'images/items/leather-wallet.jpg',
        'ITM-2026-0102' => 'images/items/wireless-earbuds.jpg',
        'ITM-2026-0101' => 'images/items/metal-keys.jpg',
        'ITM-2026-0099' => 'images/items/navy-backpack.jpg',
        'ITM-2026-0097' => 'images/items/green-water-bottle.jpg',
    ];
    $image = $storedImage && !str_starts_with($storedImage, '/images/demo/')
        ? $storedImage
        : (isset($demoPhotos[$reference]) ? asset($demoPhotos[$reference]) : null);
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
