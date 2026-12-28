<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'reference',
        'type',
        'status',
        'title',
        'reported_date',
        'location',
        'specific_spot',
        'description',
        'image_path',
        'verification_question',
        'verification_answer',
        'received_at',
        'received_by',
    ];

    protected function casts(): array
    {
        return [
            'reported_date' => 'date',
            'verification_answer' => 'encrypted',
            'received_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
