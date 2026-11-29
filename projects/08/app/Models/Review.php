<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $table = 'app_08_reviews';

    protected $fillable = [
        'user_id',
        'sprint_id',
        'slot_id',
        'status',
        'stripe_payment_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function sprint(): BelongsTo
    {
        return $this->belongsTo(Sprint::class, 'sprint_id');
    }

    public function slot(): BelongsTo
    {
        return $this->belongsTo(ReviewSlot::class, 'slot_id');
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }
}
