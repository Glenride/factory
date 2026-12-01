<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Server-side leaderboard calculation: points come from skin_points, sorted by
 * the PRD rules — highest points, then more resolved claims, then earlier
 * deadline, then claim posted earlier.
 */
class Leaderboard
{
    public function standings(array $leagueIds, ?string $status = null): array
    {
        if ($leagueIds === []) {
            return [];
        }

        return DB::table('skin_points as p')
            ->join('skin_leagues as l', 'l.id', '=', 'p.league_id')
            ->leftJoin('skin_users as u', 'u.workos_id', '=', 'p.workos_id')
            ->leftJoin('skin_claims as c', function ($join) use ($status) {
                $join->on('c.league_id', '=', 'p.league_id')
                    ->on('c.claimant_workos_id', '=', 'p.workos_id')
                    ->whereNull('c.deleted_at');

                if ($status) {
                    $join->where('c.status', '=', $status);
                }
            })
            ->leftJoin('skin_resolutions as r', 'r.claim_id', '=', 'c.id')
            ->whereIn('l.id', $leagueIds)
            ->select(
                'p.workos_id',
                'u.display_name',
                'l.name as league_name',
                'l.slug as league_slug',
                'p.points',
                DB::raw("COUNT(DISTINCT CASE WHEN r.id = (SELECT MAX(r2.id) FROM skin_resolutions r2 WHERE r2.claim_id = c.id) AND r.outcome != 'pending' THEN c.id END) as resolved_claims"),
                DB::raw('COUNT(DISTINCT c.id) as claim_count'),
                DB::raw('MIN(c.deadline) as earliest_deadline'),
                DB::raw('MIN(c.created_at) as earliest_claim'),
            )
            ->groupBy(
                'p.workos_id',
                'u.display_name',
                'l.name',
                'l.slug',
                'p.points',
            )
            ->orderBy('p.points', 'desc')
            ->orderBy('resolved_claims', 'desc')
            ->orderBy('earliest_deadline', 'asc')
            ->orderBy('earliest_claim', 'asc')
            ->get()
            ->map(function ($row) {
                // Deadlines are stored as datetimes; the leaderboard shows the day.
                $row->earliest_deadline = $row->earliest_deadline ? substr($row->earliest_deadline, 0, 10) : null;

                return $row;
            })
            ->all();
    }

    public function claims(array $leagueIds, ?string $status = null, int $limit = 50)
    {
        $claims = DB::table('skin_claims')
            ->whereNull('deleted_at')
            ->whereIn('league_id', $leagueIds);

        if ($status) {
            $claims->where('status', $status);
        }

        return $claims
            ->orderBy('status', 'asc')
            ->orderBy('deadline', 'asc')
            ->orderBy('created_at', 'asc')
            ->limit($limit)
            ->get();
    }

    public function toCsv(array $rows): string
    {
        $lines = ['name,workos_id,league,points,resolved_claims,claims,earliest_deadline'];

        foreach ($rows as $row) {
            $lines[] = implode(',', [
                '"'.str_replace('"', '', (string) ($row->display_name ?? $row->workos_id)).'"',
                $row->workos_id,
                '"'.str_replace('"', '', (string) $row->league_name).'"',
                $row->points,
                $row->resolved_claims,
                $row->claim_count,
                $row->earliest_deadline ?? '',
            ]);
        }

        return implode("\n", $lines)."\n";
    }
}
