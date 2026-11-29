<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\ReviewSlot;
use App\Models\Rule;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /*
     * Seed data for "Bruise to Brief": the rule rows the matcher reads (the
     * six sample rules from the PRD plus the default row), the plan rows
     * behind the billing page, and the pilot review slots. Re-running the
     * seeder does not duplicate rows.
     */
    public function run(): void
    {
        if (Rule::count() === 0) {
            foreach ($this->rules() as $rule) {
                Rule::create($rule);
            }
        }

        if (Plan::count() === 0) {
            Plan::create([
                'name' => 'Free',
                'price_cents' => 0,
                'type' => 'free',
            ]);

            Plan::create([
                'name' => 'Sprint',
                'price_cents' => 4900,
                'type' => 'one-time',
            ]);

            Plan::create([
                'name' => 'Review',
                'price_cents' => 12600,
                'type' => 'one-time',
            ]);
        }

        if (ReviewSlot::count() === 0) {
            foreach ([2, 3, 4] as $weeks) {
                ReviewSlot::create([
                    'slot_at' => now()->addWeeks($weeks),
                    'capacity' => 1,
                    'status' => 'open',
                ]);
            }
        }
    }

    private function rules(): array
    {
        return [
            [
                'keyword_match' => 'reports, status, summary',
                'pattern_part' => 'Drafting routine summaries and templated updates.',
                'human_part' => 'Framing decisions, choosing what matters, explaining tradeoffs.',
                'next_moves_json' => [
                    'Move from report writer to decision-brief owner.',
                    'Build a weekly decision brief.',
                    'Present one recommendation to a manager.',
                ],
                'experiment' => 'Write one 1-page decision brief for a real meeting.',
                'is_default' => false,
            ],
            [
                'keyword_match' => 'customer questions, support, tickets',
                'pattern_part' => 'Answering known questions and routing routine issues.',
                'human_part' => 'Handling exceptions, building trust, escalating judgment calls.',
                'next_moves_json' => [
                    'Become an escalation specialist.',
                    'Design customer decision trees.',
                    'Review AI answer quality.',
                ],
                'experiment' => 'Handle one complex customer exception and document why AI could not solve it.',
                'is_default' => false,
            ],
            [
                'keyword_match' => 'marketing copy, ads, content',
                'pattern_part' => 'Generating standard copy and variations.',
                'human_part' => 'Positioning, brand voice, audience judgment.',
                'next_moves_json' => [
                    'Move from copy producer to positioning strategist.',
                    'Run copy tests.',
                    'Build a brand voice guide.',
                ],
                'experiment' => 'Rewrite one campaign brief around a human insight.',
                'is_default' => false,
            ],
            [
                'keyword_match' => 'spreadsheets, data, metrics',
                'pattern_part' => 'Sorting, aggregating, spotting obvious trends.',
                'human_part' => 'Choosing metrics, interpreting context, making tradeoffs.',
                'next_moves_json' => [
                    'Become a decision analyst.',
                    'Define metric meanings.',
                    'Run scenario reviews.',
                ],
                'experiment' => 'Create one decision memo with assumptions, risks, and next steps.',
                'is_default' => false,
            ],
            [
                'keyword_match' => 'tasks, scheduling, workflow',
                'pattern_part' => 'Routing routine tasks and organizing steps.',
                'human_part' => 'Prioritizing importance, coordinating people, making judgment calls.',
                'next_moves_json' => [
                    'Become a workflow owner.',
                    'Design team priorities.',
                    'Run weekly reviews.',
                ],
                'experiment' => 'Run one priority triage meeting with a real team.',
                'is_default' => false,
            ],
            [
                'keyword_match' => 'code, automation, scripts',
                'pattern_part' => 'Writing boilerplate code and repetitive scripts.',
                'human_part' => 'Defining requirements, constraints, integration, testing.',
                'next_moves_json' => [
                    'Become an automation architect.',
                    'Specify requirements.',
                    'Review outputs.',
                ],
                'experiment' => 'Define one automation spec and test it manually.',
                'is_default' => false,
            ],
            [
                'keyword_match' => '',
                'pattern_part' => 'Routine retrieval, templating, sorting, summarizing.',
                'human_part' => 'Judgment, framing, tradeoffs, persuasion, coordination.',
                'next_moves_json' => [
                    'Move from output producer to decision owner.',
                    'Build a decision brief.',
                    'Run a weekly review.',
                ],
                'experiment' => 'Write one decision brief for a real meeting.',
                'is_default' => true,
            ],
        ];
    }
}
