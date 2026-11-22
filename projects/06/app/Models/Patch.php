<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Patch extends Model
{
    protected $table = 'day2_patches';

    public $timestamps = false;

    protected $fillable = [
        'workspace_id',
        'issue_id',
        'patch_note',
        'shipped_at',
    ];

    protected $casts = [
        'shipped_at' => 'date',
    ];

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class, 'workspace_id');
    }

    public function issue(): BelongsTo
    {
        return $this->belongsTo(Issue::class, 'issue_id');
    }
}
