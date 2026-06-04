@extends('admin.admin')

@section('title', 'Характеристики категории: ' . $category->name)

@section('content')
<div class="container">
    <h1 class="mb-4">Характеристики категории: {{ $category->name }}</h1>

    <div class="d-flex justify-content-between mb-4">
        <a href="{{ route('admin.index') }}" class="btn btn-secondary">Назад к товарам</a>
        <a href="{{ route('admin.characteristics.create', $category->id) }}" class="btn btn-success">Добавить характеристику</a>
    </div>

    @if($characteristics->isEmpty())
        <p class="text-muted">Характеристики для этой категории ещё не добавлены.</p>
    @else
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Группа</th>
                    <th>Название</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($characteristics as $characteristic)
                    <tr>
                        <td>{{ $characteristic->group ?? 'Без группы' }}</td>
                        <td>{{ $characteristic->name }}</td>
                        <td>
                            <a href="{{ route('admin.characteristics.edit', [$category->id, $characteristic->id]) }}" class="btn btn-warning btn-sm">Редактировать</a>
                            <form action="{{ route('admin.characteristics.destroy', [$category->id, $characteristic->id]) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Вы уверены?')">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection