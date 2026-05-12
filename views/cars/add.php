<?php ?>
<div class="container mt-4">
    <h2 class="mb-4"><i class="fa-solid fa-pen-to-square"></i> Додати новий автомобіль</h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-6">
            <label for="brand" class="form-label">Марка*</label>
            <input type="text" class="form-control" id="brand" name="brand" required>
        </div>

        <div class="col-md-6">
            <label for="model" class="form-label">Модель*</label>
            <input type="text" class="form-control" id="model" name="model" required>
        </div>

        <div class="col-md-4">
            <label for="year" class="form-label">Рік*</label>
            <input type="number" class="form-control" id="year" name="year" min="1900" max="2025" required>
        </div>

        <div class="col-md-8">
            <label for="vin" class="form-label">VIN-код*</label>
            <input type="text" class="form-control" id="vin" name="vin" maxlength="17" required>
        </div>

        <div class="col-md-6">
            <label for="price" class="form-label">Ціна (грн)*</label>
            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required>
        </div>

        <div class="col-md-6">
            <label for="color" class="form-label">Колір</label>
            <input type="text" class="form-control" id="color" name="color">
        </div>

        <div class="col-md-4">
            <label for="category_id" class="form-label">Категорія</label>
            <select class="form-select" id="category_id" name="category_id">
                <option value="1">Седан</option>
                <option value="2">SUV</option>
                <option value="3">Електро</option>
                <option value="5">Купе</option>
                <option value="6">Кабріолет</option>
                <option value="6">Універсал</option>
                <option value="7">Пікап</option>
                <option value="8">Мінівен</option>
                <option value="9">Хетчбек</option>
                <option value="10">Кросовер</option>
            </select>
        </div>

        <div class="col-md-4">
            <label for="engine_type" class="form-label">Тип двигуна</label>
            <select class="form-select" id="engine_type" name="engine_type">
                <option value="">Оберіть тип</option>
                <option value="Бензин">Бензин</option>
                <option value="Дизель">Дизель</option>
                <option value="Електро">Електро</option>
                <option value="Гібрид">Гібрид</option>
            </select>
        </div>

        <div class="col-md-4">
            <label for="engine_capacity" class="form-label">Об'єм двигуна (л)</label>
            <input type="number" class="form-control" id="engine_capacity" name="engine_capacity" step="0.1" min="0">
        </div>

        <div class="col-md-6">
            <label for="transmission" class="form-label">Коробка передач</label>
            <select class="form-select" id="transmission" name="transmission">
                <option value="">Оберіть тип</option>
                <option value="Автомат">Автомат</option>
                <option value="Механіка">Механіка</option>
                <option value="Варіатор">Варіатор</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="stock" class="form-label">Наявність</label>
            <select class="form-select" id="stock" name="stock">
                <option value="Доступне для покупки">Доступне для покупки</option>
                <option value="Продано">Продано</option>
                <option value="Резерв">Резерв</option>
            </select>
        </div>

        <!-- Завантаження зображення -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-image"></i> Зображення автомобіля</h5>
                </div>
                <div class="card-body">
                    <label for="image" class="form-label">Завантажити зображення</label>
                    <input type="file" class="form-control" id="image" name="image"
                           accept="image/*" onchange="previewImage(this)">
                    <small class="form-text text-muted">
                        Дозволені формати: JPG, PNG, GIF, WebP. Максимальний розмір: 5MB
                    </small>

                    <!-- Попередній перегляд -->
                    <div id="imagePreview" class="mt-3" style="display: none;">
                        <img id="preview" src="" alt="Попередній перегляд"
                             style="max-width: 200px; max-height: 150px; object-fit: cover; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Опис</label>
            <textarea class="form-control" id="description" name="description" rows="4"></textarea>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-success">Додати автомобіль</button>
            <a href="/admin/cars" class="btn btn-secondary">Скасувати</a>
        </div>
    </form>
</div>

<script>
    function previewImage(input) {
        const preview = document.getElementById('preview');
        const previewDiv = document.getElementById('imagePreview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                previewDiv.style.display = 'block';
            }

            reader.readAsDataURL(input.files[0]);
        } else {
            previewDiv.style.display = 'none';
        }
    }
</script>