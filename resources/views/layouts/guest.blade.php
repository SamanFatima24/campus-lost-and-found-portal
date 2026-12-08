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
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="grid min-h-screen lg:grid-cols-12">
        <!-- Institutional Left Panel -->
        <div class="relative hidden overflow-hidden bg-smiu-maroon-950 p-10 text-white lg:col-span-5 lg:flex lg:flex-col lg:justify-between">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(123,17,19,0.24),_transparent_55%)]"></div>
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/20">
                        <svg class="h-5 w-5 text-smiu-maroon-200" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </span>
                    <div>
                        <span class="block text-base font-bold tracking-tight">CampusTrace</span>
                        <span class="block text-xs text-smiu-maroon-200/80">Lost & Found • Claim Verification</span>
                    </div>
                </a>
            </div>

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
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-900 lg:hidden">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-smiu-maroon-700 text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </span>
                    CampusTrace
                </a>
                <a href="{{ route('home') }}" class="ml-auto inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 transition hover:text-smiu-maroon-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    Back to Portal
                </a>
            </div>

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
