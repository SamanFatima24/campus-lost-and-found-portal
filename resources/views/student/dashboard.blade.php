@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <span class="text-xs font-semibold tracking-wider text-smiu-maroon-700 uppercase">Student Portal</span>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Welcome back, {{ $student['name'] }}</h1>
                <p class="mt-1 text-sm text-slate-600">{{ $student['campus_id'] }} • {{ $student['department'] }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('items.create', ['type' => 'lost']) }}" class="btn-danger text-xs">
                    Report Lost Item
                </a>
                <a href="{{ route('items.create', ['type' => 'found']) }}" class="btn-success text-xs">
                    Report Found Item
                </a>
            </div>
        </div>

        <!-- Approved Pickup Banner -->
        @if (!empty($approvedPickup))
            <div class="mt-6 rounded-xl border border-heritage-green-200 bg-heritage-green-50 p-5">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-heritage-green-600 text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-sm font-bold text-heritage-green-950">Claim Approved — Ready for Desk Pickup</p>
                            <p class="mt-0.5 text-xs text-heritage-green-900/85">
                                Your claim for <strong>{{ $approvedPickup['item_title'] }}</strong> ({{ $approvedPickup['claim_ref'] }}) is approved. Bring your Campus ID and Pickup Code <strong class="font-mono">{{ $approvedPickup['pickup_code'] }}</strong> to {{ $approvedPickup['desk'] }}.
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('student.my-claims') }}" class="btn-success shrink-0 py-2 text-xs">View Pickup Pass</a>
                </div>
            </div>
        @endif

        <!-- KPI Stats -->
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card label="My Lost Reports" :value="$stats['my_lost']" hint="1 awaiting possible match" tone="rose">
                <x-slot:icon>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card label="My Found Reports" :value="$stats['my_found']" hint="Logged for campus recovery" tone="heritage-green">
                <x-slot:icon>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card label="Submitted Claims" :value="$stats['active_claims']" hint="1 pending review, 1 approved" tone="amber">
                <x-slot:icon>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card label="Items Returned" :value="$stats['returned']" hint="Successfully verified" tone="heritage-green">
                <x-slot:icon>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75l3 3m0 0l3-3m-3 3v-7.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>
        </div>

        <!-- Student Sub-Nav Pills -->
        <div class="mt-8 flex flex-wrap gap-2 border-b border-slate-200 pb-4 text-xs font-semibold">
            <a href="{{ route('student.dashboard') }}" class="rounded-lg bg-smiu-maroon-700 px-3.5 py-2 text-white">Overview</a>
            <a href="{{ route('student.my-items') }}" class="rounded-lg bg-white px-3.5 py-2 text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">My Reported Items</a>
            <a href="{{ route('student.my-claims') }}" class="rounded-lg bg-white px-3.5 py-2 text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">My Claims</a>
            <a href="{{ route('student.profile') }}" class="rounded-lg bg-white px-3.5 py-2 text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Profile & Preferences</a>
        </div>

        <!-- Two-Column Recent Activity -->
        <div class="mt-6 grid gap-6 lg:grid-cols-12">
            <!-- Recent Reports -->
            <section class="card overflow-hidden lg:col-span-6">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <h2 class="text-base font-bold text-slate-900">My Recent Item Reports</h2>
                    <a href="{{ route('student.my-items') }}" class="text-xs font-semibold text-smiu-maroon-700 hover:text-smiu-maroon-800">View all &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach ($myItems as $item)
                        <div class="flex items-center justify-between gap-4 px-6 py-4">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <x-status-badge :status="$item['type']" />
                                    <span class="font-mono text-[11px] text-slate-400">{{ $item['reference'] }}</span>
                                </div>
                                <a href="{{ route('items.show', $item['id']) }}" class="mt-1.5 block truncate text-sm font-semibold text-slate-900 hover:text-smiu-maroon-700">
                                    {{ $item['title'] }}
                                </a>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $item['location'] }} • {{ $item['date'] }}</p>
                            </div>
                            <div class="flex shrink-0 flex-col items-end gap-1.5">
                                <x-status-badge :status="$item['status']" />
                                <a href="{{ route('items.edit', $item['id']) }}" class="text-xs font-medium text-smiu-maroon-700 hover:underline">Edit</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- Recent Claims -->
            <section class="card overflow-hidden lg:col-span-6">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <h2 class="text-base font-bold text-slate-900">Recent Ownership Claims</h2>
                    <a href="{{ route('student.my-claims') }}" class="text-xs font-semibold text-smiu-maroon-700 hover:text-smiu-maroon-800">View all &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach ($myClaims as $claim)
                        <div class="flex items-center justify-between gap-4 px-6 py-4">
                            <div class="min-w-0">
                                <span class="font-mono text-[11px] text-slate-400">{{ $claim['claim_ref'] }}</span>
                                <p class="mt-0.5 truncate text-sm font-semibold text-slate-900">{{ $claim['item_title'] }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">Submitted {{ $claim['submitted_at'] }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <x-status-badge :status="$claim['status']" />
                                @if (!empty($claim['pickup_code']))
                                    <p class="mt-1 font-mono text-[11px] font-semibold text-heritage-green-700">Code: {{ $claim['pickup_code'] }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
