@extends('admin.admin')

@section('title', 'Добавить категорию')

@section('content')
<div class="container">
    <h1 class="mb-4">Добавить категорию</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Название:</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Стиль:</label>
            <input type="text" name="style" class="form-control" value="{{ old('style') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Родительская категория:</label>
            <select name="parent_id" class="form-select">
                <option value="">Нет родителя</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('parent_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Добавить</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Назад</a>
    </form>
</div>
@endsection