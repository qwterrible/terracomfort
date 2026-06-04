@extends('admin.admin')

@section('title', 'Управление заказами')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Управление заказами</h1>
    </div>

    <!-- Статистика заказов -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card" style="border-left-color: #007bff;">
                <h5>Всего заказов</h5>
                <p class="h3">{{ $stats['total'] }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card" style="border-left-color: #ffc107;">
                <h5>В обработке</h5>
                <p class="h3">{{ $stats['pending'] + $stats['processing'] }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card" style="border-left-color: #28a745;">
                <h5>Доставлено</h5>
                <p class="h3">{{ $stats['delivered'] }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card" style="border-left-color: #dc3545;">
                <h5>Общая выручка</h5>
                <p class="h3">{{ number_format($stats['total_revenue'], 0, '.', ' ') }} ₽</p>
            </div>
        </div>
    </div>

    <!-- Фильтры -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <label>Фильтр по статусу</label>
                    <select id="statusFilter" class="form-select">
                        <option value="all">Все заказы</option>
                        <option value="pending">Ожидает обработки</option>
                        <option value="processing">В обработке</option>
                        <option value="shipped">Отправлен</option>
                        <option value="delivered">Доставлен</option>
                        <option value="cancelled">Отменен</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Поиск</label>
                    <input type="text" id="searchInput" class="form-control" placeholder="Номер заказа или Email">
                </div>
                <div class="col-md-4">
                    <label>&nbsp;</label>
                    <button class="btn btn-primary d-block" onclick="resetFilters()">Сбросить фильтры</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Таблица заказов -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover" id="ordersTable">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Номер заказа</th>
                            <th>Клиент</th>
                            <th>Email</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr data-status="{{ $order->status }}">
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->user->name }}</td>
                                <td>{{ $order->user->email }}</td>
                                <td>{{ number_format($order->total_amount, 0, '.', ' ') }} ₽</td>
                                <td>
                                    <span class="status-badge status-{{ $order->status }}">
                                        @switch($order->status)
                                            @case('pending') Ожидает обработки @break
                                            @case('processing') В обработке @break
                                            @case('shipped') Отправлен @break
                                            @case('delivered') Доставлен @break
                                            @case('cancelled') Отменен @break
                                        @endswitch
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.order.details', $order) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> Подробнее
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Заказов не найдено</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $orders->links() }}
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

<script>
    // Фильтр по статусу
    document.getElementById('statusFilter').addEventListener('change', function() {
        filterTable();
    });

    // Поиск
    document.getElementById('searchInput').addEventListener('keyup', function() {
        filterTable();
    });

    function filterTable() {
        const status = document.getElementById('statusFilter').value;
        const search = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#ordersTable tbody tr');
        
        rows.forEach(row => {
            const orderStatus = row.getAttribute('data-status');
            const orderNumber = row.cells[1]?.textContent.toLowerCase() || '';
            const email = row.cells[3]?.textContent.toLowerCase() || '';
            
            let statusMatch = status === 'all' || orderStatus === status;
            let searchMatch = search === '' || orderNumber.includes(search) || email.includes(search);
            
            row.style.display = statusMatch && searchMatch ? '' : 'none';
        });
    }

    function resetFilters() {
        document.getElementById('statusFilter').value = 'all';
        document.getElementById('searchInput').value = '';
        filterTable();
    }
</script>
@endsection