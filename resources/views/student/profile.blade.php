@extends('layouts.app')

@section('title', 'Profile & Settings')

@section('content')
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <x-breadcrumbs :links="[
            ['label' => 'Student Portal', 'url' => route('student.dashboard')],
            ['label' => 'Profile & Settings'],
        ]" />

        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Profile & Notification Settings</h1>
        <p class="mt-1 text-sm text-slate-600">Keep your campus contact details updated so security staff can reach you on claim updates.</p>

        <div class="mt-6 flex flex-wrap gap-2 border-b border-slate-200 pb-4 text-xs font-semibold">
            <a href="{{ route('student.dashboard') }}" class="rounded-lg bg-white px-3.5 py-2 text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Overview</a>
            <a href="{{ route('student.my-items') }}" class="rounded-lg bg-white px-3.5 py-2 text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">My Reported Items</a>
            <a href="{{ route('student.my-claims') }}" class="rounded-lg bg-white px-3.5 py-2 text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">My Claims</a>
            <a href="{{ route('student.profile') }}" class="rounded-lg bg-smiu-maroon-700 px-3.5 py-2 text-white">Profile & Preferences</a>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-12">
            <form action="{{ route('student.profile.update') }}" method="POST" class="card space-y-5 p-6 lg:col-span-7">
                @csrf
                @method('PUT')
                <h2 class="text-base font-bold text-slate-900">Campus Account Details</h2>

                <div>
                    <label for="prof-name" class="form-label">Full Name</label>
                    <input id="prof-name" type="text" name="name" value="{{ old('name', auth()->user()?->name ?? '') }}" required class="form-input @error('name') border-rose-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="prof-id" class="form-label">Campus ID</label>
                        <input id="prof-id" type="text" name="campus_id" value="{{ old('campus_id', auth()->user()?->campus_id ?? '') }}" required class="form-input @error('campus_id') border-rose-500 @enderror">
                        @error('campus_id')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="prof-dept" class="form-label">Department</label>
                        <input id="prof-dept" type="text" name="department" value="{{ old('department', auth()->user()?->department ?? '') }}" class="form-input @error('department') border-rose-500 @enderror">
                        @error('department')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="prof-email" class="form-label">University Email</label>
                    <input id="prof-email" type="email" name="email" value="{{ old('email', auth()->user()?->email ?? '') }}" required class="form-input @error('email') border-rose-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="prof-phone" class="form-label">Phone Number</label>
                    <input id="prof-phone" type="tel" name="phone" value="{{ old('phone', auth()->user()?->phone ?? '') }}" class="form-input @error('phone') border-rose-500 @enderror">
                    @error('phone')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn-primary text-xs">Save Profile</button>
                </div>
            </form>

            <form action="{{ route('student.password.update') }}" method="POST" class="card space-y-4 p-6 lg:col-span-5">
                @csrf
                @method('PUT')
                <h2 class="text-base font-bold text-slate-900">Update Password</h2>

                <div>
                    <label for="cur-pw" class="form-label">Current Password</label>
                    <input id="cur-pw" type="password" name="current_password" required class="form-input @error('current_password') border-rose-500 @enderror">
                    @error('current_password')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="new-pw" class="form-label">New Password</label>
                    <input id="new-pw" type="password" name="password" required class="form-input @error('password') border-rose-500 @enderror">
                    @error('password')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="conf-pw" class="form-label">Confirm New Password</label>
                    <input id="conf-pw" type="password" name="password_confirmation" required class="form-input">
                    @error('password_confirmation')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-secondary text-xs">Change Password</button>
                </div>
            </form>
        </div>
    </div>
@endsection
