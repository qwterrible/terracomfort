@extends('layout')

@section('title', $category->name)

@section('head')
    <link rel="stylesheet" href="{{ asset('css/show.css') }}">
@endsection

@section('content')

<div class="category-page">

    <div class="category-container">

        <div class="category-card">

            <!-- BREADCRUMB -->
            <div class="breadcrumb">
                <a href="{{ route('catalog') }}">Каталог</a>
                <span>/</span>
                <span>{{ $category->name }}</span>
            </div>

            <!-- GRID -->
            <div class="product-grid">
                @foreach($products as $product)
                    <div class="product-card">
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
                        <h3>{{ $product->name }}</h3>
                        <p class="price">${{ $product->price }}</p>
                        <a href="{{ route('product.show', $product->id) }}" class="btn btn-primary">
                            Подробнее
                        </a>
                    </div>
                @endforeach
            </div>

        </div>

    </div>

</div>

@endsection