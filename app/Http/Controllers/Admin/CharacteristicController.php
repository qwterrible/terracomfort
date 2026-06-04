<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryCharacteristic;
use Illuminate\Http\Request;

class CharacteristicController extends Controller
{
    public function index($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        $characteristics = CategoryCharacteristic::where('category_id', $categoryId)->get();
        return view('admin.characteristics.index', compact('category', 'characteristics'));
    }

    public function create($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        return view('admin.characteristics.create', compact('category'));
    }

    public function store(Request $request, $categoryId)
    {
        $request->validate([
            'group' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
        ]);

        CategoryCharacteristic::create([
            'category_id' => $categoryId,
            'group' => $request->input('group'),
            'name' => $request->input('name'),
        ]);

        return redirect()->route('admin.characteristics.index', $categoryId)
            ->with('success', 'Характеристика добавлена!');
    }

    public function edit($categoryId, $id)
    {
        $category = Category::findOrFail($categoryId);
        $characteristic = CategoryCharacteristic::findOrFail($id);
        return view('admin.characteristics.edit', compact('category', 'characteristic'));
    }

    public function update(Request $request, $categoryId, $id)
    {
        $request->validate([
            'group' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
        ]);

        $characteristic = CategoryCharacteristic::findOrFail($id);
        $characteristic->update([
            'group' => $request->input('group'),
            'name' => $request->input('name'),
        ]);

        return redirect()->route('admin.characteristics.index', $categoryId)
            ->with('success', 'Характеристика обновлена!');
    }

    public function destroy($categoryId, $id)
    {
        $characteristic = CategoryCharacteristic::findOrFail($id);
        $characteristic->delete();
        return redirect()->route('admin.characteristics.index', $categoryId)
            ->with('success', 'Характеристика удалена!');
    }
}