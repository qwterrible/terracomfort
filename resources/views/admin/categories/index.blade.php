@extends('admin.admin')

@section('title', 'Управление категориями')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Список категорий</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-success">Добавить категорию</a>
    </div>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Стиль</th>
                <th>Родительская категория</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->style ?? 'Нет стиля' }}</td>
                    <td>{{ optional($category->parent)->name ?? 'Нет родителя' }}</td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-warning btn-sm">Редактировать</a>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Вы уверены?')">Удалить</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Нет категорий</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection