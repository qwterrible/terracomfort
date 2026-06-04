{{-- resources/views/profile/order-details.blade.php --}}
@extends('layout')

@section('title', 'Заказ #' . ($order->order_number ?? $order->id))

@section('head')
    <link rel="stylesheet" href="{{ asset('css/order-details.css') }}">
@endsection

@section('content')
<div class="order-details-container">
    <div class="order-details-header">
        <a href="{{ route('profile.index') }}" class="back-link">← Вернуться в профиль</a>
        <h1>Заказ #{{ $order->order_number ?? $order->id }}</h1>
        <div class="order-status-badge status-{{ $order->status }}">
            @switch($order->status)
                @case('pending') Ожидает обработки @break
                @case('processing') В обработке @break
                @case('shipped') Отправлен @break
                @case('delivered') Доставлен @break
                @case('cancelled') Отменен @break
            @endswitch
        </div>
    </div>

    <div class="order-info-grid">
        <div class="info-card">
            <h3>Информация о заказе</h3>
            <p><strong>Дата заказа:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</p>
            <p><strong>Статус:</strong> {{ $order->status }}</p>
            @if($order->delivered_at)
                <p><strong>Дата доставки:</strong> {{ $order->delivered_at->format('d.m.Y') }}</p>
            @endif
        </div>

        <div class="info-card">
            <h3>Сумма заказа</h3>
            <p><strong>Сумма без скидки:</strong> {{ number_format($order->original_amount ?? $order->total_amount, 2) }} ₽</p>
            @if(isset($order->discount_percent) && $order->discount_percent > 0)
                <p><strong>Скидка {{ $order->discount_percent }}%:</strong> -{{ number_format($order->discount_amount ?? 0, 2) }} ₽</p>
            @endif
            <p class="total-price"><strong>Итого:</strong> {{ number_format($order->total_amount, 2) }} ₽</p>
        </div>
    </div>

    <div class="order-items-section">
        <h2>Товары в заказе</h2>
        <div class="items-table">
            <div class="items-header">
                <div class="item-product">Товар</div>
                <div class="item-price">Цена</div>
                <div class="item-quantity">Количество</div>
                <div class="item-total">Сумма</div>
            </div>
            @foreach($order->items as $item)
                <div class="item-row">
                    <div class="item-product">
                        <a href="{{ route('product.show', $item->product) }}">{{ $item->product->name }}</a>
                    </div>
                    <div class="item-price">{{ number_format($item->price, 2) }} ₽</div>
                    <div class="item-quantity">{{ $item->quantity }}</div>
                    <div class="item-total">{{ number_format($item->price * $item->quantity, 2) }} ₽</div>
                </div>
            @endforeach
        </div>
    </div>

    @if($order->status === 'pending')
        <div class="order-actions">
            <form action="{{ route('order.cancel', $order) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger" onclick="return confirm('Вы уверены, что хотите отменить заказ?')">Отменить заказ</button>
            </form>
        </div>
    @endif
</div>
@endsection