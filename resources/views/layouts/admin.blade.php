<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Portal') — CampusTrace Admin</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    @stack('styles')
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <div class="flex min-h-screen">
        <!-- Desktop Sidebar -->
        <aside class="hidden w-64 shrink-0 flex-col border-r border-slate-800 bg-smiu-maroon-950 text-slate-200 lg:flex">
            <div class="flex h-16 items-center gap-3 border-b border-slate-800 px-5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-smiu-maroon-600 text-white shadow-xs">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                    </svg>
                </span>
                <div>
                    <span class="block text-sm font-bold text-white">CampusTrace</span>
                    <span class="block text-[11px] font-medium text-smiu-maroon-300">Admin & Verification</span>
                </div>
            </div>

            <nav class="flex-1 space-y-1 px-3 py-5 text-sm">
                <p class="px-3 pb-2 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Operations</p>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center justify-between rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-smiu-maroon-600 text-white' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                        Overview
                    </span>
                </a>

                <a href="{{ route('admin.claims.index') }}"
                   class="flex items-center justify-between rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.claims.*') ? 'bg-smiu-maroon-600 text-white' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Claim Verification
                    </span>
                    <span class="rounded-full bg-amber-500/20 px-2 py-0.5 text-xs font-semibold text-amber-300">{{ $pendingClaimsCount }}</span>
                </a>

                <a href="{{ route('admin.items.index') }}"
                   class="flex items-center justify-between rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.items.*') ? 'bg-smiu-maroon-600 text-white' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                        Items Moderation
                    </span>
                </a>

                <p class="px-3 pt-5 pb-2 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">Configuration</p>

                <a href="{{ route('admin.categories.index') }}"
                   class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.categories.*') ? 'bg-smiu-maroon-600 text-white' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                    </svg>
                    Categories
                </a>

                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-smiu-maroon-600 text-white' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                        Users
                    </a>
                @endif

                @if (app()->environment('local') && auth()->user()?->isAdmin())
                    <a href="{{ route('admin.local-email-links') }}"
                       class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs('admin.local-email-links') ? 'bg-smiu-maroon-600 text-white' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 7.5v9a2.25 2.25 0 01-2.25 2.25H4.5a2.25 2.25 0 01-2.25-2.25v-9m19.5 0A2.25 2.25 0 0019.5 5.25h-15A2.25 2.25 0 002.25 7.5m19.5 0l-9.78 6.247a2.25 2.25 0 01-2.44 0L2.25 7.5" />
                        </svg>
                        Local Email Links
                    </a>
                @endif
            </nav>

            <div class="border-t border-slate-800 p-4 space-y-2">
                <a href="{{ route('student.dashboard') }}" class="flex items-center justify-between rounded-lg bg-slate-900 px-3 py-2 text-xs font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">
                    <span>Switch to Student View</span>
                    <span>&rarr;</span>
                </a>
                <a href="{{ route('home') }}" class="flex items-center justify-between rounded-lg px-3 py-2 text-xs font-medium text-slate-400 transition hover:bg-slate-900 hover:text-white">
                    <span>Back to Website</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-xs font-medium text-slate-400 transition hover:bg-slate-900 hover:text-white">
                        Sign Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Admin Topbar -->
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button"
                            data-collapse-toggle="admin-mobile-nav"
                            aria-expanded="false"
                            aria-controls="admin-mobile-nav"
                            class="inline-flex items-center justify-center rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-50 lg:hidden">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-base font-semibold text-slate-900 sm:text-lg">@yield('page-title', 'Admin Dashboard')</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('items.create') }}" class="btn-primary hidden py-2 text-xs sm:inline-flex">
                        + Log Found Item
                    </a>
                    <div class="flex items-center gap-2.5 rounded-full border border-slate-200 bg-slate-50 py-1 pr-3 pl-1.5">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-smiu-maroon-700 text-xs font-bold text-white">{{ strtoupper(substr(auth()->user()?->name ?? '', 0, 2)) }}</span>
                        <div class="hidden text-left sm:block">
                            <p class="text-xs font-semibold text-slate-800">{{ auth()->user()?->name ?? '' }}</p>
                            <p class="text-[11px] text-slate-500">Security & Verification</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Mobile Admin Nav -->
            <div id="admin-mobile-nav" class="hidden border-b border-slate-200 bg-slate-950 px-4 py-3 text-sm text-slate-200 lg:hidden">
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('admin.dashboard') ? 'bg-smiu-maroon-600 text-white' : 'bg-slate-900' }}">Overview</a>
                    <a href="{{ route('admin.claims.index') }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('admin.claims.*') ? 'bg-smiu-maroon-600 text-white' : 'bg-slate-900' }}">Claim Queue ({{ $pendingClaimsCount }})</a>
                    <a href="{{ route('admin.items.index') }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('admin.items.*') ? 'bg-smiu-maroon-600 text-white' : 'bg-slate-900' }}">Items Moderation</a>
                    <a href="{{ route('admin.categories.index') }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('admin.categories.*') ? 'bg-smiu-maroon-600 text-white' : 'bg-slate-900' }}">Categories</a>
                    @if (auth()->user()?->isAdmin())
                        <a href="{{ route('admin.users.index') }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('admin.users.*') ? 'bg-smiu-maroon-600 text-white' : 'bg-slate-900' }}">Users</a>
                    @endif
                    @if (app()->environment('local') && auth()->user()?->isAdmin())
                        <a href="{{ route('admin.local-email-links') }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('admin.local-email-links') ? 'bg-smiu-maroon-600 text-white' : 'bg-slate-900' }}">Local Email Links</a>
                    @endif
                    <a href="{{ route('home') }}" class="rounded-lg bg-slate-900 px-3 py-2 text-smiu-maroon-300">Back to Website</a>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full rounded-lg bg-slate-900 px-3 py-2 text-left text-slate-200">Sign Out</button>
                </form>
            </div>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('modals')
    @stack('scripts')
</body>
</html>
