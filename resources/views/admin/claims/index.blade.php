@extends('layouts.admin')

@section('title', 'Claim Verification Queue')
@section('page-title', 'Claim Verification Queue')

@section('content')
    <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
        This queue uses frontend preview data. Search and filters demonstrate the interface only; claims are not loaded from or saved to a database.
    </div>

    <div class="card p-4 sm:p-5">
        <form action="{{ route('admin.claims.index') }}" method="GET" class="grid gap-3 sm:grid-cols-12">
            <div class="sm:col-span-6">
                <label for="claim-search" class="sr-only">Search claims</label>
                <input id="claim-search"
                       type="text"
                       name="q"
                       value="{{ $statusFilter['q'] ?? '' }}"
                       placeholder="Search by Claim Ref, Item Title, or Student ID..."
                       class="form-input">
            </div>
            <div class="sm:col-span-3">
                <label for="claim-status" class="sr-only">Filter status</label>
                <select id="claim-status" name="status" class="form-select">
                    <option value="">All Claim Statuses</option>
                    <option value="pending" @selected(($statusFilter['status'] ?? '') === 'pending')>Pending Review</option>
                    <option value="under_review" @selected(($statusFilter['status'] ?? '') === 'under_review')>Under Review</option>
                    <option value="approved" @selected(($statusFilter['status'] ?? '') === 'approved')>Approved</option>
                    <option value="rejected" @selected(($statusFilter['status'] ?? '') === 'rejected')>Rejected</option>
                </select>
            </div>
            <div class="flex gap-2 sm:col-span-3">
                <button type="submit" class="btn-primary flex-1 text-xs">Filter Queue</button>
                <a href="{{ route('admin.claims.index') }}" class="btn-secondary text-xs">Reset</a>
            </div>
        </form>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.claims.index', array_filter(['q' => $statusFilter['q'] ?? null])) }}"
           class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ empty($statusFilter['status']) ? 'bg-smiu-maroon-700 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
            All Claims
        </a>
        <a href="{{ route('admin.claims.index', array_filter(['status' => 'pending', 'q' => $statusFilter['q'] ?? null])) }}"
           class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ ($statusFilter['status'] ?? '') === 'pending' ? 'bg-amber-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
            Pending Review
        </a>
        <a href="{{ route('admin.claims.index', array_filter(['status' => 'under_review', 'q' => $statusFilter['q'] ?? null])) }}"
           class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ ($statusFilter['status'] ?? '') === 'under_review' ? 'bg-sky-700 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
            Under Review
        </a>
        <a href="{{ route('admin.claims.index', array_filter(['status' => 'approved', 'q' => $statusFilter['q'] ?? null])) }}"
           class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ ($statusFilter['status'] ?? '') === 'approved' ? 'bg-heritage-green-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
            Approved
        </a>
        <a href="{{ route('admin.claims.index', array_filter(['status' => 'rejected', 'q' => $statusFilter['q'] ?? null])) }}"
           class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ ($statusFilter['status'] ?? '') === 'rejected' ? 'bg-rose-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
            Rejected
        </a>
    </div>

    <div class="card mt-4 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                    <tr>
                        <th class="px-6 py-3.5">Claim Ref</th>
                        <th class="px-6 py-3.5">Found Item</th>
                        <th class="px-6 py-3.5">Claimant</th>
                        <th class="px-6 py-3.5">Proof Attachment</th>
                        <th class="px-6 py-3.5">Submitted</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Review</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($claims as $claim)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4 font-mono text-xs font-semibold text-slate-800">{{ $claim['claim_ref'] }}</td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900">{{ $claim['item_title'] }}</p>
                                <p class="text-xs text-slate-500">{{ $claim['item_ref'] }} • {{ $claim['location'] }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <p class="font-semibold text-slate-900">{{ $claim['claimant_name'] }}</p>
                                <p class="text-slate-500">{{ $claim['claimant_id'] }} • {{ $claim['claimant_email'] }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 font-semibold text-slate-700">
                                    {{ $claim['evidence_label'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500">{{ $claim['submitted_at'] }}</td>
                            <td class="px-6 py-4">
                                <x-status-badge :status="$claim['status']" />
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.claims.show', $claim['id']) }}" class="btn-primary py-1.5 text-xs">
                                    Verify &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500">
                                No claims match your current filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
