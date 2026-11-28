<?php

namespace App\Services\Offers;

use App\Models\Offer;
use Illuminate\Support\Facades\Http;
use Throwable;

class OfferChecker
{
    public function check(Offer $offer): Offer
    {
        $offer->loadMissing('retailer');
        try {
            $response = Http::timeout(10)->withUserAgent('GrabDrinksLinkCheck/1.0')->get($offer->url);
            $status = $response->status();
            $finalPath = (string) parse_url((string) ($response->effectiveUri() ?? $offer->url), PHP_URL_PATH);
            $origPath = (string) parse_url($offer->url, PHP_URL_PATH);
            $broken = $status >= 400 || (in_array($finalPath, ['', '/'], true) && ! in_array($origPath, ['', '/'], true));

            $updates = ['last_status_code' => $status, 'last_checked_at' => now(), 'is_broken' => $broken];

            if (! $broken && config('grabdrinks.offers.shopify_sync') && $offer->retailer?->platform === 'shopify' && $offer->shopify_variant_id) {
                $js = Http::timeout(10)->get(rtrim($offer->url, '/').'.js');
                $variant = collect($js->json('variants', []))->firstWhere('id', (int) $offer->shopify_variant_id);
                if ($variant) {
                    $updates['in_stock'] = (bool) ($variant['available'] ?? false);
                    $updates['price_idr'] = (int) round(($variant['price'] ?? 0) / 100);
                }
            }
            $offer->update($updates);
        } catch (Throwable $e) {
            $offer->update(['last_status_code' => null, 'last_checked_at' => now(), 'is_broken' => true]);
        }

        return $offer;
    }
}
