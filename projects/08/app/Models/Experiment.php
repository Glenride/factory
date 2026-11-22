<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Experiment extends Model
{
    protected $table = 'app_08_experiments';

    protected $fillable = [
        'bruise_id',
        'experiment_text',
        'due_date',
        'status',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function bruise(): BelongsTo
    {
        return $this->belongsTo(Bruise::class, 'bruise_id');
    }
}
