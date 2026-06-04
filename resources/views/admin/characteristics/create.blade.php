@extends('admin.admin')

@section('title', 'Добавить характеристику для категории: ' . $category->name)

@section('content')
<div class="container">
    <h1 class="mb-4">Добавить характеристику для категории: {{ $category->name }}</h1>

    <form action="{{ route('admin.characteristics.store', $category->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Группа (опционально):</label>
            <input type="text" name="group" class="form-control" value="{{ old('group') }}" placeholder="Например: Общие характеристики">
        </div>

        <div class="mb-3">
            <label class="form-label">Название характеристики:</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <button type="submit" class="btn btn-success">Добавить</button>
        <a href="{{ route('admin.characteristics.index', $category->id) }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection