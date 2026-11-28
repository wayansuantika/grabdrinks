<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spirits', function (Blueprint $t) {
            $t->id();
            $t->string('name', 60);
            $t->string('slug', 60)->unique();
            $t->text('intro')->nullable();
            $t->foreignId('featured_product_id')->nullable()->constrained('products')->nullOnDelete();
            $t->string('seo_title', 70)->nullable();
            $t->string('seo_description', 160)->nullable();
            $t->smallInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('recipes', function (Blueprint $t) {
            $t->id();
            $t->string('title', 120);
            $t->string('slug', 120)->unique();
            $t->string('seo_hook', 80)->nullable();
            $t->string('description', 300);
            $t->text('intro')->nullable();
            $t->string('hero_image')->nullable();
            $t->string('hero_alt', 160)->nullable();
            $t->json('hero_meta')->nullable();
            $t->string('color', 7)->nullable();
            $t->foreignId('spirit_id')->nullable()->constrained()->nullOnDelete();
            $t->boolean('is_mocktail')->default(false)->index();
            $t->string('difficulty', 8)->default('easy');
            $t->string('method', 16)->nullable();
            $t->unsignedSmallInteger('prep_minutes');
            $t->unsignedTinyInteger('servings')->default(1);
            $t->string('glass', 60)->nullable();
            $t->string('garnish', 200)->nullable();
            $t->json('steps');
            $t->json('tips')->nullable();
            $t->json('variations')->nullable();
            $t->json('faq')->nullable();
            $t->text('ingredients_text')->nullable();
            $t->string('seo_title', 70)->nullable();
            $t->string('seo_description', 160)->nullable();
            $t->string('status', 10)->default('draft');
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
            $t->index(['status', 'published_at']);
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            Schema::table('recipes', fn (Blueprint $t) => $t->fullText(['title', 'description', 'ingredients_text'], 'recipes_search_ft'));
        }

        Schema::create('recipe_ingredients', function (Blueprint $t) {
            $t->id();
            $t->foreignId('recipe_id')->constrained()->cascadeOnDelete();
            $t->foreignId('ingredient_id')->constrained()->restrictOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->decimal('amount', 8, 2)->nullable();
            $t->string('unit', 16)->nullable();
            $t->string('amount_text', 40)->nullable();
            $t->string('note', 120)->nullable();
            $t->boolean('is_optional')->default(false);
            $t->unsignedTinyInteger('cart_qty')->default(1);
            $t->unsignedSmallInteger('sort')->default(0);
            $t->timestamps();
            $t->index(['recipe_id', 'sort']);
        });

        Schema::create('recipe_related', function (Blueprint $t) {
            $t->foreignId('recipe_id')->constrained()->cascadeOnDelete();
            $t->foreignId('related_recipe_id')->constrained('recipes')->cascadeOnDelete();
            $t->smallInteger('sort')->default(0);
            $t->primary(['recipe_id', 'related_recipe_id']);
        });

        Schema::create('occasions', function (Blueprint $t) {
            $t->id();
            $t->string('name', 60);
            $t->string('slug', 60)->unique();
            $t->text('intro')->nullable();
            $t->foreignId('bundle_recipe_id')->nullable()->constrained('recipes')->nullOnDelete();
            $t->string('bundle_title', 80)->nullable();
            $t->string('bundle_blurb', 200)->nullable();
            $t->string('seo_title', 70)->nullable();
            $t->string('seo_description', 160)->nullable();
            $t->smallInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('occasion_recipe', function (Blueprint $t) {
            $t->foreignId('occasion_id')->constrained()->cascadeOnDelete();
            $t->foreignId('recipe_id')->constrained()->cascadeOnDelete()->index();
            $t->primary(['occasion_id', 'recipe_id']);
        });

        Schema::create('articles', function (Blueprint $t) {
            $t->id();
            $t->string('type', 8)->index();
            $t->string('title', 140);
            $t->string('slug', 120);
            $t->string('excerpt', 300)->nullable();
            $t->string('hero_image')->nullable();
            $t->string('hero_alt', 160)->nullable();
            $t->json('hero_meta')->nullable();
            $t->json('body')->nullable();
            $t->string('seo_title', 70)->nullable();
            $t->string('seo_description', 160)->nullable();
            $t->string('status', 10)->default('draft');
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
            $t->unique(['type', 'slug']);
        });
    }

    public function down(): void
    {
        foreach (['articles', 'occasion_recipe', 'occasions', 'recipe_related', 'recipe_ingredients', 'recipes', 'spirits'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
