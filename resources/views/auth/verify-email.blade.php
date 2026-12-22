@extends('layouts.guest')

@section('title', 'Verify Email')

@section('content')
    <div class="card p-6 sm:p-8">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Verify your campus email</h2>
            <p class="mt-1.5 text-sm text-slate-600">
                We sent a verification link to <span class="font-semibold text-slate-800">{{ auth()->user()->email }}</span>.
                Verify your address to continue using protected CampusTrace features.
            </p>
        </div>

        @if ($status === 'verification-link-sent')
            <x-alert type="success" title="Verification link sent" class="mt-5">
                Check your inbox for a new verification link. If you are testing locally, the link is written to the application log.
            </x-alert>
        @elseif ($status === 'email-already-verified')
            <x-alert type="success" title="Email already verified" class="mt-5">
                Your email address is already verified.
            </x-alert>
        @endif

        @if (session('error'))
            <x-alert type="error" title="Unable to send verification email" class="mt-5">
                {{ session('error') }}
            </x-alert>
        @endif

        @if (auth()->user()->hasVerifiedEmail())
            <a href="{{ route('student.dashboard') }}" class="btn-primary mt-6 block w-full py-2.5 text-center">
                Continue to CampusTrace
            </a>
        @else
            <form action="{{ route('verification.send') }}" method="POST" class="mt-6">
                @csrf
                <button type="submit" class="btn-primary w-full py-2.5">
                    Resend verification email
                </button>
            </form>
        @endif

        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="btn-secondary w-full py-2.5">
                Sign out
            </button>
        </form>
    </div>
@endsection
