<?php

namespace App\Services\Links;

use Illuminate\Support\Str;

class UtmSanitizer
{
    public static function value(?string $v): ?string
    {
        if ($v === null) {
            return null;
        }
        $slug = Str::slug(Str::lower($v));

        return $slug === '' ? null : Str::limit($slug, (int) config('grabdrinks.utm.max_length', 100), '');
    }

    public static function fromList(?string $v, string $list, string $default): string
    {
        $v = Str::lower(trim((string) $v));

        return in_array($v, config("grabdrinks.utm.$list"), true) ? $v : $default;
    }
}
