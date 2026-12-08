@extends('layouts.admin')

@section('title', 'Admin Overview')
@section('page-title', 'Operations & Verification Overview')

@section('content')
    <!-- KPI Row -->
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Pending Claims" :value="$stats['pending_claims']" hint="6 awaiting verification" tone="amber">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="Open Found Items" :value="$stats['open_found']" hint="Stored at Student Union Desk" tone="heritage-green">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="Open Lost Reports" :value="$stats['open_lost']" hint="Active student alerts" tone="rose">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card label="Returned This Term" :value="$stats['returned_month']" hint="94% claimant satisfaction" tone="heritage-green">
            <x-slot:icon>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-12">
        <!-- Urgent Claims Queue -->
        <section class="card overflow-hidden xl:col-span-8">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Priority Verification Queue</h2>
                    <p class="text-xs text-slate-500">Claims waiting for proof comparison & handover approval</p>
                </div>
                <a href="{{ route('admin.claims.index') }}" class="text-xs font-semibold text-smiu-maroon-700 hover:text-smiu-maroon-800">Open full queue &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-6 py-3">Claim Ref</th>
                            <th class="px-6 py-3">Item</th>
                            <th class="px-6 py-3">Claimant</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($recentClaims as $claim)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-6 py-3.5 font-mono text-xs font-semibold text-slate-700">{{ $claim['claim_ref'] }}</td>
                                <td class="px-6 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $claim['item_title'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $claim['item_ref'] }}</p>
                                </td>
                                <td class="px-6 py-3.5 text-xs">
                                    <p class="font-semibold text-slate-800">{{ $claim['claimant_name'] }}</p>
                                    <p class="text-slate-500">{{ $claim['claimant_id'] }}</p>
                                </td>
                                <td class="px-6 py-3.5">
                                    <x-status-badge :status="$claim['status']" />
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <a href="{{ route('admin.claims.show', $claim['id']) }}" class="btn-primary py-1.5 text-xs">Review</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Category Distribution -->
        <aside class="card p-6 xl:col-span-4">
            <h2 class="text-base font-bold text-slate-900">Active Reports by Category</h2>
            <p class="mt-0.5 text-xs text-slate-500">Current open lost & found inventory</p>

            <div class="mt-5 space-y-4">
                @foreach ($categoryBreakdown as $row)
                    <div>
                        <div class="flex items-center justify-between text-xs font-medium">
                            <span class="text-slate-700">{{ $row['name'] }}</span>
                            <span class="font-semibold text-slate-900 tabular-nums">{{ $row['count'] }} items</span>
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-smiu-maroon-600" style="width: {{ $row['percent'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 border-t border-slate-100 pt-4">
                <a href="{{ route('admin.categories.index') }}" class="btn-secondary w-full py-2 text-xs">Manage Categories</a>
            </div>
        </aside>
    </div>
@endsection
