<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Магазин мебели')</title>
    <link rel="icon" border-radius: 15px; href="/images/main1.png">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Иконки FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Подключение кастомных стилей -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    
    <!-- Стили для чат-бота -->
    <link href="{{ asset('css/chatbot.css') }}" rel="stylesheet">

    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">

    @yield('head')
    @yield('styles')
</head>
<body>

<header class="navbar navbar-expand-lg navbar-dark bg-black">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="fa-solid fa-couch"></i> Terra
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Переключить навигацию">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('catalog') }}">Каталог</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('ideas') }}">Идеи</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('cart') }}">Корзина</a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('order.index') }}">Заказы</a>
                    </li>
                    <li class="nav-item" style="--item-index: 4;">
                        <a class="nav-link" href="{{ route('profile.index') }}">
                            <i class="fas fa-user"></i> {{ Auth::user()->name }}
                        </a>
                    </li>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link">Выход</button>
                        </form>
                    </li>
                @endauth
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Вход</a>
                    </li>
                @endguest
            </ul>
        </div>

        <div class="header-controls">
            <button class="theme-toggle" id="themeToggle">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
        </div>
    </div>
</header>

<!-- Контент -->
<div class="container content-wrapper">
    @yield('content')
    
    <!-- Чат-бот -->
    <div class="chatbot-wrapper" id="chatbotWrapper">
        <div class="chatbot-container">
            <div class="chatbot-header">
                <h2 class="chatbot-title">Задать вопрос боту</h2>
                <button class="chatbot-close">×</button>
            </div>
            <div class="chatbot-messages" id="chatbotMessages">
                <div class="message bot-message">Здравствуйте! Задайте свой вопрос, и я постараюсь помочь. 😊</div>
            </div>
            <div class="chatbot-suggestions" id="chatbotSuggestions"></div>
            <div class="chatbot-input">
                <input type="text" id="chatbotInput" placeholder="Введите ваш вопрос..." autocomplete="off">
                <button id="chatbotSend">Отправить</button>
            </div>
        </div>
        <button class="chatbot-toggle" id="chatbotToggle">
            <i class="fas fa-comment"></i>
        </button>
    </div>
</div>

<!-- Футер -->
<footer>
    <div class="footer-container">
        <div class="footer-section">
            <h2>Присоединяйтесь к нам.</h2>
        </div>
        
        <div class="footer-links">
            <div class="footer-column">
                <h3>О нас</h3>
                <ul>
                    <li><a href="#">Наша история</a></li>
                    <li><a href="#">Где нас найти</a></li>
                    <li><a href="#">Устойчивое развитие</a></li>
                    <li><a href="#">Карьера</a></li>
                    <li><a href="#">Контакты</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>Служба поддержки</h3>
                <ul>
                    <li><a href="#">Цены и платежи</a></li>
                    <li><a href="#">Доставка</a></li>
                    <li><a href="#">Политика возврата</a></li>
                    <li><a href="#">Условия использования</a></li>
                    <li><a href="#">Политика конфиденциальности</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>Социальные сети</h3>
                <ul>
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">LinkedIn</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-brand">
            <h2>Terracomfort</h2>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Подключение скрипта чат-бота -->
<script src="{{ asset('js/chatbot.js') }}"></script>

<!-- Скрипт для темы -->
<script src="{{ asset('js/theme.js') }}"></script>

@yield('scripts')
</body>
</html>