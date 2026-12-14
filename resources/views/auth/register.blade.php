@extends('layouts.guest')

@section('title', 'Create Account')

@section('content')
    <div class="card p-6 sm:p-8">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Create your campus account</h2>
            <p class="mt-1.5 text-sm text-slate-600">Register with your student or staff details to report items and claim belongings.</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="reg-name" class="form-label">Full Name</label>
                <input id="reg-name" type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Saman Fatima" class="form-input @error('name') border-rose-500 @enderror">
                @error('name')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="reg-campus-id" class="form-label">Student / Staff ID</label>
                    <input id="reg-campus-id" type="text" name="campus_id" value="{{ old('campus_id') }}" required placeholder="e.g. CS-2026-0419" class="form-input @error('campus_id') border-rose-500 @enderror">
                    @error('campus_id')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="reg-department" class="form-label">Department</label>
                    <select id="reg-department" name="department" required class="form-select @error('department') border-rose-500 @enderror">
                        <option value="">Select department</option>
                        @foreach (['Computer Science', 'Electrical Engineering', 'Business Administration', 'Mathematics', 'Campus Staff / Faculty'] as $dept)
                            <option value="{{ $dept }}" @selected(old('department') === $dept)>{{ $dept }}</option>
                        @endforeach
                    </select>
                    @error('department')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label for="reg-email" class="form-label">University Email</label>
                <input id="reg-email" type="email" name="email" value="{{ old('email') }}" required placeholder="name@campus.edu" class="form-input @error('email') border-rose-500 @enderror">
                @error('email')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="reg-phone" class="form-label">Contact Phone <span class="font-normal text-slate-400">(optional, used for pickup alerts)</span></label>
                <input id="reg-phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="+92 300 0000000" class="form-input @error('phone') border-rose-500 @enderror">
                @error('phone')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="reg-password" class="form-label">Password</label>
                    <div class="relative">
                        <input id="reg-password" type="password" name="password" required placeholder="Min. 8 characters" class="form-input pr-10 @error('password') border-rose-500 @enderror">
                        <button type="button" data-password-toggle="reg-password" aria-label="Toggle password visibility" class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600">
                            <svg data-icon-show class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg data-icon-hide class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    @error('password')<p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="reg-password-confirm" class="form-label">Confirm Password</label>
                    <input id="reg-password-confirm" type="password" name="password_confirmation" required placeholder="Repeat password" class="form-input">
                </div>
            </div>

            <label class="flex items-start gap-2.5 pt-1 text-xs leading-relaxed text-slate-600">
                <input type="checkbox" name="terms" value="1" required @checked(old('terms')) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-smiu-maroon-700 focus:ring-smiu-maroon-600">
                <span>I confirm my campus identity details are accurate and agree to abide by the Campus Lost & Found claim verification policy.</span>
            </label>

            <button type="submit" class="btn-primary w-full py-2.5">
                Create Account
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Already registered?
            <a href="{{ route('login') }}" class="font-semibold text-smiu-maroon-700 hover:text-smiu-maroon-800">Sign in instead</a>
        </p>
    </div>
@endsection
