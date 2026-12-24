<?php

namespace Tests\Unit;

use App\Enums\DealStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class DealStatusTest extends TestCase
{
    /**
     * Переходы из раздела 6 ТЗ.
     *
     * @return array<string, array{DealStatus, DealStatus, bool}>
     */
    public static function transitions(): array
    {
        return [
            'новая → обсуждение' => [DealStatus::New, DealStatus::Discussion, true],
            'новая → отменена' => [DealStatus::New, DealStatus::Cancelled, true],
            'новая → в работе' => [DealStatus::New, DealStatus::InProgress, false],
            'обсуждение → в работе' => [DealStatus::Discussion, DealStatus::InProgress, true],
            'обсуждение → завершена' => [DealStatus::Discussion, DealStatus::Completed, false],
            'в работе → завершена' => [DealStatus::InProgress, DealStatus::Completed, true],
            'в работе → отменена' => [DealStatus::InProgress, DealStatus::Cancelled, true],
            'завершена → отменена' => [DealStatus::Completed, DealStatus::Cancelled, false],
            'отменена → новая' => [DealStatus::Cancelled, DealStatus::New, false],
        ];
    }

    #[DataProvider('transitions')]
    public function test_transition_rules(DealStatus $from, DealStatus $to, bool $allowed): void
    {
        $this->assertSame($allowed, $from->canTransitionTo($to));
    }

    public function test_completed_and_cancelled_are_final(): void
    {
        $this->assertTrue(DealStatus::Completed->isFinal());
        $this->assertTrue(DealStatus::Cancelled->isFinal());
        $this->assertFalse(DealStatus::New->isFinal());
    }
}
