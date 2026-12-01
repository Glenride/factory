<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Issue extends Model
{
    protected $table = 'day2_issues';

    protected $fillable = [
        'workspace_id',
        'title',
        'type',
        'severity',
        'impact',
        'effort',
        'score',
        'status',
        'owner_name',
        'notes',
    ];

    protected $casts = [
        'score' => 'integer',
    ];

    // Status is set by hand: open, then triaged, assigned, in progress,
    // waiting or blocked, and finally resolved (projects/06/PRD.md).
    public const STATUSES = ['open', 'triaged', 'assigned', 'in_progress', 'waiting', 'blocked', 'resolved'];

    /**
     * Classification and scoring are computed server-side on every save.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (Issue $issue) {
            $issue->normalize();
        });
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class, 'workspace_id');
    }

    public function patches(): HasMany
    {
        return $this->hasMany(Patch::class, 'issue_id')->orderBy('shipped_at', 'desc');
    }

    /**
     * Keyword rules assign the type; anything that matches no rule is
     * "unclassified" (projects/06/PRD.md). A keyword must start a word,
     * so "test" inside "latest" and "ux" inside "flux" do not match.
     * When several keywords match, the earliest one in the text wins:
     * the founder leads with the point.
     */
    public static function classify(?string $text): string
    {
        $text = strtolower(trim($text ?? ''));

        $bestType = 'unclassified';
        $bestPos = null;

        foreach (KeywordRule::all() as $rule) {
            if ($rule->keyword === '') {
                continue;
            }

            if (preg_match('/\b'.preg_quote($rule->keyword, '/').'/', $text, $match, PREG_OFFSET_CAPTURE) === 1
                && ($bestPos === null || $match[0][1] < $bestPos)) {
                $bestPos = $match[0][1];
                $bestType = $rule->type;
            }
        }

        return $bestType;
    }

    /**
     * score = severity * 3 + impact * 2 - effort, using the values stored in
     * the day2_scoring_rules table.
     */
    public function computeScore(): int
    {
        return ScoringRule::value('severity', $this->severity) * 3
            + ScoringRule::value('impact', $this->impact) * 2
            - ScoringRule::value('effort', $this->effort);
    }

    /**
     * Classification and scoring happen on every save, server-side.
     */
    public function normalize(): void
    {
        if (! $this->type) {
            $this->type = self::classify($this->title.' '.$this->notes);
        }

        $this->score = $this->computeScore();
    }
}
