

<?php $__env->startSection('title', 'Личный кабинет'); ?>

<?php $__env->startSection('head'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/profile.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="profile-container">
    <div class="profile-header">
        <h1>Личный кабинет</h1>
        <div class="discount-badge">
            <i class="fas fa-tags"></i>
            <span>Ваша скидка: <?php echo e($discount); ?>%</span>
        </div>
    </div>

    <div class="profile-grid">
        <!-- Левая колонка - Аватар и информация -->
        <div class="profile-sidebar">
            <div class="avatar-section">
                <?php if($user->avatar): ?>
                    <img src="<?php echo e(Storage::url($user->avatar)); ?>" alt="<?php echo e($user->name); ?>" class="avatar-img">
                <?php else: ?>
                    <div class="avatar-placeholder">
                        <i class="fas fa-user fa-4x"></i>
                    </div>
                <?php endif; ?>
                
                <form action="<?php echo e(route('profile.avatar.update')); ?>" method="POST" enctype="multipart/form-data" class="avatar-form">
                    <?php echo csrf_field(); ?>
                    <label for="avatar" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-camera"></i> Сменить аватар
                    </label>
                    <input type="file" name="avatar" id="avatar" accept="image/*" style="display: none;" onchange="this.form.submit()">
                </form>
            </div>

            <div class="stats-card">
                <div class="stat-item">
                    <i class="fas fa-shopping-bag"></i>
                    <div>
                        <h3><?php echo e($totalOrders); ?></h3>
                        <p>Всего заказов</p>
                    </div>
                </div>
                <div class="stat-item">
                    <i class="fas fa-ruble-sign"></i>
                    <div>
                        <h3><?php echo e(number_format($totalSpent, 0, ',', ' ')); ?> ₽</h3>
                        <p>Потрачено всего</p>
                    </div>
                </div>
                <div class="stat-item">
                    <i class="fas fa-gift"></i>
                    <div>
                        <h3><?php echo e($discount); ?>%</h3>
                        <p>Персональная скидка</p>
                    </div>
                </div>
            </div>

            <div class="info-card">
                <h3>Уровни скидок</h3>
                <div class="discount-levels">
                    <div class="level">
                        <span>До 5 000 ₽</span>
                        <span class="discount-value">0%</span>
                    </div>
                    <div class="level">
                        <span>от 5 000 ₽</span>
                        <span class="discount-value">3%</span>
                    </div>
                    <div class="level">
                        <span>от 15 000 ₽</span>
                        <span class="discount-value">5%</span>
                    </div>
                    <div class="level">
                        <span>от 30 000 ₽</span>
                        <span class="discount-value">7%</span>
                    </div>
                    <div class="level">
                        <span>от 50 000 ₽</span>
                        <span class="discount-value">10%</span>
                    </div>
                    <div class="level highlight">
                        <span>от 100 000 ₽</span>
                        <span class="discount-value">15%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Правая колонка - Основной контент -->
        <div class="profile-content">
            <!-- Вкладки -->
            <div class="profile-tabs">
                <button class="tab-btn active" data-tab="profile">Профиль</button>
                <button class="tab-btn" data-tab="addresses">Адреса доставки</button>
                <button class="tab-btn" data-tab="orders">Мои заказы</button>
            </div>

            <!-- Вкладка Профиль - ИСПРАВЛЕННАЯ ФОРМА -->
            <!-- Вкладка Профиль -->
            <div class="tab-content active" id="profile-tab">
                <form action="<?php echo e(route('profile.update')); ?>" method="POST" class="profile-form">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    
                    <div class="form-group">
                        <label for="name">Имя</label>
                        <input type="text" name="name" id="name" value="<?php echo e(old('name', $user->name)); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" value="<?php echo e($user->email); ?>" disabled>
                        <small>Email нельзя изменить</small>
                    </div>

                    <div class="form-group">
                        <label for="phone">Телефон</label>
                        <input type="tel" name="phone" id="phone" value="<?php echo e(old('phone', $user->phone)); ?>">
                    </div>

                    <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                </form>
            </div>

            <!-- Вкладка Адреса -->
            <div class="tab-content" id="addresses-tab">
                <button class="btn btn-primary mb-3" onclick="showAddAddressModal()">
                    <i class="fas fa-plus"></i> Добавить адрес
                </button>

                <div class="addresses-list">
                    <?php $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $address): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="address-card <?php echo e($address->is_default ? 'default' : ''); ?>">
                            <div class="address-header">
                                <h4>
                                    <?php if($address->title): ?>
                                        <?php echo e($address->title); ?>

                                    <?php else: ?>
                                        Адрес <?php echo e($loop->iteration); ?>

                                    <?php endif; ?>
                                    <?php if($address->is_default): ?>
                                        <span class="badge-default">По умолчанию</span>
                                    <?php endif; ?>
                                </h4>
                                <div class="address-actions">
                                    <button onclick="editAddress(<?php echo e($address->id); ?>)" class="btn-icon">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="<?php echo e(route('profile.address.delete', $address)); ?>" method="POST" style="display: inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn-icon" onclick="return confirm('Удалить адрес?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <p class="address-full"><?php echo e($address->full_address); ?></p>
                            <?php if(!$address->is_default): ?>
                                <form action="<?php echo e(route('profile.address.update', $address)); ?>" method="POST" style="display: inline;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <input type="hidden" name="is_default" value="1">
                                    <input type="hidden" name="city" value="<?php echo e($address->city); ?>">
                                    <input type="hidden" name="street" value="<?php echo e($address->street); ?>">
                                    <input type="hidden" name="house" value="<?php echo e($address->house); ?>">
                                    <input type="hidden" name="apartment" value="<?php echo e($address->apartment); ?>">
                                    <button type="submit" class="btn-sm btn-outline-primary mt-2">Сделать основным</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Вкладка Заказы -->
            <div class="tab-content" id="orders-tab">
                <?php if($orders->isEmpty()): ?>
                    <div class="empty-orders">
                        <i class="fas fa-box-open"></i>
                        <p>У вас пока нет заказов</p>
                        <a href="<?php echo e(route('catalog')); ?>" class="btn btn-primary">Перейти к покупкам</a>
                    </div>
                <?php else: ?>
                    <div class="orders-list">
                        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="order-card">
                                <div class="order-header">
                                    <div class="order-info">
                                        <span class="order-number">Заказ #<?php echo e($order->order_number ?? $order->id); ?></span>
                                        <span class="order-date"><?php echo e($order->created_at->format('d.m.Y H:i')); ?></span>
                                    </div>
                                    <div class="order-status">
                                        <span class="status status-<?php echo e($order->status); ?>">
                                            <?php switch($order->status):
                                                case ('pending'): ?> Ожидает обработки <?php break; ?>
                                                <?php case ('processing'): ?> В обработке <?php break; ?>
                                                <?php case ('shipped'): ?> Отправлен <?php break; ?>
                                                <?php case ('delivered'): ?> Доставлен <?php break; ?>
                                                <?php case ('cancelled'): ?> Отменен <?php break; ?>
                                                <?php default: ?> <?php echo e($order->status); ?>

                                            <?php endswitch; ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="order-details">
                                    <div class="order-items-preview">
                                        <?php $__currentLoopData = $order->items->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="preview-item"><?php echo e($item->product->name); ?></div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($order->items->count() > 3): ?>
                                            <div class="preview-more">+ еще <?php echo e($order->items->count() - 3); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="order-total">
                                        <div class="original-price">Сумма: <?php echo e(number_format($order->original_amount ?? $order->total_amount, 2)); ?> ₽</div>
                                        <?php if(isset($order->discount_percent) && $order->discount_percent > 0): ?>
                                            <div class="discount-info">Скидка <?php echo e($order->discount_percent); ?>%: -<?php echo e(number_format($order->discount_amount ?? 0, 2)); ?> ₽</div>
                                        <?php endif; ?>
                                        <div class="final-price">Итого: <strong><?php echo e(number_format($order->total_amount, 2)); ?> ₽</strong></div>
                                    </div>
                                </div>
                                <div class="order-actions">
                                    <a href="<?php echo e(route('profile.order.details', $order)); ?>" class="btn btn-sm btn-outline-primary">Детали заказа</a>
                                    <?php if($order->status === 'pending'): ?>
                                        <form action="<?php echo e(route('order.cancel', $order)); ?>" method="POST" style="display: inline;">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Отменить заказ?')">Отменить</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php echo e($orders->links()); ?>

                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно для добавления/редактирования адреса -->
