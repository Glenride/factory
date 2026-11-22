<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Path extends Model
{
    protected $table = 'app_08_paths';

    protected $fillable = [
        'bruise_id',
        'rule_id',
        'move_text',
    ];

    public function bruise(): BelongsTo
    {
        return $this->belongsTo(Bruise::class, 'bruise_id');
    }

    public function rule(): BelongsTo
    {
        return $this->belongsTo(Rule::class, 'rule_id');
    }
}
