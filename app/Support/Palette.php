<?php

namespace App\Support;

/** Derives the photo-placeholder palette (sunset sky over sea) from one drink colour. */
class Palette
{
    public static function placeholder(?string $hex, ?string $glassText = null): array
    {
        $hex = preg_match('/^#[0-9a-f]{6}$/i', (string) $hex) ? $hex : '#C2410C';

        return [
            'style' => sprintf('--ph-sky:%s;--ph-sky2:%s;--ph-sea:%s;--ph-sea2:%s;--liquid:%s;--garnish:#F2A93B',
                self::mix($hex, '#FFF3DD', 0.62), self::mix($hex, '#F2A93B', 0.25), self::mix($hex, '#1E1612', 0.62),
                self::mix($hex, '#1E1612', 0.8), $hex),
            'glass' => self::glass($glassText),
        ];
    }

    public static function glass(?string $text): string
    {
        $t = strtolower((string) $text);

        return match (true) {
            str_contains($t, 'martini') => 'martini',
            str_contains($t, 'coupe') => 'coupe',
            str_contains($t, 'wine') || str_contains($t, 'copa') || str_contains($t, 'pitcher') => 'wine',
            str_contains($t, 'pint') => 'pint',
            str_contains($t, 'highball') || str_contains($t, 'mug') => 'highball',
            default => 'rocks',
        };
    }

    public static function mix(string $a, string $b, float $t): string
    {
        [$r1, $g1, $b1] = sscanf($a, '#%02x%02x%02x');
        [$r2, $g2, $b2] = sscanf($b, '#%02x%02x%02x');

        return sprintf('#%02X%02X%02X', $r1 + ($r2 - $r1) * $t, $g1 + ($g2 - $g1) * $t, $b1 + ($b2 - $b1) * $t);
    }
}
