@extends('layout')

@section('title', 'Оформление заказа')

@section('head')
    <link rel="stylesheet" href="{{ asset('css/order.css') }}">
@endsection

@section('content')
<div class="order-container">
    <h1 class="order-title">Оформление заказа</h1>

    @if($cartItems->isEmpty())
        <div class="empty-order">
            <i class="fas fa-exclamation-triangle"></i>
            <p>Корзина пуста.</p>
            <a href="{{ route('catalog') }}" class="btn btn-primary">Перейти к покупкам</a>
        </div>
    @else
        <div class="order-items">
            @foreach($cartItems as $item)
                <div class="order-item">
                    <span class="item-name">{{ $item->product->name }}</span>
                    <span class="item-price">{{ number_format($item->product->price, 2) }}</span>
                </div>
            @endforeach
        </div>

        <div class="order-footer">
            <form action="{{ route('order.checkout') }}" method="POST" id="checkout-form">
                @csrf
                <button type="submit" class="btn btn-success">Подтвердить заказ</button>
            </form>
        </div>
    @endif
</div>

<script>
    // Анимация появления элементов
    document.addEventListener('DOMContentLoaded', () => {
        const title = document.querySelector('.order-title');
        title.style.opacity = '0';
        title.style.transform = 'translateY(-20px)';
        setTimeout(() => {
            title.style.opacity = '1';
            title.style.transform = 'translateY(0)';
        }, 100);

        const items = document.querySelectorAll('.order-item');
        items.forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            setTimeout(() => {
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
            }, index * 200 + 300);
        });

        const form = document.querySelector('#checkout-form');
        form.addEventListener('submit', (e) => {
            const button = form.querySelector('button');
            button.style.opacity = '0.6';
            button.style.transform = 'scale(0.95)';
            button.disabled = true;
            setTimeout(() => {
                form.submit();
            }, 500);
        });
    });
</script>
@endsection