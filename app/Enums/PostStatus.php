<?php

namespace App\Enums;

/**
 * Статусы статьи блога (BLOG-02): статьи дизайнеров проходят модерацию.
 */
enum PostStatus: string
{
    case Draft = 'draft';
    case Pending = 'pending';
    case Published = 'published';
    case Rejected = 'rejected';

    public function label(): string
    {
        return __('enums.post_status.'.$this->value);
    }
}
