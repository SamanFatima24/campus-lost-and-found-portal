<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Campus Lost & Found Portal') — {{ config('app.name', 'CampusTrace') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    @stack('styles')
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-900">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-smiu-maroon-700 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Skip to content
    </a>

    <x-navbar :portal-mode="$portalMode ?? 'public'" :preview-user="$previewUser ?? null" />

    <main id="main-content" class="flex-1">
        @if (session('success') || session('error') || session('warning') || session('info'))
            <div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6 lg:px-8">
                @if (session('success'))
                    <x-alert type="success" :message="session('success')" />
                @endif
                @if (session('error'))
                    <x-alert type="error" :message="session('error')" />
                @endif
                @if (session('warning'))
                    <x-alert type="warning" :message="session('warning')" />
                @endif
                @if (session('info'))
                    <x-alert type="info" :message="session('info')" />
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <x-footer />

    @stack('modals')
    @stack('scripts')
</body>
</html>
