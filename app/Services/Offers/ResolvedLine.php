<?php

namespace App\Services\Offers;

use App\Models\Offer;
use App\Models\Product;
use Illuminate\Support\Collection;

final readonly class ResolvedLine
{
    public function __construct(public Product $product, public Offer $best, public Collection $more) {}
}
