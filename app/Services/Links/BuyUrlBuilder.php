<?php

namespace App\Services\Links;

use App\Enums\LinkType;
use App\Models\Offer;
use App\Models\Retailer;
use App\Support\QueryString;
use Illuminate\Support\Str;

class BuyUrlBuilder
{
    /** @return array<string,string> always all five utm_* keys */
    public function utmFor(Retailer $r, ClickContext $c): array
    {
        return [
            'utm_source' => $r->utm_source_override ?: config('grabdrinks.utm.source'),
            'utm_medium' => $c->medium,
            'utm_campaign' => $c->campaign,
            'utm_content' => $c->content,
            'utm_term' => $c->term ?? 'unknown',
        ];
    }

    public function forOffer(Offer $o, ClickContext $c): string
    {
        $r = $o->retailer;
        $utm = $this->utmFor($r, $c);
        $extra = $this->extraParams($r);

        if ($r->link_type !== LinkType::Affiliate) {
            return QueryString::merge($o->url, $extra + $utm);
        }

        // e.g. "negroni-ingredient_list": campaign is slugged, content comes from a fixed list
        $subid = Str::limit($c->campaign.'-'.$c->content, 64, '');
        $inner = $r->affiliate_keeps_utm ? QueryString::merge($o->url, $utm) : $o->url;
        $template = (string) $r->affiliate_url_template;

        $usedTemplate = false;
        if ($o->affiliate_url) {
            $base = $r->affiliate_keeps_utm ? QueryString::merge($o->affiliate_url, $utm) : $o->affiliate_url;
        } elseif ($template !== '') {
            $base = strtr($template, ['{url}' => rawurlencode($inner), '{subid}' => rawurlencode($subid)]);
            $usedTemplate = true;
        } else {
            $base = $inner;
        }

        if ($r->affiliate_subid_param && ! ($usedTemplate && str_contains($template, '{subid}'))) {
            $base = QueryString::merge($base, [$r->affiliate_subid_param => $subid]);
        }

        return $extra ? QueryString::merge($base, $extra) : $base;
    }

    /** @param array<string,int> $items variantId => qty */
    public function forCart(Retailer $r, array $items, ClickContext $c): string
    {
        $base = rtrim($r->cart_base_url ?: 'https://'.$r->base_domain, '/');
        $path = implode(',', array_map(fn ($v, $q) => $v.':'.$q, array_keys($items), $items));

        return QueryString::merge($base.'/cart/'.$path, $this->extraParams($r) + $this->utmFor($r, $c));
    }

    private function extraParams(Retailer $r): array
    {
        return collect($r->extra_params ?? [])
            ->reject(fn ($v, $k) => str_starts_with(strtolower((string) $k), 'utm_'))
            ->all();
    }
}
