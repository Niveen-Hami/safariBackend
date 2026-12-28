<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum Difficulty: string implements HasLabel
{
    case Easy = 'easy';
    case Moderate = 'moderate';
    case Hard = 'hard';

    public function getLabel(): string
    {
        return __('site.difficulty.'.$this->value);
    }
}
