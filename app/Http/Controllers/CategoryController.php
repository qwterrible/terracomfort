<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    // Публичный метод для отображения товаров в категории
    public function show($id)
    {
        $category = Category::findOrFail($id);
        $products = Product::where('category_id', $id)->get();

        return view('category.show', compact('category', 'products'));
    }

    // Админка: список категорий
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    // Админка: форма создания категории
    public function create()
    {
        $categories = Category::all(); // Для выбора родительской категории
        return view('admin.categories.create', compact('categories'));
    }

    // Админка: сохранение новой категории
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'style' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Категория добавлена!');
    }

    // Админка: форма редактирования категории
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $categories = Category::where('id', '!=', $id)->get(); // Все категории, кроме текущей
        return view('admin.categories.edit', compact('category', 'categories'));
    }

    // Админка: обновление категории
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'style' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Категория обновлена!');
    }

    // Админка: удаление категории
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Категория удалена!');
    }
}