<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StatusEvent extends Model
{
    protected $table = 'day2_status_events';

    public $timestamps = false;

    protected $fillable = [
        'workspace_id',
        'status',
        'last_deploy_date',
        'error_count',
    ];

    protected $casts = [
        'last_deploy_date' => 'date',
        'error_count' => 'integer',
    ];

    public const STATUSES = ['up', 'degraded', 'down', 'unknown'];

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class, 'workspace_id');
    }
}
