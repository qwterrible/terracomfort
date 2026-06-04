

<?php $__env->startSection('title', 'Админ-панель'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1 class="mb-4">Панель управления</h1>

    <!-- Статистика -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stats-card">
                <h5>Товары</h5>
                <p class="h3"><?php echo e($totalProducts); ?></p>
                <a href="<?php echo e(route('admin.products')); ?>" class="btn btn-sm btn-primary">Посмотреть</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card" style="border-left-color: #28a745;">
                <h5>Категории</h5>
                <p class="h3"><?php echo e($totalCategories); ?></p>
                <a href="<?php echo e(route('admin.categories.index')); ?>" class="btn btn-sm btn-success">Посмотреть</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card" style="border-left-color: #dc3545;">
                <h5>Характеристики</h5>
                <p class="h3"><?php echo e($totalCharacteristics); ?></p>
            </div>
        </div>
    </div>

    <!-- Дополнительная статистика -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="stats-card">
                <h5>Средняя цена товаров</h5>
                <p class="h3"><?php echo e(number_format($averagePrice, 0, '.', ' ')); ?> ₽</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stats-card" style="border-left-color: #ffca2c;">
                <h5>Самая популярная категория</h5>
                <p class="h3"><?php echo e($categoryLabels->first() ?? 'Нет данных'); ?> (<?php echo e($productCounts->first() ?? 0); ?> товаров)</p>
            </div>
        </div>
    </div>

    <!-- Графики -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card p-4">
                <h5>Распределение товаров по категориям</h5>
                <canvas id="productsByCategoryChart" height="200"></canvas>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card p-4">
                <h5>Динамика цен</h5>
                <canvas id="priceDistributionChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // График: Распределение товаров по категориям
    const ctx1 = document.getElementById('productsByCategoryChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($categoryLabels, 15, 512) ?>,
            datasets: [{
                label: 'Количество товаров',
                data: <?php echo json_encode($productCounts, 15, 512) ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Количество товаров'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Категории'
                    }
                }
            }
        }
    });

    // График: Динамика цен (гистограмма цен)
    const prices = <?php echo json_encode(App\Models\Product::pluck('price')->toArray(), 15, 512) ?>;
    // Обновляем диапазоны цен для рублей
    const priceBins = [0, 1000, 2000, 5000, 10000, 20000, 50000, 100000];
    const priceCounts = priceBins.slice(0, -1).map((bin, index) => {
        return prices.filter(price => price >= bin && price < priceBins[index + 1]).length;
    });

    const ctx2 = document.getElementById('priceDistributionChart').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: priceBins.slice(0, -1).map((bin, index) => `${bin.toLocaleString('ru-RU')} - ${priceBins[index + 1].toLocaleString('ru-RU')} ₽`),
            datasets: [{
                label: 'Количество товаров',
                data: priceCounts,
                backgroundColor: 'rgba(255, 99, 132, 0.6)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Количество товаров'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Диапазон цен (₽)'
                    }
                }
            }
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\OSPanel\domains\localhost\terracomfort\resources\views/admin/index.blade.php ENDPATH**/ ?>