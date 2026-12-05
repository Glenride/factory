<?php

namespace App\Support;

/**
 * Turns a page's fields into the labeled text the rewrite model sees, and
 * turns the model's labeled reply back into fields. The labels are the
 * ones the editor shows, so a rewrite maps field for field.
 */
class PageRewrite
{
    /**
     * Field name => the label the editor and the model both use.
     */
    public const LABELS = [
        'title' => 'Title',
        'offer' => 'Offer',
        'audience' => 'Who it is for',
        'why' => 'Why it matters',
        'proof' => 'Proof',
        'cta' => 'Call to action',
        'contact' => 'Contact',
    ];

    /**
     * The extra instruction that keeps the labels in the model's reply.
     * Without it the model returns prose and the fields cannot be matched.
     */
    public const INSTRUCTIONS = 'The copy is a list of labeled lines. '
        .'Keep every label exactly as written, one per line, in the same order. '
        .'Do not add, merge, rename, or drop a label. Put the rewritten text after its label.';

    /**
     * One labeled line per field, in editor order.
     *
     * @param  array<string, string|null>  $fields
     */
    public static function input(array $fields): string
    {
        $lines = [];

        foreach (self::LABELS as $field => $label) {
            $lines[] = $label.': '.trim((string) ($fields[$field] ?? ''));
        }

        return implode("\n", $lines);
    }

    /**
     * Parse a labeled reply back into fields. Returns null when the reply
     * has no recognizable labels at all, so the caller can show the raw
     * rewrite and say so instead of inventing a mapping.
     *
     * A wrapped line continues the label above it, and a label the model
     * dropped simply stays absent; the caller keeps the original value.
     *
     * @return array<string, string>|null
     */
    public static function parse(string $text): ?array
    {
        $labels = [];

        foreach (self::LABELS as $field => $label) {
            $labels[mb_strtolower($label)] = $field;
        }

        $fields = [];
        $current = null;

        foreach (preg_split('/\R/', $text) ?: [] as $line) {
            if (preg_match('/^\s*([^:]+?)\s*:\s*(.*)$/', $line, $match)) {
                $label = mb_strtolower(trim($match[1]));

                if (isset($labels[$label])) {
                    $current = $labels[$label];
                    $fields[$current] = trim($match[2]);

                    continue;
                }
            }

            if ($current !== null && trim($line) !== '') {
                $fields[$current] = trim($fields[$current].' '.trim($line));
            }
        }

        return $fields === [] ? null : $fields;
    }
}
