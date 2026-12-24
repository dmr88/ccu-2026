<?php

namespace App\Services;

use App\Enums\ProjectStatus;
use App\Models\User;

/**
 * Расчёт заполненности профиля дизайнера (PROFILE-05 и S_profile из раздела 7.1 ТЗ).
 */
class ProfileCompletenessService
{
    public const MIN_BIO_LENGTH = 200;

    public const MIN_APPROVED_PROJECTS = 3;

    /**
     * Возвращает процент заполненности, выполненные пункты и подсказки, чего не хватает.
     *
     * @return array{percent: int, score: float, items: list<array{key: string, label: string, completed: bool, hint: string}>}
     */
    public function evaluate(User $user): array
    {
        $profile = $user->designerProfile;

        $hasAvatar = filled($user->avatar);
        $bioLength = mb_strlen(trim((string) ($profile?->bio ?? '')));
        $hasBio = $bioLength >= self::MIN_BIO_LENGTH;
        $hasCity = $user->city_id !== null;
        $services = is_array($profile?->services) ? $profile->services : [];
        $hasServices = collect($services)->contains(
            fn (mixed $service): bool => is_array($service)
                && filled($service['name'] ?? null)
                && isset($service['price_from'])
                && is_numeric($service['price_from'])
                && (int) $service['price_from'] > 0
        );
        $approvedCount = $user->projects()
            ->where('status', ProjectStatus::Approved)
            ->count();
        $hasProjects = $approvedCount >= self::MIN_APPROVED_PROJECTS;

        $items = [
            [
                'key' => 'avatar',
                'label' => 'Аватар',
                'completed' => $hasAvatar,
                'hint' => 'Загрузите фотографию профиля или логотип студии.',
            ],
            [
                'key' => 'bio',
                'label' => 'О себе (от 200 символов)',
                'completed' => $hasBio,
                'hint' => 'Добавьте описание опыта и подхода (сейчас '.$bioLength.' из '.self::MIN_BIO_LENGTH.' символов).',
            ],
            [
                'key' => 'city',
                'label' => 'Город',
                'completed' => $hasCity,
                'hint' => 'Укажите город работы, чтобы заказчики находили вас в каталоге.',
            ],
            [
                'key' => 'services',
                'label' => 'Услуги и цены «от»',
                'completed' => $hasServices,
                'hint' => 'Добавьте хотя бы одну услугу с начальной ценой в тенге.',
            ],
            [
                'key' => 'projects',
                'label' => 'Минимум 3 опубликованных кейса',
                'completed' => $hasProjects,
                'hint' => 'Опубликуйте ещё '.max(0, self::MIN_APPROVED_PROJECTS - $approvedCount).' кейс(а), чтобы повысить доверие.',
            ],
        ];

        $completedCount = collect($items)->where('completed', true)->count();
        $score = $completedCount * 0.2;

        return [
            'percent' => (int) round($score * 100),
            'score' => round($score, 2),
            'items' => $items,
        ];
    }
}
