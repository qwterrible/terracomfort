

<?php $__env->startSection('title', 'Список товаров'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Список товаров</h1>
        <a href="<?php echo e(route('admin.create')); ?>" class="btn btn-success">Добавить товар</a>
    </div>

    <!-- Поиск -->
    <div class="search-bar">
        <input type="text" id="searchInput" class="form-control" placeholder="Поиск по названию..." onkeyup="searchTable()">
    </div>

    <table class="table table-striped table-hover table-loading" id="productTable">
        <thead class="table-dark">
            <tr>
                <th>Фото</th>
                <th>Название</th>
                <th>Цена</th>
                <th>Категория</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <?php if($product->image): ?>
                            <img src="<?php echo e(Storage::url($product->image)); ?>" width="50" class="rounded">
                        <?php else: ?>
                            <span class="text-muted">Нет фото</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($product->name); ?></td>
                    <td><?php echo e(number_format($product->price, 0, '.', ' ')); ?> ₽</td>
                    <td><?php echo e(optional($product->category)->name ?? 'Без категории'); ?></td>
                    <td>
                        <a href="#" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#productModal<?php echo e($product->id); ?>">Просмотр</a>
                        <a href="<?php echo e(route('admin.edit', $product->id)); ?>" class="btn btn-warning btn-sm">Редактировать</a>
                        <form action="<?php echo e(route('admin.delete', $product->id)); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Вы уверены?')">Удалить</button>
                        </form>
                    </td>
                </tr>

                <!-- Модальное окно для быстрого просмотра -->
                <div class="modal fade" id="productModal<?php echo e($product->id); ?>" tabindex="-1" aria-labelledby="productModalLabel<?php echo e($product->id); ?>" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="productModalLabel<?php echo e($product->id); ?>"><?php echo e($product->name); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p><strong>Описание:</strong> <?php echo e($product->description ?? 'Описание отсутствует'); ?></p>
                                <p><strong>Цена:</strong> <?php echo e(number_format($product->price, 0, '.', ' ')); ?> ₽</p>
                                <p><strong>Категория:</strong> <?php echo e(optional($product->category)->name ?? 'Без категории'); ?></p>
                                <?php if($product->image): ?>
                                    <img src="<?php echo e(Storage::url($product->image)); ?>" alt="<?php echo e($product->name); ?>" class="img-fluid rounded mb-2">
                                <?php endif; ?>
                                <h6>Характеристики:</h6>
                                <?php $__empty_2 = true; $__currentLoopData = $product->characteristics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $char): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <p><strong><?php echo e($char->characteristic->name); ?>:</strong> <?php echo e($char->value); ?></p>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                    <p>Характеристики отсутствуют.</p>
                                <?php endif; ?>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="text-center">Нет товаров</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    // Анимация загрузки таблицы
    window.addEventListener('load', function() {
        const table = document.querySelector('#productTable');
        if (table) {
            table.style.opacity = '1';
        }
    });

    // Функция поиска
    function searchTable() {
        let input = document.getElementById('searchInput').value.toLowerCase();
        let table = document.getElementById('productTable');
        let tr = table.getElementsByTagName('tr');

        for (let i = 1; i < tr.length; i++) {
            let td = tr[i].getElementsByTagName('td')[1]; // Индекс 1 — столбец с названием
            if (td) {
                let text = td.textContent || td.innerText;
                tr[i].style.display = text.toLowerCase().includes(input) ? '' : 'none';
            }
        }
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\OSPanel\domains\localhost\terracomfort\resources\views/admin/products/index.blade.php ENDPATH**/ ?>