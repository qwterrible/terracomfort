

<?php $__env->startSection('title', $product->name); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5 mb-5">
    <div class="row">
        <!-- Блок с текстовой информацией (слева) -->
        <div class="col-md-6 details-container">
            <div class="listing-header">
                <h1 class="product-title"><?php echo e($product->name); ?></h1>
                <div class="price-info">
                    <h3 class="price"><?php echo e(number_format($product->price, 2)); ?></h3>
                </div>
            </div>

            <div class="description">
                <p class="lead text-wrap"><?php echo e($product->description); ?></p>
            </div>

            <div class="actions mt-4">
                <form action="<?php echo e(route('cart.add', $product->id)); ?>" method="POST" class="cart-form">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-primary btn-lg">
                        Положить в корзину
                    </button>
                </form>

                <a href="<?php echo e(route('catalog')); ?>" class="btn btn-dark btn-lg">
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
                    <?php
                        $groupedCharacteristics = $product->characteristics
                            ->groupBy(function ($char) {
                                return $char->characteristic->group ?? 'Без группы';
                            });
                    ?>

                    <?php $__empty_1 = true; $__currentLoopData = $groupedCharacteristics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $chars): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="characteristic-group">
                            <h3 class="group-title"><?php echo e($group); ?></h3>
                            <table class="characteristic-table">
                                <?php $__currentLoopData = $chars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $char): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="characteristic-name"><?php echo e($char->characteristic->name); ?></td>
                                        <td class="characteristic-value"><?php echo e($char->value); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </table>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="no-characteristics">Характеристики для этого товара отсутствуют.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Блок с фотографиями (справа) -->
        <div class="col-md-6 image-container">
            <?php
                $images = [];

                if ($product->image) {
                    $images[] = Storage::url($product->image);
                }

                if ($product->additional_images && count($product->additional_images) > 0) {
                    foreach ($product->additional_images as $img) {
                        $images[] = Storage::url($img);
                    }
                }
            ?>

            <?php if(count($images) > 0): ?>
                <div class="main-image-box position-relative">
                    <img id="main-slider-image"
                        src="<?php echo e($images[0]); ?>"
                        alt="<?php echo e($product->name); ?>"
                        class="img-fluid main-photo" />

                    <?php if(count($images) > 1): ?>
                        <button class="slider-btn prev-btn" onclick="changeSlide(-1)">
                            ❮
                        </button>

                        <button class="slider-btn next-btn" onclick="changeSlide(1)">
                            ❯
                        </button>
                    <?php endif; ?>
                </div>

                <div class="gallery-strip">
                    <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="thumb-wrapper">
                            <img src="<?php echo e($image); ?>"
                                class="img-fluid thumb-photo"
                                onclick="setSlide(<?php echo e($index); ?>)"
                                alt="Фото <?php echo e($index + 1); ?>">
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <script>
                    const images = <?php echo json_encode($images, 15, 512) ?>;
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
            <?php else: ?>
                <p>Изображение отсутствует.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?php echo e(asset('css/product.css')); ?>">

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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\OSPanel\domains\localhost\terracomfort\resources\views/product.blade.php ENDPATH**/ ?>