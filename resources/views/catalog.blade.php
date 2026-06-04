@extends('layout')

@section('title', 'Каталог')

@section('head')
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
@endsection

@section('content')
<div class="catalog-wrapper">
    <div class="category-overlay" id="categoryOverlay"></div>
    <div class="catalog-container">
        <!-- Боковая панель с категориями -->
        <aside class="category-sidebar">
            <h3 class="category-title">Категории</h3>
            <ul class="category-list">
                @foreach($categories as $category)
                    @if($category->parent_id === null)
                        <li class="category-item">
                            <a href="{{ route('category.show', $category->id) }}" class="category-link {{ request()->route('category') == $category->id ? 'active' : '' }}">
                                {{ $category->name }}
                            </a>
                            @php
                                $subcategories = $categories->where('parent_id', $category->id);
                            @endphp
                            @if($subcategories->isNotEmpty())
                                <ul class="subcategory-list">
                                    @foreach($subcategories as $subcategory)
                                        <li class="subcategory-item">
                                            <a href="{{ route('category.show', $subcategory->id) }}" class="subcategory-link {{ request()->route('category') == $subcategory->id ? 'active' : '' }}">
                                                {{ $subcategory->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endif
                @endforeach
            </ul>
        </aside>
        
        <!-- Основной контент -->
        <main class="catalog-content">

            <!-- КНОПКА КАТЕГОРИЙ (ТОЛЬКО МОБИЛКА) -->
            <button class="category-toggle" id="categoryToggle">
                ☰ Категории
            </button>

            <!-- Заголовок рекомендаций -->
            <h2 class="recommendations-title">Рекомендации для вас</h2>

            <!-- Рекомендации -->
            <div class="recommendations-section">
                @auth
                    @if($recommendedProducts->isNotEmpty())
                        <div class="product-grid">
                            @foreach($recommendedProducts as $product)
                                <div class="product-card">
                                    <div class="product-image">
                                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name">{{ $product->name }}</h3>
                                        <p class="product-price">{{ number_format($product->price, 2) }}</p>
                                        <a href="{{ route('product.show', $product->id) }}" class="btn btn-view">Подробнее</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="no-recommendations">Вы пока не просмотрели достаточно товаров для рекомендаций.</p>
                    @endif
                @else
                    <p class="no-recommendations">Авторизуйтесь, чтобы увидеть персональные рекомендации.</p>
                @endauth
            </div>
        </main>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Добавим плавную прокрутку при клике на категорию
    document.querySelectorAll('.category-link, .subcategory-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            window.location.href = href;
        });
    });
        const wrapper = document.querySelector(".catalog-wrapper");
        const toggle = document.getElementById("categoryToggle");
        const overlay = document.getElementById("categoryOverlay");

        toggle.addEventListener("click", () => {
            wrapper.classList.add("sidebar-open");
            document.body.classList.add("sidebar-open");
        });

        overlay.addEventListener("click", () => {
            wrapper.classList.remove("sidebar-open");
            document.body.classList.remove("sidebar-open");
        });
</script>
@endsection