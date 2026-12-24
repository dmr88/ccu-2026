<?php

namespace App\Enums;

/**
 * Пометка изображения кейса (PROJECT-02).
 */
enum ProjectImageKind: string
{
    case Main = 'main';
    case Before = 'before';
    case After = 'after';

    public function label(): string
    {
        return __('enums.project_image_kind.'.$this->value);
    }
}
