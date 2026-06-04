@extends('layout')

@section('title', 'Личный кабинет')

@section('head')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endsection

@section('content')
<div class="profile-container">
    <div class="profile-header">
        <h1>Личный кабинет</h1>
        <div class="discount-badge">
            <i class="fas fa-tags"></i>
            <span>Ваша скидка: {{ $discount }}%</span>
        </div>
    </div>

    <div class="profile-grid">
        <!-- Левая колонка - Аватар и информация -->
        <div class="profile-sidebar">
            <div class="avatar-section">
                @if($user->avatar)
                    <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" class="avatar-img">
                @else
                    <div class="avatar-placeholder">
                        <i class="fas fa-user fa-4x"></i>
                    </div>
                @endif
                
                <form action="{{ route('profile.avatar.update') }}" method="POST" enctype="multipart/form-data" class="avatar-form">
                    @csrf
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
                        <h3>{{ $totalOrders }}</h3>
                        <p>Всего заказов</p>
                    </div>
                </div>
                <div class="stat-item">
                    <i class="fas fa-ruble-sign"></i>
                    <div>
                        <h3>{{ number_format($totalSpent, 0, ',', ' ') }} ₽</h3>
                        <p>Потрачено всего</p>
                    </div>
                </div>
                <div class="stat-item">
                    <i class="fas fa-gift"></i>
                    <div>
                        <h3>{{ $discount }}%</h3>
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
                <form action="{{ route('profile.update') }}" method="POST" class="profile-form">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="name">Имя</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" value="{{ $user->email }}" disabled>
                        <small>Email нельзя изменить</small>
                    </div>

                    <div class="form-group">
                        <label for="phone">Телефон</label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone) }}">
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
                    @foreach($addresses as $address)
                        <div class="address-card {{ $address->is_default ? 'default' : '' }}">
                            <div class="address-header">
                                <h4>
                                    @if($address->title)
                                        {{ $address->title }}
                                    @else
                                        Адрес {{ $loop->iteration }}
                                    @endif
                                    @if($address->is_default)
                                        <span class="badge-default">По умолчанию</span>
                                    @endif
                                </h4>
                                <div class="address-actions">
                                    <button onclick="editAddress({{ $address->id }})" class="btn-icon">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ route('profile.address.delete', $address) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon" onclick="return confirm('Удалить адрес?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <p class="address-full">{{ $address->full_address }}</p>
                            @if(!$address->is_default)
                                <form action="{{ route('profile.address.update', $address) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="is_default" value="1">
                                    <input type="hidden" name="city" value="{{ $address->city }}">
                                    <input type="hidden" name="street" value="{{ $address->street }}">
                                    <input type="hidden" name="house" value="{{ $address->house }}">
                                    <input type="hidden" name="apartment" value="{{ $address->apartment }}">
                                    <button type="submit" class="btn-sm btn-outline-primary mt-2">Сделать основным</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Вкладка Заказы -->
            <div class="tab-content" id="orders-tab">
                @if($orders->isEmpty())
                    <div class="empty-orders">
                        <i class="fas fa-box-open"></i>
                        <p>У вас пока нет заказов</p>
                        <a href="{{ route('catalog') }}" class="btn btn-primary">Перейти к покупкам</a>
                    </div>
                @else
                    <div class="orders-list">
                        @foreach($orders as $order)
                            <div class="order-card">
                                <div class="order-header">
                                    <div class="order-info">
                                        <span class="order-number">Заказ #{{ $order->order_number ?? $order->id }}</span>
                                        <span class="order-date">{{ $order->created_at->format('d.m.Y H:i') }}</span>
                                    </div>
                                    <div class="order-status">
                                        <span class="status status-{{ $order->status }}">
                                            @switch($order->status)
                                                @case('pending') Ожидает обработки @break
                                                @case('processing') В обработке @break
                                                @case('shipped') Отправлен @break
                                                @case('delivered') Доставлен @break
                                                @case('cancelled') Отменен @break
                                                @default {{ $order->status }}
                                            @endswitch
                                        </span>
                                    </div>
                                </div>
                                <div class="order-details">
                                    <div class="order-items-preview">
                                        @foreach($order->items->take(3) as $item)
                                            <div class="preview-item">{{ $item->product->name }}</div>
                                        @endforeach
                                        @if($order->items->count() > 3)
                                            <div class="preview-more">+ еще {{ $order->items->count() - 3 }}</div>
                                        @endif
                                    </div>
                                    <div class="order-total">
                                        <div class="original-price">Сумма: {{ number_format($order->original_amount ?? $order->total_amount, 2) }} ₽</div>
                                        @if(isset($order->discount_percent) && $order->discount_percent > 0)
                                            <div class="discount-info">Скидка {{ $order->discount_percent }}%: -{{ number_format($order->discount_amount ?? 0, 2) }} ₽</div>
                                        @endif
                                        <div class="final-price">Итого: <strong>{{ number_format($order->total_amount, 2) }} ₽</strong></div>
                                    </div>
                                </div>
                                <div class="order-actions">
                                    <a href="{{ route('profile.order.details', $order) }}" class="btn btn-sm btn-outline-primary">Детали заказа</a>
                                    @if($order->status === 'pending')
                                        <form action="{{ route('order.cancel', $order) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Отменить заказ?')">Отменить</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    {{ $orders->links() }}
                @endif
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
            @csrf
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
    document.getElementById('addressForm').action = "{{ route('profile.address.add') }}";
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

@if(session('success'))
    alert('{{ session('success') }}');
@endif
</script>
@endsection