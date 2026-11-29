<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resolution extends Model
{
    protected $table = 'skin_resolutions';

    public $timestamps = false;

    protected $fillable = [
        'claim_id',
        'outcome',
        'evidence_url',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    public function claim()
    {
        return $this->belongsTo(Claim::class, 'claim_id');
    }
}
