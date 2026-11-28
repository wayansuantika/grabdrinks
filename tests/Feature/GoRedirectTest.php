<?php

namespace Tests\Feature;

use App\Enums\ClickOutcome;
use App\Models\Click;
use Tests\SeededTestCase;

/** AC-3, AC-4, AC-5, AC-9 (server side). */
class GoRedirectTest extends SeededTestCase
{
    private const UA = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 Safari/604.1';

    private function go(string $uri, array $headers = [])
    {
        return $this->withHeaders(array_merge(['User-Agent' => self::UA], $headers))->get($uri);
    }

    public function test_offer_redirect_is_302_tagged_and_logged(): void
    {
        $offer = $this->offer('campari');
        $res = $this->go("/go/{$offer->slug}?r=negroni&p=ingredient_list&m=recipe_cta", ['Accept-Language' => 'en-ID,en;q=0.9']);

        $res->assertStatus(302)->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertStringContainsString('utm_campaign=negroni', $res->headers->get('Location'));
        $click = Click::sole();
        $this->assertSame(ClickOutcome::Direct, $click->outcome);
        $this->assertSame($offer->id, $click->offer_id);
        $this->assertSame('negroni', $click->recipe?->slug);
        $this->assertSame('ingredient_list', $click->placement);
        $this->assertSame('ID', $click->country);
        $this->assertSame('mobile', $click->device);
        $this->assertSame(64, strlen($click->ip_hash));
    }

    public function test_twenty_clicks_write_twenty_rows(): void
    {
        $offer = $this->offer('campari');
        foreach (range(1, 20) as $i) {
            $this->go("/go/{$offer->slug}?r=negroni&p=sticky_bar");
        }
        $this->assertSame(20, Click::count());
    }

    public function test_bots_prefetch_and_head_are_not_logged(): void
    {
        $slug = $this->offer('campari')->slug;
        $this->go("/go/$slug", ['User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1)'])->assertStatus(302);
        $this->go("/go/$slug", ['User-Agent' => 'curl/8.0'])->assertStatus(302);
        $this->go("/go/$slug", ['User-Agent' => ''])->assertStatus(302);
        $this->go("/go/$slug", ['Sec-Purpose' => 'prefetch'])->assertStatus(302);
        $this->withHeaders(['User-Agent' => self::UA])->call('HEAD', "/go/$slug")->assertStatus(302);
        $this->assertSame(0, Click::count());
    }

    public function test_out_of_stock_falls_back_to_next_retailer_then_ingredient_page(): void
    {
        $gd = $this->offer('gordon-premium-dry-gin');
        $other = $this->addOffer('gordon-premium-dry-gin', $this->secondStore());
        $gd->update(['in_stock' => false]);

        $res = $this->go("/go/{$gd->slug}?r=negroni");
        $this->assertStringStartsWith('https://islandcellar.example/p/gordon-premium-dry-gin?', $res->headers->get('Location'));
        $click = Click::latest('id')->first();
        $this->assertSame(ClickOutcome::FallbackOffer, $click->outcome);
        $this->assertSame($gd->id, $click->requested_offer_id);
        $this->assertSame($other->id, $click->offer_id);

        $other->update(['is_broken' => true]);
        $this->go("/go/{$gd->slug}?r=negroni")->assertRedirect(route('ingredients.show', 'london-dry-gin'));
        $this->assertSame(ClickOutcome::FallbackPage, Click::latest('id')->first()->outcome);
    }

    public function test_deleted_offer_falls_back_and_unknown_goes_home(): void
    {
        $gd = $this->offer('campari');
        $gd->delete();
        $this->go("/go/{$gd->slug}")->assertRedirect(route('ingredients.show', 'campari'));
        $this->go('/go/does-not-exist')->assertRedirect(route('home'));
        $this->assertSame(ClickOutcome::NotFound, Click::latest('id')->first()->outcome);
    }

    public function test_cart_permalink_merges_items_and_skips_out_of_stock(): void
    {
        $res = $this->go('/go/cart/negroni?r=negroni&p=buy_all_button');
        $loc = $res->assertStatus(302)->headers->get('Location');
        $this->assertStringStartsWith('https://godrinks.com/cart/40291043868731:1,40485324030011:1,40485360402491:1?', $loc);
        $this->assertStringContainsString('utm_medium=buy_all', $loc);
        $this->assertSame(ClickOutcome::Cart, Click::sole()->outcome);
        $this->assertSame(3, Click::sole()->item_count);

        $this->offer('campari')->update(['in_stock' => false]);
        $loc = $this->go('/go/cart/negroni')->headers->get('Location');
        $this->assertStringContainsString('/cart/40291043868731:1,40485360402491:1?', $loc);
        $this->get('/recipes/negroni')->assertSee('2 of 3 items in one cart');
    }

    public function test_cart_with_no_matches_returns_to_recipe(): void
    {
        $this->go('/go/cart/virgin-mojito')->assertRedirect(route('recipes.show', 'virgin-mojito').'#ingredients');
        $this->assertSame(ClickOutcome::CartEmpty, Click::sole()->outcome);
    }

    public function test_robots_blocks_go(): void
    {
        $this->get('/robots.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Disallow: /go/')->assertSee('Sitemap: ');
    }

    public function test_array_params_do_not_crash(): void
    {
        $slug = $this->offer('campari')->slug;
        $this->go("/go/$slug?r[]=x&p[]=y&m[]=z")->assertStatus(302);
        $this->get('/search?q[]=x&spirit[]=y')->assertOk();
    }

    public function test_spoofed_country_header_is_ignored_without_trusted_proxy(): void
    {
        $this->go('/go/'.$this->offer('campari')->slug, ['CF-IPCountry' => 'US', 'Accept-Language' => 'en-AU']);
        $this->assertSame('AU', Click::sole()->country);
    }

    public function test_cart_with_unknown_retailer_is_logged(): void
    {
        $this->go('/go/cart/negroni?retailer=nope')->assertRedirect(route('recipes.show', 'negroni').'#ingredients');
        $this->assertSame(ClickOutcome::CartEmpty, Click::sole()->outcome);
    }
}
