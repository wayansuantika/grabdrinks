<?php

namespace App\Console\Commands;

use App\Services\PageCache;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('page-cache:clear')]
#[Description('Invalidate the full-page cache.')]
class ClearPageCache extends Command
{
    public function handle(): int
    {
        PageCache::flush();
        $this->info('Page cache cleared.');

        return self::SUCCESS;
    }
}
