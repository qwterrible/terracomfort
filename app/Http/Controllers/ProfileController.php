<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $addresses = $user->addresses;
        $defaultAddress = $user->getDefaultAddress();
        $orders = $user->orders()->orderBy('created_at', 'desc')->paginate(10);
        $totalOrders = $user->orders()->count();
        $totalSpent = $user->total_spent;
        $discount = $user->discount_percent;

        return view('profile.index', compact('user', 'addresses', 'defaultAddress', 'orders', 'totalOrders', 'totalSpent', 'discount'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);
        
        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);
        
        return redirect()->route('profile.index')->with('success', 'Профиль успешно обновлен!');
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        $user = Auth::user();
        
        // Удаляем старый аватар
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }
        
        // Сохраняем новый аватар
        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);
        
        return redirect()->route('profile.index')->with('success', 'Аватар успешно обновлен!');
    }

    public function addAddress(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:50',
            'city' => 'required|string|max:100',
            'street' => 'required|string|max:100',
            'house' => 'required|string|max:10',
            'apartment' => 'nullable|string|max:10',
            'postal_code' => 'nullable|string|max:10',
            'is_default' => 'boolean',
        ]);
        
        $user = Auth::user();
        
        // Если этот адрес делаем основным, снимаем флаг с других
        if ($request->is_default) {
            $user->addresses()->update(['is_default' => false]);
        }
        
        $user->addresses()->create($request->all());
        
        return redirect()->route('profile.index')->with('success', 'Адрес успешно добавлен!');
    }

    public function updateAddress(Request $request, Address $address)
    {
        // Проверяем, что адрес принадлежит пользователю
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }
        
        $request->validate([
            'title' => 'nullable|string|max:50',
            'city' => 'required|string|max:100',
            'street' => 'required|string|max:100',
            'house' => 'required|string|max:10',
            'apartment' => 'nullable|string|max:10',
            'postal_code' => 'nullable|string|max:10',
            'is_default' => 'boolean',
        ]);
        
        // Если этот адрес делаем основным, снимаем флаг с других
        if ($request->is_default) {
            Auth::user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
        }
        
        $address->update($request->all());
        
        return redirect()->route('profile.index')->with('success', 'Адрес успешно обновлен!');
    }

    public function deleteAddress(Address $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }
        
        $address->delete();
        
        return redirect()->route('profile.index')->with('success', 'Адрес удален!');
    }

    public function orderDetails(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        
        $order->load('items.product');
        
        return view('profile.order-details', compact('order'));
    }
}