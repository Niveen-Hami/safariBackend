<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PriceLevel: int implements HasLabel
{
    case Low = 1;
    case Middle = 2;
    case High = 3;

    public function getLabel(): string
    {
        return __('site.business.prices.'.$this->value);
    }
}
