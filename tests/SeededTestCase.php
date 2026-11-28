<?php

namespace Tests;

use App\Models\Offer;
use App\Models\Product;
use App\Models\Retailer;
use Database\Seeders\GrabDrinksSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

abstract class SeededTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(GrabDrinksSeeder::class);
        $this->withoutVite();
    }

    protected function offer(string $productSlug, string $retailer = 'godrinks'): Offer
    {
        return Offer::whereHas('product', fn ($q) => $q->where('slug', $productSlug))
            ->whereHas('retailer', fn ($q) => $q->where('slug', $retailer))->firstOrFail();
    }

    /** A second store, so fallbacks and "more stores" can be exercised. */
    protected function secondStore(array $attrs = []): Retailer
    {
        return Retailer::create(array_merge([
            'name' => 'Island Cellar', 'slug' => 'islandcellar', 'base_domain' => 'islandcellar.example',
            'link_type' => 'direct', 'priority' => 20, 'is_active' => true,
        ], $attrs));
    }

    protected function addOffer(string $productSlug, Retailer $r, array $attrs = []): Offer
    {
        $p = Product::where('slug', $productSlug)->firstOrFail();

        return Offer::create(array_merge([
            'product_id' => $p->id, 'retailer_id' => $r->id,
            'url' => 'https://'.$r->base_domain.'/p/'.$p->slug, 'price_idr' => 400000, 'priority' => 50,
        ], $attrs));
    }

    /** @return list<\DOMElement> */
    protected function anchors(string $html): array
    {
        $dom = new \DOMDocument;
        @$dom->loadHTML($html);

        return iterator_to_array($dom->getElementsByTagName('a'));
    }
}
