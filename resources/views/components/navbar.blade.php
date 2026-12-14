@props([
    'portalMode' => 'public',
    'previewUser' => null,
])

@php
    $isStudentArea = request()->routeIs('student.*', 'claims.*', 'items.create', 'items.edit');
    $currentUserName = auth()->check()
        ? auth()->user()->name
        : ($previewUser['name'] ?? 'Saman Fatima');
    $currentUserEmail = auth()->check()
        ? auth()->user()->email
        : ($previewUser['email'] ?? 'saman.fatima@campus.edu');
@endphp

<header class="sticky top-0 z-40 border-b border-slate-200/90 bg-white/95 backdrop-blur-md">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <!-- Brand -->
        <div class="flex items-center gap-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/smiu/smiu.logo.png') }}" alt="SMIU University" class="h-11 w-11 shrink-0 object-contain">
                <div class="leading-tight">
                    <span class="block text-base font-bold tracking-tight text-slate-900">CampusTrace</span>
                    <span class="hidden text-[11px] font-medium text-slate-500 sm:block">SMIU Lost & Found Portal</span>
                </div>
            </a>

            <!-- Desktop Primary Nav -->
            <nav class="hidden items-center gap-1 lg:flex" aria-label="Main navigation">
                <a href="{{ route('home') }}"
                   @if (request()->routeIs('home')) aria-current="page" @endif
                   class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-smiu-maroon-50 text-smiu-maroon-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Home
                </a>
                <a href="{{ route('items.index') }}"
                   @if (request()->routeIs('items.index', 'items.show')) aria-current="page" @endif
                   class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('items.index', 'items.show') ? 'bg-smiu-maroon-50 text-smiu-maroon-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Browse Items
                </a>
                <a href="{{ route('student.dashboard') }}"
                   @if ($isStudentArea) aria-current="page" @endif
                   class="rounded-lg px-3 py-2 text-sm font-medium transition {{ $isStudentArea ? 'bg-smiu-maroon-50 text-smiu-maroon-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Student Portal
                </a>
                <a href="{{ route('admin.dashboard') }}"
                   @if (request()->routeIs('admin.*')) aria-current="page" @endif
                   class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.*') ? 'bg-smiu-maroon-50 text-smiu-maroon-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Admin Desk
                </a>
            </nav>
        </div>

        <!-- Right Actions -->
        <div class="flex items-center gap-2.5">
            <a href="{{ route('items.create') }}" class="btn-primary hidden py-2 text-xs sm:inline-flex">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Report Item
            </a>

            @if (auth()->check() || $isStudentArea)
                <div class="relative">
                    <button type="button"
                            data-dropdown-toggle="user-account-menu"
                            aria-expanded="false"
                            aria-haspopup="true"
                            class="flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 py-1 pr-2.5 pl-1.5 text-sm transition hover:border-slate-300 hover:bg-white">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-smiu-maroon-700 text-xs font-bold text-white">
                            {{ strtoupper(substr($currentUserName, 0, 2)) }}
                        </span>
                        <span class="hidden max-w-28 truncate text-xs font-semibold text-slate-800 sm:block">{{ $currentUserName }}</span>
                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>

                    <div id="user-account-menu"
                         data-dropdown-menu
                         class="absolute right-0 mt-2 hidden w-60 rounded-xl border border-slate-200 bg-white p-2 shadow-xl">
                        <div class="border-b border-slate-100 px-3 py-2.5">
                            <p class="text-sm font-semibold text-slate-900">{{ $currentUserName }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $currentUserEmail }}</p>
                        </div>
                        <div class="py-1.5 space-y-0.5 text-sm">
                            <a href="{{ route('student.dashboard') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-slate-700 hover:bg-slate-50">
                                Student Dashboard
                            </a>
                            <a href="{{ route('student.my-items') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-slate-700 hover:bg-slate-50">
                                My Reported Items
                            </a>
                            <a href="{{ route('student.my-claims') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-slate-700 hover:bg-slate-50">
                                My Claims
                            </a>
                            <a href="{{ route('student.profile') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-slate-700 hover:bg-slate-50">
                                Profile & Settings
                            </a>
                        </div>
                        <div class="border-t border-slate-100 pt-1.5">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm font-medium text-rose-600 hover:bg-rose-50">
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div class="hidden items-center gap-2 lg:flex">
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-900">
                        Sign in
                    </a>
                    <a href="{{ route('register') }}" class="btn-secondary py-2 text-xs">
                        Register
                    </a>
                </div>
            @endif

            <!-- Mobile & Tablet menu toggle -->
            <button type="button"
                    data-collapse-toggle="mobile-main-menu"
                    aria-expanded="false"
                    aria-controls="mobile-main-menu"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 lg:hidden">
                <span class="sr-only">Open navigation menu</span>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile & Tablet Navigation Panel -->
    <div id="mobile-main-menu" class="hidden border-t border-slate-200 bg-white px-4 py-4 lg:hidden">
        <nav class="space-y-1 text-sm font-medium" aria-label="Main navigation">
            <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif class="block rounded-lg px-3 py-2 {{ request()->routeIs('home') ? 'bg-smiu-maroon-50 text-smiu-maroon-700' : 'text-slate-700 hover:bg-slate-50' }}">Home</a>
            <a href="{{ route('items.index') }}" @if (request()->routeIs('items.index', 'items.show')) aria-current="page" @endif class="block rounded-lg px-3 py-2 {{ request()->routeIs('items.index', 'items.show') ? 'bg-smiu-maroon-50 text-smiu-maroon-700' : 'text-slate-700 hover:bg-slate-50' }}">Browse Items</a>
            <a href="{{ route('items.create') }}" @if (request()->routeIs('items.create')) aria-current="page" @endif class="block rounded-lg px-3 py-2 {{ request()->routeIs('items.create') ? 'bg-smiu-maroon-50 text-smiu-maroon-700' : 'text-slate-700 hover:bg-slate-50' }}">Report Lost / Found Item</a>
            <a href="{{ route('student.dashboard') }}" @if ($isStudentArea) aria-current="page" @endif class="block rounded-lg px-3 py-2 {{ $isStudentArea ? 'bg-smiu-maroon-50 text-smiu-maroon-700' : 'text-slate-700 hover:bg-slate-50' }}">Student Portal</a>
            <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.*')) aria-current="page" @endif class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.*') ? 'bg-smiu-maroon-50 text-smiu-maroon-700' : 'text-slate-700 hover:bg-slate-50' }}">Admin Desk</a>
        </nav>
        @if (auth()->check() || $isStudentArea)
            <div class="mt-4 border-t border-slate-100 pt-4">
                <div class="flex items-center gap-2.5 px-1">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-smiu-maroon-700 text-xs font-bold text-white">
                        {{ strtoupper(substr($currentUserName, 0, 2)) }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-900">{{ $currentUserName }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $currentUserEmail }}</p>
                    </div>
                </div>
                <div class="mt-3 grid grid-cols-2 gap-2 text-sm font-medium">
                    <a href="{{ route('student.dashboard') }}" class="rounded-lg bg-slate-50 px-3 py-2 text-slate-700 hover:bg-smiu-maroon-50 hover:text-smiu-maroon-700">Dashboard</a>
                    <a href="{{ route('student.my-items') }}" class="rounded-lg bg-slate-50 px-3 py-2 text-slate-700 hover:bg-smiu-maroon-50 hover:text-smiu-maroon-700">My Items</a>
                    <a href="{{ route('student.my-claims') }}" class="rounded-lg bg-slate-50 px-3 py-2 text-slate-700 hover:bg-smiu-maroon-50 hover:text-smiu-maroon-700">My Claims</a>
                    <a href="{{ route('student.profile') }}" class="rounded-lg bg-slate-50 px-3 py-2 text-slate-700 hover:bg-smiu-maroon-50 hover:text-smiu-maroon-700">Profile & Settings</a>
                </div>
                <a href="{{ route('login') }}" class="mt-2 block rounded-lg px-3 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50">Sign Out</a>
            </div>
        @else
            <div class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-4">
                <a href="{{ route('login') }}" class="btn-secondary flex-1 py-2 text-xs">Sign in</a>
                <a href="{{ route('register') }}" class="btn-primary flex-1 py-2 text-xs">Register</a>
            </div>
        @endif
    </div>
</header>
