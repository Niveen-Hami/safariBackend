<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum BusinessGroup: string implements HasLabel
{
    case Eat = 'eat';
    case Stay = 'stay';
    case Play = 'play';
    case Service = 'service';

    public function getLabel(): string
    {
        return __('site.business.groups.'.$this->value);
    }

    /** The matching type on schema.org. */
    public function schemaType(): string
    {
        return match ($this) {
            self::Eat => 'FoodEstablishment',
            self::Stay => 'LodgingBusiness',
            self::Play => 'EntertainmentBusiness',
            self::Service => 'LocalBusiness',
        };
    }
}
