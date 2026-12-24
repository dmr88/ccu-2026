<?php

namespace App\Enums;

/**
 * Статусы задания на бирже (DEAL-08).
 */
enum TaskStatus: string
{
    case Open = 'open';
    case Assigned = 'assigned';
    case Closed = 'closed';

    public function label(): string
    {
        return __('enums.task_status.'.$this->value);
    }
}
