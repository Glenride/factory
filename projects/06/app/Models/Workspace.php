<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Workspace extends Model
{
    protected $table = 'day2_workspaces';

    protected $fillable = [
        'user_id',
        'name',
        'app_name',
        'status',
        'last_deploy_date',
        'error_count',
    ];

    protected $casts = [
        'last_deploy_date' => 'date',
        'error_count' => 'integer',
    ];

    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class, 'workspace_id')->orderBy('score', 'desc');
    }

    public function metrics(): HasMany
    {
        return $this->hasMany(Metric::class, 'workspace_id')->orderBy('date', 'desc');
    }

    public function statusEvents(): HasMany
    {
        return $this->hasMany(StatusEvent::class, 'workspace_id')->orderBy('created_at', 'desc');
    }

    public function patches(): HasMany
    {
        return $this->hasMany(Patch::class, 'workspace_id')->orderBy('shipped_at', 'desc');
    }

    public function reviewRequests(): HasMany
    {
        return $this->hasMany(ReviewRequest::class, 'workspace_id')->orderBy('created_at', 'desc');
    }

    /**
     * The workspace the signed-in user is working on: the one named in the
     * `workspace` query parameter, otherwise their first workspace (created
     * with the seed data from projects/06/PRD.md).
     */
    public static function resolve(User $user, mixed $workspaceId): self
    {
        if ($workspaceId) {
            $found = $user->workspaces()->where('id', $workspaceId)->first();

            if ($found) {
                return $found;
            }
        }

        return self::forUser($user);
    }

    /**
     * Status history entries: status events plus patch notes.
     */
    public function historyCount(): int
    {
        return $this->statusEvents()->count() + $this->patches()->count();
    }

    /**
     * The workspace the signed-in user is working on. The first workspace is
     * created with the seed data from projects/06/PRD.md (the Glenride Notes
     * workspace, its sample issues and its sample metrics).
     */
    public static function forUser(User $user): self
    {
        return $user->workspaces()->orderBy('id')->first()
            ?? self::createSeeded($user, config('theme.name'));
    }

    public static function createSeeded(User $user, string $name): self
    {
        $workspace = self::create([
            'user_id' => $user->id,
            'name' => 'Glenride Notes',
            'app_name' => 'Glenride Notes',
            'status' => 'up',
            'last_deploy_date' => '2026-11-20',
            'error_count' => 3,
        ]);

        foreach (self::SAMPLE_ISSUES as $issue) {
            Issue::create([
                'workspace_id' => $workspace->id,
                'title' => $issue['title'],
                'severity' => $issue['severity'],
                'impact' => $issue['impact'],
                'effort' => $issue['effort'],
                'status' => 'open',
                'owner_name' => $issue['owner'],
                'notes' => $issue['notes'],
            ]);
        }

        foreach (self::SAMPLE_METRICS as $metric) {
            Metric::create([
                'workspace_id' => $workspace->id,
                'date' => $metric['date'],
                'active_users' => $metric['active_users'],
                'retention' => $metric['retention'],
                'conversion' => $metric['conversion'],
                'churn' => $metric['churn'],
                'source' => 'csv',
            ]);
        }

        StatusEvent::create([
            'workspace_id' => $workspace->id,
            'status' => 'up',
            'last_deploy_date' => '2026-11-20',
            'error_count' => 3,
        ]);

        return $workspace;
    }

    /**
     * The sample dataset from projects/06/PRD.md.
     */
    /**
     * The seed dataset from projects/06/PRD.md: one workspace, five issues,
     * two metric rows. No type is passed: the keyword rules classify each one.
     */
    private const SAMPLE_ISSUES = [
        ['title' => 'Login button crashes on Safari', 'severity' => 'critical', 'impact' => 'revenue', 'effort' => 'medium', 'owner' => 'Maya', 'notes' => 'Sign in fails on Safari after the last deploy.'],
        ['title' => 'Onboarding copy unclear', 'severity' => 'high', 'impact' => 'retention', 'effort' => 'low', 'owner' => 'Maya', 'notes' => 'New users do not understand what the app does.'],
        ['title' => 'Test referral banner', 'severity' => 'medium', 'impact' => 'retention', 'effort' => 'high', 'owner' => 'Maya', 'notes' => 'Try two banner variants and compare sign-ups.'],
        ['title' => 'Dashboard metrics missing', 'severity' => 'medium', 'impact' => 'usability', 'effort' => 'medium', 'owner' => 'Maya', 'notes' => 'The dashboard shows no numbers for week 1.'],
        ['title' => 'Churn spike in week 2', 'severity' => 'critical', 'impact' => 'retention', 'effort' => 'high', 'owner' => 'Maya', 'notes' => 'Retention drops sharply after the first week.'],
    ];

    private const SAMPLE_METRICS = [
        ['date' => '2026-11-20', 'active_users' => 120, 'retention' => 38, 'conversion' => 4, 'churn' => 12],
        ['date' => '2026-11-21', 'active_users' => 132, 'retention' => 41, 'conversion' => 5, 'churn' => 10],
    ];
}
