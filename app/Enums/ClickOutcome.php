<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ClickOutcome: string implements HasColor, HasLabel
{
    case Direct = 'direct';
    case FallbackOffer = 'fallback_offer';
    case FallbackPage = 'fallback_page';
    case NotFound = 'not_found';
    case Cart = 'cart';
    case CartEmpty = 'cart_empty';

    public function getLabel(): string
    {
        return str_replace('_', ' ', ucfirst($this->value));
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Direct, self::Cart => 'success',
            self::FallbackOffer => 'warning',
            default => 'danger',
        };
    }

    public function isFallback(): bool
    {
        return in_array($this, [self::FallbackOffer, self::FallbackPage], true);
    }
}
