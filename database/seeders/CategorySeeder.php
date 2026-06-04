<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder {
    public function run() {
        $categories = [
            ['id' => 1, 'name' => 'Диваны и секционные диваны', 'style' => 'Modern', 'parent_id' => null],
            ['id' => 2, 'name' => 'Кожаные диваны', 'style' => 'Minimalism', 'parent_id' => 1],
            ['id' => 3, 'name' => 'Тканевые диваны', 'style' => 'Scandinavian', 'parent_id' => 1],
            ['id' => 4, 'name' => 'Кровати и матрасы', 'style' => 'Classic', 'parent_id' => null],
            ['id' => 5, 'name' => 'Кровати king-size', 'style' => 'Modern', 'parent_id' => 4],
            ['id' => 6, 'name' => 'Кровати queen-size', 'style' => 'Minimalism', 'parent_id' => 4],
            ['id' => 7, 'name' => 'Книжные шкафы и полки', 'style' => 'Industrial', 'parent_id' => null],
            ['id' => 8, 'name' => 'Деревянные полки', 'style' => 'Rustic', 'parent_id' => 7],
            ['id' => 9, 'name' => 'ТВ и медиа-мебель', 'style' => 'Contemporary', 'parent_id' => null],
            ['id' => 10, 'name' => 'Хранение и организация', 'style' => 'Minimalism', 'parent_id' => null],
            ['id' => 11, 'name' => 'Гардеробы', 'style' => 'Modern', 'parent_id' => 10],
            ['id' => 12, 'name' => 'Столы и письменные столы', 'style' => 'Classic', 'parent_id' => null],
            ['id' => 13, 'name' => 'Освещение', 'style' => 'Modern', 'parent_id' => null],
            ['id' => 14, 'name' => 'Ванная комната', 'style' => 'Minimalism', 'parent_id' => null],
            ['id' => 15, 'name' => 'Ковры', 'style' => 'Boho', 'parent_id' => null],
            ['id' => 16, 'name' => 'Комоды', 'style' => 'Classic', 'parent_id' => null],
            ['id' => 17, 'name' => 'Детская мебель и nursery', 'style' => 'Scandinavian', 'parent_id' => null],
            ['id' => 18, 'name' => 'Посуда для готовки', 'style' => 'Traditional', 'parent_id' => null],
            ['id' => 19, 'name' => 'Кухня и бытовая техника', 'style' => 'Contemporary', 'parent_id' => null],
            ['id' => 20, 'name' => 'Домашний декор', 'style' => 'Eclectic', 'parent_id' => null],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['id' => $category['id']], // Условие для поиска записи
                [
                    'name' => $category['name'],
                    'style' => $category['style'],
                    'parent_id' => $category['parent_id'],
                ]
            );
        }
    }
}