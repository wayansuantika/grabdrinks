<?php

namespace Tests\Feature;

use App\Services\Links\BuyUrlBuilder;
use App\Services\Links\ClickContext;
use App\Support\QueryString;
use Illuminate\Http\Request;
use Tests\SeededTestCase;

/** AC-2: tagged URL construction. */
class BuyUrlBuilderTest extends SeededTestCase
{
    public function test_direct_link_has_all_five_lowercase_utm_tags(): void
    {
        $offer = $this->offer('gordon-premium-dry-gin');
        $url = app(BuyUrlBuilder::class)->forOffer($offer, ClickContext::make('negroni', 'recipe_cta', 'ingredient_list', 'gordon-premium-dry-gin'));

        $this->assertSame('https://godrinks.com/products/gordon-premium-dry-gin?utm_source=grabdrinks&utm_medium=recipe_cta&utm_campaign=negroni&utm_content=ingredient_list&utm_term=gordon-premium-dry-gin', $url);
        $this->assertSame($url, strtolower($url));
    }

    public function test_stored_url_utm_is_stripped_and_extra_params_merged(): void
    {
        $offer = $this->offer('campari');
        $offer->update(['url' => 'https://godrinks.com/products/campari?variant=9&utm_source=old']);
        $this->assertStringNotContainsString('utm_source', $offer->fresh()->url);

        $offer->retailer->update(['extra_params' => ['ref' => 'gd', 'utm_medium' => 'evil'], 'utm_source_override' => 'partner']);
        $url = app(BuyUrlBuilder::class)->forOffer($offer->fresh(), ClickContext::make('negroni', 'recipe_cta', 'ingredient_list', 'campari'));
        $q = QueryString::parse($url);
        $this->assertSame('9', $q['variant']);
        $this->assertSame('gd', $q['ref']);
        $this->assertSame('partner', $q['utm_source']);
        $this->assertSame('recipe_cta', $q['utm_medium']);
        $this->assertSame(1, substr_count($url, 'utm_source='));
    }

    public function test_invalid_placement_and_medium_fall_back_to_defaults(): void
    {
        $ctx = ClickContext::fromRequest(Request::create('/go/x', 'GET', ['r' => 'Negroni Night!', 'p' => 'Hacked', 'm' => '<script>']), 'Gin');
        $this->assertSame('negroni-night', $ctx->campaign);
        $this->assertSame('ingredient_list', $ctx->content);
        $this->assertSame('recipe_cta', $ctx->medium);
        $this->assertSame('gin', $ctx->term);
    }

    public function test_affiliate_template_encodes_url_and_sets_subid(): void
    {
        $r = $this->secondStore(['link_type' => 'affiliate', 'affiliate_url_template' => 'https://aff.example/r?u={url}&sub={subid}']);
        $o = $this->addOffer('campari', $r);
        $url = app(BuyUrlBuilder::class)->forOffer($o->load('retailer'), ClickContext::make('negroni', 'recipe_cta', 'ingredient_list', 'campari'));

        $this->assertStringStartsWith('https://aff.example/r?u='.rawurlencode('https://islandcellar.example/p/campari'), $url);
        $this->assertStringContainsString('sub=negroni-ingredient_list', $url);
        $this->assertStringNotContainsString('utm_', rawurldecode($url));
    }

    public function test_cart_permalink(): void
    {
        $url = app(BuyUrlBuilder::class)->forCart($this->offer('campari')->retailer, ['111' => 2, '222' => 1], ClickContext::make('negroni', 'buy_all', 'buy_all_button', 'buy-all'));
        $this->assertSame('https://godrinks.com/cart/111:2,222:1?utm_source=grabdrinks&utm_medium=buy_all&utm_campaign=negroni&utm_content=buy_all_button&utm_term=buy-all', $url);
    }

    public function test_offer_deep_link_still_gets_subid(): void
    {
        $r = $this->secondStore(['link_type' => 'affiliate', 'affiliate_url_template' => 'https://aff.example/r?u={url}&sub={subid}', 'affiliate_subid_param' => 'sub']);
        $o = $this->addOffer('campari', $r, ['affiliate_url' => 'https://aff.example/deep/abc']);
        $url = app(BuyUrlBuilder::class)->forOffer($o->load('retailer'), ClickContext::make('negroni', 'recipe_cta', 'ingredient_list', 'campari'));
        $this->assertSame('https://aff.example/deep/abc?sub=negroni-ingredient_list', $url);
    }
}
