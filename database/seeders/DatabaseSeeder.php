<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            CategorySeeder::class, // ✅ Сначала категории
            AdminSeeder::class,    // ✅ Потом админ
            ProductSeeder::class,  // ✅ Потом товары
            CategoryCharacteristicsSeeder::class,
        ]);
    }
    
    
}
