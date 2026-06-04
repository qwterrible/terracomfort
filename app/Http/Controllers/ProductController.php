<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\ViewHistory;

class ProductController extends Controller {
    // Каталог товаров с категориями и рекомендациями
    public function index() {
        $categories = Category::all(); // Получаем все категории

        $recommendedProducts = collect(); // Пустая коллекция по умолчанию

        if (auth()->check()) {
            $user = auth()->user();

            // Определяем самую просматриваемую категорию пользователя
            $favoriteCategoryId = ViewHistory::where('user_id', $user->id)
                ->select('category_id')
                ->groupBy('category_id')
                ->orderByRaw('COUNT(*) DESC')
                ->limit(1)
                ->pluck('category_id')
                ->first();

            // Если нашли любимую категорию, подбираем товары из неё
            if ($favoriteCategoryId) {
                $recommendedProducts = Product::where('category_id', $favoriteCategoryId)->limit(5)->get();
            }
        }

        return view('catalog', compact('categories', 'recommendedProducts'));
    }

    // Страница товара
    public function show($id) {
        $product = Product::findOrFail($id); // Находим товар по ID
        return view('product', compact('product'));
    }
    public function category($category) {
        $products = Product::findOrFail($category); // Находим товар по категории
        return view('products', compact('products'));
    }
}
