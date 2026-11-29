<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sprint extends Model
{
    protected $table = 'app_08_sprints';

    protected $fillable = [
        'user_id',
        'bruise_id',
        'chosen_path',
        'decision_brief',
        'evidence',
        'weekly_experiment',
        'due_date',
        'status',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bruise(): BelongsTo
    {
        return $this->belongsTo(Bruise::class, 'bruise_id');
    }
}
