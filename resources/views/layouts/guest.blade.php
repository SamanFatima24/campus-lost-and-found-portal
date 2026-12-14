<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Account Access') — CampusTrace</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-900">
    <header class="relative z-20 border-b border-slate-200 bg-white">
        <div class="mx-auto flex min-h-16 max-w-7xl flex-wrap items-center justify-between gap-x-4 gap-y-2 px-4 py-2 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="inline-flex shrink-0 items-center gap-2.5">
                <img src="{{ asset('images/smiu/smiu.logo.png') }}" alt="SMIU University" class="h-9 w-9 object-contain">
                <span class="text-base font-bold tracking-tight text-slate-900">CampusTrace</span>
            </a>
            <nav class="flex flex-wrap items-center justify-end gap-1 sm:gap-2" aria-label="Account navigation">
                <a href="{{ route('home') }}" class="rounded-lg px-2 py-2 text-xs font-medium text-slate-600 transition hover:bg-slate-100 hover:text-smiu-maroon-700 sm:px-3 sm:text-sm">
                    Home
                </a>
                <a href="{{ route('items.index') }}" class="rounded-lg px-2 py-2 text-xs font-medium text-slate-600 transition hover:bg-slate-100 hover:text-smiu-maroon-700 sm:px-3 sm:text-sm">
                    Browse Items
                </a>
                @if (request()->routeIs('login'))
                    <a href="{{ route('register') }}" class="btn-primary px-3 py-2 text-xs">Register</a>
                @else
                    <a href="{{ route('login') }}" class="btn-primary px-3 py-2 text-xs">Sign In</a>
                @endif
            </nav>
        </div>
    </header>

    <div class="grid flex-1 lg:grid-cols-12">
        <!-- Institutional Left Panel -->
        <div class="relative hidden overflow-hidden bg-smiu-maroon-950 p-10 text-white lg:col-span-5 lg:flex lg:flex-col lg:justify-between">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(123,17,19,0.24),_transparent_55%)]"></div>
            <div class="relative z-10 max-w-md space-y-6">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-smiu-maroon-100 ring-1 ring-white/15">
                    <span class="h-1.5 w-1.5 rounded-full bg-heritage-green-400"></span>
                    Verified Campus Recovery System
                </span>
                <h1 class="text-3xl font-bold tracking-tight text-white">
                    Reuniting students with lost belongings safely.
                </h1>
                <p class="text-sm leading-relaxed text-smiu-maroon-100/80">
                    Sign in with your university account to report lost or found items, submit ownership verification claims, and track pickup approvals with Campus Security.
                </p>

                <div class="grid grid-cols-2 gap-4 border-t border-white/15 pt-6 text-xs">
                    <div>
                        <p class="font-semibold text-white">Masked Sensitive Details</p>
                        <p class="mt-1 text-smiu-maroon-200/75">Verification questions protect found valuables from false claims.</p>
                    </div>
                    <div>
                        <p class="font-semibold text-white">Desk Pickup Codes</p>
                        <p class="mt-1 text-smiu-maroon-200/75">Receive instant pickup passes once an admin approves your claim.</p>
                    </div>
                </div>
            </div>

            <div class="relative z-10 text-xs text-smiu-maroon-200/70">
                Student Union Building, Room 104 • Mon–Sat 8:00 AM – 6:00 PM
            </div>
        </div>

        <!-- Auth Form Area -->
        <div class="flex flex-col justify-between px-4 py-8 sm:px-8 lg:col-span-7 lg:px-14">
            <main class="mx-auto my-8 w-full max-w-md">
                @yield('content')
            </main>

            <p class="text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} CampusTrace — University Lost & Found Portal
            </p>
        </div>
    </div>
</body>
</html>
