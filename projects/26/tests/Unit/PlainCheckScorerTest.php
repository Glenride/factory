<?php

namespace Tests\Unit;

use App\Services\PlainCheckScorer;
use PHPUnit\Framework\TestCase;

/**
 * The banned-word scorer, without the database or the HTTP layer.
 */
class PlainCheckScorerTest extends TestCase
{
    private array $banned = [
        'revolutionary', 'game-changing', 'unlock', 'scale', 'optimize',
        'AI-powered', 'platform', 'solution', 'funnel', 'growth',
        'conversion', 'branding', 'premium', 'cutting-edge',
    ];

    public function test_it_counts_every_hit_across_the_text(): void
    {
        $result = (new PlainCheckScorer())->score(
            'Our revolutionary platform will unlock growth. Revolutionary, really.',
            $this->banned,
            ['plain'],
        );

        $this->assertSame(5, $result['score']);

        $found = collect($result['found'])->keyBy('word');
        $this->assertSame(2, $found['revolutionary']['count']);
        $this->assertSame(1, $found['platform']['count']);
        $this->assertSame(1, $found['unlock']['count']);
        $this->assertSame(1, $found['growth']['count']);
    }

    public function test_it_maps_each_seeded_buzzword_to_a_plainer_word(): void
    {
        $result = (new PlainCheckScorer())->score(
            'AI-powered growth, premium branding, cutting-edge conversion.',
            $this->banned,
            ['plain'],
        );

        $found = collect($result['found'])->keyBy('word');
        $this->assertSame('say what it does', $found['AI-powered']['replacement']);
        $this->assertSame('more customers', $found['growth']['replacement']);
        $this->assertSame('say the price', $found['premium']['replacement']);
        $this->assertSame('name', $found['branding']['replacement']);
        $this->assertSame('new', $found['cutting-edge']['replacement']);
        $this->assertSame('replies', $found['conversion']['replacement']);
    }

    public function test_a_banned_word_without_a_mapping_falls_back_to_the_first_allowed_word(): void
    {
        $result = (new PlainCheckScorer())->score('Synergy everywhere.', ['synergy'], ['plain', 'simple']);

        $this->assertSame(1, $result['score']);
        $this->assertSame('plain', $result['found'][0]['replacement']);
    }

    public function test_clean_text_scores_zero_and_is_left_alone(): void
    {
        $result = (new PlainCheckScorer())->score('I fix roofs. It costs $400. Email me.', $this->banned, ['plain']);

        $this->assertSame(0, $result['score']);
        $this->assertSame([], $result['found']);
        $this->assertSame('I fix roofs. It costs $400. Email me.', $result['highlighted']);
    }

    public function test_it_marks_hits_and_escapes_pasted_html(): void
    {
        $result = (new PlainCheckScorer())->score('<script>alert(1)</script> our revolutionary platform', $this->banned, ['plain']);

        $this->assertStringNotContainsString('<script>', $result['highlighted']);
        $this->assertStringContainsString('&lt;script&gt;', $result['highlighted']);
        $this->assertStringContainsString('<mark', $result['highlighted']);
        $this->assertStringContainsString('>revolutionary</mark>', $result['highlighted']);
        $this->assertStringContainsString('>platform</mark>', $result['highlighted']);
    }
}
