<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum LinkType: string implements HasLabel
{
    case Direct = 'direct';
    case Affiliate = 'affiliate';

    public function getLabel(): string
    {
        return ucfirst($this->value);
    }
}
