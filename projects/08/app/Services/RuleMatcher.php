<?php

namespace App\Services;

use App\Models\Rule;

final class RuleMatcher
{
    /*
     * Server-side keyword matching. Rows are checked in table order and the
     * first keyword hit wins; an input that matches nothing falls back to the
     * default rule. If matching itself fails, the default rule is used.
     */
    public function match(string $input): ?Rule
    {
        $text = mb_strtolower(trim($input));

        try {
            foreach (Rule::ordered() as $rule) {
                if ($rule->is_default) {
                    continue;
                }

                foreach ($rule->keywords() as $keyword) {
                    if (str_contains($text, mb_strtolower($keyword))) {
                        return $rule;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Matching failed: fall through to the default rule.
            return Rule::defaultRule();
        }

        return Rule::defaultRule();
    }
}
