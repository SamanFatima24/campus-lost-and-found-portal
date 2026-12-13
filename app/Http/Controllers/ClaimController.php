<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecordClaimDecisionRequest;
use App\Http\Requests\StoreClaimRequest;
use App\Http\Requests\UpdateClaimStatusRequest;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    /**
     * Submission is prepared but not persisted until the Claims and Items
     * database schemas and relationships are confirmed.
     */
    public function store(StoreClaimRequest $request, string $item)
    {
        $this->authorize('createClaim');

        abort(501, 'Database-backed claim submission is not implemented yet.');
    }

    /**
     * Queue integration is prepared without assuming Claim model columns.
     */
    public function index(Request $request)
    {
        $this->authorize('viewClaims');

        abort(501, 'Database-backed claims queue is not implemented yet.');
    }

    /**
     * Detail integration is prepared without assuming Claim relationships.
     */
    public function show(string $claim)
    {
        $this->authorize('viewClaim');

        abort(501, 'Database-backed claim details are not implemented yet.');
    }

    /**
     * Status updates use a separate validated request. The current status
     * must come from the persisted Claim record, never from the request.
     */
    public function updateStatus(UpdateClaimStatusRequest $request, string $claim)
    {
        $this->authorize('reviewClaims');

        abort(501, 'Database-backed claim status updates are not implemented yet.');
    }

    /**
     * Staff decision integration is prepared for approval, rejection, and
     * requests for more information.
     */
    public function recordDecision(RecordClaimDecisionRequest $request, string $claim)
    {
        $this->authorize('reviewClaims');

        abort(501, 'Database-backed claim decisions are not implemented yet.');
    }

    /**
     * Proof files must be resolved by an opaque identifier through private
     * storage only after Claim authorization is implemented.
     */
    public function proof(string $claim, string $proof)
    {
        $this->authorize('viewClaim');

        abort(501, 'Authorized private proof retrieval is not implemented yet.');
    }
}
