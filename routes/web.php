<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CharacteristicController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;

// Публичные маршруты (доступны всем)
Route::group(['middleware' => ['guest']], function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Группа маршрутов для профиля (требуют авторизации)
Route::middleware(['auth'])->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::put('/update', [ProfileController::class, 'updateProfile'])->name('update');
    Route::post('/avatar', [ProfileController::class, 'updateAvatar'])->name('avatar.update');
    
    // Адреса
    Route::post('/address', [ProfileController::class, 'addAddress'])->name('address.add');
    Route::put('/address/{address}', [ProfileController::class, 'updateAddress'])->name('address.update');
    Route::delete('/address/{address}', [ProfileController::class, 'deleteAddress'])->name('address.delete');
    
    // Заказы
    Route::get('/order/{order}', [ProfileController::class, 'orderDetails'])->name('order.details');
});

// Маршруты, доступные всем (включая авторизованных пользователей)
Route::group(['middleware' => ['web']], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
    Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/order', [OrderController::class, 'index'])->name('order.index');
    Route::post('/order/checkout', [OrderController::class, 'checkout'])->name('order.checkout');
    Route::post('/order/{order}/cancel', [OrderController::class, 'cancel'])->name('order.cancel');
    Route::get('/category/{id}', [CategoryController::class, 'show'])->name('category.show');
    Route::get('/ideas', function () { return view('ideas'); })->name('ideas');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Админские маршруты (только для авторизованных пользователей с ролью admin)
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    // Главная админки
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    
    // Управление товарами
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/store', [AdminController::class, 'store'])->name('admin.store');
    Route::get('/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/update/{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/delete/{id}', [AdminController::class, 'destroy'])->name('admin.delete');

    // Управление заказами
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/{order}', [AdminController::class, 'orderDetails'])->name('admin.order.details');
    Route::put('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.order.status');

    // Управление категориями
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('admin.categories.destroy');

    // Управление характеристиками
    Route::get('/categories/{category}/characteristics', [CharacteristicController::class, 'index'])->name('admin.characteristics.index');
    Route::get('/categories/{category}/characteristics/create', [CharacteristicController::class, 'create'])->name('admin.characteristics.create');
    Route::post('/categories/{category}/characteristics', [CharacteristicController::class, 'store'])->name('admin.characteristics.store');
    Route::get('/categories/{category}/characteristics/{id}/edit', [CharacteristicController::class, 'edit'])->name('admin.characteristics.edit');
    Route::put('/categories/{category}/characteristics/{id}', [CharacteristicController::class, 'update'])->name('admin.characteristics.update');
    Route::delete('/categories/{category}/characteristics/{id}', [CharacteristicController::class, 'destroy'])->name('admin.characteristics.destroy');

    // AJAX-запрос для загрузки характеристик категории
    Route::get('/categories/{category}/characteristics/json', function ($categoryId) {
        $characteristics = \App\Models\CategoryCharacteristic::where('category_id', $categoryId)->get();
        return response()->json($characteristics);
    })->name('admin.categories.characteristics.json');
});