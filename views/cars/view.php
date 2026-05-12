<?php
use models\Users;
use models\Favorites;

$userFavoriteIds = [];
if (Users::IsUserLogged()) {
    $currentUserId = $_SESSION['user_id'];
    $userFavoriteIds = Favorites::GetUserFavoriteIds($currentUserId);
}
?>
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card h-100">
                <div class="card-body p-0">
                    <?php if (!empty($car->image_url) && $car->image_url !== ''): ?>
                        <div class="position-relative">
                            <img id="carImage"
                                 src="<?= htmlspecialchars($car->image_url) ?>"
                                 class="w-100 h-auto"
                                 alt="<?= htmlspecialchars($car->brand . ' ' . $car->model) ?>"
                                 style="min-height: 400px; max-height: 770px; object-fit: cover; cursor: zoom-in;"
                                 onclick="openFullscreen()"
                                 onerror="this.src='/images/cars/no-image.jpg'; this.onerror=null;">

                            <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-75 text-white p-3">
                                <h4 class="mb-1"><?= htmlspecialchars($car->brand . ' ' . $car->model) ?></h4>
                                <p class="mb-0">Рік: <?= htmlspecialchars($car->year) ?> • VIN: <?= htmlspecialchars($car->vin) ?></p>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center bg-light" style="height: 400px;">
                            <div class="text-center text-muted">
                                <i class="fas fa-car fa-5x mb-3"></i>
                                <h5>Зображення відсутнє</h5>
                                <p>Фото автомобіля поки що немає</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="d-lg-none">
                <div class="card mt-4">
                    <div class="card-body text-center">
                        <h3 class="text-success mb-3">
                            <i class="fas fa-hryvnia-sign"></i>
                            <?= number_format($car->price, 0, ',', ' ') ?> грн
                        </h3>

                        <div class="row justify-content-center">
                            <div class="col-md-6 mb-2">
                                <span class="badge bg-<?= $car->stock === 'Доступне для покупки' ? 'success' : ($car->stock === 'Резерв' ? 'warning' : 'danger') ?> fs-6 p-2">
                                    <i class="fas fa-<?= $car->stock === 'Доступне для покупки' ? 'check-circle' : ($car->stock === 'Резерв' ? 'clock' : 'times-circle') ?>"></i>
                                    <?= htmlspecialchars($car->stock) ?>
                                </span>
                            </div>
                        </div>

                        <div class="mt-4">
                            <?php if ($car->stock === 'Доступне для покупки'): ?>
                                <?php if (Users::IsUserLogged()): ?>
                                    <?php if (\models\Orders::canUserOrder($_SESSION['user_id'])): ?>
                                        <a href="/orders/create/<?= $car->car_id ?>" class="btn btn-success btn-lg">
                                            <i class="fas fa-shopping-cart"></i> Замовити автомобіль
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-warning btn-lg" onclick="showProfileWarning()">
                                            <i class="fas fa-exclamation-triangle"></i> Заповніть профіль для замовлення
                                        </button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <button class="btn btn-primary btn-lg" onclick="showLoginWarning()">
                                        <i class="fas fa-sign-in-alt"></i> Увійдіть для замовлення
                                    </button>
                                <?php endif; ?>
                            <?php elseif ($car->stock === 'Резерв'): ?>
                                <button class="btn btn-warning btn-lg" disabled>
                                    <i class="fas fa-clock"></i> Автомобіль зарезервовано
                                </button>
                            <?php else: ?>
                                <button class="btn btn-danger btn-lg" disabled>
                                    <i class="fas fa-times-circle"></i> Автомобіль продано
                                </button>
                            <?php endif; ?>

                            <div class="mt-3">
                                <a href="/cars" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left"></i> Повернутися до каталогу
                                </a>
                            </div>
                        </div>

                        <?php if (!Users::IsUserLogged()): ?>
                            <div class="mt-4 p-3 bg-light rounded">
                                <h6 class="text-muted">
                                    <i class="fas fa-info-circle"></i> Для замовлення автомобіля необхідно:
                                </h6>
                                <ul class="list-unstyled text-start text-muted small">
                                    <li><i class="fas fa-check text-success me-2"></i> Зареєструватися або увійти в аккаунт</li>
                                    <li><i class="fas fa-check text-success me-2"></i> Заповнити контактну інформацію в профілі</li>
                                    <li><i class="fas fa-check text-success me-2"></i> Вибрати спосіб оплати</li>
                                </ul>
                                <div class="mt-3">
                                    <a href="/users/register" class="btn btn-outline-primary me-2">
                                        <i class="fas fa-user-plus"></i> Реєстрація
                                    </a>
                                    <a href="/users/login" class="btn btn-outline-success">
                                        <i class="fas fa-sign-in-alt"></i> Вхід
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sticky-top" style="top: 20px;">
                <!-- Ціна та статус -->
                <div class="card mb-3 border-primary">
                    <div class="card-body text-center">
                        <h2 class="text-primary mb-2"><?= number_format($car->price, 0, ',', ' ') ?> <small class="text-muted">грн</small></h2>
                        <span class="badge fs-6 <?= $car->stock == 'Доступне для покупки' ? 'bg-success' : ($car->stock == 'Продано' ? 'bg-danger' : 'bg-warning') ?>">
                            <?= htmlspecialchars($car->stock) ?>
                        </span>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fa-solid fa-clipboard"></i> Основна інформація</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td><strong>Марка:</strong></td>
                                <td><?= htmlspecialchars($car->brand) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Модель:</strong></td>
                                <td><?= htmlspecialchars($car->model) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Рік:</strong></td>
                                <td><?= htmlspecialchars($car->year) ?></td>
                            </tr>
                            <tr>
                                <td><strong>VIN:</strong></td>
                                <td><code style="font-size: 0.85em;"><?= htmlspecialchars($car->vin) ?></code></td>
                            </tr>
                            <tr>
                                <td><strong>Колір:</strong></td>
                                <td>
                                    <span class="d-inline-block me-2" style="width: 20px; height: 20px; background-color: <?= strtolower($car->color) ?>; border: 1px solid #ccc; border-radius: 3px;"></span>
                                    <?= htmlspecialchars($car->color) ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fa-solid fa-screwdriver-wrench"></i> Технічні характеристики</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td><strong>Двигун:</strong></td>
                                <td><?= htmlspecialchars($car->engine_type) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Об'єм:</strong></td>
                                <td><?= htmlspecialchars($car->engine_capacity) ?> л</td>
                            </tr>
                            <tr>
                                <td><strong>КПП:</strong></td>
                                <td><?= htmlspecialchars($car->transmission) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Категорія:</strong></td>
                                <td>
                                    <?php
                                    $categories = [1 => 'Седан', 2 => 'Електро', 3 => 'SUV'];
                                    echo $categories[$car->category_id] ?? 'Невідома';
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <?php if ($car->stock == 'Доступне для покупки'): ?>
                                <?php if (Users::IsUserLogged()): ?>
                                    <?php if (\models\Orders::canUserOrder($_SESSION['user_id'])): ?>
                                        <a href="/orders/create/<?= $car->car_id ?>" class="btn btn-success btn-lg">
                                            <i class="fas fa-shopping-cart"></i> Купити зараз
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-warning btn-lg" onclick="showProfileWarning()">
                                            <i class="fas fa-exclamation-triangle"></i> Заповніть профіль
                                        </button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <button class="btn btn-primary btn-lg" onclick="showLoginWarning()">
                                        <i class="fas fa-sign-in-alt"></i> Увійти
                                    </button>
                                <?php endif; ?>

                                <?php if (Users::IsUserLogged()): ?>
                                    <?php $isInFavorites = in_array($car->car_id, $userFavoriteIds); ?>
                                    <button class="btn <?= $isInFavorites ? 'btn-primary' : 'btn-outline-primary' ?> btn-sm favorite-btn"
                                            data-car-id="<?= $car->car_id ?>"
                                            data-is-favorite="<?= $isInFavorites ? 'true' : 'false' ?>"
                                            title="<?= $isInFavorites ? 'Видалити з обраних' : 'Додати в обрані' ?>">
                                        <i class="fas fa-heart"></i>
                                        <?= $isInFavorites ? 'В обраних' : 'В обране' ?>
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-outline-primary btn-sm"
                                            onclick="alert('Увійдіть в систему, щоб додавати авто в обрані'); window.location.href='/users/login';"
                                            title="Додати в обрані">
                                        <i class="fas fa-heart"></i> В обране
                                    </button>
                                <?php endif; ?>
                            <?php elseif ($car->stock == 'Резерв'): ?>
                                <button class="btn btn-warning btn-lg" disabled>
                                    <i class="fas fa-clock"></i> Зарезервовано
                                </button>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-lg" disabled>
                                    <i class="fas fa-times"></i> Продано
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($car->description)): ?>
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Детальний опис</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-8">
                                <p class="card-text"><?= nl2br(htmlspecialchars($car->description)) ?></p>
                            </div>
                            <div class="col-lg-4">
                                <div class="bg-light p-3 rounded">
                                    <h6><i class="fa-solid fa-lightbulb"></i> Підказка</h6>
                                    <small class="text-muted">
                                        Перед покупкою рекомендуємо особистий огляд автомобіля та тест-драйв.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="row mt-4 mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <a href="/cars/index" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Повернутися до каталогу
                </a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="loginWarningModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-sign-in-alt"></i> Необхідна авторизація
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Для замовлення автомобіля необхідно увійти в систему або зареєструватися.</p>
                <p class="text-muted small">
                    <i class="fas fa-shield-alt"></i> Ваші дані будуть захищені відповідно до політики конфіденційності.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Скасувати
                </button>
                <a href="/users/login" class="btn btn-success">
                    <i class="fas fa-sign-in-alt"></i> Увійти
                </a>
                <a href="/users/register" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Реєстрація
                </a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="profileWarningModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-edit"></i> Необхідно заповнити профіль
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Для оформлення замовлення необхідно заповнити контактну інформацію в профілі:</p>
                <ul class="text-muted">
                    <li>Повне ім'я</li>
                    <li>Номер телефону</li>
                    <li>Адреса</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Скасувати
                </button>
                <a href="/users/profile" class="btn btn-warning">
                    <i class="fas fa-user-edit"></i> Заповнити профіль
                </a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="fullscreenModal" tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?= htmlspecialchars($car->brand . ' ' . $car->model) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 d-flex align-items-center justify-content-center bg-dark">
                <img id="fullscreenImage"
                     src="<?= htmlspecialchars($car->image_url) ?>"
                     class="img-fluid"
                     alt="<?= htmlspecialchars($car->brand . ' ' . $car->model) ?>"
                     style="max-height: 90vh; max-width: 90vw; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.favorite-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();

                const carId = this.getAttribute('data-car-id');
                const isCurrentlyFavorite = this.getAttribute('data-is-favorite') === 'true';

                const originalHTML = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Завантаження...';
                this.disabled = true;

                fetch('/favorites/toggle', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `car_id=${carId}`
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const newIsFavorite = data.isInFavorites;

                            this.setAttribute('data-is-favorite', newIsFavorite ? 'true' : 'false');
                            this.className = newIsFavorite ?
                                'btn btn-primary btn-sm favorite-btn' :
                                'btn btn-outline-primary btn-sm favorite-btn';

                            this.title = newIsFavorite ? 'Видалити з обраних' : 'Додати в обрані';
                            this.innerHTML = `<i class="fas fa-heart"></i> ${newIsFavorite ? 'В обраних' : 'В обране'}`;

                            updateFavoritesCounter(data.totalFavorites);

                            showToast(data.message, 'success');
                        } else {
                            this.innerHTML = originalHTML;
                            showToast(data.message || 'Помилка при обробці запиту', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        this.innerHTML = originalHTML;
                        showToast('Помилка при обробці запиту', 'error');
                    })
                    .finally(() => {
                        this.disabled = false;
                    });
            });
        });
    });

    function updateFavoritesCounter(count) {
        const counter = document.querySelector('.favorites-counter');
        if (counter) {
            if (count > 0) {
                counter.textContent = count;
                counter.style.display = 'inline';
            } else {
                counter.style.display = 'none';
            }
        }
    }

    function showToast(message, type = 'info') {
        const existingToasts = document.querySelectorAll('.custom-toast');
        existingToasts.forEach(toast => toast.remove());

        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed custom-toast`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);';
        toast.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle me-2"></i>
            <span class="flex-grow-1">${message}</span>
            <button type="button" class="btn-close ms-2" onclick="this.closest('.custom-toast').remove()"></button>
        </div>
    `;

        document.body.appendChild(toast);

        setTimeout(() => {
            if (toast.parentElement) {
                toast.style.transition = 'opacity 0.3s ease';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }
        }, 3000);
    }
    function openFullscreen() {
        const modal = new bootstrap.Modal(document.getElementById('fullscreenModal'));
        modal.show();
    }

    function deleteCar(carId) {
        if (confirm('Ви впевнені, що хочете видалити цей автомобіль?')) {
            window.location.href = `/cars/delete/${carId}`;
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = bootstrap.Modal.getInstance(document.getElementById('fullscreenModal'));
            if (modal) modal.hide();
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const images = document.querySelectorAll('img[src*="/images/cars/"]');
        images.forEach(img => {
            img.addEventListener('error', function() {
                if (this.src.indexOf('no-image.jpg') === -1) {
                    this.src = '/images/cars/no-image.jpg';
                }
            });
        });
    });

    function showLoginWarning() {
        const modal = new bootstrap.Modal(document.getElementById('loginWarningModal'));
        modal.show();
    }

    function showProfileWarning() {
        const modal = new bootstrap.Modal(document.getElementById('profileWarningModal'));
        modal.show();
    }
</script>

<style>
    .card {
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: box-shadow 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    .sticky-top {
        z-index: 1020;
    }

    @media (max-width: 991px) {
        .sticky-top {
            position: relative !important;
            top: auto !important;
        }
    }

    #carImage {
        transition: transform 0.3s ease;
    }

    #carImage:hover {
        transform: scale(1.02);
    }

    .modal-fullscreen .modal-body {
        cursor: zoom-out;
    }

    .modal-fullscreen img {
        cursor: grab;
    }

    .modal-fullscreen img:active {
        cursor: grabbing;
    }

    @media (max-width: 576px) {
        .container-fluid {
            padding-left: 10px;
            padding-right: 10px;
        }

        .btn-lg {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }

        .card-body {
            padding: 1rem;
        }

        h2 {
            font-size: 1.5rem;
        }

        h3 {
            font-size: 1.3rem;
        }
    }
</style>