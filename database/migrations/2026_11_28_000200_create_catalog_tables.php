<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredients', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->string('slug', 120)->unique();
            $t->string('type', 16)->index();
            $t->boolean('is_buyable')->default(true);
            $t->unsignedBigInteger('default_product_id')->nullable()->index();
            $t->text('description')->nullable();
            $t->string('seo_title', 70)->nullable();
            $t->string('seo_description', 160)->nullable();
            $t->timestamps();
        });

        Schema::create('ingredient_substitutes', function (Blueprint $t) {
            $t->foreignId('ingredient_id')->constrained('ingredients')->cascadeOnDelete();
            $t->foreignId('substitute_id')->constrained('ingredients')->cascadeOnDelete();
            $t->primary(['ingredient_id', 'substitute_id']);
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ingredient_id')->constrained()->restrictOnDelete();
            $t->string('name', 160);
            $t->string('slug', 160)->unique();
            $t->string('brand', 80)->nullable();
            $t->unsignedSmallInteger('size_ml')->nullable();
            $t->decimal('abv', 4, 1)->nullable();
            $t->boolean('is_alcoholic')->default(true)->index();
            $t->string('image')->nullable();
            $t->json('image_meta')->nullable();
            $t->text('description')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::table('ingredients', function (Blueprint $t) {
            $t->foreign('default_product_id')->references('id')->on('products')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ingredients', fn (Blueprint $t) => $t->dropForeign(['default_product_id']));
        Schema::dropIfExists('products');
        Schema::dropIfExists('ingredient_substitutes');
        Schema::dropIfExists('ingredients');
    }
};
