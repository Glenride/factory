<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    protected $table = 'skin_rules';

    protected $fillable = [
        'outcome',
        'points',
    ];

    public static function outcomes(): array
    {
        return ['correct', 'false', 'pending', 'unresolved'];
    }

    public static function forOutcome(string $outcome): ?Rule
    {
        return self::where('outcome', $outcome)->first();
    }

    public static function ordered()
    {
        return self::orderBy('points', 'desc')->get();
    }
}
