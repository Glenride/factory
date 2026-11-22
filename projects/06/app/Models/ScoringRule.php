<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScoringRule extends Model
{
    protected $table = 'day2_scoring_rules';

    public $timestamps = false;

    protected $fillable = ['field', 'label', 'value'];

    /**
     * The value of a severity / impact / effort label, or 0 when the label is
     * not in the rules table.
     */
    public static function value(string $field, ?string $label): int
    {
        return (int) self::where('field', $field)
            ->where('label', strtolower(trim($label ?? '')))
            ->value('value');
    }

    public static function labels(string $field): array
    {
        return self::where('field', $field)
            ->orderBy('id')
            ->pluck('label')
            ->all();
    }
}
