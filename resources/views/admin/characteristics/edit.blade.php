@extends('admin.admin')

@section('title', 'Редактировать характеристику для категории: ' . $category->name)

@section('content')
<div class="container">
    <h1 class="mb-4">Редактировать характеристику для категории: {{ $category->name }}</h1>

    <form action="{{ route('admin.characteristics.update', [$category->id, $characteristic->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Группа (опционально):</label>
            <input type="text" name="group" class="form-control" value="{{ old('group', $characteristic->group) }}" placeholder="Например: Общие характеристики">
        </div>

        <div class="mb-3">
            <label class="form-label">Название характеристики:</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $characteristic->name) }}" required>
        </div>

        <button type="submit" class="btn btn-warning">Сохранить</button>
        <a href="{{ route('admin.characteristics.index', $category->id) }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection