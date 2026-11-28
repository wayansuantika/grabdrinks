<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ArticleType: string implements HasLabel
{
    case Guide = 'guide';
    case Bar = 'bar';
    case Page = 'page';

    public function getLabel(): string
    {
        return match ($this) {
            self::Guide => 'Guide',
            self::Bar => 'Bar basics',
            self::Page => 'Page',
        };
    }
}
