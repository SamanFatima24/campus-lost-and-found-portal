@extends('layouts.app')

@section('title', 'Browse Lost & Found Items')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <x-breadcrumbs :links="[['label' => 'Browse Items']]" />

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Browse Campus Items</h1>
                <p class="mt-1 text-sm text-slate-600">Filter lost reports and verified found items across all campus buildings.</p>
            </div>
            <a href="{{ route('items.create') }}" class="btn-primary">
                + Report Lost / Found Item
            </a>
        </div>

        <!-- Filter Bar -->
        <form action="{{ route('items.index') }}" method="GET" class="card mt-6 p-4 sm:p-5">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <label for="filter-q" class="form-label text-xs">Keyword Search</label>
                    <input id="filter-q"
                           type="text"
                           name="q"
                           value="{{ $filters['q'] ?? '' }}"
                           placeholder="Item name, brand, reference ID..."
                           class="form-input">
                </div>

                <div class="lg:col-span-2">
                    <label for="filter-type" class="form-label text-xs">Report Type</label>
                    <select id="filter-type" name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="lost" @selected(($filters['type'] ?? '') === 'lost')>Lost</option>
                        <option value="found" @selected(($filters['type'] ?? '') === 'found')>Found</option>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="filter-category" class="form-label text-xs">Category</label>
                    <select id="filter-category" name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat['slug'] }}" @selected(($filters['category'] ?? '') === $cat['slug'])>
                                {{ $cat['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="filter-location" class="form-label text-xs">Campus Zone</label>
                    <select id="filter-location" name="location" class="form-select">
                        <option value="">All Zones</option>
                        @foreach ($locations as $loc)
                            <option value="{{ $loc }}" @selected(($filters['location'] ?? '') === $loc)>{{ $loc }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="filter-status" class="form-label text-xs">Status</label>
                    <select id="filter-status" name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="open" @selected(($filters['status'] ?? '') === 'open')>Open</option>
                        <option value="claimed" @selected(($filters['status'] ?? '') === 'claimed')>Claim In Progress</option>
                        <option value="returned" @selected(($filters['status'] ?? '') === 'returned')>Returned</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3.5">
                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-600">
                    <span class="font-medium text-slate-800">{{ count($items) }} matching items</span>
                    @if (!empty($filters['q']) || !empty($filters['type']) || !empty($filters['category']) || !empty($filters['location']) || !empty($filters['status']))
                        <span class="text-slate-300">|</span>
                        <a href="{{ route('items.index') }}" class="font-semibold text-rose-600 hover:text-rose-700">Clear all filters</a>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    <label for="filter-sort" class="text-xs font-medium text-slate-500">Sort:</label>
                    <select id="filter-sort" name="sort" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 focus:border-smiu-maroon-600 focus:outline-none">
                        <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Newest First</option>
                        <option value="oldest" @selected(($filters['sort'] ?? '') === 'oldest')>Oldest First</option>
                    </select>
                    <button type="submit" class="btn-primary py-1.5 text-xs">Apply Filters</button>
                </div>
            </div>
        </form>

        <!-- Quick Type Tabs -->
        <div class="mt-5 flex flex-wrap items-center gap-2">
            <a href="{{ route('items.index', array_filter(array_merge($filters, ['type' => null]))) }}"
               class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ empty($filters['type']) ? 'bg-smiu-maroon-700 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
                All Reports
            </a>
            <a href="{{ route('items.index', array_filter(array_merge($filters, ['type' => 'found']))) }}"
               class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ ($filters['type'] ?? '') === 'found' ? 'bg-heritage-green-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
                Found Items
            </a>
            <a href="{{ route('items.index', array_filter(array_merge($filters, ['type' => 'lost']))) }}"
               class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ ($filters['type'] ?? '') === 'lost' ? 'bg-rose-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
                Lost Reports
            </a>
        </div>

        <!-- Results Grid -->
        <div class="mt-6">
            @if (count($items) > 0)
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($items as $item)
                        <x-item-card :item="$item" />
                    @endforeach
                </div>

                <x-pagination :current-page="$pagination['current'] ?? 1" :total-pages="$pagination['total_pages'] ?? 1" :total-items="$pagination['total_items'] ?? count($items)" />
            @else
                <x-empty-state
                    title="No matching lost or found items"
                    description="Try clearing a filter or searching with broader keywords. You can also submit a new lost report so campus security can notify you if a match is logged."
                    action-label="Report Lost Item"
                    :action-url="route('items.create', ['type' => 'lost'])"
                />
            @endif
        </div>
    </div>
@endsection
