<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReviewSlot extends Model
{
    protected $table = 'app_08_review_slots';

    protected $fillable = [
        'slot_at',
        'capacity',
        'status',
    ];

    protected $casts = [
        'slot_at' => 'datetime',
    ];

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'slot_id');
    }

    /*
     * A slot is bookable while it is open and fewer reviews are attached to
     * it than it can hold.
     */
    public function isAvailable(): bool
    {
        return $this->status === 'open' && $this->reviews()->count() < $this->capacity;
    }

    public static function available(): array
    {
        return self::query()
            ->where('status', 'open')
            ->orderBy('slot_at')
            ->get()
            ->filter(static fn (ReviewSlot $slot): bool => $slot->isAvailable())
            ->values()
            ->all();
    }
}
