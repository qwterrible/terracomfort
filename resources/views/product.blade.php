@extends('layout')

@section('title', $product->name)

@section('content')
<div class="container mt-5 mb-5">
    <div class="row">
        <!-- Блок с текстовой информацией (слева) -->
        <div class="col-md-6 details-container">
            <div class="listing-header">
                <h1 class="product-title">{{ $product->name }}</h1>
                <div class="price-info">
                    <h3 class="price">{{ number_format($product->price, 2) }}</h3>
                </div>
            </div>

            <div class="description">
                <p class="lead text-wrap">{{ $product->description }}</p>
            </div>

            <div class="actions mt-4">
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="cart-form">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-lg">
                        Положить в корзину
                    </button>
                </form>

                <a href="{{ route('catalog') }}" class="btn btn-dark btn-lg">
                    ← Назад к каталогу
                </a>
            </div>

            <!-- Характеристики -->
            <div class="characteristics-section mt-5">
                <h2 class="characteristics-title" onclick="toggleCharacteristics()" style="cursor: pointer;">
                    Характеристики
                    <span id="toggle-icon" class="toggle-icon">▼</span>
                </h2>

                <div id="characteristics-content" class="characteristics-content" style="display: none;">
                    @php
                        $groupedCharacteristics = $product->characteristics
                            ->groupBy(function ($char) {
                                return $char->characteristic->group ?? 'Без группы';
                            });
                    @endphp

                    @forelse($groupedCharacteristics as $group => $chars)
                        <div class="characteristic-group">
                            <h3 class="group-title">{{ $group }}</h3>
                            <table class="characteristic-table">
                                @foreach($chars as $char)
                                    <tr>
                                        <td class="characteristic-name">{{ $char->characteristic->name }}</td>
                                        <td class="characteristic-value">{{ $char->value }}</td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    @empty
                        <p class="no-characteristics">Характеристики для этого товара отсутствуют.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Блок с фотографиями (справа) -->
        <div class="col-md-6 image-container">
            @php
                $images = [];

                if ($product->image) {
                    $images[] = Storage::url($product->image);
                }

                if ($product->additional_images && count($product->additional_images) > 0) {
                    foreach ($product->additional_images as $img) {
                        $images[] = Storage::url($img);
                    }
                }
            @endphp

            @if(count($images) > 0)
                <div class="main-image-box position-relative">
                    <img id="main-slider-image"
                        src="{{ $images[0] }}"
                        alt="{{ $product->name }}"
                        class="img-fluid main-photo" />

                    @if(count($images) > 1)
                        <button class="slider-btn prev-btn" onclick="changeSlide(-1)">
                            ❮
                        </button>

                        <button class="slider-btn next-btn" onclick="changeSlide(1)">
                            ❯
                        </button>
                    @endif
                </div>

                <div class="gallery-strip">
                    @foreach($images as $index => $image)
                        <div class="thumb-wrapper">
                            <img src="{{ $image }}"
                                class="img-fluid thumb-photo"
                                onclick="setSlide({{ $index }})"
                                alt="Фото {{ $index + 1 }}">
                        </div>
                    @endforeach
                </div>

                <script>
                    const images = @json($images);
                    let currentSlide = 0;

                    function changeSlide(direction) {
                        currentSlide += direction;

                        if (currentSlide >= images.length) {
                            currentSlide = 0;
                        }

                        if (currentSlide < 0) {
                            currentSlide = images.length - 1;
                        }

                        document.getElementById('main-slider-image').src = images[currentSlide];
                    }

                    function setSlide(index) {
                        currentSlide = index;
                        document.getElementById('main-slider-image').src = images[currentSlide];
                    }
                </script>
            @else
                <p>Изображение отсутствует.</p>
            @endif
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('css/product.css') }}">

<script>
    function toggleCharacteristics() {
        const content = document.getElementById('characteristics-content');
        const icon = document.getElementById('toggle-icon');

        if (content.style.display === 'none' || content.style.display === '') {
            content.style.display = 'block';
            icon.classList.add('open');
        } else {
            content.style.display = 'none';
            icon.classList.remove('open');
        }
    }
</script>
@endsection