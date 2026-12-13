@extends('layouts.app')

@section('title', 'Submit Ownership Claim — ' . $item['reference'])

@section('content')
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <x-breadcrumbs :links="[
            ['label' => 'Browse Items', 'url' => route('items.index')],
            ['label' => $item['reference'], 'url' => route('items.show', $item['id'])],
            ['label' => 'Submit Claim'],
        ]" />

        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Submit Ownership Verification Claim</h1>
            <p class="mt-1 text-sm text-slate-600">Provide accurate identifying details to prove ownership. Campus Desk staff review every claim manually.</p>
        </div>

        <div class="grid gap-8 lg:grid-cols-12">
            <!-- Claim Form -->
            <form action="#" method="POST" enctype="multipart/form-data" data-preview-form data-preview-message="Claim verification submitted! Track progress in My Claims (frontend preview)." class="space-y-6 lg:col-span-8">
                @csrf

                <!-- Step 1: Verification Question -->
                <div class="card border-smiu-maroon-200 bg-smiu-maroon-50/50 p-6">
                    <span class="text-xs font-bold tracking-wider text-smiu-maroon-700 uppercase">Step 1 • Verification Prompt</span>
                    <h2 class="mt-1.5 text-base font-bold text-slate-900">
                        {{ $item['verification_question'] ?? 'Describe a unique distinguishing feature, sticker, or contents inside this item.' }}
                    </h2>
                    <div class="mt-4">
                        <label for="claim-answer" class="form-label">Your Verification Answer <span class="text-rose-600">*</span></label>
                        <textarea id="claim-answer"
                                  name="verification_answer"
                                  rows="3"
                                  required
                                  minlength="2"
                                  maxlength="1000"
                                  placeholder="Provide the exact answer known only to the owner..."
                                  class="form-input bg-white @error('verification_answer') border-rose-500 @enderror">{{ old('verification_answer') }}</textarea>
                        @error('verification_answer')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Step 2: Ownership Proof -->
                <div class="card p-6 space-y-5">
                    <span class="text-xs font-bold tracking-wider text-slate-500 uppercase">Step 2 • Ownership & Loss Details</span>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="claim-campus-id" class="form-label">Your Student / Staff ID <span class="text-rose-600">*</span></label>
                            <input id="claim-campus-id" type="text" name="campus_id" value="{{ old('campus_id') }}" required maxlength="50" placeholder="e.g. CS-2026-0419" class="form-input @error('campus_id') border-rose-500 @enderror" aria-describedby="campus-id-help">
                            @error('campus_id')
                                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                            <p id="campus-id-help" class="mt-1 text-[11px] text-slate-500">Format only. Staff will verify your physical campus ID separately.</p>
                        </div>
                        <div>
                            <label for="claim-lost-date" class="form-label">Approximate Date & Time Lost <span class="text-rose-600">*</span></label>
                            <input id="claim-lost-date" type="text" name="lost_timeframe" value="{{ old('lost_timeframe') }}" required minlength="5" maxlength="255" placeholder="e.g. Dec 2 around 2:30 PM" class="form-input @error('lost_timeframe') border-rose-500 @enderror">
                            @error('lost_timeframe')
                                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="claim-proof" class="form-label">Detailed Proof of Ownership <span class="text-rose-600">*</span></label>
                        <textarea id="claim-proof"
                                  name="proof_description"
                                  rows="4"
                                  required
                                  minlength="10"
                                  maxlength="3000"
                                  placeholder="Include serial/IMEI last 4 digits, brand/model variant, scratches, accessories, or exact items inside..."
                                  class="form-input @error('proof_description') border-rose-500 @enderror">{{ old('proof_description') }}</textarea>
                        @error('proof_description')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div data-image-upload>
                        <label for="claim-evidence" class="form-label">Supporting Proof Image <span class="font-normal text-slate-400">(receipt, invoice, or prior photo — optional)</span></label>
                        <label for="claim-evidence" class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 p-6 text-center transition hover:border-smiu-maroon-400">
                            <div data-upload-placeholder class="space-y-1">
                                <p class="text-sm font-semibold text-smiu-maroon-700">Upload supporting proof image</p>
                                <p class="text-xs text-slate-500">PNG, JPG, or WEBP • Visible only to Campus Verification Staff</p>
                            </div>
                            <div data-upload-preview class="hidden w-full max-w-xs space-y-2">
                                <img data-upload-img src="" alt="Proof preview" class="mx-auto max-h-44 rounded-xl border border-slate-200 object-cover">
                                <div class="flex items-center justify-between text-xs">
                                    <span data-upload-filename class="truncate text-slate-700"></span>
                                    <button type="button" data-upload-clear class="font-semibold text-rose-600">Remove</button>
                                </div>
                            </div>
                            <input id="claim-evidence" type="file" name="proof_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="sr-only">
                        </label>
                        @error('proof_image')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Step 3: Declaration -->
                <div class="card p-6">
                    <label class="flex items-start gap-3 text-xs leading-relaxed text-slate-600">
                        <input
    type="checkbox"
    name="declaration_accepted"
    value="1"
    required
    @checked(old('declaration_accepted'))
    class="mt-0.5 h-4 w-4 rounded border-slate-300 text-smiu-maroon-700 focus:ring-smiu-maroon-600"
>
                        <span>
                            I declare that this item belongs to me and understand that submitting false ownership claims violates university conduct policy. I will present my physical Campus ID upon pickup.
                        </span>
                    </label>
                    @error('declaration_accepted')
                        <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror

                    <div class="mt-5 flex flex-wrap items-center justify-end gap-3">
                        <a href="{{ route('items.show', $item['id']) }}" class="btn-secondary">Back to Item</a>
                        <button type="submit" class="btn-primary px-6">Submit Claim for Verification</button>
                    </div>
                </div>
            </form>

            <!-- Item Summary Sidebar -->
            <aside class="space-y-5 lg:col-span-4">
                <div class="card p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Item Being Claimed</span>
                        <x-status-badge :status="$item['type']" />
                    </div>
                    <h3 class="mt-3 text-base font-bold text-slate-900">{{ $item['title'] }}</h3>
                    <p class="mt-1 font-mono text-xs text-slate-400">{{ $item['reference'] }}</p>

                    <dl class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-xs">
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">Category</dt>
                            <dd class="font-semibold text-slate-800">{{ $item['category'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">Location Found</dt>
                            <dd class="text-right font-semibold text-slate-800">{{ $item['location'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">Date Logged</dt>
                            <dd class="font-semibold text-slate-800">{{ $item['date'] }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 text-xs leading-relaxed text-amber-900">
    <p class="font-bold">Privacy Notice</p>
    <p class="mt-1">
                        This preview does not upload or store submitted information. When backend integration is complete, verification answers and proof files must be restricted to authorized staff.
    </p>
</div>
            </aside>
        </div>
    </div>
@endsection
