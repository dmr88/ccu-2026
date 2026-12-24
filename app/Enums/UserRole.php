<?php

namespace App\Enums;

enum UserRole: string
{
    case Customer = 'customer';
    case Designer = 'designer';
    case Admin = 'admin';

    public function label(): string
    {
        return __('enums.user_role.'.$this->value);
    }

    /**
     * Роли, которые пользователь может выбрать при регистрации (AUTH-01).
     * Администратор назначается только сидером или консольной командой.
     *
     * @return list<self>
     */
    public static function registrable(): array
    {
        return [self::Customer, self::Designer];
    }
}
