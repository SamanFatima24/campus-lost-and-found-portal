@extends('layouts.admin')

@section('title', 'Items Moderation')
@section('page-title', 'Items Moderation')

@section('content')
    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

    @if (session('error'))
        <x-alert type="error" :message="session('error')" />
    @endif

    @if ($errors->any())
        <x-alert type="error" title="Please check the moderation details">
            <ul class="mt-1 list-disc pl-4 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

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
                        <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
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
                                <div class="flex min-w-64 items-start gap-3">
                                    <div class="relative h-12 w-12 shrink-0 overflow-hidden rounded-lg bg-slate-100">
                                        @if ($item['image'])
                                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="h-full w-full object-cover" loading="lazy">
                                        @else
                                            <span class="flex h-full w-full items-center justify-center text-[10px] text-slate-400">No photo</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-mono text-[11px] font-medium text-slate-500">{{ $item['reference'] }}</p>
                                        <a href="{{ route('items.show', $item['id']) }}" class="font-semibold text-slate-900 hover:text-smiu-maroon-700">{{ $item['title'] }}</a>
                                        <p class="mt-1 max-w-xs text-xs text-slate-500">{{ $item['description'] }}</p>
                                        <p class="mt-1 text-[11px] text-slate-500">
                                            Reported by {{ $item['reporter'] }} · {{ $item['date'] }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4"><x-status-badge :status="$item['type']" /></td>
                            <td class="px-6 py-4 text-xs text-slate-700">{{ $item['category'] }}</td>
                            <td class="px-6 py-4 text-xs text-slate-600">{{ $item['location'] }}</td>
                            <td class="px-6 py-4"><x-status-badge :status="$item['status']" /></td>
                            <td class="px-6 py-4 text-right text-xs font-semibold">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('items.show', $item['id']) }}" class="text-slate-600 hover:text-slate-900">View</a>
                                    <span class="text-slate-300">|</span>
                                    @if ($item['type'] === 'found')
                                        @if ($item['received_at'])
                                            <span class="text-heritage-green-700">
                                                Received at office
                                                <span class="block font-normal text-slate-500">{{ $item['received_at'] }} by {{ $item['receiver'] }}</span>
                                            </span>
                                        @else
                                            <form action="{{ route('admin.items.receipt.confirm', $item['id']) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="text-heritage-green-700 hover:text-heritage-green-800">
                                                    Confirm Office Receipt
                                                </button>
                                            </form>
                                            <span class="text-slate-300">|</span>
                                        @endif
                                    @endif
                                    <button type="button"
                                            data-modal-open="update-item-status-modal"
                                            data-modal-title="Update status: {{ $item['reference'] }}"
                                            data-modal-subtitle="Current status: {{ ucfirst($item['status']) }}"
                                            data-item-status="{{ $item['status'] }}"
                                            data-item-status-url="{{ route('admin.items.status.update', $item['id']) }}"
                                            class="text-smiu-maroon-700 hover:text-smiu-maroon-800">
                                        Status
                                    </button>
                                    <span class="text-slate-300">|</span>
                                    <button type="button"
                                            data-modal-open="archive-item-modal"
                                            data-modal-title="Archive unavailable"
                                            data-modal-subtitle="No archive state exists in the current item workflow."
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
    <x-modal id="update-item-status-modal" title="Update Item Status" subtitle="Select one of the supported item statuses">
        <form id="update-item-status-form" action="{{ route('admin.items.status.update', ['item' => '__ITEM_ID__']) }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label for="moderation-item-status" class="form-label">Status</label>
                <select id="moderation-item-status" name="status" required class="form-select">
                    <option value="open">Open</option>
                    <option value="claimed">Claim In Progress</option>
                    <option value="returned">Returned</option>
                </select>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" data-modal-close class="btn-secondary text-xs">Cancel</button>
                <button type="submit" class="btn-primary text-xs">Save Status</button>
            </div>
        </form>
    </x-modal>

    <x-modal id="archive-item-modal" title="Archive unavailable" subtitle="No archive state exists in the current item workflow.">
        <div class="space-y-4">
            <p class="text-sm text-slate-600">
                Archiving is not supported by the current item schema. Reports and related claims are preserved; no archive or delete action will be performed.
            </p>
            <div class="flex justify-end gap-2">
                <button type="button" data-modal-close class="btn-secondary text-xs">Close</button>
            </div>
        </div>
    </x-modal>
@endpush
