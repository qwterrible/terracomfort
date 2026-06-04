@extends('admin.admin')

@section('title', 'Добавить товар')

@section('content')
<div class="container">
    <h1 class="mb-4">Добавить товар</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <!-- Левая колонка: текстовые поля -->
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Название:</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Описание:</label>
                    <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Цена:</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price') }}" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Категория:</label>
                    <select name="category_id" id="category-select" class="form-select" required onchange="loadCharacteristics()">
                        <option value="">Выберите категорию</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Характеристики -->
                <div id="characteristics-section" class="mb-3">
                    <label class="form-label">Характеристики:</label>
                    <div id="characteristics-container">
                        <!-- Здесь будут загруженные характеристики -->
                        <div id="new-characteristics">
                            <button type="button" class="btn btn-success mb-2" onclick="addNewCharacteristic()">Добавить характеристику</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Правая колонка: изображения -->
            <div class="col-md-6">
                <div class="mb-3 image-upload-section">
                    <label class="form-label">Изображения товара:</label>
                    <div class="image-upload-box">
                        <input type="file" name="images[]" id="image-input" class="form-control" multiple accept="image/*" onchange="previewImages(event)">
                        <small class="text-muted">Загрузите до 3 изображений (1 основное и 2 дополнительных).</small>
                    </div>

                    <div id="image-preview" class="d-flex flex-wrap gap-3 mt-3"></div>
                    <input type="hidden" name="main_image_index" id="main-image-index" value="0">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success btn-lg">Добавить товар</button>
    </form>
</div>

