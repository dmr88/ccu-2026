<?php

namespace App\Enums;

/**
 * Период топа кейсов (раздел 7.2 ТЗ).
 */
enum TopPeriod: string
{
    case Week = 'week';
    case Month = 'month';

    public function days(): int
    {
        return match ($this) {
            self::Week => 7,
            self::Month => 30,
        };
    }

    public function label(): string
    {
        return __('enums.top_period.'.$this->value);
    }
}
