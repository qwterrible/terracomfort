

<?php $__env->startSection('title', 'Корзина'); ?>

<?php $__env->startSection('head'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/cart.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="cart-container">
    <h1 class="cart-title">Ваша корзина</h1>
    
    <?php if($cartItems->isEmpty()): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <p>Корзина пуста.</p>
            <a href="<?php echo e(route('catalog')); ?>" class="btn btn-primary">Перейти к покупкам</a>
        </div>
    <?php else: ?>
        <div class="cart-table-container">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody id="cart-items">
                    <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="cart-item" data-id="<?php echo e($item->product->id); ?>">
                            <td><?php echo e($item->product->name); ?></td>
                            <td><?php echo e(number_format($item->product->price, 2)); ?></td>
                            <td>
                                <form action="<?php echo e(route('cart.remove', $item->product->id)); ?>" method="POST" class="remove-form">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div class="cart-footer">
            <a href="<?php echo e(route('order.index')); ?>" class="btn btn-success">Оформить заказ</a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    // Анимация появления элементов
    document.addEventListener('DOMContentLoaded', () => {
        const items = document.querySelectorAll('.cart-item');
        items.forEach((item, index) => {
            setTimeout(() => {
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
            }, index * 200);
        });

        // Обработка удаления товара
        document.querySelectorAll('.remove-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const row = form.closest('.cart-item');
                row.style.opacity = '0';
                row.style.transform = 'translateX(-100%)';
                row.style.transition = 'all 0.5s ease';

                setTimeout(() => {
                    fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({})
                    }).then(response => {
                        if (response.ok) {
                            row.remove();
                            const remainingItems = document.querySelectorAll('.cart-item');
                            if (!remainingItems.length) {
                                const container = document.querySelector('.cart-table-container');
                                const footer = document.querySelector('.cart-footer');
                                container.style.display = 'none';
                                footer.style.display = 'none';
                                document.querySelector('.cart-container').innerHTML += `
                                    <div class="empty-cart">
                                        <i class="fas fa-shopping-cart"></i>
                                        <p>Корзина пуста.</p>
                                        <a href="${window.location.origin}/catalog" class="btn btn-primary">Перейти к покупкам</a>
                                    </div>
                                `;
                            }
                        } else {
                            // Возвращаем элемент обратно в случае ошибки
                            row.style.opacity = '1';
                            row.style.transform = 'translateX(0)';
                            alert('Не удалось удалить товар из корзины');
                        }
                    }).catch(error => {
                        console.error('Ошибка:', error);
                        row.style.opacity = '1';
                        row.style.transform = 'translateX(0)';
                        alert('Произошла ошибка при удалении товара');
                    });
                }, 500);
            });
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\OSPanel\domains\localhost\terracomfort\resources\views/cart.blade.php ENDPATH**/ ?>