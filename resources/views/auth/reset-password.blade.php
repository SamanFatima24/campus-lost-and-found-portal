@extends('layouts.guest')

@section('title', 'Set New Password')

@section('content')
    <div class="card p-6 sm:p-8">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Choose a new password</h2>
            <p class="mt-1.5 text-sm text-slate-600">Enter a strong new password for your CampusTrace account.</p>
        </div>

        @if ($errors->any())
            <x-alert type="error" title="Unable to reset your password" class="mt-5">
                <ul class="mt-1 list-disc pl-4 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="reset-email" class="form-label">Campus Email</label>
                <input id="reset-email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email" placeholder="student.name@campus.edu" class="form-input @error('email') border-rose-500 @enderror">
                @error('email')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="reset-password" class="form-label">New Password</label>
                <input id="reset-password" type="password" name="password" required autocomplete="new-password" placeholder="Min. 8 characters" class="form-input @error('password') border-rose-500 @enderror">
                @error('password')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="reset-password-confirm" class="form-label">Confirm New Password</label>
                <input id="reset-password-confirm" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat new password" class="form-input">
            </div>

            <button type="submit" class="btn-primary w-full py-2.5">
                Update Password
            </button>
        </form>

        <p class="mt-6 text-center text-xs">
            <a href="{{ route('login') }}" class="font-semibold text-smiu-maroon-700 hover:text-smiu-maroon-800">&larr; Return to sign in</a>
        </p>
    </div>
@endsection
