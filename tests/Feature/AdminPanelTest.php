<?php

namespace Tests\Feature;

use App\Filament\Resources\Offers\Pages\ListOffers;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\RelationManagers\OffersRelationManager;
use App\Filament\Resources\Recipes\Pages\CreateRecipe;
use App\Models\Ingredient;
use App\Models\Offer;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\User;
use Livewire\Livewire;
use Tests\SeededTestCase;

/** AC-10: editors can manage recipes, products and offers without a developer. */
class AdminPanelTest extends SeededTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::where('email', 'admin@grabdrinks.test')->first());
    }

    public function test_every_admin_page_loads(): void
    {
        $recipe = Recipe::where('slug', 'negroni')->first();
        $pages = ['/admin', '/admin/recipes', '/admin/recipes/create', "/admin/recipes/{$recipe->slug}/edit",
            '/admin/ingredients', '/admin/ingredients/'.Ingredient::first()->id.'/edit',
            '/admin/products', '/admin/products/'.Product::first()->id.'/edit',
            '/admin/offers', '/admin/offers/create', '/admin/offers/'.Offer::first()->id.'/edit',
            '/admin/retailers', '/admin/spirits', '/admin/occasions', '/admin/articles',
            '/admin/clicks', '/admin/click-monthlies'];
        foreach ($pages as $page) {
            $this->assertSame(200, $this->get($page)->status(), $page);
        }
        $this->get('/admin/offers?filters[needs_attention][isActive]=1')->assertOk();
    }

    public function test_toggle_stock_on_offers_list(): void
    {
        $offer = $this->offer('campari');
        Livewire::test(ListOffers::class)->call('updateTableColumnState', 'in_stock', (string) $offer->id, false);
        $this->assertFalse($offer->fresh()->in_stock);
    }

    public function test_add_offer_from_product_page(): void
    {
        $product = Product::where('slug', 'campari')->first();
        $retailer = $this->secondStore();
        Livewire::test(OffersRelationManager::class, ['ownerRecord' => $product, 'pageClass' => EditProduct::class])
            ->callTableAction('create', data: ['retailer_id' => $retailer->id, 'url' => 'https://islandcellar.example/p/campari?utm_source=x', 'price_idr' => 800000, 'in_stock' => true, 'is_active' => true, 'priority' => 50])
            ->assertHasNoTableActionErrors();
        $offer = Offer::where('retailer_id', $retailer->id)->firstOrFail();
        $this->assertSame('campari-islandcellar', $offer->slug);
        $this->assertSame('https://islandcellar.example/p/campari', $offer->url);
    }

    public function test_create_recipe_with_lines(): void
    {
        $gin = Ingredient::where('slug', 'london-dry-gin')->first();
        $tonic = Ingredient::where('slug', 'tonic-water')->first();
        Livewire::test(CreateRecipe::class)
            ->fillForm([
                'title' => 'Test Highball', 'slug' => 'test-highball', 'description' => 'A test.', 'difficulty' => 'easy',
                'prep_minutes' => 2, 'servings' => 1, 'status' => 'published', 'published_at' => now()->subMinute(),
                'steps' => [['text' => 'Pour gin.'], ['text' => 'Top with tonic.']],
                'lines' => [
                    ['ingredient_id' => $gin->id, 'amount' => 50, 'unit' => 'ml', 'cart_qty' => 1],
                    ['ingredient_id' => $tonic->id, 'amount' => 150, 'unit' => 'ml', 'cart_qty' => 1],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();
        $recipe = Recipe::where('slug', 'test-highball')->firstOrFail();
        $this->assertSame([$gin->id, $tonic->id], $recipe->lines->pluck('ingredient_id')->all());
        $this->assertSame(['Pour gin.', 'Top with tonic.'], $recipe->steps);
        $this->get('/recipes/test-highball')->assertOk()->assertSee('/go/gordon-premium-dry-gin-godrinks', false);
    }

    public function test_non_admin_cannot_open_panel(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => false]));
        $this->get('/admin')->assertForbidden();
    }
}
