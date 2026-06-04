

<?php $__env->startSection('title', 'Главная'); ?>

<?php $__env->startSection('content'); ?>
<section class="hero-container">
    <div class="hero">
        <div class="hero-content">
            <h1 class="display-1 fw-bold text-light text-center">Terracomfort</h1>
        </div>

        <!-- Полупрозрачный блок с текстом и кнопкой -->
        <div class="hero-box">
            <p class="mb-2">Откройте для себя наш каталог мебели и найдите идеальные предметы для вашего дома.</p>
            <a href="<?php echo e(route('catalog')); ?>" class="btn btn-dark w-100">
                <i class="fa-solid fa-shopping-bag"></i> Перейти в каталог
            </a>
        </div>
    </div>
</section>

<!-- Новый раздел в стиле Modern Minimalist -->
<section class="modern-minimalist">
    <div class="container">
        <div class="row">
            <!-- Основное изображение -->
            <div class="col-lg-8 main-image">
                <img src="<?php echo e(asset('images/living-room.jpg')); ?>" alt="Современный интерьер" class="img-fluid rounded">
                <div class="overlay-text">Modern Minimalist</div>
            </div>

            <!-- Боковая панель с текстом и вторым изображением -->
            <div class="col-lg-4 side-content">
                <div class="text-box">
                    <span class="badge">Aesthetic</span>
                    <h2>В галерею элегантности</h2>
                    <p>Эстетичная мебель, где каждая деталь рассказывает свою историю стиля.</p>
                </div>
                <div class="sub-image">
                    <img src="<?php echo e(asset('images/chair.jpg')); ?>" alt="Кресло" class="img-fluid rounded">
                    <div class="overlay">
                        <span class="badge">Best Furniture</span>
                        <p>Наслаждайтесь искусством повседневной жизни</p>
                        <a href="#" class="arrow-link">→</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Статистический блок -->
        <div class="row stats text-center">
            <div class="col-3">
                <h2>500+</h2>
                <p>Продуктов</p>
            </div>
            <div class="col-3">
                <h2>20+</h2>
                <p>Проектов</p>
            </div>
            <div class="col-3">
                <h2>10m+</h2>
                <p>Довольных клиентов</p>
            </div>
            <div class="col-3">
                <h2>1st</h2>
                <p>По продажам</p>
            </div>
        </div>
    </div>
</section>

<!-- Новый раздел с фото и текстом -->
<section class="intro-section">
    <div class="container">
        <div class="row align-items-center">
            <!-- Фото -->
            <div class="col-lg-6">
                <div class="image-wrapper">
                    <img src="<?php echo e(asset('images/123.jpg')); ?>" alt="Мебель" class="intro-img">
                </div>
            </div>

            <!-- Текст -->
            <div class="col-lg-6 text-section">
                <p class="small-text">Современный стиль • Уют и комфорт</p>
                <h1 class="intro-title">Terracomfort — стиль и уют в вашем доме</h1>
                <p class="intro-text">Откройте для себя современные и элегантные решения для интерьера. Мы предлагаем уникальную мебель, которая подчеркнёт вашу индивидуальность.</p>
                <a href="<?php echo e(route('catalog')); ?>" class="btn btn-dark">Перейти в каталог →</a>
            </div>
        </div>
    </div>
</section>

<section class="collection-text-section">
    <div class="explore-container">
            <h2>Explore Our Proudly Collection</h2>
            <div class="collection-info">
                <p>Poliform will showcase its vision of contemporary architecture, interior design trends, and innovative living at Salone del Mobile.Milano 2024.</p>
                <a href="#" class="view-more-btn">View More →</a>
            </div>

    </div>
</section>

<section class="collection-grid-section">
    <div class="container">
        <div class="collection-grid">
            <div class="collection-item">
                <img src="<?php echo e(asset('images/mondrian.jpg')); ?>" alt="Mondrian">
                <div class="collection-title">Mondrian</div>
                <a href="#" class="arrow-link">→</a>
            </div>
            <div class="collection-item">
                <img src="<?php echo e(asset('images/nirnia.jpg')); ?>" alt="Nirnia">
                <div class="collection-title">Nirnia</div>
                <a href="#" class="arrow-link">→</a>
            </div>
            <div class="collection-item">
                <img src="<?php echo e(asset('images/artex.jpg')); ?>" alt="Artex">
                <div class="collection-title">Artex</div>
                <a href="#" class="arrow-link">→</a>
            </div>
            <div class="collection-item">
                <img src="<?php echo e(asset('images/brera.jpg')); ?>" alt="Brera">
                <div class="collection-title">Brera</div>
                <a href="#" class="arrow-link">→</a>
            </div>
            <div class="collection-item">
                <img src="<?php echo e(asset('images/alea-pro.jpg')); ?>" alt="Alea Pro">
                <div class="collection-title">Alea Pro</div>
                <a href="#" class="arrow-link">→</a>
            </div>
            <div class="collection-item">
                <img src="<?php echo e(asset('images/nirnia-2.jpg')); ?>" alt="Nirnia">
                <div class="collection-title">Nirnia</div>
                <a href="#" class="arrow-link">→</a>
            </div>
        </div>
    </div>
</section>

<!-- Подключение GSAP и анимации -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        gsap.registerPlugin(ScrollTrigger);

        // Анимация заголовка Terracomfort
        gsap.from(".hero-content h1", {
            y: 100,
            opacity: 0,
            duration: 1.5,
            ease: "power3.out"
        });

        // Анимация hero-box с "прыжком"
        gsap.from(".hero-box", {
            x: -50,
            opacity: 0,
            duration: 1,
            ease: "bounce.out",
            delay: 0.5
        });

        // Анимация основного изображения в modern-minimalist
        gsap.from(".main-image img", {
            scale: 0.8,
            opacity: 0,
            duration: 1.2,
            ease: "power2.out"
        });

        // Анимация бокового контента с эффектом "сдвига"
        gsap.from(".side-content > *", {
            x: 50,
            opacity: 0,
            duration: 1,
            stagger: 0.3,
            ease: "power3.out",
            delay: 0.5
        });

        // Анимация статистики с "подскоком"
        gsap.from(".stats .col-3", {
            y: 30,
            opacity: 0,
            duration: 0.8,
            ease: "back.out(1.7)",
            stagger: 0.2,
            scrollTrigger: {
                trigger: ".stats",
                start: "top 80%"
            }
        });

        // Анимация карточек коллекции
        gsap.from(".collection-item", {
            scale: 0.9,
            opacity: 0,
            duration: 0.8,
            ease: "power2.out",
            stagger: 0.15,
            scrollTrigger: {
                trigger: ".collection-grid",
                start: "top 80%"
            }
        });

        // Интерактивная анимация при наведении на карточки
        document.querySelectorAll(".collection-item").forEach(item => {
            item.addEventListener("mouseenter", () => {
                gsap.to(item.querySelector("img"), {
                    scale: 1.1,
                    duration: 0.5,
                    ease: "power2.out"
                });
            });
            item.addEventListener("mouseleave", () => {
                gsap.to(item.querySelector("img"), {
                    scale: 1,
                    duration: 0.5,
                    ease: "power2.out"
                });
            });
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\OSPanel\domains\localhost\terracomfort\resources\views/home.blade.php ENDPATH**/ ?>