

<?php $__env->startSection('title', 'Каталог'); ?>

<?php $__env->startSection('head'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/catalog.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="catalog-wrapper">
    <div class="category-overlay" id="categoryOverlay"></div>
    <div class="catalog-container">
        <!-- Боковая панель с категориями -->
        <aside class="category-sidebar">
            <h3 class="category-title">Категории</h3>
            <ul class="category-list">
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($category->parent_id === null): ?>
                        <li class="category-item">
                            <a href="<?php echo e(route('category.show', $category->id)); ?>" class="category-link <?php echo e(request()->route('category') == $category->id ? 'active' : ''); ?>">
                                <?php echo e($category->name); ?>

                            </a>
                            <?php
                                $subcategories = $categories->where('parent_id', $category->id);
                            ?>
                            <?php if($subcategories->isNotEmpty()): ?>
                                <ul class="subcategory-list">
                                    <?php $__currentLoopData = $subcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subcategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="subcategory-item">
                                            <a href="<?php echo e(route('category.show', $subcategory->id)); ?>" class="subcategory-link <?php echo e(request()->route('category') == $subcategory->id ? 'active' : ''); ?>">
                                                <?php echo e($subcategory->name); ?>

                                            </a>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            <?php endif; ?>
                        </li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                <?php if(auth()->guard()->check()): ?>
                    <?php if($recommendedProducts->isNotEmpty()): ?>
                        <div class="product-grid">
                            <?php $__currentLoopData = $recommendedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="product-card">
                                    <div class="product-image">
                                        <img src="<?php echo e(Storage::url($product->image)); ?>" alt="<?php echo e($product->name); ?>">
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><?php echo e($product->name); ?></h3>
                                        <p class="product-price"><?php echo e(number_format($product->price, 2)); ?></p>
                                        <a href="<?php echo e(route('product.show', $product->id)); ?>" class="btn btn-view">Подробнее</a>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <p class="no-recommendations">Вы пока не просмотрели достаточно товаров для рекомендаций.</p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="no-recommendations">Авторизуйтесь, чтобы увидеть персональные рекомендации.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\OSPanel\domains\localhost\terracomfort\resources\views/catalog.blade.php ENDPATH**/ ?>