<style>
    .image-upload-section {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .image-upload-box {
        position: relative;
        border: 2px dashed #ced4da;
        border-radius: 8px;
        padding: 10px;
        text-align: center;
        background-color: #fff;
    }

    .image-upload-box input[type="file"] {
        display: block;
        margin: 0 auto;
    }

    .image-preview-item {
        position: relative;
        width: 120px;
        height: 120px;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .image-preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .main-image-label {
        position: absolute;
        top: 5px;
        left: 5px;
        background-color: #28a745;
        color: white;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 12px;
    }

    .image-preview-item input[type="radio"] {
        position: absolute;
        bottom: 5px;
        left: 5px;
    }

    .characteristic-group {
        margin-bottom: 20px;
    }

    .characteristic-group h5 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 10px;
        color: #333;
    }

    .characteristic-item {
        margin-bottom: 10px;
        position: relative;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .characteristic-item label {
        font-weight: 500;
        color: #555;
        min-width: 150px;
    }

    .characteristic-item input {
        flex: 1;
    }

    .remove-characteristic {
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
    }
</style>

<script>
    function previewImages(event) {
        const preview = document.getElementById('image-preview');
        const mainImageIndexInput = document.getElementById('main-image-index');
        preview.innerHTML = '';

        const files = event.target.files;
        if (files.length > 3) {
            alert('Максимум 3 изображения: 1 основное и 2 дополнительных.');
            event.target.value = '';
            return;
        }

        Array.from(files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'image-preview-item';

                const img = document.createElement('img');
                img.src = e.target.result;
                div.appendChild(img);

                const label = document.createElement('span');
                label.className = 'main-image-label';
                label.textContent = 'Основное';
                if (index === parseInt(mainImageIndexInput.value)) {
                    div.appendChild(label);
                }

                const radio = document.createElement('input');
                radio.type = 'radio';
                radio.name = 'main_image_radio';
                radio.value = index;
                radio.checked = index === parseInt(mainImageIndexInput.value);
                radio.addEventListener('change', () => {
                    mainImageIndexInput.value = radio.value;
                    updateMainImageLabel();
                });
                div.appendChild(radio);

                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });

        function updateMainImageLabel() {
            const items = preview.querySelectorAll('.image-preview-item');
            items.forEach((item, idx) => {
                const label = item.querySelector('.main-image-label');
                if (label) label.remove();
                if (idx === parseInt(mainImageIndexInput.value)) {
                    const newLabel = document.createElement('span');
                    newLabel.className = 'main-image-label';
                    newLabel.textContent = 'Основное';
                    item.appendChild(newLabel);
                }
            });
        }
    }

    let characteristicCounter = 0;

    function addNewCharacteristic() {
        const container = document.getElementById('new-characteristics');
        const newCharDiv = document.createElement('div');
        newCharDiv.className = 'characteristic-group mb-3';

        const itemDiv = document.createElement('div');
        itemDiv.className = 'characteristic-item';

        const label = document.createElement('label');
        label.textContent = 'Новая характеристика:';
        itemDiv.appendChild(label);

        const inputName = document.createElement('input');
        inputName.type = 'text';
        inputName.name = `new_characteristics[${characteristicCounter}][name]`;
        inputName.className = 'form-control mb-1';
        inputName.placeholder = 'Название характеристики';
        itemDiv.appendChild(inputName);

        const inputValue = document.createElement('input');
        inputValue.type = 'text';
        inputValue.name = `new_characteristics[${characteristicCounter}][value]`;
        inputValue.className = 'form-control';
        inputValue.placeholder = 'Значение характеристики';
        itemDiv.appendChild(inputValue);

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'btn btn-danger btn-sm remove-characteristic mt-1';
        removeBtn.textContent = 'Удалить';
        removeBtn.onclick = function() {
            newCharDiv.remove();
        };
        itemDiv.appendChild(removeBtn);

        newCharDiv.appendChild(itemDiv);
        container.insertBefore(newCharDiv, container.firstChild.nextSibling);
        characteristicCounter++;
    }

    async function loadCharacteristics() {
        const categoryId = document.getElementById('category-select').value;
        const container = document.getElementById('characteristics-container');
        container.innerHTML = ''; // Очищаем контейнер

        // Сохраняем кнопку добавления новых характеристик
        const newCharDiv = document.createElement('div');
        newCharDiv.id = 'new-characteristics';
        const addButton = document.createElement('button');
        addButton.type = 'button';
        addButton.className = 'btn btn-success mb-2';
        addButton.textContent = 'Добавить характеристику';
        addButton.onclick = addNewCharacteristic;
        newCharDiv.appendChild(addButton);
        container.appendChild(newCharDiv);

        if (!categoryId) return;

        try {
            console.log('Отправляем запрос на: ', `/admin/categories/${categoryId}/characteristics/json`); // Отладка
            const response = await fetch(`/admin/categories/${categoryId}/characteristics/json`);
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            const characteristics = await response.json();
            console.log('Полученные характеристики:', characteristics); // Отладка

            const groupedCharacteristics = {};
            characteristics.forEach(char => {
                const group = char.group || 'Без группы';
                if (!groupedCharacteristics[group]) {
                    groupedCharacteristics[group] = [];
                }
                groupedCharacteristics[group].push(char);
            });

            for (const [group, chars] of Object.entries(groupedCharacteristics)) {
                const groupDiv = document.createElement('div');
                groupDiv.className = 'characteristic-group';

                const groupTitle = document.createElement('h5');
                groupTitle.textContent = group;
                groupDiv.appendChild(groupTitle);

                chars.forEach(char => {
                    const itemDiv = document.createElement('div');
                    itemDiv.className = 'characteristic-item';

                    const label = document.createElement('label');
                    label.textContent = char.name + ':';
                    itemDiv.appendChild(label);

                    const input = document.createElement('input');
                    input.type = 'text';
                    input.name = `characteristics[${char.id}]`;
                    input.className = 'form-control';
                    input.placeholder = `Введите значение для ${char.name}`;
                    itemDiv.appendChild(input);

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn btn-danger btn-sm remove-characteristic mt-1';
                    removeBtn.textContent = 'Удалить';
                    removeBtn.onclick = function() {
                        itemDiv.remove();
                    };
                    itemDiv.appendChild(removeBtn);

                    groupDiv.appendChild(itemDiv);
                });

                container.insertBefore(groupDiv, newCharDiv);
            }
        } catch (error) {
            console.error('Ошибка загрузки характеристик:', error);
        }
    }

    // Удаление характеристик при клике
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-characteristic')) {
            e.target.closest('.characteristic-item').remove();
        }
    });

    // Загружаем характеристики при загрузке страницы, если категория уже выбрана
    document.addEventListener('DOMContentLoaded', loadCharacteristics);
</script>
@endsection