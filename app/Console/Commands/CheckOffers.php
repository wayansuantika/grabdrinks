<?php

namespace App\Console\Commands;

use App\Models\Offer;
use App\Services\Offers\OfferChecker;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('offers:check {--retailer= : Retailer slug} {--stale=7 : Only offers not checked in N days}')]
#[Description('Check offer URLs for broken links (and Shopify stock/price when GD_SHOPIFY_SYNC is on).')]
class CheckOffers extends Command
{
    public function handle(OfferChecker $checker): int
    {
        $offers = Offer::with('retailer')
            ->when($this->option('retailer'), fn ($q, $s) => $q->whereHas('retailer', fn ($r) => $r->where('slug', $s)))
            ->stale((int) $this->option('stale'))->get();

        $broken = 0;
        $this->withProgressBar($offers, function (Offer $o) use ($checker, &$broken) {
            $checker->check($o);
            $broken += $o->is_broken ? 1 : 0;
        });
        $this->newLine();
        $this->info("Checked {$offers->count()} offers, {$broken} broken.");

        return self::SUCCESS;
    }
}
