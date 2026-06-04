

<?php $__env->startSection('title', 'Идеи'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Секция с фильтрами и кнопкой "Загрузить ещё" -->
    <section class="filters-section mt-4">
        <div class="custom-container">
            <!-- Фильтры -->
            <div class="filter-buttons">
                <button class="filter-btn active">Все</button>
                <button class="filter-btn">Спальня</button>
                <button class="filter-btn">Гостиная</button>
                <button class="filter-btn">Кухня</button>
                <button class="filter-btn">Рабочее место</button>
                <button class="filter-btn">Уличное</button>
                <button class="filter-btn">Ванная</button>
                <button class="filter-btn">Детская</button>
                <button class="filter-btn">Столовая</button>
                <button class="filter-btn">Коридор</button>
                <button class="filter-btn">Прачечная</button>
            </div>

            <!-- Секция с фотографиями и маркерами -->
            <div class="ideas-grid-section">
                <div class="ideas-grid">
                    <!-- Карточка 1 -->
                    <div class="ideas-item">
                        <img src="<?php echo e(asset('images/idei/1.jpg')); ?>"  class="ideas-img" loading="lazy">
                        <div class="markers">
                            <div class="marker" style="top: 70%; left: 60%;" data-product="Диван" data-price="29,998" data-link="http://node1.nightmind.ru:25567/product/11"></div>
                            <div class="marker" style="top: 20%; left: 40%;" data-product="Канвас" data-price="3999" data-link="http://node1.nightmind.ru:25567/product/22"></div>
                        </div>
                    </div>

                    <!-- Карточка 2 -->
                    <div class="ideas-item">
                        <img src="<?php echo e(asset('images/idei/2.jpg')); ?>"  class="ideas-img" loading="lazy">
                        <div class="markers">
                            <div class="marker" style="top: 30%; left: 60%;" data-product="Кровать" ></div>
                            <div class="marker" style="top: 60%; left: 20%;" data-product="Столик" ></div>
                            <div class="marker" style="top: 70%; left: 70%;" data-product="Плед" ></div>
                        </div>
                    </div>

                    <!-- Карточка 3 -->
                    <div class="ideas-item">
                        <img src="<?php echo e(asset('images/idei/3.jpg')); ?>" class="ideas-img" loading="lazy">
                        <div class="markers">
                            <div class="marker" style="top: 70%; left: 55%;" data-product="Лампа"></div>
                        </div>
                    </div>

                    <!-- Карточка 4 -->
                    <div class="ideas-item">
                        <img src="<?php echo e(asset('images/idei/4.jpg')); ?>"  class="ideas-img" loading="lazy">
                        <div class="markers">
                            <div class="marker" style="top: 30%; left: 75%;" data-product="Растение" ></div>
                            <div class="marker" style="top: 90%; left: 55%;" data-product="Ковёр" ></div>
                            <div class="marker" style="top: 75%; left: 45%;" data-product="Кровать" ></div>
                        </div>
                    </div>

                    <!-- Карточка 5 -->
                    <div class="ideas-item">
                        <img src="<?php echo e(asset('images/idei/5.jpg')); ?>"  class="ideas-img" loading="lazy">
                        <div class="markers">
                            <div class="marker" style="top: 60%; left: 45%;" data-product="Стол" ></div>
                            <div class="marker" style="top: 20%; left: 35%;" data-product="Полка" ></div>
                            <div class="marker" style="top: 50%; left: 20%;" data-product="Шкаф" ></div>
                            <div class="marker" style="top: 55%; left: 85%;" data-product="Шкаф" ></div>
                        </div>
                    </div>

                    <!-- Карточка 6 -->
                    <div class="ideas-item">
                        <img src="<?php echo e(asset('images/idei/6.jpg')); ?>"  class="ideas-img" loading="lazy">
                        <div class="markers">
                            <div class="marker" style="top: 70%; left: 70%;" data-product="Диван" ></div>
                            <div class="marker" style="top: 55%; left: 45%;" data-product="Столик" ></div>
                            <div class="marker" style="top: 30%; left: 60%;" data-product="Шкаф" ></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Кнопка "Загрузить ещё" -->
            <div class="load-more-section">
                <button class="load-more-btn">Загрузить ещё</button>
            </div>
        </div>
    </section>

    <!-- Подключение CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('css/ideas.css')); ?>">

    <!-- Подключение JavaScript -->
    <script src="<?php echo e(asset('js/ideas.js')); ?>"></script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\OSPanel\domains\localhost\terracomfort\resources\views/ideas.blade.php ENDPATH**/ ?>