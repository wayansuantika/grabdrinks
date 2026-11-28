<?php

namespace Database\Seeders;

use App\Enums\ArticleType;
use App\Enums\RecipeStatus;
use App\Models\Article;
use App\Models\Ingredient;
use App\Models\Occasion;
use App\Models\Offer;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\Retailer;
use App\Models\Spirit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GrabDrinksSeeder extends Seeder
{
    public function run(): void
    {
        $spirits = $this->spirits();
        $retailer = $this->retailer();
        $products = $this->catalog($retailer);
        $this->featuredBottles($spirits, $products);
        $occasions = $this->occasions();
        $recipes = $this->recipes($spirits, $occasions, $products);
        $this->bundles($recipes);
        $this->articles($recipes, $products);
        $this->admin();
    }

    private function spirits(): array
    {
        $rows = [
            ['gin', 'Gin', 'Juniper, citrus and botanicals. From the Negroni to the perfect G and T, plus gins distilled right here in Bali.'],
            ['vodka', 'Vodka', 'Clean and neutral, so it lets the mixer shine. Mules, espresso martinis and easy highballs.'],
            ['rum', 'Rum', 'Light rum for mojitos, dark and spiced rum for stormy ginger highballs.'],
            ['tequila', 'Tequila', 'Bright, peppery agave. Margaritas and easy tequila highballs for party nights.'],
            ['whisky', 'Whisky', 'Stirred classics and long, easy highballs.'],
            ['arak', 'Arak', 'Bali\'s own spirit. Only ever use bottled, licensed arak from a trusted store.'],
            ['wine', 'Wine', 'Spritzes, sangria and aperitivo drinks built on wine.'],
            ['beer', 'Beer', 'Shandies and beer mixes for long, hot afternoons.'],
        ];
        $out = [];
        foreach ($rows as $i => [$slug, $name, $intro]) {
            $out[$slug] = Spirit::updateOrCreate(['slug' => $slug], ['name' => $name, 'intro' => $intro, 'sort' => $i]);
        }

        return $out;
    }

    private function retailer(): Retailer
    {
        return Retailer::updateOrCreate(['slug' => 'godrinks'], [
            'name' => 'Go Drinks',
            'base_domain' => 'godrinks.com',
            'platform' => 'shopify',
            'link_type' => 'direct',
            'supports_cart_permalink' => true,
            'cart_base_url' => 'https://godrinks.com',
            'priority' => 1,
            'country' => 'ID',
            'is_active' => true,
            'notes' => 'Primary store (Shopify). Prices and variant IDs imported from the live store on 2026-11-28.',
        ]);
    }

    /** @return array<string, Product> keyed by Shopify handle */
    private function catalog(Retailer $retailer): array
    {
        $shop = collect(json_decode(file_get_contents(database_path('data/godrinks_products.json')), true))->keyBy('handle');
        $products = [];

        foreach (require __DIR__.'/data/catalog.php' as $row) {
            $ingredient = Ingredient::updateOrCreate(['slug' => $row['slug']], [
                'name' => $row['name'],
                'type' => $row['type'],
                'is_buyable' => $row['buyable'] ?? true,
                'description' => $row['description'] ?? null,
            ]);

            foreach ($row['products'] ?? [] as $i => $handle) {
                $p = $shop->get($handle) ?? throw new \RuntimeException("Unknown Go Drinks handle $handle");
                $brand = Str::before($p['name'], ' ');
                $product = Product::updateOrCreate(['slug' => $handle], [
                    'ingredient_id' => $ingredient->id,
                    'name' => $p['name'],
                    'brand' => $brand,
                    'size_ml' => $p['size_ml'],
                    'abv' => $p['abv'],
                    'is_alcoholic' => ($p['abv'] ?? 0) > 0,
                    'image' => $p['image'],
                    'is_active' => true,
                ]);
                Offer::withTrashed()->updateOrCreate(
                    ['product_id' => $product->id, 'retailer_id' => $retailer->id],
                    [
                        'url' => 'https://godrinks.com/products/'.$handle,
                        'shopify_variant_id' => (string) $p['variant_id'],
                        'price_idr' => $p['price_idr'],
                        'in_stock' => true,
                        'is_active' => true,
                        'priority' => 1,
                        'deleted_at' => null,
                    ],
                );
                if ($i === 0) {
                    $ingredient->update(['default_product_id' => $product->id]);
                }
                $products[$handle] = $product;
            }
        }

        $subs = [['london-dry-gin', 'pink-gin'], ['ginger-beer', 'ginger-ale'], ['simple-syrup', 'honey'], ['white-rum', 'spiced-rum'], ['blanco-tequila', 'reposado-tequila']];
        foreach ($subs as [$a, $b]) {
            $ia = Ingredient::where('slug', $a)->first();
            $ib = Ingredient::where('slug', $b)->first();
            $ia->substitutes()->syncWithoutDetaching([$ib->id]);
            $ib->substitutes()->syncWithoutDetaching([$ia->id]);
        }

        return $products;
    }

    private function featuredBottles(array $spirits, array $products): void
    {
        $map = ['gin' => 'east-indies-bali-pomelo-pink-gin', 'vodka' => 'smirnoff-vodka-red', 'rum' => 'bacardi-carta-blanca', 'tequila' => 'la-pina-bianco',
            'whisky' => 'red-royal-whiskey', 'arak' => 'arak-nahabali-ganesha', 'wine' => 'aperol-aperitivo', 'beer' => 'bintang-beer-320ml-6-pack'];
        foreach ($map as $spirit => $handle) {
            $spirits[$spirit]->update(['featured_product_id' => $products[$handle]->id]);
        }
    }

    private function occasions(): array
    {
        $rows = [
            ['sunset', 'Sunset', 'Golden-hour drinks that take two minutes, so you do not miss the sky.'],
            ['villa-party', 'Villa party', 'Crowd-pleasers, easy highballs and big-batch jugs for groups.'],
            ['brunch', 'Brunch', 'Light, bright and low in alcohol, plus great mocktails.'],
            ['date-night', 'Date night', 'Stirred classics and silky shaken drinks worth dressing up for.'],
        ];
        $out = [];
        foreach ($rows as $i => [$slug, $name, $intro]) {
            $out[$slug] = Occasion::updateOrCreate(['slug' => $slug], ['name' => $name, 'intro' => $intro, 'sort' => $i]);
        }

        return $out;
    }

    private function recipes(array $spirits, array $occasions, array $products): array
    {
        $data = require __DIR__.'/data/recipes.php';
        $ingredients = Ingredient::all()->keyBy('slug');
        $out = [];
        $published = now()->subDays(count($data) + 1);

        foreach ($data as $i => $r) {
            $recipe = Recipe::updateOrCreate(['slug' => $r['slug']], [
                'title' => $r['title'],
                'seo_hook' => $r['seo_hook'] ?? null,
                'description' => $r['description'],
                'intro' => $r['intro'] ?? null,
                'color' => $r['color'] ?? null,
                'hero_alt' => $r['title'].' cocktail',
                'spirit_id' => isset($r['spirit']) ? $spirits[$r['spirit']]->id : null,
                'is_mocktail' => $r['mocktail'] ?? false,
                'difficulty' => $r['difficulty'],
                'method' => $r['method'],
                'prep_minutes' => $r['prep'],
                'servings' => $r['servings'],
                'glass' => $r['glass'],
                'garnish' => $r['garnish'] ?? null,
                'steps' => $r['steps'],
                'tips' => $r['tips'] ?? [],
                'variations' => [],
                'faq' => $r['faq'] ?? [],
                'status' => RecipeStatus::Published,
                'published_at' => $published->copy()->addDays($i),
            ]);
            $recipe->lines()->delete();
            foreach ($r['lines'] as $sort => $line) {
                [$slug, $amount, $unit] = $line;
                $o = $line[3] ?? [];
                $recipe->lines()->create([
                    'ingredient_id' => $ingredients[$slug]->id ?? throw new \RuntimeException("Unknown ingredient $slug"),
                    'product_id' => isset($o['product']) ? $products[$o['product']]->id : null,
                    'amount' => $amount,
                    'unit' => $unit,
                    'amount_text' => $o['text'] ?? null,
                    'note' => $o['note'] ?? null,
                    'is_optional' => $o['optional'] ?? false,
                    'cart_qty' => $o['qty'] ?? 1,
                    'sort' => $sort,
                ]);
            }
            $recipe->occasions()->sync(collect($r['occasions'] ?? [])->map(fn ($s) => $occasions[$s]->id));
            $out[$r['slug']] = $recipe;
        }

        foreach ($data as $r) {
            $recipe = $out[$r['slug']];
            $recipe->related()->sync(collect($r['related'] ?? [])->mapWithKeys(fn ($s, $i) => [$out[$s]->id => ['sort' => $i]]));
            $recipe->update(['variations' => collect($r['variations'] ?? [])->map(fn ($v) => [
                'name' => $v['name'], 'text' => $v['text'], 'recipe_id' => isset($v['recipe']) ? $out[$v['recipe']]->id : null,
            ])->all()]);
        }

        return $out;
    }

    private function bundles(array $recipes): void
    {
        Occasion::where('slug', 'villa-party')->update([
            'bundle_recipe_id' => $recipes['villa-party-sangria']->id,
            'bundle_title' => 'Villa party bundle',
            'bundle_blurb' => 'Everything for a jug of sangria that serves eight, in one Go Drinks cart.',
        ]);
        Occasion::where('slug', 'sunset')->update([
            'bundle_recipe_id' => $recipes['aperol-spritz']->id,
            'bundle_title' => 'Sunset spritz kit',
            'bundle_blurb' => 'Prosecco and Aperol for a round of spritzes, delivered.',
        ]);
    }

    private function articles(array $recipes, array $products): void
    {
        foreach (require __DIR__.'/data/articles.php' as $i => $a) {
            $body = collect($a['body'])->map(fn ($b) => match ($b[0]) {
                'markdown' => ['type' => 'markdown', 'data' => ['content' => $b[1]]],
                'callout' => ['type' => 'callout', 'data' => ['text' => $b[1]]],
                'recipe_card' => ['type' => 'recipe_card', 'data' => ['recipe_id' => $recipes[$b[1]]->id]],
                'product_card' => ['type' => 'product_card', 'data' => ['product_id' => $products[$b[1]]->id, 'headline' => $b[2] ?? null]],
            })->all();
            Article::updateOrCreate(['type' => $a['type'], 'slug' => $a['slug']], [
                'title' => $a['title'],
                'excerpt' => $a['excerpt'],
                'body' => $body,
                'status' => RecipeStatus::Published,
                'published_at' => now()->subDays(10 - $i),
            ]);
        }
    }

    private function admin(): void
    {
        if (app()->environment('local', 'testing')) {
            User::updateOrCreate(['email' => 'admin@grabdrinks.test'], [
                'name' => 'GrabDrinks Admin', 'password' => Hash::make('password'), 'is_admin' => true,
            ]);
        }
    }
}
