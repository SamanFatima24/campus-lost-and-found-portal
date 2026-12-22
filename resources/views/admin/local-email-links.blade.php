@extends('layouts.admin')

@section('title', 'Local Email Links')
@section('page-title', 'Local Email Links')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900">Local Email Testing</h2>
            <p class="mt-1 text-sm text-slate-600">
                Latest verification and password reset links from the local Laravel mail log.
            </p>
        </div>

        @if ($statusMessage)
            <div class="rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800" role="status">
                {{ $statusMessage }}
            </div>
        @endif

        @foreach ([
            'Email Verification Link' => $verificationLink,
            'Password Reset Link' => $passwordResetLink,
        ] as $label => $link)
            <section class="card space-y-3 p-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h3 class="text-sm font-bold text-slate-900">{{ $label }}</h3>
                    @if ($link)
                        <span class="text-xs text-slate-500">Logged {{ $link['sentAt'] }}</span>
                    @endif
                </div>

                @if ($link)
                    <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer"
                       class="block break-all rounded-lg bg-slate-50 p-3 font-mono text-xs text-smiu-maroon-700 underline decoration-smiu-maroon-300 underline-offset-2">
                        {{ $link['url'] }}
                    </a>
                    <button type="button" data-copy-text="{{ $link['url'] }}" class="btn-secondary text-xs">
                        <span data-copy-label>Copy link</span>
                    </button>
                @else
                    <p class="text-sm text-slate-500">No recent link found.</p>
                @endif
            </section>
        @endforeach
    </div>
@endsection
