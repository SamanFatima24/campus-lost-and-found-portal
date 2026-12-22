<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Claim extends Model
{
    protected $fillable = [
        'claim_ref',
        'user_id',
        'item_id',
        'verification_answer',
        'campus_id',
        'lost_timeframe',
        'proof_description',
        'proof_image_path',
        'status',
        'reviewer_decision',
        'reviewer_note',
        'rejection_reason',
        'reviewed_at',
        'reviewer_id',
    ];

    protected function casts(): array
    {
        return [
            'verification_answer' => 'encrypted',
            'reviewed_at' => 'datetime',
        ];
    }

    protected $hidden = [
        'verification_answer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
