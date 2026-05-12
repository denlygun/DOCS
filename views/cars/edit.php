<?php ?>
<div class="container mt-4">
    <h2 class="mb-4">
        <i class="fa-solid fa-pen-to-square"></i> Редагувати автомобіль
        <small class="text-muted">
            - <?= htmlspecialchars(($car->brand ?? '') . ' ' . ($car->model ?? '')) ?>
        </small>
    </h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-6">
            <label for="brand" class="form-label">Марка*</label>
            <input type="text" class="form-control" id="brand" name="brand"
                   value="<?= htmlspecialchars($car->brand ?? '') ?>" required>
        </div>

        <div class="col-md-6">
            <label for="model" class="form-label">Модель*</label>
            <input type="text" class="form-control" id="model" name="model"
                   value="<?= htmlspecialchars($car->model ?? '') ?>" required>
        </div>

        <div class="col-md-4">
            <label for="year" class="form-label">Рік*</label>
            <input type="number" class="form-control" id="year" name="year"
                   min="1900" max="2025" value="<?= htmlspecialchars($car->year ?? '') ?>" required>
        </div>

        <div class="col-md-8">
            <label for="vin" class="form-label">VIN-код*</label>
            <input type="text" class="form-control" id="vin" name="vin"
                   maxlength="17" value="<?= htmlspecialchars($car->vin ?? '') ?>" required>
        </div>

        <div class="col-md-6">
            <label for="price" class="form-label">Ціна (грн)*</label>
            <input type="number" class="form-control" id="price" name="price"
                   step="0.01" min="0" value="<?= htmlspecialchars($car->price ?? '') ?>" required>
        </div>

        <div class="col-md-6">
            <label for="color" class="form-label">Колір</label>
            <input type="text" class="form-control" id="color" name="color"
                   value="<?= htmlspecialchars($car->color ?? '') ?>">
        </div>

        <div class="col-md-4">
            <label for="category_id" class="form-label">Категорія</label>
            <select class="form-select" id="category_id" name="category_id">
                <option value="1" <?= ($car->category_id ?? '') == '1' ? 'selected' : '' ?>>Седан</option>
                <option value="2" <?= ($car->category_id ?? '') == '2' ? 'selected' : '' ?>>SUV</option>
                <option value="3" <?= ($car->category_id ?? '') == '3' ? 'selected' : '' ?>>Електро</option>
                <option value="4" <?= ($car->category_id ?? '') == '5' ? 'selected' : '' ?>>Купе</option>
                <option value="5" <?= ($car->category_id ?? '') == '5' ? 'selected' : '' ?>>Кабріолет</option>
                <option value="6" <?= ($car->category_id ?? '') == '6' ? 'selected' : '' ?>>Універсал</option>
                <option value="7" <?= ($car->category_id ?? '') == '7' ? 'selected' : '' ?>>Пікап</option>
                <option value="8" <?= ($car->category_id ?? '') == '8' ? 'selected' : '' ?>>Мінівен</option>
                <option value="9" <?= ($car->category_id ?? '') == '9' ? 'selected' : '' ?>>Хетчбек</option>
                <option value="10" <?= ($car->category_id ?? '') == '10' ? 'selected' : '' ?>>Кросовер</option>
            </select>
        </div>

        <div class="col-md-4">
            <label for="engine_type" class="form-label">Тип двигуна</label>
            <select class="form-select" id="engine_type" name="engine_type">
                <option value="">Оберіть тип</option>
                <option value="Бензин" <?= ($car->engine_type ?? '') == 'Бензин' ? 'selected' : '' ?>>Бензин</option>
                <option value="Дизель" <?= ($car->engine_type ?? '') == 'Дизель' ? 'selected' : '' ?>>Дизель</option>
                <option value="Електро" <?= ($car->engine_type ?? '') == 'Електро' ? 'selected' : '' ?>>Електро</option>
                <option value="Гібрид" <?= ($car->engine_type ?? '') == 'Гібрид' ? 'selected' : '' ?>>Гібрид</option>
            </select>
        </div>

        <div class="col-md-4">
            <label for="engine_capacity" class="form-label">Об'єм двигуна (л)</label>
            <input type="number" class="form-control" id="engine_capacity" name="engine_capacity"
                   step="0.1" min="0" value="<?= htmlspecialchars($car->engine_capacity ?? '') ?>">
        </div>

        <div class="col-md-6">
            <label for="transmission" class="form-label">Коробка передач</label>
            <select class="form-select" id="transmission" name="transmission">
                <option value="">Оберіть тип</option>
                <option value="Автомат" <?= ($car->transmission ?? '') == 'Автомат' ? 'selected' : '' ?>>Автомат</option>
                <option value="Механіка" <?= ($car->transmission ?? '') == 'Механіка' ? 'selected' : '' ?>>Механіка</option>
                <option value="Варіатор" <?= ($car->transmission ?? '') == 'Варіатор' ? 'selected' : '' ?>>Варіатор</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="stock" class="form-label">Наявність</label>
            <select class="form-select" id="stock" name="stock">
                <option value="Доступне для покупки" <?= ($car->stock ?? '') == 'Доступне для покупки' ? 'selected' : '' ?>>Доступне для покупки</option>
                <option value="Продано" <?= ($car->stock ?? '') == 'Продано' ? 'selected' : '' ?>>Продано</option>
                <option value="Резерв" <?= ($car->stock ?? '') == 'Резерв' ? 'selected' : '' ?>>Резерв</option>
            </select>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-image"></i> Зображення автомобіля</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($car->image_url)): ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Поточне зображення:</label>
                            <div class="mb-2">
                                <img src="<?= htmlspecialchars($car->image_url) ?>"
                                     alt="Поточне зображення"
                                     style="max-width: 200px; max-height: 150px; object-fit: cover; border: 1px solid #ddd; border-radius: 5px;">
                            </div>
                        </div>
                    <?php endif; ?>

                    <label for="image" class="form-label">
                        <?= !empty($car->image_url) ? 'Замінити зображення (залиште порожнім, щоб зберегти поточне)' : 'Завантажити зображення' ?>
                    </label>
                    <input type="file" class="form-control" id="image" name="image"
                           accept="image/*" onchange="previewImage(this)">
                    <small class="form-text text-muted">
                        Дозволені формати: JPG, PNG, GIF, WebP. Максимальний розмір: 5MB
                    </small>

                    <div id="imagePreview" class="mt-3" style="display: none;">
                        <label class="form-label fw-bold text-success">Нове зображення:</label>
                        <img id="preview" src="" alt="Попередній перегляд"
                             style="max-width: 200px; max-height: 150px; object-fit: cover; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Опис</label>
            <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($car->description ?? '') ?></textarea>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Зберегти зміни
            </button>
            <a href="/admin/cars" class="btn btn-secondary">
                <i class="fas fa-times"></i> Скасувати
            </a>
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