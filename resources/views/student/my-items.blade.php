@extends('layouts.app')

@section('title', 'My Reported Items')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <x-breadcrumbs :links="[
            ['label' => 'Student Portal', 'url' => route('student.dashboard')],
            ['label' => 'My Reported Items'],
        ]" />

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">My Reported Items</h1>
                <p class="mt-1 text-sm text-slate-600">Track items you reported as lost or turned in as found.</p>
            </div>
            <a href="{{ route('items.create') }}" class="btn-primary text-xs">+ Report New Item</a>
        </div>

        <div class="mt-6 flex flex-wrap gap-2 border-b border-slate-200 pb-4 text-xs font-semibold">
            <a href="{{ route('student.dashboard') }}" class="rounded-lg bg-white px-3.5 py-2 text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Overview</a>
            <a href="{{ route('student.my-items') }}" class="rounded-lg bg-smiu-maroon-700 px-3.5 py-2 text-white">My Reported Items</a>
            <a href="{{ route('student.my-claims') }}" class="rounded-lg bg-white px-3.5 py-2 text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">My Claims</a>
            <a href="{{ route('student.profile') }}" class="rounded-lg bg-white px-3.5 py-2 text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Profile & Preferences</a>
        </div>

        <div data-tab-group class="mt-6">
            <div class="mb-4 flex flex-wrap items-center gap-2">
                <button type="button" data-tab-target="all" aria-pressed="true" class="rounded-full bg-smiu-maroon-700 px-3.5 py-1.5 text-xs font-semibold text-white transition">All Reports</button>
                <button type="button" data-tab-target="open" aria-pressed="false" class="rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 transition hover:bg-slate-50">Open</button>
                <button type="button" data-tab-target="claimed" aria-pressed="false" class="rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 transition hover:bg-slate-50">Claim In Progress</button>
                <button type="button" data-tab-target="returned" aria-pressed="false" class="rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 transition hover:bg-slate-50">Returned</button>
            </div>

            <div class="card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                            <tr>
                                <th class="px-6 py-3.5">Item</th>
                                <th class="px-6 py-3.5">Type</th>
                                <th class="px-6 py-3.5">Location & Date</th>
                                <th class="px-6 py-3.5">Status</th>
                                <th class="px-6 py-3.5">Claims</th>
                                <th class="px-6 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($myItems as $item)
                                <tr data-filter-status="{{ $item->status }}" class="hover:bg-slate-50/70">
                                    <td class="px-6 py-4">
                                        <p class="font-mono text-[11px] font-medium text-slate-500">{{ $item->reference }}</p>
                                        <a href="{{ route('items.show', $item->id) }}" class="font-semibold text-slate-900 hover:text-smiu-maroon-700">{{ $item->title }}</a>
                                        <p class="text-xs text-slate-500">{{ $item->category?->name ?? 'Uncategorized' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <x-status-badge :status="$item->type" />
                                    </td>
                                    <td class="px-6 py-4 text-xs text-slate-600">
                                        <p class="font-medium text-slate-800">{{ $item->location }}</p>
                                        <p>{{ $item->reported_date->format('M d, Y') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <x-status-badge :status="$item->status" />
                                    </td>
                                    <td class="px-6 py-4 text-xs font-semibold text-slate-700 tabular-nums">
                                        {{ $item->claims_count }} claims
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="inline-flex items-center gap-2 text-xs font-semibold">
                                            <a href="{{ route('items.show', $item->id) }}" class="text-slate-600 hover:text-slate-900">View</a>
                                            <span class="text-slate-300">|</span>
                                            <a href="{{ route('items.edit', $item->id) }}" class="text-smiu-maroon-700 hover:text-smiu-maroon-800">Edit</a>
                                            @if ($item->status !== 'returned')
                                                <span class="text-slate-300">|</span>
                                                <button type="button"
                                                        data-modal-open="resolve-item-modal-{{ $item->id }}"
                                                        class="text-heritage-green-700 hover:text-heritage-green-800">
                                                    Mark Resolved
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-500">
                                        You have not submitted any lost or found item reports yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div data-filter-empty class="mt-4 hidden">
                <x-empty-state title="No reports in this status" description="Switch to another status filter or submit a new lost/found report." />
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @foreach ($myItems as $item)
        @if ($item->status !== 'returned')
            <x-modal id="resolve-item-modal-{{ $item->id }}" title="Mark Item as Resolved?" subtitle="Confirm this item has been returned to its owner.">
                <form action="{{ route('items.update', $item->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="type" value="{{ $item->type }}">
                    <input type="hidden" name="status" value="returned">
                    <input type="hidden" name="title" value="{{ $item->title }}">
                    <input type="hidden" name="category_id" value="{{ $item->category->slug }}">
                    <input type="hidden" name="location" value="{{ $item->location }}">
                    <input type="hidden" name="description" value="{{ $item->description }}">
                    <p class="text-sm text-slate-600">This updates the item status to returned.</p>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" data-modal-close class="btn-secondary text-xs">Cancel</button>
                        <button type="submit" class="btn-success text-xs">Confirm Resolved</button>
                    </div>
                </form>
            </x-modal>
        @endif
    @endforeach
@endpush
