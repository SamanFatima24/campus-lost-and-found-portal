@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')
    <div class="card p-6 sm:p-8">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Reset your password</h2>
            <p class="mt-1.5 text-sm text-slate-600">Enter your campus email address and we will send you a secure password reset link.</p>
        </div>

        @if (session('status'))
            <x-alert type="success" title="Check your email" class="mt-5">
                {{ session('status') }}
            </x-alert>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="mt-6 space-y-5">
            @csrf

            <div>
                <label for="forgot-email" class="form-label">University Email</label>
                <input id="forgot-email" type="email" name="email" value="{{ old('email') }}" required placeholder="student.name@campus.edu" class="form-input @error('email') border-rose-500 @enderror">
                @error('email')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-primary w-full py-2.5">
                Send Reset Link
            </button>
        </form>

        <div class="mt-6 flex items-center justify-between text-xs">
            <a href="{{ route('login') }}" class="font-semibold text-smiu-maroon-700 hover:text-smiu-maroon-800">&larr; Back to sign in</a>
        </div>
    </div>
@endsection
