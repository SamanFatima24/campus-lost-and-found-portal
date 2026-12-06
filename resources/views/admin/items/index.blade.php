@extends('layouts.admin')

@section('title', 'Items Moderation')
@section('page-title', 'Items Moderation')

@section('content')
    <div class="card p-4 sm:p-5">
        <form action="{{ route('admin.items.index') }}" method="GET" class="grid gap-3 sm:grid-cols-12">
            <div class="sm:col-span-4">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by item title or reference..." class="form-input">
            </div>
            <div class="sm:col-span-2">
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="lost" @selected(request('type') === 'lost')>Lost</option>
                    <option value="found" @selected(request('type') === 'found')>Found</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat['slug'] }}" @selected(request('category') === $cat['slug'])>{{ $cat['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="open" @selected(request('status') === 'open')>Open</option>
                    <option value="claimed" @selected(request('status') === 'claimed')>Claim In Progress</option>
                    <option value="returned" @selected(request('status') === 'returned')>Returned</option>
                </select>
            </div>
            <div class="flex gap-2 sm:col-span-2">
                <button type="submit" class="btn-primary flex-1 text-xs">Filter</button>
                <a href="{{ route('admin.items.index') }}" class="btn-secondary px-3 text-xs">Reset</a>
            </div>
        </form>
    </div>

    <div class="card mt-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                    <tr>
                        <th class="px-6 py-3.5">Reference & Title</th>
                        <th class="px-6 py-3.5">Type</th>
                        <th class="px-6 py-3.5">Category</th>
                        <th class="px-6 py-3.5">Location</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($items as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <p class="font-mono text-[11px] font-medium text-slate-500">{{ $item['reference'] }}</p>
                                <a href="{{ route('items.show', $item['id']) }}" class="font-semibold text-slate-900 hover:text-smiu-maroon-700">{{ $item['title'] }}</a>
                            </td>
                            <td class="px-6 py-4"><x-status-badge :status="$item['type']" /></td>
                            <td class="px-6 py-4 text-xs text-slate-700">{{ $item['category'] }}</td>
                            <td class="px-6 py-4 text-xs text-slate-600">{{ $item['location'] }}</td>
                            <td class="px-6 py-4"><x-status-badge :status="$item['status']" /></td>
                            <td class="px-6 py-4 text-right text-xs font-semibold">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('items.show', $item['id']) }}" class="text-slate-600 hover:text-slate-900">View</a>
                                    <span class="text-slate-300">|</span>
                                    <a href="{{ route('items.edit', $item['id']) }}" class="text-smiu-maroon-700 hover:text-smiu-maroon-800">Edit</a>
                                    <span class="text-slate-300">|</span>
                                    <button type="button"
                                            data-modal-open="archive-item-modal"
                                            data-modal-title="Archive {{ $item['reference'] }}?"
                                            data-modal-subtitle="Remove {{ $item['title'] }} from public search."
                                            class="text-rose-600 hover:text-rose-700">
                                        Archive
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">
                                No items match your current filter criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('modals')
    <x-modal id="archive-item-modal" title="Archive Listing?" subtitle="This hides the listing from public search results.">
        <form action="#" method="POST" data-preview-form data-preview-message="Listing archived (frontend preview)." class="space-y-4">
            @csrf
            <p class="text-sm text-slate-600">Archived items remain available in the admin audit log.</p>
            <div class="flex justify-end gap-2">
                <button type="button" data-modal-close class="btn-secondary text-xs">Cancel</button>
                <button type="submit" class="btn-danger text-xs">Confirm Archive</button>
            </div>
        </form>
    </x-modal>
@endpush
