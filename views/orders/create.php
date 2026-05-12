<?php ?>
<div class="container mt-4">
    <h2 class="mb-4">
        <i class="fas fa-shopping-cart"></i> Оформлення замовлення
    </h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-5">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-car"></i> Автомобіль до замовлення
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($car->image_url)): ?>
                        <img src="<?= htmlspecialchars($car->image_url) ?>"
                             class="img-fluid rounded mb-3"
                             alt="<?= htmlspecialchars($car->brand . ' ' . $car->model) ?>">
                    <?php endif; ?>

                    <h4 class="text-primary">
                        <?= htmlspecialchars($car->brand . ' ' . $car->model) ?>
                    </h4>

                    <div class="row">
                        <div class="col-6">
                            <p><strong>Рік:</strong> <?= htmlspecialchars($car->year) ?></p>
                        </div>
                        <div class="col-6">
                            <p><strong>Колір:</strong> <?= htmlspecialchars($car->color ?: 'Не вказано') ?></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <p><strong>Двигун:</strong> <?= htmlspecialchars($car->engine_type ?: 'Не вказано') ?></p>
                        </div>
                        <div class="col-6">
                            <p><strong>КПП:</strong> <?= htmlspecialchars($car->transmission ?: 'Не вказано') ?></p>
                        </div>
                    </div>

                    <hr>

                    <h3 class="text-success text-center">
                        <i class="fas fa-hryvnia-sign"></i>
                        <?= number_format($car->price, 0, ',', ' ') ?> грн
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-file-alt"></i> Деталі замовлення
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" class="row g-3">
                        <div class="col-12">
                            <h6 class="text-muted border-bottom pb-2">
                                <i class="fas fa-user"></i> Дані замовника
                            </h6>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Ім'я</label>
                            <input type="text" class="form-control"
                                   value="<?= htmlspecialchars($user->firstname ?? '') ?>" readonly>
                            <small class="text-muted">Дані з профілю</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Прізвище</label>
                            <input type="text" class="form-control"
                                   value="<?= htmlspecialchars($user->lastname ?? '') ?>" readonly>
                            <small class="text-muted">Дані з профілю</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control"
                                   value="<?= htmlspecialchars($user->login ?? '') ?>" readonly>
                            <small class="text-muted">Дані з профілю</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Телефон</label>
                            <input type="tel" class="form-control"
                                   value="<?= htmlspecialchars($user->phone ?? '') ?>" readonly>
                            <small class="text-muted">Дані з профілю</small>
                        </div>

                        <div class="col-12 mt-4">
                            <h6 class="text-muted border-bottom pb-2">
                                <i class="fas fa-map-marker-alt"></i> Доставка
                            </h6>
                        </div>

                        <div class="col-12">
                            <label for="delivery_address" class="form-label">Адреса доставки</label>
                            <textarea class="form-control" id="delivery_address" name="delivery_address"
                                      rows="3" placeholder="Вкажіть адресу для доставки автомобіля"><?= htmlspecialchars($user->address) ?? '' ?></textarea>
                            <small class="text-muted">Ви можете змінити адресу доставки</small>
                        </div>

                        <div class="col-12 mt-4">
                            <h6 class="text-muted border-bottom pb-2">
                                <i class="fas fa-credit-card"></i> Оплата
                            </h6>
                        </div>

                        <div class="col-12">
                            <label for="payment_method" class="form-label">Спосіб оплати</label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option value="cash">Готівка при отриманні</option>
                                <option value="card">Банківська картка</option>
                                <option value="transfer">Банківський переказ</option>
                                <option value="credit">Кредит/Розстрочка</option>
                            </select>
                        </div>

                        <!-- Примітки -->
                        <div class="col-12 mt-4">
                            <h6 class="text-muted border-bottom pb-2">
                                <i class="fas fa-comments"></i> Додаткова інформація
                            </h6>
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label">Примітки до замовлення</label>
                            <textarea class="form-control" id="notes" name="notes"
                                      rows="3" placeholder="Додаткові побажання або коментарі до замовлення..."></textarea>
                        </div>

                        <!-- Підсумок -->
                        <div class="col-12 mt-4">
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle"></i> Важлива інформація:</h6>
                                <ul class="mb-0">
                                    <li>Після оформлення замовлення автомобіль буде зарезервовано</li>
                                    <li>Адміністратор зв'яжеться з вами для підтвердження</li>
                                    <li>Ви можете скасувати замовлення до його підтвердження</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Кнопки -->
                        <div class="col-12 mt-4">
                            <div class="d-flex gap-3 justify-content-end">
                                <a href="/cars/view?id=<?= $car->car_id ?>" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-arrow-left"></i> Назад
                                </a>
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-check"></i> Оформити замовлення
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Підтвердження замовлення
    document.querySelector('form').addEventListener('submit', function(e) {
        if (!confirm('Ви впевнені, що хочете оформити це замовлення?')) {
            e.preventDefault();
        }
    });
</script>