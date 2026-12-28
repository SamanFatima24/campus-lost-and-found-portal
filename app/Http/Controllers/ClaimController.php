<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecordClaimDecisionRequest;
use App\Http\Requests\StoreClaimRequest;
use App\Http\Requests\UpdateClaimStatusRequest;
use App\Models\Claim;
use App\Models\Item;
use App\Services\ClaimProofService;
use App\Services\ClaimStatusWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ClaimController extends Controller
{
    public function __construct(
        private readonly ClaimProofService $proofService,
        private readonly ClaimStatusWorkflow $workflow,
    ) {}

    public function create(Item $item)
    {
        $this->authorize('createClaim');
        $this->assertItemClaimable($item);

        $item->load('category');

        return view('claims.create', [
            'item' => [
                'id' => $item->id,
                'reference' => $item->reference,
                'type' => $item->type,
                'status' => $item->status,
                'title' => $item->title,
                'category' => $item->category?->name ?? 'Uncategorized',
                'location' => $item->location,
                'specific_spot' => $item->specific_spot,
                'date' => $item->reported_date?->format('M d, Y'),
                'verification_question' => $item->verification_question,
            ],
        ]);
    }

    public function store(StoreClaimRequest $request, Item $item)
    {
        $this->authorize('createClaim');
        $this->assertItemClaimable($item);

        $user = $request->user();
        abort_if($item->user_id === $user->id, 403, 'You cannot claim an item that you reported.');

        if ($this->hasActiveClaim($user->id, $item->id)) {
            $this->throwDuplicateClaimValidation();
        }

        $validated = $request->validated();
        $proofPath = null;

        if ($request->hasFile('proof_image')) {
            $proofPath = $this->proofService->store(
                $request->file('proof_image'),
                'claimant-'.$user->id
            );
        }

        try {
            $claim = DB::transaction(function () use ($item, $user, $validated, $proofPath) {
                $lockedItem = Item::query()
                    ->lockForUpdate()
                    ->findOrFail($item->getKey());
                $this->assertItemClaimable($lockedItem);
                abort_if($lockedItem->user_id === $user->id, 403, 'You cannot claim an item that you reported.');

                if ($this->hasActiveClaim($user->id, $lockedItem->id)) {
                    $this->throwDuplicateClaimValidation();
                }

                $claim = Claim::create([
                    'claim_ref' => 'TEMP-'.Str::uuid(),
                    'user_id' => $user->id,
                    'item_id' => $lockedItem->id,
                    'verification_answer' => $validated['verification_answer'],
                    'campus_id' => $validated['campus_id'],
                    'lost_timeframe' => $validated['lost_timeframe'],
                    'proof_description' => $validated['proof_description'],
                    'proof_image_path' => $proofPath,
                    'status' => ClaimStatusWorkflow::PENDING,
                ]);

                $claim->update([
                    'claim_ref' => 'CLM-'.now()->year.'-'
                        .str_pad((string) $claim->id, 4, '0', STR_PAD_LEFT),
                ]);

                return $claim;
            });
        } catch (\Throwable $exception) {
            if ($proofPath) {
                $this->proofService->delete($proofPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('items.show', $item)
            ->with('success', 'Claim submitted successfully. Your claim reference is '.$claim->claim_ref.'.');
    }

    public function index(Request $request)
    {
        $this->authorize('viewClaims');
        $this->authorize('reviewClaims');

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'in:pending,under_review,approved,rejected'],
        ]);

        $query = Claim::with([
            'user:id,name,email',
            'item:id,user_id,category_id,reference,type,status,title,reported_date,location',
            'item.category:id,name',
        ]);

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['q'])) {
            $search = $filters['q'];
            $query->where(function ($query) use ($search) {
                $query->where('claim_ref', 'like', "%{$search}%")
                    ->orWhere('campus_id', 'like', "%{$search}%")
                    ->orWhereHas('item', fn ($itemQuery) => $itemQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('reference', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%"));
            });
        }

        $claims = $query->latest()->paginate(15)->withQueryString();

        $formatted = $claims->getCollection()->map(fn (Claim $claim) => $this->formatClaimForQueue($claim))->all();
        $claims->setCollection(collect($formatted));

        if ($request->routeIs('admin.claims.*')) {
            return view('admin.claims.index', [
                'claims' => $claims,
                'statusFilter' => $filters,
            ]);
        }

        return view('admin.claims.index', [
            'claims' => $formatted,
            'statusFilter' => $filters,
        ]);
    }

    public function myClaims(Request $request)
    {
        $claims = Claim::with('item:id,reference,title,status')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('student.my-claims', ['claims' => $claims]);
    }

    public function show(Claim $claim)
    {
        $this->authorize('viewClaim');
        $this->authorizeClaimAccess($claim);
        $claim->load([
            'user:id,name,email',
            'item.category:id,name',
            'reviewer:id,name,email',
        ]);

        if (request()->routeIs('backend.claims.show') && ! Gate::allows('reviewClaims')) {
            return view('student.claim-details', [
                'claim' => [
                    'id' => $claim->id,
                    'claim_ref' => $claim->claim_ref,
                    'item_id' => $claim->item?->id,
                    'item_ref' => $claim->item?->reference,
                    'item_title' => $claim->item?->title,
                    'submitted_at' => $claim->created_at?->format('M d, Y \a\t h:i A'),
                    'status' => $claim->status,
                    'reviewer_decision' => $claim->reviewer_decision,
                    'reviewer_note' => $claim->reviewer_decision === 'more_info'
                        ? $claim->reviewer_note
                        : null,
                ],
            ]);
        }

        $formatted = $this->formatClaimForDetail($claim);

        if (Gate::allows('reviewClaims')) {
            $formatted['handover_available'] = $claim->status === ClaimStatusWorkflow::APPROVED
                && $claim->item?->type === 'found'
                && $claim->item?->status === 'claimed';
            $formatted['lost_reports'] = $formatted['handover_available']
                ? Item::query()
                    ->where('user_id', $claim->user_id)
                    ->where('type', 'lost')
                    ->where('status', 'open')
                    ->orderBy('reported_date')
                    ->get(['id', 'reference', 'title', 'reported_date'])
                : collect();
        }

        if (request()->routeIs('admin.claims.*')) {
            return view('admin.claims.show', ['claim' => $formatted]);
        }

        return view('admin.claims.show', ['claim' => $formatted]);
    }

    public function updateStatus(UpdateClaimStatusRequest $request, Claim $claim)
    {
        $this->authorize('reviewClaims');
        $validated = $request->validated();

        try {
            $newStatus = $this->workflow->transition($claim->status, $validated['status']);
        } catch (InvalidArgumentException $exception) {
            throw ValidationException::withMessages([
                'status' => $exception->getMessage(),
            ]);
        }

        DB::transaction(function () use ($claim, $request, $newStatus, $validated) {
            $claim->update([
                'status' => $newStatus,
                'reviewer_note' => $validated['reviewer_note'] ?? $claim->reviewer_note,
                'reviewer_id' => $request->user()->id,
            ]);
        });

        return back()->with('success', 'Claim status updated successfully.');
    }

    public function recordDecision(RecordClaimDecisionRequest $request, Claim $claim)
    {
        $this->authorize('reviewClaims');
        $validated = $request->validated();

        try {
            DB::transaction(function () use ($claim, $request, $validated): void {
                $lockedClaim = Claim::query()
                    ->lockForUpdate()
                    ->findOrFail($claim->getKey());
                $item = null;

                if ($validated['decision'] === 'approve') {
                    $status = $this->workflow->transition(
                        $lockedClaim->status,
                        ClaimStatusWorkflow::APPROVED
                    );
                    $item = $lockedClaim->item()
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($item->type !== 'found' || $item->status !== 'open') {
                        throw ValidationException::withMessages([
                            'decision' => 'This item is no longer available for approval.',
                        ]);
                    }
                } elseif ($validated['decision'] === 'reject') {
                    $status = $this->workflow->transition(
                        $lockedClaim->status,
                        ClaimStatusWorkflow::REJECTED
                    );
                } else {
                    if (! in_array($lockedClaim->status, [
                        ClaimStatusWorkflow::PENDING,
                        ClaimStatusWorkflow::UNDER_REVIEW,
                    ], true)) {
                        throw new InvalidArgumentException('More information can only be requested for an active claim.');
                    }

                    $status = $lockedClaim->status === ClaimStatusWorkflow::PENDING
                        ? $this->workflow->transition(
                            ClaimStatusWorkflow::PENDING,
                            ClaimStatusWorkflow::UNDER_REVIEW
                        )
                        : $lockedClaim->status;
                }

                $lockedClaim->update([
                    'status' => $status,
                    'reviewer_decision' => $validated['decision'],
                    'reviewer_note' => $validated['reviewer_note'] ?? null,
                    'rejection_reason' => $validated['decision'] === 'reject'
                        ? ($validated['reason'] ?? null)
                        : null,
                    'reviewed_at' => now(),
                    'reviewer_id' => $request->user()->id,
                ]);

                if ($item !== null) {
                    $item->update(['status' => 'claimed']);
                }
            });
        } catch (InvalidArgumentException $exception) {
            throw ValidationException::withMessages([
                'decision' => $exception->getMessage(),
            ]);
        }

        return back()->with('success', 'Claim decision recorded successfully.');
    }

    public function completeHandover(Request $request, Claim $claim)
    {
        $this->authorize('reviewClaims');
        $validated = $request->validate([
            'lost_report_id' => ['nullable', 'integer', 'exists:items,id'],
        ]);

        DB::transaction(function () use ($claim, $validated): void {
            $lockedClaim = Claim::query()
                ->lockForUpdate()
                ->findOrFail($claim->getKey());

            if ($lockedClaim->status !== ClaimStatusWorkflow::APPROVED) {
                throw ValidationException::withMessages([
                    'handover' => 'Only an approved claim can be handed over.',
                ]);
            }

            $item = $lockedClaim->item()
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->type !== 'found' || $item->status !== 'claimed') {
                throw ValidationException::withMessages([
                    'handover' => 'This approved claim is no longer available for handover.',
                ]);
            }

            $lostReport = null;

            if (! empty($validated['lost_report_id'])) {
                $lostReport = Item::query()
                    ->lockForUpdate()
                    ->whereKey($validated['lost_report_id'])
                    ->where('user_id', $lockedClaim->user_id)
                    ->where('type', 'lost')
                    ->where('status', 'open')
                    ->first();

                if ($lostReport === null) {
                    throw ValidationException::withMessages([
                        'lost_report_id' => 'Select an open Lost report belonging to this claimant.',
                    ]);
                }
            }

            $item->update(['status' => 'returned']);
            $lostReport?->update(['status' => 'returned']);
        });

        return redirect()
            ->route('admin.claims.show', $claim)
            ->with('success', 'Physical handover recorded successfully.');
    }

    public function proof(Claim $claim, string $proof): BinaryFileResponse
    {
        $this->authorize('viewClaim');
        $this->authorizeClaimAccess($claim);

        if (! $claim->proof_image_path
            || basename($claim->proof_image_path) !== $proof
            || ! $this->proofService->exists($claim->proof_image_path)) {
            abort(404);
        }

        $diskPath = Storage::disk(ClaimProofService::DISK)->path($claim->proof_image_path);

        return response()->file($diskPath);
    }

    private function assertItemClaimable(Item $item): void
    {
        abort_unless(
            $item->type === 'found' && $item->status === 'open',
            422,
            'This item is not available for ownership claims.'
        );
    }

    private function hasActiveClaim(int $userId, int $itemId): bool
    {
        return Claim::query()
            ->where('user_id', $userId)
            ->where('item_id', $itemId)
            ->whereIn('status', [
                ClaimStatusWorkflow::PENDING,
                ClaimStatusWorkflow::UNDER_REVIEW,
            ])
            ->exists();
    }

    private function throwDuplicateClaimValidation(): never
    {
        throw ValidationException::withMessages([
            'verification_answer' => 'You already have an active claim for this item.',
        ]);
    }

    private function authorizeClaimAccess(Claim $claim): void
    {
        if (Gate::allows('reviewClaims')) {
            return;
        }

        abort_unless($claim->user_id === auth()->id(), 403);
    }

    private function formatClaimForQueue(Claim $claim): array
    {
        return [
            'id' => $claim->id,
            'claim_ref' => $claim->claim_ref,
            'item_title' => $claim->item?->title,
            'item_ref' => $claim->item?->reference,
            'location' => $claim->item?->location,
            'claimant_name' => $claim->user?->name,
            'claimant_id' => $claim->campus_id,
            'claimant_email' => $claim->user?->email,
            'evidence_label' => $claim->proof_image_path ? 'Uploaded proof image' : 'No file attached',
            'submitted_at' => $claim->created_at?->format('M d, Y \a\t h:i A'),
            'status' => $claim->status,
        ];
    }

    private function formatClaimForDetail(Claim $claim): array
    {
        $item = $claim->item;

        return [
            'id' => $claim->id,
            'claim_ref' => $claim->claim_ref,
            'item_id' => $item?->id,
            'item_ref' => $item?->reference,
            'item_title' => $item?->title,
            'category' => $item?->category?->name ?? 'Uncategorized',
            'location' => $item?->location,
            'item_date' => $item?->reported_date?->format('M d, Y'),
            'claimant_name' => $claim->user?->name,
            'claimant_id' => $claim->campus_id,
            'claimant_email' => $claim->user?->email,
            'lost_timeframe' => $claim->lost_timeframe,
            'verification_question' => $item?->verification_question,
            'submitted_answer' => $claim->verification_answer,
            'proof_description' => $claim->proof_description,
            'evidence_label' => $claim->proof_image_path ? 'Uploaded proof image' : 'No file attached',
            'status' => $claim->status,
            'reviewer_note' => $claim->reviewer_note,
            'rejection_reason' => $claim->rejection_reason,
            'proof_url' => $claim->proof_image_path
                ? route('backend.claims.proof', [$claim->id, basename($claim->proof_image_path)])
                : null,
        ];
    }
}
