<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $table = 'skin_reports';

    protected $fillable = [
        'league_id',
        'period_start',
        'period_end',
        'csv_url',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
        ];
    }

    public function league()
    {
        return $this->belongsTo(League::class, 'league_id');
    }
}
