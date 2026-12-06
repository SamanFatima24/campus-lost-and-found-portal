@extends('layouts.app')

@section('title', 'Report Lost or Found Item')

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <x-breadcrumbs :links="[
            ['label' => 'Browse Items', 'url' => route('items.index')],
            ['label' => 'Report Item'],
        ]" />

        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Report a Lost or Found Item</h1>
            <p class="mt-1 text-sm text-slate-600">Provide clear location and appearance details. Private verification details stay hidden from public listings.</p>
        </div>

        <form action="#" method="POST" enctype="multipart/form-data" data-preview-form data-preview-message="Item report validated and submitted (frontend preview)." class="space-y-6">
            @csrf

            <!-- Report Type Selector -->
            <div class="card p-6">
                <h2 class="text-sm font-bold text-slate-900">1. What are you reporting?</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <label class="relative flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 transition has-[:checked]:border-rose-500 has-[:checked]:bg-rose-50/50 has-[:checked]:ring-1 has-[:checked]:ring-rose-500">
                        <input type="radio"
                               name="type"
                               value="lost"
                               data-report-type-radio
                               @checked(old('type', $defaultType ?? 'lost') === 'lost')
                               class="mt-1 h-4 w-4 border-slate-300 text-rose-600 focus:ring-rose-500">
                        <div>
                            <span class="block text-sm font-semibold text-slate-900">I Lost an Item</span>
                            <span class="mt-0.5 block text-xs text-slate-600">Alert the campus community and security desk about your missing item.</span>
                        </div>
                    </label>

                    <label class="relative flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 transition has-[:checked]:border-heritage-green-600 has-[:checked]:bg-heritage-green-50/50 has-[:checked]:ring-1 has-[:checked]:ring-heritage-green-600">
                        <input type="radio"
                               name="type"
                               value="found"
                               data-report-type-radio
                               @checked(old('type', $defaultType ?? 'lost') === 'found')
                               class="mt-1 h-4 w-4 border-slate-300 text-heritage-green-600 focus:ring-heritage-green-600">
                        <div>
                            <span class="block text-sm font-semibold text-slate-900">I Found an Item</span>
                            <span class="mt-0.5 block text-xs text-slate-600">Log a found belonging and set a verification prompt to protect the real owner.</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Item Details -->
            <div class="card p-6 space-y-5">
                <h2 class="text-sm font-bold text-slate-900">2. Item Details & Location</h2>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="item-title" class="form-label">Item Title <span class="text-rose-600">*</span></label>
                        <input id="item-title" type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Space Gray MacBook Air 13-inch / Navy Backpack" class="form-input @error('title') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror">
                        @error('title')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="item-category" class="form-label">Category <span class="text-rose-600">*</span></label>
                        <select id="item-category" name="category_id" required class="form-select @error('category_id') border-rose-500 @enderror">
                            <option value="">Select category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat['slug'] }}" @selected(old('category_id') === $cat['slug'])>{{ $cat['name'] }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="item-date" data-report-date-label class="form-label">Date Lost <span class="text-rose-600">*</span></label>
                        <input id="item-date" type="date" name="reported_date" required value="{{ old('reported_date', date('Y-m-d')) }}" class="form-input @error('reported_date') border-rose-500 @enderror">
                        @error('reported_date')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="item-location" data-report-location-label class="form-label">Last Seen Campus Location <span class="text-rose-600">*</span></label>
                        <select id="item-location" name="location" required class="form-select @error('location') border-rose-500 @enderror">
                            <option value="">Select building / zone</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc }}" @selected(old('location') === $loc)>{{ $loc }}</option>
                            @endforeach
                        </select>
                        @error('location')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="item-spot" class="form-label">Specific Room, Floor, or Landmark</label>
                        <input id="item-spot" type="text" name="specific_spot" value="{{ old('specific_spot') }}" placeholder="e.g. Quiet Reading Hall, Desk 14" class="form-input">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="item-description" class="form-label">Public Description <span class="text-rose-600">*</span></label>
                        <textarea id="item-description" name="description" rows="4" required placeholder="Describe color, brand, size, and general appearance. Avoid posting full ID numbers or confidential secrets publicly." class="form-input @error('description') border-rose-500 @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Photo Upload -->
            <div class="card p-6" data-image-upload>
                <h2 class="text-sm font-bold text-slate-900">3. Item Photo <span class="font-normal text-slate-400">(optional)</span></h2>
                <p class="mt-1 text-xs text-slate-500">Upload a clear image (PNG, JPG, WEBP up to 5MB) to help with visual identification.</p>

                <label for="item-image" class="mt-4 flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/70 p-8 text-center transition hover:border-smiu-maroon-400 hover:bg-smiu-maroon-50/30">
                    <div data-upload-placeholder class="space-y-2">
                        <svg class="mx-auto h-9 w-9 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                        </svg>
                        <p class="text-sm font-semibold text-slate-700">Click to select an image</p>
                        <p class="text-xs text-slate-500">Instant preview appears before submitting</p>
                    </div>

                    <div data-upload-preview class="hidden w-full max-w-sm space-y-3">
                        <img data-upload-img src="" alt="Selected item preview" class="mx-auto max-h-56 rounded-xl border border-slate-200 object-cover shadow-xs">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span data-upload-filename class="truncate font-medium text-slate-700"></span>
                            <button type="button" data-upload-clear class="font-semibold text-rose-600 hover:text-rose-700">Remove</button>
                        </div>
                    </div>

                    <input id="item-image" type="file" name="image" accept="image/*" class="sr-only">
                </label>
            </div>

            <!-- Verification Guard -->
            <div class="card border-smiu-maroon-200 bg-smiu-maroon-50/40 p-6" data-verification-question-block>
                <div class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-smiu-maroon-700 text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </span>
                    <div class="flex-1 space-y-4">
                        <div>
                            <h2 data-verification-heading class="text-sm font-bold text-smiu-maroon-950">Claim Verification Question</h2>
                            <p data-verification-hint class="mt-0.5 text-xs text-smiu-maroon-900/80">
                                Record a private detail so Campus Security can verify the true owner.
                            </p>
                        </div>

                        <div>
                            <label for="verification-question" class="form-label">Verification Prompt (shown to claimants)</label>
                            <input id="verification-question" type="text" name="verification_question" value="{{ old('verification_question') }}" placeholder="e.g. What sticker or wallpaper is on the device, or what card is inside?" class="form-input">
                        </div>

                        <div>
                            <label for="verification-answer" class="form-label">Expected Answer / Private Identifier <span class="font-normal text-slate-500">(admin-only, never public)</span></label>
                            <input id="verification-answer" type="text" name="verification_answer" value="{{ old('verification_answer') }}" placeholder="e.g. Blue mountain sticker on lid / Last 4 digits 8842" class="form-input">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('items.index') }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary px-6">Submit Report</button>
            </div>
        </form>
    </div>
@endsection
