<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum NoticeState: string implements HasColor, HasLabel
{
    case Open = 'open';
    case Busy = 'busy';
    case Full = 'full';
    case Closed = 'closed';

    public function getLabel(): string
    {
        return __('site.notice.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Open => 'success',
            self::Busy => 'warning',
            self::Full, self::Closed => 'danger',
        };
    }
}
