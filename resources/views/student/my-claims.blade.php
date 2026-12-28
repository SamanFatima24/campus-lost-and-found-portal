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
                <p class="mt-1 text-sm text-slate-600">Monitor the current status of claims you have submitted.</p>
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
                @forelse ($claims as $claim)
                    @php
                        $filterStatus = in_array($claim->status, ['pending', 'under_review']) ? 'pending' : $claim->status;
                    @endphp
                    <article data-filter-status="{{ $filterStatus }}" class="card p-6">
                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                            <div>
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="font-mono text-xs font-semibold text-slate-500">{{ $claim->claim_ref }}</span>
                                    <x-status-badge :status="$claim->status" />
                                </div>
                                <h2 class="mt-2 text-lg font-bold text-slate-900">
                                    {{ $claim->item?->title ?? 'Item unavailable' }}
                                </h2>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    Item Ref: {{ $claim->item?->reference ?? 'Unavailable' }}
                                    • Submitted {{ $claim->created_at?->format('M d, Y') }}
                                </p>
                                @if ($claim->status === 'approved' && $claim->item?->status !== 'returned')
                                    <p class="mt-3 rounded-lg border border-heritage-green-200 bg-heritage-green-50 p-3 text-sm text-heritage-green-900">
                                        Your claim has been approved. Please contact the university Lost and Found office to collect your item. Bring your student ID for verification.
                                    </p>
                                @endif
                                @if ($claim->reviewer_decision === 'more_info')
                                    <p class="mt-1 text-xs font-semibold text-amber-700">Staff requested additional information.</p>
                                @endif
                            </div>
                            <a href="{{ route('backend.claims.show', $claim) }}" class="text-xs font-semibold text-smiu-maroon-700 hover:text-smiu-maroon-800">View claim details &rarr;</a>
                        </div>
                    </article>
                @empty
                    <x-empty-state title="No claims submitted" description="Browse found items to submit an ownership claim." />
                @endforelse
            </div>

            @if ($claims->hasPages())
                <div class="mt-6">
                    {{ $claims->links() }}
                </div>
            @endif

            <div data-filter-empty class="mt-4 hidden">
                <x-empty-state title="No claims with this status" description="Select another filter tab or browse found items to submit a claim." />
            </div>
        </div>
    </div>
@endsection
