<?php

namespace App\Enums;

/**
 * Статусы жалобы (ADMIN-06).
 */
enum ComplaintStatus: string
{
    case New = 'new';
    case Resolved = 'resolved';

    public function label(): string
    {
        return __('enums.complaint_status.'.$this->value);
    }
}
