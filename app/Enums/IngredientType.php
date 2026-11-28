<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum IngredientType: string implements HasLabel
{
    case Spirit = 'spirit';
    case Liqueur = 'liqueur';
    case Wine = 'wine';
    case Beer = 'beer';
    case Bitters = 'bitters';
    case Mixer = 'mixer';
    case Syrup = 'syrup';
    case Fresh = 'fresh';
    case Garnish = 'garnish';
    case Tool = 'tool';
    case Glass = 'glass';
    case Other = 'other';

    public function getLabel(): string
    {
        return ucfirst($this->value);
    }
}
