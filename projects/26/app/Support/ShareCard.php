<?php

namespace App\Support;

use App\Models\Page;

/**
 * The 1200x630 share image for a published page. Plain ground, the page's
 * own headline, and the PlainPage mark. No external image service.
 */
class ShareCard
{
    public const WIDTH = 1200;

    public const HEIGHT = 630;

    public static function png(Page $page): string
    {
        $image = imagecreatetruecolor(self::WIDTH, self::HEIGHT);

        $ground = imagecolorallocate($image, 246, 246, 241);
        $ink = imagecolorallocate($image, 39, 40, 53);
        $muted = imagecolorallocate($image, 105, 101, 95);
        $sienna = imagecolorallocate($image, 184, 74, 43);
        $line = imagecolorallocatealpha($image, 15, 14, 14, 118);

        imagefill($image, 0, 0, $ground);
        imagerectangle($image, 40, 40, self::WIDTH - 41, self::HEIGHT - 41, $line);

        $font = resource_path('fonts/EBGaramond.ttf');
        $headline = trim((string) $page->title);
        if ($headline === '') {
            $headline = 'PlainPage';
        }

        $size = 72;
        $lines = self::wrap($headline, $font, $size, self::WIDTH - 160);

        while (count($lines) > 4 && $size > 40) {
            $size -= 4;
            $lines = self::wrap($headline, $font, $size, self::WIDTH - 160);
        }

        if (count($lines) > 4) {
            $lines = array_slice($lines, 0, 4);
            $lines[3] = rtrim($lines[3], '.').'…';
        }

        $lineHeight = (int) round($size * 1.16);
        $blockHeight = $lineHeight * count($lines);
        $baseline = (int) ((self::HEIGHT - $blockHeight) / 2) + $size;

        foreach ($lines as $index => $text) {
            imagettftext($image, $size, 0, 80, $baseline + ($index * $lineHeight), $ink, $font, $text);
        }

        // Mark: the sienna dot and the wordmark, bottom left.
        imagefilledellipse($image, 87, self::HEIGHT - 78, 14, 14, $sienna);
        imagettftext($image, 26, 0, 104, self::HEIGHT - 68, $muted, $font, 'PlainPage');

        ob_start();
        imagepng($image);
        $bytes = (string) ob_get_clean();
        imagedestroy($image);

        return $bytes;
    }

    /**
     * @return string[]
     */
    protected static function wrap(string $text, string $font, int $size, int $maxWidth): array
    {
        $words = preg_split('/\s+/', trim($text)) ?: [];
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            $candidate = $current === '' ? $word : $current.' '.$word;

            if ($current === '' || self::width($candidate, $font, $size) <= $maxWidth) {
                $current = $candidate;
            } else {
                $lines[] = $current;
                $current = $word;
            }
        }

        if ($current !== '') {
            $lines[] = $current;
        }

        return $lines;
    }

    protected static function width(string $text, string $font, int $size): int
    {
        $box = imagettfbbox($size, 0, $font, $text);

        return abs($box[2] - $box[0]);
    }
}
