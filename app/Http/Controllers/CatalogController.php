<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CatalogController extends Controller
{
    public function index()
    {
        // Загружаем все категории
        $categories = Category::all();
    
        // Получаем персональные рекомендации
        $recommendedProducts = auth()->check() 
            ? $this->getUserRecommendations(auth()->user()) 
            : collect(); // Пустая коллекция, если пользователь не авторизован
    
        // Загружаем популярные товары
        $popularProducts = Product::orderBy('views', 'desc')->take(6)->get();
    
        // Передаем все переменные в представление
        return view('catalog', compact('categories', 'recommendedProducts', 'popularProducts'));
    }
    

    /**
     * Заглушка для рекомендаций (пока случайные товары)
     */
    private function getUserRecommendations($user)
    {
        return Product::inRandomOrder()->take(6)->get();
    }
}
