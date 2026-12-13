@extends('layouts.admin')

@section('title', 'Verify Claim — ' . $claim['claim_ref'])
@section('page-title', 'Claim Verification Review: ' . $claim['claim_ref'])

@section('content')
    <div class="mb-5 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
        Preview record only. Staff decisions, attachments, identity checks, and pickup codes are not connected to backend functionality.
    </div>

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.claims.index') }}" class="text-xs font-semibold text-smiu-maroon-700 hover:text-smiu-maroon-800">&larr; Back to Verification Queue</a>
        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-500">Current Status:</span>
            <x-status-badge :status="$claim['status']" />
        </div>
    </div>

    <!-- Side-by-Side Verification Comparison -->
    <div class="grid gap-6 lg:grid-cols-12">
        <!-- Left: Recorded Item and Public Verification Prompt -->
        <section class="card p-6 lg:col-span-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-heritage-green-700 uppercase">Campus Desk Record</span>
                    <h2 class="mt-0.5 text-lg font-bold text-slate-900">{{ $claim['item_title'] }}</h2>
                </div>
                <span class="font-mono text-xs text-slate-500">{{ $claim['item_ref'] }}</span>
            </div>

            <dl class="mt-4 grid grid-cols-2 gap-4 text-xs">
                <div>
                    <dt class="text-slate-500">Category</dt>
                    <dd class="mt-0.5 font-semibold text-slate-900">{{ $claim['category'] }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Found Location</dt>
                    <dd class="mt-0.5 font-semibold text-slate-900">{{ $claim['location'] }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Date Found</dt>
                    <dd class="mt-0.5 font-semibold text-slate-900">{{ $claim['item_date'] }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Custody Desk</dt>
                    <dd class="mt-0.5 font-semibold text-slate-900">Student Union Room 104</dd>
                </div>
            </dl>

<div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4">
    <p class="text-[11px] font-bold tracking-wider text-amber-900 uppercase">
        Verification Prompt
    </p>

    <p class="mt-2 text-sm text-slate-800">
        {{ $claim['verification_question'] }}
    </p>

    <p class="mt-2 text-xs text-amber-800">
        Expected answer is kept confidential and is not displayed.
    </p>
</div>

        </section>

        <!-- Right: Claimant Submission & Evidence -->
        <section class="card p-6 lg:col-span-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-smiu-maroon-700 uppercase">Claimant Submission</span>
                    <h2 class="mt-0.5 text-lg font-bold text-slate-900">{{ $claim['claimant_name'] }}</h2>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 font-mono text-xs font-semibold text-slate-700">{{ $claim['claimant_id'] }}</span>
            </div>

            <dl class="mt-4 grid grid-cols-2 gap-4 text-xs">
                <div>
                    <dt class="text-slate-500">University Email</dt>
                    <dd class="mt-0.5 font-semibold text-slate-900">{{ $claim['claimant_email'] }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Claimed Lost Timeframe</dt>
                    <dd class="mt-0.5 font-semibold text-slate-900">{{ $claim['lost_timeframe'] }}</dd>
                </div>
            </dl>

            <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">Claimant's Verification Answer</p>
                <p class="mt-1.5 text-sm font-semibold text-slate-900">{{ $claim['submitted_answer'] }}</p>

                <p class="mt-4 text-[11px] font-bold tracking-wider text-slate-500 uppercase">Additional Proof Description</p>
                <p class="mt-1.5 text-sm leading-relaxed text-slate-700">{{ $claim['proof_description'] }}</p>
            </div>

            <div class="mt-4 flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-xs">
                <div>
                    <p class="font-semibold text-slate-900">Uploaded Proof Attachment</p>
                    <p class="text-slate-500">{{ $claim['evidence_label'] }}</p>
                </div>
                <button type="button" data-modal-open="proof-preview-modal" class="btn-secondary py-1.5 text-xs">Inspect Attachment</button>
            </div>
        </section>
    </div>

    <!-- Verification Checklist & Admin Decision -->
    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <div class="card p-6 lg:col-span-5">
            <h3 class="text-sm font-bold text-slate-900">Staff Verification Checklist</h3>
            <p class="mt-1 text-xs text-slate-500">Confirm all criteria before authorizing handover.</p>
            <div class="mt-4 space-y-3 text-sm text-slate-700">
                <label class="flex items-start gap-2.5">
                    <input type="checkbox" name="verification_answer_match" value="1" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-smiu-maroon-700 focus:ring-smiu-maroon-600">
                    <span>Verification answer matches the recorded private item detail</span>
                </label>
                <label class="flex items-start gap-2.5">
                    <input type="checkbox" name="physical_campus_id_verified" value="1" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-smiu-maroon-700 focus:ring-smiu-maroon-600">
                    <span>Claimant's physical Campus ID was inspected and matched the university record</span>
                </label>
                <label class="flex items-start gap-2.5">
                    <input type="checkbox" name="proof_correlated" value="1" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-smiu-maroon-700 focus:ring-smiu-maroon-600">
                    <span>Supporting receipt/photo or serial digits corroborated</span>
                </label>
            </div>
        </div>

        <form action="#" method="POST" data-preview-form data-preview-message="Verification decision recorded (frontend preview)." class="card p-6 lg:col-span-7">
            @csrf
            <h3 class="text-sm font-bold text-slate-900">Record Verification Decision</h3>
            <div class="mt-4 space-y-4">
                <div>
                    <label for="decision-note" class="form-label">Reviewer Note / Pickup Instructions</label>
                    <textarea id="decision-note" name="reviewer_note" rows="3" maxlength="3000" placeholder="e.g. Verified serial suffix and sticker details. Ready for pickup at Student Union Room 104 with physical Campus ID." class="form-input">{{ old('reviewer_note') }}</textarea>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-2.5 pt-2">
                    <button type="button" data-modal-open="reject-claim-modal" class="btn-danger text-xs">Preview Reject</button>
                    <button type="submit" name="decision" value="more_info" data-preview-action-message="More-information action previewed only; no claimant notification was sent." data-preview-tone="warning" class="btn-secondary text-xs">Preview Request More Info</button>
                    <button type="submit" name="decision" value="approve" data-preview-action-message="Approval action previewed only; no status or pickup code was created." data-preview-tone="success" class="btn-success text-xs">Preview Approval</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('modals')
    <x-modal id="proof-preview-modal" title="Claimant Proof Attachment" subtitle="{{ $claim['evidence_label'] }}">
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-6 text-center text-xs text-slate-600">
            <p class="font-semibold text-slate-800">Attachment Preview Placeholder</p>
            <p class="mt-1">Uploaded receipt / ownership photo from {{ $claim['claimant_name'] }} renders here once connected to backend storage.</p>
        </div>
        <div class="mt-5 flex justify-end">
            <button type="button" data-modal-close class="btn-primary text-xs">Close Preview</button>
        </div>
    </x-modal>

    <x-modal id="reject-claim-modal" title="Reject Ownership Claim?" subtitle="{{ $claim['claim_ref'] }} — {{ $claim['claimant_name'] }}">
        <p class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-900">Preview only: this rejection will not update the claim or notify the claimant.</p>
        <form action="#" method="POST" data-preview-form data-preview-message="Claim rejection recorded (frontend preview)." class="space-y-4">
            @csrf
            <div>
                <label for="reject-reason" class="form-label">Reason for Rejection</label>
                <select id="reject-reason" name="reason" class="form-select">
                    <option>Verification answer did not match item record</option>
                    <option>Insufficient ownership proof provided</option>
                    <option>Duplicate or conflicting verified claim</option>
                </select>
            </div>
            <div>
                <label for="reject-note" class="form-label">Message to Claimant</label>
                <textarea id="reject-note" name="note" rows="3" class="form-input" placeholder="Explain clearly what did not match or how to appeal at the desk."></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" data-modal-close class="btn-secondary text-xs">Cancel</button>
                <button type="submit" class="btn-danger text-xs">Confirm Rejection</button>
            </div>
        </form>
    </x-modal>
@endpush
