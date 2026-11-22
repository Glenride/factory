<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rule extends Model
{
    protected $table = 'app_08_rules';

    protected $fillable = [
        'keyword_match',
        'pattern_part',
        'human_part',
        'next_moves_json',
        'experiment',
        'is_default',
    ];

    protected $casts = [
        'next_moves_json' => 'array',
        'is_default' => 'boolean',
    ];

    /*
     * The keyword column holds a comma-separated set, e.g.
     * "reports, status, summary". Matching is a plain substring check on
     * the lowercased bruise text.
     */
    public function keywords(): array
    {
        return array_filter(
            array_map('trim', explode(',', (string) $this->keyword_match)),
            static fn (string $keyword): bool => $keyword !== ''
        );
    }

    public function paths(): HasMany
    {
        return $this->hasMany(Path::class, 'rule_id');
    }

    public static function ordered(): array
    {
        return Rule::query()->orderBy('id')->get()->all();
    }

    public static function defaultRule(): ?Rule
    {
        return Rule::query()->where('is_default', true)->first();
    }
}
