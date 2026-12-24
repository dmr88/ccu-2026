<?php

namespace App\Enums;

/**
 * Статус модерации отзывов (REVIEW-02) и комментариев блога (BLOG-03).
 */
enum ModerationStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return __('enums.moderation_status.'.$this->value);
    }
}
