<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Metric extends Model
{
    protected $table = 'day2_metrics';

    public $timestamps = false;

    protected $fillable = [
        'workspace_id',
        'date',
        'active_users',
        'retention',
        'conversion',
        'churn',
        'source',
    ];

    protected $casts = [
        'date' => 'date',
        'active_users' => 'integer',
        'retention' => 'float',
        'conversion' => 'float',
        'churn' => 'float',
    ];

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class, 'workspace_id');
    }
}
