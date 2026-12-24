<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\RoomType;
use App\Models\Style;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

/**
 * Справочники (ADMIN-07). Безопасно запускать повторно: записи ищутся по slug.
 */
class DictionarySeeder extends Seeder
{
    public const CITIES = [
        'almaty' => 'Алматы',
        'astana' => 'Астана',
        'shymkent' => 'Шымкент',
        'karaganda' => 'Караганда',
        'aktobe' => 'Актобе',
        'atyrau' => 'Атырау',
        'ust-kamenogorsk' => 'Усть-Каменогорск',
        'pavlodar' => 'Павлодар',
    ];

    public const STYLES = [
        'sovremennyj' => 'Современный',
        'skandinavskij' => 'Скандинавский',
        'loft' => 'Лофт',
        'minimalizm' => 'Минимализм',
        'klassika' => 'Классика',
        'neoklassika' => 'Неоклассика',
        'haj-tek' => 'Хай-тек',
        'eko' => 'Эко',
        'japandi' => 'Джапанди',
        'etno' => 'Этно',
    ];

    public const ROOM_TYPES = [
        'kuhnya' => 'Кухня',
        'gostinaya' => 'Гостиная',
        'spalnya' => 'Спальня',
        'detskaya' => 'Детская',
        'vannaya' => 'Ванная',
        'kvartira' => 'Квартира целиком',
        'dom' => 'Дом',
        'ofis' => 'Офис',
        'kafe' => 'Кафе и ресторан',
        'salon' => 'Салон и магазин',
    ];

    public const TAGS = [
        'svetlyj' => 'светлый',
        'tyomnyj' => 'тёмный',
        'malenkaya-kvartira' => 'маленькая квартира',
        'studiya' => 'студия',
        'derevo' => 'дерево',
        'mramor' => 'мрамор',
        'zonirovanie' => 'зонирование',
        'hranenie' => 'хранение',
        'byudzhetnyj' => 'бюджетный',
        'premium' => 'премиум',
    ];

    public function run(): void
    {
        $this->seed(City::class, self::CITIES);
        $this->seed(Style::class, self::STYLES);
        $this->seed(RoomType::class, self::ROOM_TYPES);
        $this->seed(Tag::class, self::TAGS);
    }

    /**
     * @param  class-string<Model>  $model
     * @param  array<string, string>  $items
     */
    private function seed(string $model, array $items): void
    {
        foreach ($items as $slug => $name) {
            $model::query()->updateOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }
}
