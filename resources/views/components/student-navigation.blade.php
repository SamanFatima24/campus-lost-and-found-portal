<nav class="mt-6 flex flex-wrap gap-2 border-b border-slate-200 pb-4 text-xs font-semibold" aria-label="Student Portal navigation">
    @foreach ([
        ['route' => 'student.dashboard', 'label' => 'Overview'],
        ['route' => 'student.my-items', 'label' => 'My Reported Items'],
        ['route' => 'student.my-claims', 'label' => 'My Claims'],
        ['route' => 'student.profile', 'label' => 'Profile & Preferences'],
    ] as $link)
        @php($active = request()->routeIs($link['route']))
        <a href="{{ route($link['route']) }}"
           @if ($active) aria-current="page" @endif
           class="rounded-lg px-3.5 py-2 transition {{ $active ? 'bg-smiu-maroon-700 text-white' : 'bg-white text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50' }}">
            {{ $link['label'] }}
        </a>
    @endforeach
</nav>
