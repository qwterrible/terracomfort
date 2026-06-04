<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\CategoryCharacteristic;
use App\Models\ProductCharacteristic;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Показываем панель админа
    public function index()
    {
        // Данные для статистики и графиков
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalCharacteristics = CategoryCharacteristic::count();
    
        // Данные для графиков (например, количество товаров по категориям)
        $categories = Category::withCount('products')->get();
        $categoryLabels = $categories->pluck('name');
        $productCounts = $categories->pluck('products_count');
    
        // Средняя цена товаров
        $averagePrice = Product::avg('price');
    
        return view('admin.index', compact('totalProducts', 'totalCategories', 'totalCharacteristics', 'categoryLabels', 'productCounts', 'averagePrice'));
    }

    public function products()
    {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    // Форма добавления нового товара
    public function create()
    {
        $categories = Category::all();
        return view('admin.create', compact('categories'));
    }

    // Добавление товара
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'images' => 'required|array|min:1|max:3',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'main_image_index' => 'nullable|numeric|min:0|max:2',
            'characteristics' => 'nullable|array',
            'new_characteristics' => 'nullable|array',
        ]);
    
        $allImages = $request->file('images');
        $mainIndex = $request->input('main_image_index', 0);
        if ($mainIndex >= count($allImages)) {
            $mainIndex = 0;
        }
    
        $mainImagePath = $allImages[$mainIndex]->store('products', 'public');
        $additionalImagesPaths = [];
        foreach ($allImages as $index => $image) {
            if ($index != $mainIndex) {
                $path = $image->store('products', 'public');
                $additionalImagesPaths[] = $path;
            }
        }
    
        $product = new Product([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'category_id' => $validated['category_id'],
            'image' => $mainImagePath,
            'additional_images' => $additionalImagesPaths,
        ]);
        $product->save();
    
        // Сохраняем существующие характеристики
        if ($request->has('characteristics')) {
            foreach ($request->input('characteristics') as $charId => $value) {
                if (!empty($value)) {
                    ProductCharacteristic::create([
                        'product_id' => $product->id,
                        'characteristic_id' => $charId,
                        'value' => $value,
                    ]);
                }
            }
        }
    
        // Сохраняем новые характеристики (добавленные вручную)
        if ($request->has('new_characteristics')) {
            foreach ($request->input('new_characteristics') as $newChar) {
                if (!empty($newChar['name']) && !empty($newChar['value'])) {
                    $characteristic = CategoryCharacteristic::firstOrCreate(
                        ['category_id' => $validated['category_id'], 'name' => $newChar['name']],
                        ['group' => 'Дополнительные характеристики']
                    );
                    ProductCharacteristic::create([
                        'product_id' => $product->id,
                        'characteristic_id' => $characteristic->id,
                        'value' => $newChar['value'],
                    ]);
                }
            }
        }
    
        return redirect()->route('admin.index')->with('success', 'Товар добавлен!');
    }

    // Форма редактирования товара
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.edit', compact('product', 'categories'));
    }

    // Обновление товара
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
    
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'images' => 'nullable|array|max:3',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'main_image_index' => 'nullable|numeric|min:0|max:2',
            'remove_main_image' => 'nullable|in:0,1',
            'remove_additional_images' => 'nullable|array',
            'remove_additional_images.*' => 'in:0,1',
            'characteristics' => 'nullable|array',
            'new_characteristics' => 'nullable|array',
        ]);
    
        $product->update([
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'category_id' => $data['category_id'],
        ]);
    
        // Обновляем характеристики
        if ($request->has('characteristics') || $request->has('new_characteristics')) {
            // Удаляем старые характеристики
            $product->characteristics()->delete();
    
            // Сохраняем существующие характеристики
            if ($request->has('characteristics')) {
                foreach ($request->input('characteristics') as $charId => $value) {
                    if (!empty($value)) {
                        ProductCharacteristic::create([
                            'product_id' => $product->id,
                            'characteristic_id' => $charId,
                            'value' => $value,
                        ]);
                    }
                }
            }
    
            // Сохраняем новые характеристики
            if ($request->has('new_characteristics')) {
                foreach ($request->input('new_characteristics') as $newChar) {
                    if (!empty($newChar['name']) && !empty($newChar['value'])) {
                        $characteristic = CategoryCharacteristic::firstOrCreate(
                            ['category_id' => $data['category_id'], 'name' => $newChar['name']],
                            ['group' => 'Дополнительные характеристики']
                        );
                        ProductCharacteristic::create([
                            'product_id' => $product->id,
                            'characteristic_id' => $characteristic->id,
                            'value' => $newChar['value'],
                        ]);
                    }
                }
            }
        }
    
        if ($request->input('remove_main_image') === '1' && $product->image) {
            Storage::disk('public')->delete($product->image);
            $product->image = null;
        }
    
        if ($product->additional_images && $request->has('remove_additional_images')) {
            $removeAdditionalImages = $request->input('remove_additional_images', []);
            $newAdditionalImages = [];
            foreach ($product->additional_images as $index => $image) {
                if (isset($removeAdditionalImages[$index]) && $removeAdditionalImages[$index] === '1') {
                    Storage::disk('public')->delete($image);
                } else {
                    $newAdditionalImages[] = $image;
                }
            }
            $product->additional_images = $newAdditionalImages;
        }
    
        if ($request->hasFile('images')) {
            $allImages = $request->file('images');
            $mainIndex = $request->input('main_image_index', 0);
            if ($mainIndex >= count($allImages)) {
                $mainIndex = 0;
            }
    
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
    
            $mainImagePath = $allImages[$mainIndex]->store('products', 'public');
            $product->image = $mainImagePath;
    
            $additionalImagesPaths = [];
            foreach ($allImages as $index => $image) {
                if ($index != $mainIndex) {
                    $path = $image->store('products', 'public');
                    $additionalImagesPaths[] = $path;
                }
            }
            $product->additional_images = $additionalImagesPaths;
        }
    
        $product->save();
    
        return redirect()->route('admin.index')->with('success', 'Товар обновлён!');
    }

    // Удаление товара
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
    
        // Удаляем основное изображение
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
    
        // Удаляем дополнительные изображения
        if ($product->additional_images) {
            foreach ($product->additional_images as $image) {
                Storage::disk('public')->delete($image);
            }
        }
    
        $product->delete();
        return redirect()->route('admin.index')->with('success', 'Товар удалён!');
    }

    // ========== УПРАВЛЕНИЕ ЗАКАЗАМИ ==========

    /**
     * Показать список всех заказов
     */
    public function orders()
    {
        $orders = Order::with('user')->orderBy('created_at', 'desc')->paginate(20);
        
        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
            'total_revenue' => Order::where('status', '!=', 'cancelled')->sum('total_amount'),
        ];
        
        return view('admin.orders.index', compact('orders', 'stats'));
    }

    /**
     * Показать детали заказа
     */
    public function orderDetails(Order $order)
    {
        $order->load('items.product', 'user');
        return view('admin.orders.details', compact('order'));
    }

    /**
     * Обновить статус заказа
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
        ]);
        
        $oldStatus = $order->status;
        $newStatus = $request->status;
        
        // Если заказ отменяем, возвращаем деньги пользователю
        if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
            $user = $order->user;
            $user->total_spent -= $order->total_amount;
            $user->updateDiscount();
            $user->save();
        }
        
        // Если заказ был отменен, а теперь меняем на другой статус
        if ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
            $user = $order->user;
            $user->total_spent += $order->total_amount;
            $user->updateDiscount();
            $user->save();
        }
        
        // Если заказ доставлен, устанавливаем дату доставки
        if ($newStatus === 'delivered' && !$order->delivered_at) {
            $order->delivered_at = now();
        }
        
        $order->status = $newStatus;
        $order->save();
        
        return redirect()->route('admin.order.details', $order)
            ->with('success', "Статус заказа #{$order->order_number} изменен с '{$oldStatus}' на '{$newStatus}'");
    }
}