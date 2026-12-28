<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum RoadType: string implements HasLabel
{
    case Paved = 'paved';
    case Gravel = 'gravel';
    case OffRoad = 'offroad';
    case Footpath = 'footpath';

    public function getLabel(): string
    {
        return __('site.road.'.$this->value);
    }
}
