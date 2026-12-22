@extends('layouts.app')

@section('title', 'Claim Details')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <x-breadcrumbs :links="[
            ['label' => 'My Claims', 'url' => route('student.my-claims')],
            ['label' => 'Claim Details'],
        ]" />

        <div class="card mt-6 p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <span class="font-mono text-sm font-semibold text-slate-500">{{ $claim['claim_ref'] }}</span>
                <x-status-badge :status="$claim['status']" />
            </div>

            <h1 class="mt-4 text-2xl font-bold text-slate-900">{{ $claim['item_title'] ?? 'Item unavailable' }}</h1>
            <p class="mt-1 text-sm text-slate-500">Item Ref: {{ $claim['item_ref'] ?? 'Unavailable' }}</p>
            <p class="mt-4 text-sm text-slate-600">Submitted {{ $claim['submitted_at'] }}</p>

            @if ($claim['reviewer_decision'] === 'more_info' && filled($claim['reviewer_note']))
                <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-xs font-bold tracking-wider text-amber-900 uppercase">Additional information requested</p>
                    <p class="mt-1.5 text-sm text-amber-900">{{ $claim['reviewer_note'] }}</p>
                </div>
            @endif

            <div class="mt-6">
                <a href="{{ route('student.my-claims') }}" class="text-xs font-semibold text-smiu-maroon-700 hover:text-smiu-maroon-800">&larr; Back to My Claims</a>
            </div>
        </div>
    </div>
@endsection
