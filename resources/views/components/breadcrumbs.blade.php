@props(['links' => []])

<nav class="mb-5 flex flex-wrap items-center gap-1.5 text-xs font-medium text-slate-500" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" class="hover:text-smiu-maroon-700">Home</a>
    @foreach ($links as $item)
        <span class="text-slate-300">/</span>
        @if (!empty($item['url']) && !$loop->last)
            <a href="{{ $item['url'] }}" class="hover:text-smiu-maroon-700">{{ $item['label'] }}</a>
        @else
            <span class="text-slate-800">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
