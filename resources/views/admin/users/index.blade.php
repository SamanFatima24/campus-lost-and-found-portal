@extends('layouts.admin')

@section('title', 'Campus Users')
@section('page-title', 'Campus Users Directory')

@section('content')
    <div class="card mb-6 p-4 sm:p-5">
        <form action="{{ route('admin.users.index') }}" method="GET" class="grid gap-3 sm:grid-cols-12">
            <div class="sm:col-span-6">
                <label for="user-search" class="sr-only">Search users</label>
                <input id="user-search" type="text" name="q" value="{{ request('q') }}" placeholder="Search by name, campus email, or ID..." class="form-input">
            </div>
            <div class="sm:col-span-3">
                <label for="user-role" class="sr-only">Role filter</label>
                <select id="user-role" name="role" class="form-select">
                    <option value="">All Roles</option>
                    <option value="Student" @selected(request('role') === 'Student')>Student</option>
                    <option value="Staff" @selected(request('role') === 'Staff')>Staff</option>
                    <option value="Admin" @selected(request('role') === 'Admin')>Admin</option>
                </select>
            </div>
            <div class="flex gap-2 sm:col-span-3">
                <button type="submit" class="btn-primary flex-1 text-xs">Filter Users</button>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary text-xs">Reset</a>
            </div>
        </form>
    </div>

    <div class="card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Registered Students, Staff & Reviewers</h2>
                <p class="text-xs text-slate-500">Overview of campus accounts participating in the portal</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                    <tr>
                        <th class="px-6 py-3.5">Name & Email</th>
                        <th class="px-6 py-3.5">Campus ID</th>
                        <th class="px-6 py-3.5">Role</th>
                        <th class="px-6 py-3.5">Reports / Claims</th>
                        <th class="px-6 py-3.5">Email Verification</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($users as $user)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $user->department ?: 'Department not provided' }}</p>
                                <p class="text-xs text-slate-500">{{ $user->phone ?: 'Phone not provided' }}</p>
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-slate-700">{{ $user->campus_id ?: '—' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $user->role === 'admin' ? 'bg-smiu-maroon-100 text-smiu-maroon-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600 tabular-nums">
                                {{ $user->reports_count }} reports • {{ $user->claims_count }} claims
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $user->email_verified_at ? 'bg-heritage-green-50 text-heritage-green-700' : 'bg-amber-50 text-amber-800' }}">
                                    {{ $user->email_verified_at ? 'Verified' : 'Unverified' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">
                                No campus users match the current filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
