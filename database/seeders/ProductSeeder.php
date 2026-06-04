<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Получаем существующие категории
        $categories = Category::all()->keyBy('id');

        // Проверяем, есть ли категории, если нет — создаем
        if ($categories->isEmpty()) {
            $categories = collect([
                ['name' => 'Диваны', 'image' => 'images/categories/sofas.jpg'],
                ['name' => 'Стулья', 'image' => 'images/categories/chairs.jpg'],
                ['name' => 'Столы', 'image' => 'images/categories/tables.jpg'],
            ])->map(function ($category) {
                return Category::create($category);
            })->keyBy('id');
        }

        // Добавляем товары, используя реальные категории
        DB::table('products')->insert([
            [
                'category_id' => $categories->firstWhere('name', 'Диваны')->id ?? 1,
                'image' => 'images/products/sofa1.jpg',
                'name' => 'Диван Комфорт',
                'description' => 'Удобный и стильный диван для вашего дома.',
                'price' => 25000,
                'views' => 10
            ],
            [
                'category_id' => $categories->firstWhere('name', 'Стулья')->id ?? 2,
                'image' => 'images/products/chair1.jpg',
                'name' => 'Стул Дизайн',
                'description' => 'Современный стул с элегантным дизайном.',
                'price' => 5000,
                'views' => 5
            ],
            [
                'category_id' => $categories->firstWhere('name', 'Столы')->id ?? 3,
                'image' => 'images/products/table1.jpg',
                'name' => 'Стол Офисный',
                'description' => 'Прочный и функциональный офисный стол.',
                'price' => 15000,
                'views' => 8
            ],
        ]);
    }
}

