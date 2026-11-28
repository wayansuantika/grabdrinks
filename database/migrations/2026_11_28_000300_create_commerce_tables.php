<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retailers', function (Blueprint $t) {
            $t->id();
            $t->string('name', 80);
            $t->string('slug', 40)->unique();
            $t->string('logo')->nullable();
            $t->string('base_domain', 120);
            $t->string('platform', 16)->default('generic');
            $t->string('link_type', 16)->default('direct');
            $t->string('utm_source_override', 40)->nullable();
            $t->json('extra_params')->nullable();
            $t->string('affiliate_url_template', 500)->nullable();
            $t->string('affiliate_subid_param', 40)->nullable();
            $t->boolean('affiliate_keeps_utm')->default(false);
            $t->boolean('supports_cart_permalink')->default(false);
            $t->string('cart_base_url', 200)->nullable();
            $t->unsignedSmallInteger('priority')->default(100);
            $t->char('country', 2)->default('ID');
            $t->boolean('is_active')->default(true)->index();
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('offers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('retailer_id')->constrained()->cascadeOnDelete();
            $t->string('slug', 200)->unique();
            $t->string('url', 1000);
            $t->string('affiliate_url', 1000)->nullable();
            $t->string('shopify_variant_id', 32)->nullable();
            $t->unsignedInteger('price_idr')->nullable();
            $t->boolean('in_stock')->default(true)->index();
            $t->boolean('is_active')->default(true);
            $t->boolean('is_broken')->default(false)->index();
            $t->unsignedSmallInteger('last_status_code')->nullable();
            $t->timestamp('last_checked_at')->nullable();
            $t->unsignedSmallInteger('priority')->default(100);
            $t->softDeletes();
            $t->timestamps();
            $t->index(['product_id', 'is_active', 'in_stock']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
        Schema::dropIfExists('retailers');
    }
};
