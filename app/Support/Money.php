<?php

namespace App\Support;

class Money
{
    public static function idr(?int $value): ?string
    {
        return $value === null ? null : 'Rp'.number_format($value, 0, ',', '.');
    }
}
