@extends('layouts.admin')

@section('title', 'Categories Management')
@section('page-title', 'Item Categories Management')

@section('content')
    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif

    @if (session('error'))
        <x-alert type="error" :message="session('error')" />
    @endif

    @if ($errors->any())
        <x-alert type="error" title="Please check the category details">
            <ul class="mt-1 list-disc pl-4 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-slate-600">Organize item reports into standardized campus categories.</p>
        <button type="button" data-modal-open="add-category-modal" class="btn-primary text-xs">+ Add Category</button>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($categories as $cat)
            <div class="card flex flex-col justify-between p-5">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-smiu-maroon-50 text-sm font-bold text-smiu-maroon-700">
                            {{ $cat->short ?: strtoupper(substr($cat->name, 0, 2)) }}
                        </span>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">{{ $cat->name }}</h3>
                            <p class="font-mono text-xs text-slate-400">/{{ $cat->slug }}</p>
                        </div>
                    </div>
                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                        Category
                    </span>
                </div>

                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3.5 text-xs">
                    <span class="font-medium text-slate-600">{{ $cat->active_listings_count }} active listings</span>
                    <div class="flex items-center gap-3">
                        <button type="button"
                                data-modal-open="edit-category-modal"
                                data-modal-title="Edit Category: {{ $cat->name }}"
                                data-category-name="{{ $cat->name }}"
                                data-category-short="{{ $cat->short ?: strtoupper(substr($cat->name, 0, 2)) }}"
                                data-category-update-url="{{ route('admin.categories.update', $cat) }}"
                                class="font-semibold text-smiu-maroon-700 hover:text-smiu-maroon-800">
                            Edit
                        </button>
                        <form action="{{ route('admin.categories.destroy', $cat) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this category? Categories used by reports cannot be deleted.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-semibold text-rose-700 hover:text-rose-800">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="card p-8 text-center text-sm text-slate-500 sm:col-span-2 lg:col-span-3">
                No categories have been created yet.
            </div>
        @endforelse
    </div>
@endsection

@push('modals')
    <x-modal id="add-category-modal" title="Create New Category" subtitle="Add a category for lost & found submissions">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="new-cat-name" class="form-label">Category Name</label>
                <input id="new-cat-name" type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Lab Equipment" class="form-input">
            </div>
            <div>
                <label for="new-cat-short" class="form-label">2-Letter Badge Code</label>
                <input id="new-cat-short" type="text" name="short" value="{{ old('short') }}" maxlength="3" required placeholder="e.g. LB" class="form-input">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" data-modal-close class="btn-secondary text-xs">Cancel</button>
                <button type="submit" class="btn-primary text-xs">Create Category</button>
            </div>
        </form>
    </x-modal>

    <x-modal id="edit-category-modal" title="Edit Category" subtitle="Update the category label and badge code">
        <form id="edit-category-form" action="{{ route('admin.categories.update', ['category' => '__CATEGORY_ID__']) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="edit-cat-name" class="form-label">Category Name</label>
                <input id="edit-cat-name" type="text" name="name" required class="form-input">
            </div>
            <div>
                <label for="edit-cat-short" class="form-label">2-Letter Badge Code</label>
                <input id="edit-cat-short" type="text" name="short" maxlength="3" required class="form-input">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" data-modal-close class="btn-secondary text-xs">Cancel</button>
                <button type="submit" class="btn-primary text-xs">Save Changes</button>
            </div>
        </form>
    </x-modal>
@endpush
