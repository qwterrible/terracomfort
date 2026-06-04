@extends('layout')

@section('title', 'Корзина')

@section('head')
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
@endsection

@section('content')
<div class="cart-container">
    <h1 class="cart-title">Ваша корзина</h1>
    
    @if($cartItems->isEmpty())
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <p>Корзина пуста.</p>
            <a href="{{ route('catalog') }}" class="btn btn-primary">Перейти к покупкам</a>
        </div>
    @else
        <div class="cart-table-container">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody id="cart-items">
                    @foreach($cartItems as $item)
                        <tr class="cart-item" data-id="{{ $item->product->id }}">
                            <td>{{ $item->product->name }}</td>
                            <td>{{ number_format($item->product->price, 2) }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $item->product->id) }}" method="POST" class="remove-form">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="cart-footer">
            <a href="{{ route('order.index') }}" class="btn btn-success">Оформить заказ</a>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // Анимация появления элементов
    document.addEventListener('DOMContentLoaded', () => {
        const items = document.querySelectorAll('.cart-item');
        items.forEach((item, index) => {
            setTimeout(() => {
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
            }, index * 200);
        });

        // Обработка удаления товара
        document.querySelectorAll('.remove-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const row = form.closest('.cart-item');
                row.style.opacity = '0';
                row.style.transform = 'translateX(-100%)';
                row.style.transition = 'all 0.5s ease';

                setTimeout(() => {
                    fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({})
                    }).then(response => {
                        if (response.ok) {
                            row.remove();
                            const remainingItems = document.querySelectorAll('.cart-item');
                            if (!remainingItems.length) {
                                const container = document.querySelector('.cart-table-container');
                                const footer = document.querySelector('.cart-footer');
                                container.style.display = 'none';
                                footer.style.display = 'none';
                                document.querySelector('.cart-container').innerHTML += `
                                    <div class="empty-cart">
                                        <i class="fas fa-shopping-cart"></i>
                                        <p>Корзина пуста.</p>
                                        <a href="${window.location.origin}/catalog" class="btn btn-primary">Перейти к покупкам</a>
                                    </div>
                                `;
                            }
                        } else {
                            // Возвращаем элемент обратно в случае ошибки
                            row.style.opacity = '1';
                            row.style.transform = 'translateX(0)';
                            alert('Не удалось удалить товар из корзины');
                        }
                    }).catch(error => {
                        console.error('Ошибка:', error);
                        row.style.opacity = '1';
                        row.style.transform = 'translateX(0)';
                        alert('Произошла ошибка при удалении товара');
                    });
                }, 500);
            });
        });
    });
</script>
@endsection