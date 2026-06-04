@extends('admin.admin')

@section('title', 'Редактировать категорию')

@section('content')
<div class="container">
    <h1 class="mb-4">Редактировать категорию</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Название:</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Стиль:</label>
            <input type="text" name="style" class="form-control" value="{{ old('style', $category->style) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Родительская категория:</label>
            <select name="parent_id" class="form-select">
                <option value="">Нет родителя</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('parent_id', $category->parent_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-warning">Сохранить</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Назад</a>
    </form>
</div>
@endsection