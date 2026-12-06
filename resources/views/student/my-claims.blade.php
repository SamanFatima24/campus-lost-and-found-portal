@extends('layouts.app')

@section('title', 'My Claims')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <x-breadcrumbs :links="[
            ['label' => 'Student Portal', 'url' => route('student.dashboard')],
            ['label' => 'My Claims'],
        ]" />

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">My Ownership Claims</h1>
                <p class="mt-1 text-sm text-slate-600">Monitor verification status, reviewer notes, and approved pickup passes.</p>
            </div>
            <a href="{{ route('items.index', ['type' => 'found']) }}" class="btn-primary text-xs">Browse Found Items</a>
        </div>

        <div class="mt-6 flex flex-wrap gap-2 border-b border-slate-200 pb-4 text-xs font-semibold">
            <a href="{{ route('student.dashboard') }}" class="rounded-lg bg-white px-3.5 py-2 text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Overview</a>
            <a href="{{ route('student.my-items') }}" class="rounded-lg bg-white px-3.5 py-2 text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">My Reported Items</a>
            <a href="{{ route('student.my-claims') }}" class="rounded-lg bg-smiu-maroon-700 px-3.5 py-2 text-white">My Claims</a>
            <a href="{{ route('student.profile') }}" class="rounded-lg bg-white px-3.5 py-2 text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Profile & Preferences</a>
        </div>

        <div data-tab-group class="mt-6">
            <div class="mb-4 flex flex-wrap items-center gap-2">
                <button type="button" data-tab-target="all" aria-pressed="true" class="rounded-full bg-smiu-maroon-700 px-3.5 py-1.5 text-xs font-semibold text-white transition">All Claims</button>
                <button type="button" data-tab-target="pending" aria-pressed="false" class="rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 transition hover:bg-slate-50">Pending Review</button>
                <button type="button" data-tab-target="approved" aria-pressed="false" class="rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 transition hover:bg-slate-50">Approved</button>
                <button type="button" data-tab-target="rejected" aria-pressed="false" class="rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 transition hover:bg-slate-50">Rejected</button>
            </div>

            <div class="space-y-4">
                @foreach ($myClaims as $claim)
                    <article data-filter-status="{{ $claim['status'] }}" class="card p-6">
                        <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-4 sm:flex-row sm:items-center">
                            <div>
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="font-mono text-xs font-semibold text-slate-500">{{ $claim['claim_ref'] }}</span>
                                    <x-status-badge :status="$claim['status']" />
                                </div>
                                <h2 class="mt-2 text-lg font-bold text-slate-900">
                                    <a href="{{ route('items.show', $claim['item_id']) }}" class="hover:text-smiu-maroon-700">{{ $claim['item_title'] }}</a>
                                </h2>
                                <p class="mt-0.5 text-xs text-slate-500">Item Ref: {{ $claim['item_ref'] }} • Submitted {{ $claim['submitted_at'] }}</p>
                            </div>

                            @if ($claim['status'] === 'approved' && !empty($claim['pickup_code']))
                                <div class="rounded-xl border border-heritage-green-200 bg-heritage-green-50 px-4 py-3 text-left sm:text-right">
                                    <p class="text-[11px] font-semibold tracking-wider text-heritage-green-800 uppercase">Pickup Pass Code</p>
                                    <div class="mt-1 flex items-center gap-2 sm:justify-end">
                                        <span class="font-mono text-lg font-bold text-heritage-green-950">{{ $claim['pickup_code'] }}</span>
                                        <button type="button" data-copy-text="{{ $claim['pickup_code'] }}" class="rounded-md bg-white px-2 py-0.5 text-[11px] font-semibold text-heritage-green-700 ring-1 ring-heritage-green-200 hover:bg-heritage-green-100">
                                            <span data-copy-label>Copy</span>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <p class="text-xs font-semibold text-slate-500 uppercase">Your Verification Summary</p>
                                <p class="mt-1 text-sm text-slate-700">{{ $claim['proof_summary'] }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-500 uppercase">Reviewer Notes</p>
                                <p class="mt-1 text-sm text-slate-700">{{ $claim['reviewer_note'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div data-filter-empty class="mt-4 hidden">
                <x-empty-state title="No claims with this status" description="Select another filter tab or browse found items to submit a claim." />
            </div>
        </div>
    </div>
@endsection
