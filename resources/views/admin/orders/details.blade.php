@extends('admin.admin')

@section('title', 'Заказ #' . ($order->order_number ?? $order->id))

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Заказ #{{ $order->order_number ?? $order->id }}</h1>
        <a href="{{ route('admin.orders') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Назад к заказам
        </a>
    </div>

    <div class="row">
        <!-- Информация о заказе -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Информация о заказе</h5>
                </div>
                <div class="card-body">
                    <p><strong>Номер заказа:</strong> {{ $order->order_number ?? $order->id }}</p>
                    <p><strong>Дата создания:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('d.m.Y H:i:s') }}</p>
                    <p><strong>Последнее обновление:</strong> {{ \Carbon\Carbon::parse($order->updated_at)->format('d.m.Y H:i:s') }}</p>
                    @if($order->delivered_at)
                        <p><strong>Дата доставки:</strong> {{ \Carbon\Carbon::parse($order->delivered_at)->format('d.m.Y') }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Информация о клиенте -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Информация о клиенте</h5>
                </div>
                <div class="card-body">
                    <p><strong>Имя:</strong> {{ $order->user->name }}</p>
                    <p><strong>Email:</strong> {{ $order->user->email }}</p>
                    <p><strong>Телефон:</strong> {{ $order->user->phone ?? 'Не указан' }}</p>
                    <p><strong>Всего заказов:</strong> {{ $order->user->orders()->count() }}</p>
                    <p><strong>Сумма всех покупок:</strong> {{ number_format($order->user->total_spent ?? 0, 0, '.', ' ') }} ₽</p>
                    <p><strong>Персональная скидка:</strong> {{ $order->user->discount_percent ?? 0 }}%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Изменение статуса -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Изменить статус заказа</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.order.status', $order) }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-4">
                    <label class="form-label">Текущий статус:</label>
                    <div class="mb-2">
                        <span class="status-badge status-{{ $order->status }}">
                            @switch($order->status)
                                @case('pending') Ожидает обработки @break
                                @case('processing') В обработке @break
                                @case('shipped') Отправлен @break
                                @case('delivered') Доставлен @break
                                @case('cancelled') Отменен @break
                            @endswitch
                        </span>
                    </div>
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Новый статус:</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Ожидает обработки</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>В обработке</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Отправлен</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Доставлен</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Отменен</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> Сохранить статус
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Товары в заказе -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Товары в заказе</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Изображение</th>
                            <th>Товар</th>
                            <th>Цена</th>
                            <th>Количество</th>
                            <th>Сумма</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    @if($item->product && $item->product->image)
                                        <img src="{{ Storage::url($item->product->image) }}" width="50" height="50" style="object-fit: cover; border-radius: 5px;">
                                    @else
                                        <div style="width: 50px; height: 50px; background: #6c757d; border-radius: 5px;"></div>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('product.show', $item->product) }}" target="_blank">
                                        {{ $item->product->name }}
                                    </a>
                                </td>
                                <td>{{ number_format($item->price, 0, '.', ' ') }} ₽</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->price * $item->quantity, 0, '.', ' ') }} ₽</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="4" class="text-end"><strong>Сумма без скидки:</strong></td>
                            <td><strong>{{ number_format($order->original_amount ?? $order->total_amount, 0, '.', ' ') }} ₽</strong></td>
                        </tr>
                        @if(($order->discount_percent ?? 0) > 0)
                        <tr>
                            <td colspan="4" class="text-end"><strong>Скидка ({{ $order->discount_percent }}%):</strong></td>
                            <td><strong class="text-success">-{{ number_format($order->discount_amount ?? 0, 0, '.', ' ') }} ₽</strong></td>
                        </tr>
                        @endif
                        <tr>
                            <td colspan="4" class="text-end"><strong>Итого:</strong></td>
                            <td><strong class="h5">{{ number_format($order->total_amount, 0, '.', ' ') }} ₽</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }
    .status-pending { background: #fff3cd; color: #856404; }
    .status-processing { background: #cce5ff; color: #004085; }
    .status-shipped { background: #d4edda; color: #155724; }
    .status-delivered { background: #d1ecf1; color: #0c5460; }
    .status-cancelled { background: #f8d7da; color: #721c24; }
</style>
@endsection