<div id="addressModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Добавить адрес</h3>
            <span class="close">&times;</span>
        </div>
        <form id="addressForm" method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <div class="form-group">
                <label for="modal_title">Название адреса (необязательно)</label>
                <input type="text" name="title" id="modal_title" placeholder="Например: Дом, Работа">
            </div>
            <div class="form-group">
                <label for="modal_city">Город *</label>
                <input type="text" name="city" id="modal_city" required>
            </div>
            <div class="form-group">
                <label for="modal_street">Улица *</label>
                <input type="text" name="street" id="modal_street" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="modal_house">Дом *</label>
                    <input type="text" name="house" id="modal_house" required>
                </div>
                <div class="form-group">
                    <label for="modal_apartment">Квартира</label>
                    <input type="text" name="apartment" id="modal_apartment">
                </div>
            </div>
            <div class="form-group">
                <label for="modal_postal_code">Почтовый индекс</label>
                <input type="text" name="postal_code" id="modal_postal_code">
            </div>
            <div class="form-group checkbox">
                <label>
                    <input type="checkbox" name="is_default" value="1"> Сделать адресом по умолчанию
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Сохранить</button>
        </form>
    </div>
</div>

<script>
// Переключение вкладок
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const tabId = btn.dataset.tab;
        
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        
        btn.classList.add('active');
        document.getElementById(`${tabId}-tab`).classList.add('active');
    });
});

// Модальное окно для адресов
const modal = document.getElementById('addressModal');
const closeBtn = document.querySelector('.close');

function showAddAddressModal() {
    document.getElementById('modalTitle').textContent = 'Добавить адрес';
    document.getElementById('addressForm').action = "<?php echo e(route('profile.address.add')); ?>";
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('addressForm').reset();
    modal.style.display = 'block';
}

function editAddress(id) {
    document.getElementById('modalTitle').textContent = 'Редактировать адрес';
    document.getElementById('addressForm').action = `/profile/address/${id}`;
    document.getElementById('formMethod').value = 'PUT';
    modal.style.display = 'block';
}

closeBtn.onclick = function() {
    modal.style.display = 'none';
}

window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}

<?php if(session('success')): ?>
    alert('<?php echo e(session('success')); ?>');
<?php endif; ?>
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\OSPanel\domains\localhost\terracomfort\resources\views/profile/index.blade.php ENDPATH**/ ?>