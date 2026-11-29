<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'skin_members';

    public $timestamps = false;

    protected $fillable = [
        'league_id',
        'workos_id',
        'role',
        'joined_at',
    ];

    protected function casts(): array
    {
        return [
            'joined_at' => 'datetime',
        ];
    }

    public function league()
    {
        return $this->belongsTo(League::class, 'league_id');
    }
}
