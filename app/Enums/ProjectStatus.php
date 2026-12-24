<?php

namespace App\Enums;

/**
 * Статусы кейса (PROJECT-03): черновик → на модерации → опубликован / отклонён.
 */
enum ProjectStatus: string
{
    case Draft = 'draft';
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return __('enums.project_status.'.$this->value);
    }
}
