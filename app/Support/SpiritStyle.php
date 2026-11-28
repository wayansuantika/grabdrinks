<?php

namespace App\Support;

/** Accent colours for spirit tiles and hub headers (from the design system). */
class SpiritStyle
{
    private const MAP = [
        'gin' => ['bg' => '#DCEDEA', 'glass' => 'bottle', 'liquid' => '#BFE0DA', 'garnish' => '#0E4F55', 'tagline' => 'Bright, botanical, made for heat'],
        'vodka' => ['bg' => '#E7E8EF', 'glass' => 'bottle', 'liquid' => '#F4F6FA', 'garnish' => '#3A3F6B', 'tagline' => 'Clean base for fruit and coffee'],
        'rum' => ['bg' => '#F6E1C7', 'glass' => 'bottle', 'liquid' => '#C27A35', 'garnish' => '#7A3A12', 'tagline' => 'Mojitos, highballs, stormy ginger'],
        'tequila' => ['bg' => '#F4EBC4', 'glass' => 'bottle', 'liquid' => '#EBD27A', 'garnish' => '#6B5A12', 'tagline' => 'Margaritas and easy highballs'],
        'whisky' => ['bg' => '#F1D6BC', 'glass' => 'bottle', 'liquid' => '#B4652A', 'garnish' => '#4A2410', 'tagline' => 'Stirred classics, long highballs'],
        'arak' => ['bg' => '#FCE0D3', 'glass' => 'bottle', 'liquid' => '#F7F2E6', 'garnish' => '#B8431F', 'tagline' => "Bali's own spirit, licensed only"],
        'wine' => ['bg' => '#F3D7DD', 'glass' => 'wine', 'liquid' => '#8E2440', 'garnish' => '#F2A93B', 'tagline' => 'Spritzes, sangria, aperitivo'],
        'beer' => ['bg' => '#F7E7B8', 'glass' => 'pint', 'liquid' => '#E7A93A', 'garnish' => '#F2A93B', 'tagline' => 'Shandies for long afternoons'],
    ];

    public static function for(string $slug): array
    {
        return self::MAP[$slug] ?? ['bg' => '#F5EBDD', 'glass' => 'bottle', 'liquid' => '#E2D3BE', 'garnish' => '#B8431F', 'tagline' => ''];
    }
}
