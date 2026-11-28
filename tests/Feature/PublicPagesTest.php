<?php

namespace Tests\Feature;

use App\Models\Offer;
use App\Models\Recipe;
use Illuminate\Support\Facades\Artisan;
use Tests\SeededTestCase;

/** AC-1, AC-6, AC-7, AC-8, AC-9 (markup). */
class PublicPagesTest extends SeededTestCase
{
    public function test_every_buy_anchor_on_every_public_page_is_sponsored_and_new_tab(): void
    {
        $pages = ['/', '/cocktails/gin', '/occasions/villa-party', '/ingredients/london-dry-gin', '/mocktails', '/guides/bali-sunset-cocktails'];
        foreach (Recipe::published()->pluck('slug') as $slug) {
            $pages[] = "/recipes/$slug";
        }
        $count = 0;
        foreach ($pages as $page) {
            $html = $this->get($page)->assertOk()->getContent();
            foreach ($this->anchors($html) as $a) {
                if (str_contains($a->getAttribute('href'), '/go/')) {
                    $count++;
                    $this->assertSame('sponsored nofollow noopener', $a->getAttribute('rel'), "$page ".$a->getAttribute('href'));
                    $this->assertSame('_blank', $a->getAttribute('target'));
                    $this->assertContains($a->getAttribute('data-ga-event'), ['buy_click', 'buy_all_click']);
                    $ga = json_decode($a->getAttribute('data-ga'), true);
                    $this->assertIsArray($ga);
                    if ($a->getAttribute('data-ga-event') === 'buy_click') {
                        $this->assertEqualsCanonicalizing(['retailer', 'product', 'ingredient', 'recipe', 'placement', 'price_idr', 'link_type'], array_keys($ga));
                    } else {
                        $this->assertArrayHasKey('item_count', $ga);
                    }
                }
            }
        }
        $this->assertGreaterThan(50, $count);
    }

    public function test_buyable_lines_get_chips_and_fresh_lines_do_not(): void
    {
        $html = $this->get('/recipes/mojito')->getContent();
        $this->assertStringContainsString('/go/bacardi-carta-blanca-godrinks', $html);
        $this->assertStringNotContainsString('fresh-mint', implode(' ', array_map(fn ($a) => $a->getAttribute('href'), $this->anchors($html))));
    }

    public function test_product_without_offer_shows_no_chip_and_audit_fails(): void
    {
        $this->assertSame(1, Artisan::call('grabdrinks:audit-chips')); // seed has known stock gaps (soda water etc.)
        Offer::whereHas('product', fn ($q) => $q->where('slug', 'campari'))->delete();
        $this->assertStringNotContainsString('/go/campari-godrinks', $this->get('/recipes/negroni')->getContent());
    }

    public function test_recipe_json_ld(): void
    {
        $html = $this->get('/recipes/negroni')->getContent();
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $blocks = collect($m[1])->map(fn ($j) => json_decode($j, true, flags: JSON_THROW_ON_ERROR))->keyBy('@type');

        $recipe = $blocks['Recipe'];
        $this->assertSame('Negroni', $recipe['name']);
        $this->assertNotEmpty($recipe['image']);
        $this->assertSame('PT2M', $recipe['prepTime']);
        $this->assertSame('1 serving', $recipe['recipeYield']);
        $this->assertCount(Recipe::where('slug', 'negroni')->first()->lines()->count(), $recipe['recipeIngredient']);
        $this->assertSame('HowToStep', $recipe['recipeInstructions'][0]['@type']);
        $this->assertArrayHasKey('datePublished', $recipe);
        $this->assertCount(3, $blocks['BreadcrumbList']['itemListElement']);
        $this->assertArrayHasKey('FAQPage', $blocks->all());

        $this->assertStringNotContainsString('"FAQPage"', $this->get('/recipes/cuba-libre')->getContent());
    }

    public function test_compliance_markup(): void
    {
        foreach (['/', '/recipes/negroni', '/about', '/disclosure', '/privacy', '/responsible-drinking'] as $page) {
            $html = $this->get($page)->assertOk()->getContent();
            $this->assertStringContainsString('id="age-gate"', $html);
            $this->assertStringContainsString('cookie-banner', $html);
            $this->assertStringContainsString('21+', $html);
            $this->assertDoesNotMatchRegularExpression('/<script[^>]+googletagmanager/i', $html);
        }
        $html = $this->get('/recipes/negroni')->getContent();
        $this->assertLessThan(strpos($html, 'id="ingredients"') + 4000, strpos($html, 'We may earn from links'));
        $this->assertGreaterThan(strpos($html, 'id="ingredients"'), strpos($html, 'We may earn from links'));
    }

    public function test_performance_budget_proxies(): void
    {
        $html = $this->get('/recipes/negroni')->getContent();
        $this->assertLessThan(120 * 1024, strlen($html));
        preg_match_all('/<script[^>]+src="([^"]+)"/', $html, $m);
        foreach ($m[1] as $src) {
            $this->assertStringNotContainsString('http', preg_replace('#^'.preg_quote(url('/'), '#').'#', '', $src));
        }
    }

    public function test_drafts_are_hidden_and_sitemap_lists_published_only(): void
    {
        Recipe::where('slug', 'americano')->update(['status' => 'draft']);
        $this->get('/recipes/americano')->assertNotFound();
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringContainsString('/recipes/negroni', $xml);
        $this->assertStringNotContainsString('/recipes/americano', $xml);
    }

    public function test_search(): void
    {
        $this->get('/search?q=campari')->assertOk()->assertSee('Negroni')->assertSee('Americano')->assertDontSee('Mojito</a>', false);
        $this->get('/search?type=mocktail')->assertSee('Virgin Mojito')->assertDontSee('>Negroni<', false);
        $only = $this->get('/search?'.http_build_query(['have' => ['vodka', 'fresh-lime-juice', 'ginger-beer', 'ice'], 'match' => 'only']))->getContent();
        $this->assertStringContainsString('Moscow Mule', $only);
        $this->assertStringNotContainsString('Espresso Martini', $only);
    }

    public function test_page_cache_hits_and_is_flushed_by_offer_change(): void
    {
        config(['grabdrinks.page_cache.enabled' => true]);
        $this->get('/recipes/negroni')->assertHeader('X-Page-Cache', 'MISS');
        $this->get('/recipes/negroni')->assertHeader('X-Page-Cache', 'HIT');
        $this->offer('campari')->update(['in_stock' => false]);
        $res = $this->get('/recipes/negroni')->assertHeader('X-Page-Cache', 'MISS');
        $this->assertStringNotContainsString('/go/campari-godrinks', $res->getContent());
    }

    public function test_no_emoji_in_views_or_seed_content(): void
    {
        $files = array_merge(glob(resource_path('views/**/*.blade.php')), glob(resource_path('views/*.blade.php')), glob(database_path('seeders/data/*.php')));
        foreach ($files as $f) {
            $this->assertDoesNotMatchRegularExpression('/[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}\x{FE0F}]/u', file_get_contents($f), $f);
        }
    }
}
