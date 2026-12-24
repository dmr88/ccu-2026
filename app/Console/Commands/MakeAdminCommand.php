<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;

/**
 * Выдаёт пользователю роль администратора (раздел 3 ТЗ).
 */
class MakeAdminCommand extends Command
{
    protected $signature = 'user:make-admin {email : Email существующего пользователя}';

    protected $description = 'Выдать пользователю роль администратора';

    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));

        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            $this->error("Пользователь с email «{$email}» не найден.");

            return self::FAILURE;
        }

        if ($user->isAdmin()) {
            $this->info("Пользователь «{$email}» уже является администратором.");

            return self::SUCCESS;
        }

        $user->forceFill([
            'role' => UserRole::Admin,
        ])->save();

        $this->info("Пользователю «{$email}» назначена роль администратора.");

        return self::SUCCESS;
    }
}
