<?php

namespace App\Console\Commands;

use App\Models\Offer;
use App\Models\Retailer;
use App\Services\Links\BuyUrlBuilder;
use App\Services\Links\ClickContext;
use App\Support\QueryString;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

#[Signature('grabdrinks:check-utm {retailer? : Retailer slug}')]
#[Description('Follow one tagged link per retailer and report whether all 5 UTM tags survive server redirects (AC-2).')]
class CheckUtm extends Command
{
    public function handle(BuyUrlBuilder $builder): int
    {
        $ok = true;
        foreach (Retailer::active()->when($this->argument('retailer'), fn ($q, $s) => $q->where('slug', $s))->get() as $retailer) {
            $offer = Offer::eligible()->where('retailer_id', $retailer->id)->with(['retailer', 'product'])->first();
            if (! $offer) {
                $this->warn("{$retailer->name}: no eligible offer to test");

                continue;
            }
            $url = $builder->forOffer($offer, ClickContext::make('test', 'recipe_cta', 'ingredient_list', $offer->product->slug));
            try {
                $final = (string) (Http::timeout(15)->withUserAgent('GrabDrinksLinkCheck/1.0')->get($url)->effectiveUri() ?? $url);
            } catch (\Throwable $e) {
                $this->error("{$retailer->name}: request failed ({$e->getMessage()})");
                $ok = false;

                continue;
            }
            $kept = array_intersect(['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'], array_keys(QueryString::parse($final)));
            $pass = count($kept) === 5;
            $ok = $ok && $pass;
            $this->line(($pass ? '<info>PASS</info> ' : '<error>FAIL</error> ')."{$retailer->name}: ".count($kept)."/5 UTM tags kept\n  {$final}");
        }

        return $ok ? self::SUCCESS : self::FAILURE;
    }
}
