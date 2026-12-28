<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ReportReason: string implements HasLabel
{
    case Wrong = 'wrong';
    case Closed = 'closed';
    case Offensive = 'offensive';
    case Other = 'other';

    public function getLabel(): string
    {
        return __('site.report.reasons.'.$this->value);
    }
}
