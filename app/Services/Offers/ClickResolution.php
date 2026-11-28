<?php

namespace App\Services\Offers;

use App\Enums\ClickOutcome;
use App\Models\Offer;

final readonly class ClickResolution
{
    public function __construct(
        public ClickOutcome $outcome,
        public ?Offer $offer,
        public ?Offer $requested,
        public ?string $internalUrl,
    ) {}
}
