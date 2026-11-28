<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class PageCache
{
    public static function version(): int
    {
        return (int) Cache::get('pc:version', 1);
    }

    public static function key(string $url): string
    {
        return 'pc:'.self::version().':'.sha1($url);
    }

    public static function flush(): void
    {
        Cache::forever('pc:version', self::version() + 1);
    }
}
