<?php

namespace Tests\Unit;

use App\Models\Rule;
use App\Services\RuleMatcher;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RuleMatcherTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_the_first_keyword_hit_in_table_order_wins(): void
    {
        // "reports" is rule 1, "spreadsheets" is rule 4: rule 1 is first in
        // table order, so it must be the match.
        $rule = (new RuleMatcher())->match('Every Friday I pull spreadsheets and write the status report.');

        $this->assertSame('reports, status, summary', $rule->keyword_match);
    }

    public function test_each_keyword_in_a_row_matches(): void
    {
        $rule = (new RuleMatcher())->match('I route support tickets all day.');

        $this->assertSame('customer questions, support, tickets', $rule->keyword_match);
    }

    public function test_matching_is_case_insensitive(): void
    {
        $rule = (new RuleMatcher())->match('REPORTS and SUMMARY.');

        $this->assertSame('reports, status, summary', $rule->keyword_match);
    }

    public function test_an_input_with_no_keyword_falls_back_to_the_default_rule(): void
    {
        $rule = (new RuleMatcher())->match('I sit in meetings and answer the phone.');

        $this->assertTrue($rule->is_default);
        $this->assertSame('Write one decision brief for a real meeting.', $rule->experiment);
    }

    public function test_seven_rule_rows_are_seeded(): void
    {
        $this->assertSame(7, Rule::count());
        $this->assertSame(1, Rule::query()->where('is_default', true)->count());
    }
}
