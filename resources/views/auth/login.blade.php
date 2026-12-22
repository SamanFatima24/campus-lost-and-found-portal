@extends('layouts.guest')

@section('title', 'Sign In')

@section('content')
    <div class="card p-6 sm:p-8">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Sign in to CampusTrace</h2>
            <p class="mt-1.5 text-sm text-slate-600">Use your campus email and password to manage reports and ownership claims.</p>
        </div>

        @if (session('status'))
            <x-alert type="success" :message="session('status')" class="mt-5" />
        @endif

        @if ($errors->any())
            <x-alert type="error" title="Please check your credentials" class="mt-5">
                <ul class="mt-1 list-disc pl-4 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <form action="{{ route('login.store') }}" method="POST" class="mt-6 space-y-5">
            @csrf

            <div>
                <label for="login-email" class="form-label">Campus Email</label>
                <input id="login-email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autocomplete="email"
                       placeholder="student.name@campus.edu"
                       class="form-input">
            </div>

            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label for="login-password" class="text-sm font-medium text-slate-700">Password</label>
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-smiu-maroon-700 hover:text-smiu-maroon-800">
                        Forgot password?
                    </a>
                </div>
                <div class="relative">
                    <input id="login-password"
                           type="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           placeholder="Enter your password"
                           class="form-input pr-11">
                    <button type="button"
                            data-password-toggle="login-password"
                            aria-label="Toggle password visibility"
                            aria-pressed="false"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600">
                        <svg data-icon-show class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <svg data-icon-hide class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-smiu-maroon-700 focus:ring-smiu-maroon-600">
                    Keep me signed in on this device
                </label>
            </div>

            <button type="submit" class="btn-primary w-full py-2.5">
                Sign In
            </button>
        </form>

        <!-- Quick Preview Links -->
        <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs text-slate-600">
            <p class="font-semibold text-slate-800">Frontend Preview Shortcuts</p>
            <div class="mt-2 flex flex-wrap gap-2">
                <a href="{{ route('student.dashboard') }}" class="rounded-lg bg-white px-2.5 py-1.5 font-medium text-smiu-maroon-700 ring-1 ring-slate-200 hover:bg-smiu-maroon-50">Preview Student Dashboard &rarr;</a>
                <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-white px-2.5 py-1.5 font-medium text-slate-700 ring-1 ring-slate-200 hover:bg-slate-100">Preview Admin Desk &rarr;</a>
            </div>
        </div>

        <p class="mt-6 text-center text-sm text-slate-600">
            New to CampusTrace?
            <a href="{{ route('register') }}" class="font-semibold text-smiu-maroon-700 hover:text-smiu-maroon-800">Create a campus account</a>
        </p>
    </div>
@endsection
