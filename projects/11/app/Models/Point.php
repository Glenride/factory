<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Point extends Model
{
    protected $table = 'skin_points';

    protected $fillable = [
        'workos_id',
        'league_id',
        'points',
    ];

    public function league()
    {
        return $this->belongsTo(League::class, 'league_id');
    }

    /**
     * Add the rule's points for an outcome to a claimant's league total.
     */
    public static function addPoints(string $workosId, int $leagueId, int $delta): Point
    {
        $point = self::firstOrCreate(
            ['workos_id' => $workosId, 'league_id' => $leagueId],
            ['points' => 0],
        );

        $point->points = $point->points + $delta;
        $point->save();

        return $point;
    }
}
