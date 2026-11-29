<?php

namespace App\Services;

use App\Models\Sprint;

final class SprintPdf
{
    /*
     * A one-page PDF of the sprint worksheet, written directly as PDF
     * objects (no PDF library). pdftotext and any PDF reader can read it.
     */
    public function render(Sprint $sprint): string
    {
        $lines = [];
        $lines[] = ['Bruise to Brief - sprint worksheet', 16];
        $lines[] = ['Sprint #' . $sprint->id . '  |  status: ' . $sprint->status, 10];
        $lines[] = ['', 10];

        foreach (self::fields($sprint) as $label => $value) {
            foreach (self::wrap($label . ': ' . ($value === '' ? '(empty)' : $value)) as $line) {
                $lines[] = [$line, 10];
            }
            $lines[] = ['', 10];
        }

        $content = '';
        $y = 780;

        foreach ($lines as [$text, $size]) {
            $content .= 'BT /F1 ' . $size . ' Tf 48 ' . $y . ' Td (' . self::escape($text) . ') Tj ET' . "\n";
            $y -= $size + 8;
        }

        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] '
                . '/Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            5 => '<< /Length ' . strlen($content) . ' >>\nstream\n' . $content . 'endstream',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $number => $body) {
            $offsets[$number] = strlen($pdf);
            $pdf .= $number . " 0 obj\n" . $body . "\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;

        $pdf .= "xref\n0 {$count}\n0000000000 00000 f \n";
        foreach ($objects as $number => $_) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$number]);
        }

        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }

    private static function fields(Sprint $sprint): array
    {
        return [
            'Chosen path' => (string) $sprint->chosen_path,
            'Decision brief' => (string) $sprint->decision_brief,
            'Evidence' => (string) $sprint->evidence,
            'Weekly experiment' => (string) $sprint->weekly_experiment,
            'Due date' => $sprint->due_date ? $sprint->due_date->format('Y-m-d') : '',
        ];
    }

    private static function wrap(string $text): array
    {
        $out = [];

        foreach (preg_split('/\R+/', $text) as $paragraph) {
            $words = preg_split('/\s+/', trim($paragraph)) ?: [];
            $line = '';

            foreach ($words as $word) {
                if (strlen($line) + strlen($word) + 1 > 90) {
                    $out[] = $line;
                    $line = $word;
                } else {
                    $line = $line === '' ? $word : $line . ' ' . $word;
                }
            }

            $out[] = $line;
        }

        return $out;
    }

    private static function escape(string $text): string
    {
        $text = preg_replace('/[^\x20-\x7E]/', ' ', $text);

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }
}
