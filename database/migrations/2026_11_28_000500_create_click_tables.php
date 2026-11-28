<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clicks', function (Blueprint $t) {
            $t->id();
            $t->timestamp('clicked_at')->useCurrent()->index();
            $t->string('outcome', 16);
            $t->foreignId('offer_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedBigInteger('requested_offer_id')->nullable();
            $t->foreignId('retailer_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('recipe_id')->nullable()->constrained()->nullOnDelete();
            $t->string('campaign', 120)->nullable();
            $t->string('placement', 40)->nullable();
            $t->string('medium', 40)->nullable();
            $t->string('link_type', 16)->nullable();
            $t->unsignedTinyInteger('item_count')->default(1);
            $t->char('country', 2)->nullable();
            $t->string('device', 8)->nullable();
            $t->string('referer_path', 255)->nullable();
            $t->char('ip_hash', 64)->nullable();
            $t->text('destination_url')->nullable();
            $t->index(['retailer_id', 'clicked_at']);
            $t->index(['recipe_id', 'clicked_at']);
            $t->index(['offer_id', 'clicked_at']);
        });

        Schema::create('click_monthly', function (Blueprint $t) {
            $t->id();
            $t->date('month')->index();
            $t->unsignedBigInteger('retailer_id')->nullable();
            $t->unsignedBigInteger('recipe_id')->nullable();
            $t->string('campaign', 120)->nullable();
            $t->string('placement', 40)->nullable();
            $t->string('medium', 40)->nullable();
            $t->unsignedInteger('clicks')->default(0);
            $t->unsignedInteger('cart_clicks')->default(0);
            $t->unsignedInteger('fallbacks')->default(0);
            $t->timestamps();
            $t->index(['month', 'retailer_id']);
            $t->index(['month', 'recipe_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('click_monthly');
        Schema::dropIfExists('clicks');
    }
};
