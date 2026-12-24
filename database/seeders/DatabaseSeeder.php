<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * php artisan migrate --seed — справочники, демо-аккаунты и демо-данные.
     */
    public function run(): void
    {
        $this->call([
            DictionarySeeder::class,
            DemoSeeder::class,
        ]);
    }
}
