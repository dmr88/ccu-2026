<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Генерация уникальных ЧПУ на латинице для кейсов и профилей дизайнеров.
 */
class SlugService
{
    /**
     * @param  class-string<Model>  $modelClass
     */
    public function unique(string $modelClass, string $source, ?int $ignoreId = null, string $column = 'slug'): string
    {
        $base = Str::slug($source, '-', 'ru');

        if ($base === '') {
            $base = 'item';
        }

        $slug = $base;
        $counter = 2;

        while ($this->exists($modelClass, $column, $slug, $ignoreId)) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * @param  class-string<Model>  $modelClass
     */
    private function exists(string $modelClass, string $column, string $slug, ?int $ignoreId): bool
    {
        $query = $modelClass::query()->where($column, $slug);

        if (method_exists($modelClass, 'bootSoftDeletes')) {
            $query->withTrashed();
        }

        if ($ignoreId !== null) {
            $query->whereKeyNot($ignoreId);
        }

        return $query->exists();
    }
}
