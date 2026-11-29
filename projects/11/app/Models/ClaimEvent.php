<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClaimEvent extends Model
{
    protected $table = 'skin_claim_events';

    public $timestamps = false;

    protected $fillable = [
        'claim_id',
        'event_type',
        'actor_workos_id',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function claim()
    {
        return $this->belongsTo(Claim::class, 'claim_id');
    }

    public static function record(Claim $claim, string $type, ?string $actorWorkosId): void
    {
        self::create([
            'claim_id' => $claim->id,
            'event_type' => $type,
            'actor_workos_id' => $actorWorkosId,
            'created_at' => now(),
        ]);
    }
}
