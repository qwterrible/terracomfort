<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller 
{
    // Страница оформления заказа
    public function index() 
    {
        $cartItems = Cart::where('user_id', Auth::id())->get();
        return view('order', compact('cartItems'));
    }

    // Оформление заказа
    public function checkout(Request $request)
    {
        $cartItems = Cart::where('user_id', Auth::id())->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Корзина пуста');
        }
        
        $total = $cartItems->sum(function ($item) {
            return $item->product->price;
        });
        
        // Применяем скидку пользователя
        $user = Auth::user();
        $discountPercent = $user->discount_percent ?? 0;
        $discountAmount = $total * ($discountPercent / 100);
        $finalTotal = $total - $discountAmount;
        
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_amount' => $finalTotal,
            'original_amount' => $total,
            'discount_amount' => $discountAmount,
            'discount_percent' => $discountPercent,
            'status' => 'pending',
            'order_number' => 'ORD-' . strtoupper(uniqid()),
        ]);
        
        foreach ($cartItems as $item) {
            $order->items()->create([
                'product_id' => $item->product_id,
                'quantity' => $item->quantity ?? 1,
                'price' => $item->product->price,
            ]);
        }
        
        // Обновляем общую сумму покупок пользователя
        $user->total_spent = ($user->total_spent ?? 0) + $finalTotal;
        $user->updateDiscount();
        $user->save();
        
        // Очищаем корзину
        Cart::where('user_id', Auth::id())->delete();
        
        return redirect()->route('profile.index')->with('success', 'Заказ успешно оформлен! Номер заказа: ' . $order->order_number);
    }

    // Отмена заказа
    public function cancel(Order $order)
    {
        // Проверяем, что заказ принадлежит текущему пользователю
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Проверяем, можно ли отменить заказ (только если статус 'pending')
        if ($order->status !== 'pending') {
            return redirect()->route('profile.index')->with('error', 'Этот заказ нельзя отменить.');
        }
        
        // Возвращаем деньги пользователю (вычитаем из total_spent)
        $user = Auth::user();
        $user->total_spent -= $order->total_amount;
        $user->updateDiscount();
        $user->save();
        
        // Обновляем статус заказа
        $order->status = 'cancelled';
        $order->save();
        
        return redirect()->route('profile.index')->with('success', 'Заказ #' . $order->order_number . ' успешно отменен.');
    }
}