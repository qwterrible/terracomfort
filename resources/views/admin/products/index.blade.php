@extends('admin.admin')

@section('title', 'Список товаров')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Список товаров</h1>
        <a href="{{ route('admin.create') }}" class="btn btn-success">Добавить товар</a>
    </div>

    <!-- Поиск -->
    <div class="search-bar">
        <input type="text" id="searchInput" class="form-control" placeholder="Поиск по названию..." onkeyup="searchTable()">
    </div>

    <table class="table table-striped table-hover table-loading" id="productTable">
        <thead class="table-dark">
            <tr>
                <th>Фото</th>
                <th>Название</th>
                <th>Цена</th>
                <th>Категория</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" width="50" class="rounded">
                        @else
                            <span class="text-muted">Нет фото</span>
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ number_format($product->price, 0, '.', ' ') }} ₽</td>
                    <td>{{ optional($product->category)->name ?? 'Без категории' }}</td>
                    <td>
                        <a href="#" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#productModal{{ $product->id }}">Просмотр</a>
                        <a href="{{ route('admin.edit', $product->id) }}" class="btn btn-warning btn-sm">Редактировать</a>
                        <form action="{{ route('admin.delete', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Вы уверены?')">Удалить</button>
                        </form>
                    </td>
                </tr>

                <!-- Модальное окно для быстрого просмотра -->
                <div class="modal fade" id="productModal{{ $product->id }}" tabindex="-1" aria-labelledby="productModalLabel{{ $product->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="productModalLabel{{ $product->id }}">{{ $product->name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p><strong>Описание:</strong> {{ $product->description ?? 'Описание отсутствует' }}</p>
                                <p><strong>Цена:</strong> {{ number_format($product->price, 0, '.', ' ') }} ₽</p>
                                <p><strong>Категория:</strong> {{ optional($product->category)->name ?? 'Без категории' }}</p>
                                @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded mb-2">
                                @endif
                                <h6>Характеристики:</h6>
                                @forelse($product->characteristics as $char)
                                    <p><strong>{{ $char->characteristic->name }}:</strong> {{ $char->value }}</p>
                                @empty
                                    <p>Характеристики отсутствуют.</p>
                                @endforelse
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Нет товаров</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<script>
    // Анимация загрузки таблицы
    window.addEventListener('load', function() {
        const table = document.querySelector('#productTable');
        if (table) {
            table.style.opacity = '1';
        }
    });

    // Функция поиска
    function searchTable() {
        let input = document.getElementById('searchInput').value.toLowerCase();
        let table = document.getElementById('productTable');
        let tr = table.getElementsByTagName('tr');

        for (let i = 1; i < tr.length; i++) {
            let td = tr[i].getElementsByTagName('td')[1]; // Индекс 1 — столбец с названием
            if (td) {
                let text = td.textContent || td.innerText;
                tr[i].style.display = text.toLowerCase().includes(input) ? '' : 'none';
            }
        }
    }
</script>
@endsection