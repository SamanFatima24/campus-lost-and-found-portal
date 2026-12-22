@extends('layouts.app')

@section('title', 'Edit Item — ' . $item['reference'])

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <x-breadcrumbs :links="[
            ['label' => 'Student Portal', 'url' => route('student.dashboard')],
            ['label' => 'My Items', 'url' => route('student.my-items')],
            ['label' => 'Edit ' . $item['reference']],
        ]" />

        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Item Report</h1>
                <p class="mt-1 text-sm text-slate-600">Reference <span class="font-mono font-semibold text-slate-800">{{ $item['reference'] }}</span></p>
            </div>
            <x-status-badge :status="$item['status']" />
        </div>

        <form action="{{ route('items.update', $item['id']) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="card p-6 space-y-5">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="edit-title" class="form-label">Item Title</label>
                        <input id="edit-title" type="text" name="title" value="{{ old('title', $item['title']) }}" required class="form-input @error('title') border-rose-500 @enderror">
                        @error('title')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="edit-type" class="form-label">Report Type</label>
                        <select id="edit-type" name="type" class="form-select">
                            <option value="lost" @selected(old('type', $item['type']) === 'lost')>Lost</option>
                            <option value="found" @selected(old('type', $item['type']) === 'found')>Found</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="edit-status" class="form-label">Current Status</label>
                        <select id="edit-status" name="status" class="form-select">
                            <option value="open" @selected(old('status', $item['status']) === 'open')>Open</option>
                            <option value="claimed" @selected(old('status', $item['status']) === 'claimed')>Claim In Progress</option>
                            <option value="returned" @selected(old('status', $item['status']) === 'returned')>Returned / Resolved</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="edit-category" class="form-label">Category</label>
                        <select id="edit-category" name="category_id" class="form-select">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat['slug'] }}" @selected(old('category_id', $item['category_slug']) === $cat['slug'])>{{ $cat['name'] }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="edit-location" class="form-label">Campus Location</label>
                        <select id="edit-location" name="location" class="form-select">
                            @foreach ($locations as $loc)
                                <option value="{{ $loc }}" @selected(old('location', $item['location']) === $loc)>{{ $loc }}</option>
                            @endforeach
                        </select>
                        @error('location')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="edit-description" class="form-label">Public Description</label>
                        <textarea id="edit-description" name="description" rows="4" required class="form-input @error('description') border-rose-500 @enderror">{{ old('description', $item['description']) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card p-6" data-image-upload>
                <h2 class="text-sm font-bold text-slate-900">Replace Photo <span class="font-normal text-slate-400">(optional)</span></h2>
                <label for="edit-image" class="mt-3 flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 p-6 text-center hover:border-smiu-maroon-400">
                    <div data-upload-placeholder class="text-xs text-slate-600">
                        <span class="font-semibold text-smiu-maroon-700">Choose a new photo</span> or keep the existing listing image.
                    </div>
                    <div data-upload-preview class="hidden w-full max-w-sm space-y-2">
                        <img data-upload-img src="" alt="Updated preview" class="mx-auto max-h-48 rounded-xl border border-slate-200 object-cover">
                        <div class="flex items-center justify-between text-xs">
                            <span data-upload-filename class="truncate text-slate-700"></span>
                            <button type="button" data-upload-clear class="font-semibold text-rose-600">Remove</button>
                        </div>
                    </div>
                    <input id="edit-image" type="file" name="image" accept="image/*" class="sr-only">
                </label>
                @error('image')
                    <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('student.my-items') }}" class="btn-secondary">Back to My Items</a>
                <button type="submit" class="btn-primary px-6">Save Changes</button>
            </div>
        </form>
    </div>
@endsection
