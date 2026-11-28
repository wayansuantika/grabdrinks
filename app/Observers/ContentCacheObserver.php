<?php

namespace App\Observers;

use App\Services\PageCache;

class ContentCacheObserver
{
    public function saved(): void
    {
        PageCache::flush();
    }

    public function deleted(): void
    {
        PageCache::flush();
    }

    public function restored(): void
    {
        PageCache::flush();
    }
}
