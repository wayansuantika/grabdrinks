<?php

namespace App\Services\Clicks;

use App\Enums\ClickOutcome;
use App\Models\Click;
use App\Models\Offer;
use App\Models\Recipe;
use App\Services\Links\ClickContext;
use Illuminate\Http\Request;
use Throwable;

class ClickLogger
{
    public function shouldSkip(Request $r): bool
    {
        if (! $r->isMethod('GET')) {
            return true;
        }
        $ua = (string) $r->userAgent();
        if ($ua === '' || preg_match(config('grabdrinks.bots'), $ua)) {
            return true;
        }
        $purpose = strtolower($r->header('Purpose', '').' '.$r->header('Sec-Purpose', ''));

        return str_contains($purpose, 'prefetch') || strtolower((string) $r->header('X-Moz')) === 'prefetch';
    }

    public function log(
        ClickOutcome $outcome,
        ClickContext $ctx,
        Request $r,
        ?Offer $offer = null,
        ?Offer $requested = null,
        ?string $destination = null,
        ?int $retailerId = null,
        int $itemCount = 1,
        ?int $recipeId = null,
    ): void {
        try {
            $referer = (string) $r->headers->get('referer');
            $refPath = null;
            if ($referer !== '' && parse_url($referer, PHP_URL_HOST) === $r->getHost()) {
                $refPath = substr((string) parse_url($referer, PHP_URL_PATH), 0, 255) ?: null;
            }

            Click::create([
                'clicked_at' => now(),
                'outcome' => $outcome,
                'offer_id' => $offer?->id,
                'requested_offer_id' => $requested?->id,
                'retailer_id' => $offer?->retailer_id ?? $retailerId,
                'product_id' => $offer?->product_id ?? $requested?->product_id,
                'recipe_id' => $recipeId ?? Recipe::where('slug', $ctx->campaign)->value('id'),
                'campaign' => $ctx->campaign,
                'placement' => $ctx->content,
                'medium' => $ctx->medium,
                'link_type' => $outcome === ClickOutcome::Cart ? 'cart' : $offer?->retailer?->link_type?->value,
                'item_count' => $itemCount,
                'country' => RequestGeo::country($r),
                'device' => DeviceDetector::detect($r)->value,
                'referer_path' => $refPath,
                'ip_hash' => $r->ip() ? hash('sha256', $r->ip().'|'.config('app.key').'|'.now()->toDateString()) : null,
                'destination_url' => $destination,
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
