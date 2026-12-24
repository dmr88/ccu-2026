<?php

namespace App\Enums;

/**
 * Статусы сделки и допустимые переходы (раздел 6 ТЗ).
 * Кто именно выполняет переход, проверяется в политике сделки.
 */
enum DealStatus: string
{
    case New = 'new';
    case Discussion = 'discussion';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return __('enums.deal_status.'.$this->value);
    }

    /**
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::New => [self::Discussion, self::Cancelled],
            self::Discussion => [self::InProgress, self::Cancelled],
            self::InProgress => [self::Completed, self::Cancelled],
            self::Completed, self::Cancelled => [],
        };
    }

    public function canTransitionTo(self $status): bool
    {
        return in_array($status, $this->allowedTransitions(), true);
    }

    public function isFinal(): bool
    {
        return $this->allowedTransitions() === [];
    }
}
