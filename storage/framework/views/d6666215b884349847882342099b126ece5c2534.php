<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> - Админ-панель</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
            transition: all 0.3s ease;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            padding-top: 20px;
            transition: all 0.3s ease;
        }
        .sidebar a {
            color: #ffffff;
            padding: 10px 20px;
            display: block;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .sidebar a:hover {
            background-color: #495057;
            color: #fff;
            border-radius: 5px;
        }
        .sidebar a i {
            margin-right: 10px;
            width: 20px;
        }
        .content {
            padding: 20px;
            transition: all 0.3s ease;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }
        .btn {
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .table-loading {
            opacity: 0;
            animation: fadeIn 0.5s forwards;
        }
        @keyframes fadeIn {
            to { opacity: 1; }
        }
        .stats-card {
            background-color: #fff;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
        }
        .search-bar {
            margin-bottom: 20px;
        }
        .sidebar .nav-section {
            margin-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 10px;
        }
        .sidebar .section-title {
            padding: 10px 20px;
            color: #adb5bd;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <h4 class="text-white text-center mb-4">Админ-панель</h4>
                
                <!-- Основные разделы -->
                <a href="<?php echo e(route('admin.index')); ?>"><i class="fas fa-home"></i> Главная</a>
                <a href="<?php echo e(route('admin.products')); ?>"><i class="fas fa-box"></i> Товары</a>
                <a href="<?php echo e(route('admin.create')); ?>"><i class="fas fa-plus"></i> Добавить товар</a>
                <a href="<?php echo e(route('admin.categories.index')); ?>"><i class="fas fa-folder"></i> Категории</a>
                
                <!-- Раздел Заказы -->
                <div class="nav-section">
                    <div class="section-title">Управление продажами</div>
                    <a href="<?php echo e(route('admin.orders')); ?>"><i class="fas fa-shopping-cart"></i> Заказы</a>
                </div>
            </div>

            <!-- Main content -->
            <div class="col-md-10 content">
                <div class="card p-4">
                    <h2><?php echo $__env->yieldContent('title'); ?></h2>
                    <?php if(session('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo e(session('success')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <?php if(session('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo e(session('error')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <?php echo $__env->yieldContent('content'); ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html><?php /**PATH E:\OSPanel\domains\localhost\terracomfort\resources\views/admin/admin.blade.php ENDPATH**/ ?>