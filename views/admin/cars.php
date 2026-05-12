<?php ?>
<link rel="stylesheet" href="/css/admin.css">
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0">
            <div class="sidebar d-flex flex-column p-3">
                <div class="mb-4 text-center">
                    <h4 class="text-white mb-1">
                        <i class="fas fa-cogs"></i> Адмін панель
                    </h4>
                    <small class="text-white-50">Система управління</small>
                </div>

                <nav class="nav flex-column">
                    <a class="nav-link" href="/admin/dashboard">
                        <i class="fas fa-tachometer-alt"></i> Головна
                    </a>
                    <a class="nav-link active" href="/admin/cars">
                        <i class="fas fa-car"></i> Автомобілі
                    </a>
                    <a class="nav-link" href="/admin/orders">
                        <i class="fas fa-shopping-cart"></i> Замовлення
                    </a>
                    <a class="nav-link" href="/admin/news">
                        <i class="fas fa-chart-bar"></i> Новини
                    </a>

                    <hr class="my-3" style="border-color: rgba(255,255,255,0.2);">

                    <a class="nav-link" href="/">
                        <i class="fas fa-external-link-alt"></i> Сайт
                    </a>
                </nav>

                <div class="mt-auto pt-3">
                    <div class="user-info p-3 text-center">
                        <div class="mb-2">
                            <i class="fas fa-user-shield fa-2x"></i>
                        </div>
                        <h6 class="mb-1">Адміністратор</h6>
                        <small class="text-50"><?= $_SESSION['username'] ?? 'Admin' ?></small>
                        <div class="mt-2">
                            <small class="text-50">
                                <i class="fas fa-clock"></i> <span id="current-time"></span>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-10 main-content">
            <?php if (isset($_SESSION['flash_success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Успіх!</strong> <?= $_SESSION['flash_success'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['flash_success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['flash_error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Помилка!</strong> <?= $_SESSION['flash_error'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['flash_error']); ?>
            <?php endif; ?>

            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-0">Управління автомобілями</h2>
                            <p class="text-muted mb-0">Всього автомобілів: <strong><?= count($cars ?? []) ?></strong></p>
                        </div>
                        <div>
                            <a href="/cars/add" class="btn btn-success btn-lg">
                                <i class="fas fa-plus"></i> Додати автомобіль
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-12">
                    <div class="card search-filter-card">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label"><i class="fa-solid fa-magnifying-glass"></i> Пошук</label>
                                    <input type="text" class="form-control" id="searchInput" placeholder="Марка, модель, VIN...">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label"><i class="fa-solid fa-money-bill"></i> Ціна від</label>
                                    <input type="number" class="form-control" id="priceFrom" placeholder="0">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label"><i class="fa-solid fa-money-bill"></i> Ціна до</label>
                                    <input type="number" class="form-control" id="priceTo" placeholder="∞">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label"><i class="fa-solid fa-calendar-days"></i> Рік</label>
                                    <select class="form-select" id="yearFilter">
                                        <option value="">Всі роки</option>
                                        <option value="2024">2024</option>
                                        <option value="2023">2023</option>
                                        <option value="2022">2022</option>
                                        <option value="2021">2021</option>
                                        <option value="2020">2020 і старше</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label"><i class="fa-solid fa-box"></i> Наявність</label>
                                    <select class="form-select" id="statusFilter">
                                        <option value="">Всі</option>
                                        <option value="Доступне для покупки">Доступні</option>
                                        <option value="Резерв">Резерв</option>
                                        <option value="Продано">Продані</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <button class="btn btn-outline-secondary" onclick="clearFilters()">
                                        <i class="fas fa-times"></i> Очистити фільтри
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">
                                <i class="fas fa-list"></i> Список автомобілів
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($cars)): ?>
                                <div class="text-center py-5">
                                    <div class="mb-3">
                                        <i class="fas fa-car fa-5x text-muted"></i>
                                    </div>
                                    <h4 class="text-muted">Автомобілів поки немає</h4>
                                    <p class="text-muted mb-4">Додайте перший автомобіль до каталогу</p>
                                    <a href="/cars/add" class="btn btn-primary btn-lg">
                                        <i class="fas fa-plus"></i> Додати перший автомобіль
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                        <tr>
                                            <th><i class="fas fa-image"></i></th>
                                            <th><i class="fas fa-car"></i> Автомобіль</th>
                                            <th><i class="fas fa-palette"></i> Колір</th>
                                            <th><i class="fas fa-hryvnia-sign"></i> Ціна</th>
                                            <th><i class="fas fa-info-circle"></i> Статус</th>
                                            <th><i class="fas fa-calendar"></i> Рік</th>
                                            <th><i class="fas fa-cogs"></i> Дії</th>
                                        </tr>
                                        </thead>
                                        <tbody id="carsTableBody">
                                        <?php foreach ($cars as $car): ?>
                                            <tr class="car-row"
                                                data-brand="<?= strtolower($car->brand ?? '') ?>"
                                                data-model="<?= strtolower($car->model ?? '') ?>"
                                                data-vin="<?= strtolower($car->vin ?? '') ?>"
                                                data-price="<?= $car->price ?? 0 ?>"
                                                data-year="<?= $car->year ?? 0 ?>"
                                                data-stock="<?= $car->stock ?? '' ?>">

                                                <td>
                                                    <div class="car-image-container">
                                                        <?php
                                                        $displayImage = !empty($car->image_url) ? $car->image_url : '/images/cars/no-image.png';
                                                        ?>
                                                        <img src="<?= htmlspecialchars($displayImage) ?>"
                                                             class="car-image"
                                                             alt="<?= htmlspecialchars(($car->brand ?? '') . ' ' . ($car->model ?? '')) ?>"
                                                             style="width: 80px; height: 60px; object-fit: cover; border-radius: 8px;"
                                                             onerror="this.src='/images/cars/no-image.png';">
                                                    </div>
                                                </td>

                                                <td>
                                                    <div>
                                                        <div class="fw-bold"><?= htmlspecialchars(($car->brand ?? '') . ' ' . ($car->model ?? '')) ?></div>
                                                        <small class="text-muted">VIN: <?= htmlspecialchars($car->vin ?? 'N/A') ?></small>
                                                    </div>
                                                </td>

                                                <td>
                                                    <span class="badge bg-secondary">
                                                        <?= htmlspecialchars($car->color ?? 'Не вказано') ?>
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="fw-bold text-success">
                                                        <?= number_format($car->price ?? 0, 0, ',', ' ') ?> ₴
                                                    </span>
                                                </td>

                                                <td>
                                                    <?php
                                                    $statusClass = 'secondary';
                                                    $statusIcon = 'circle';
                                                    switch($car->stock ?? '') {
                                                        case 'Доступне для покупки':
                                                            $statusClass = 'success';
                                                            $statusIcon = 'check-circle';
                                                            break;
                                                        case 'Резерв':
                                                            $statusClass = 'warning';
                                                            $statusIcon = 'clock';
                                                            break;
                                                        case 'Продано':
                                                            $statusClass = 'danger';
                                                            $statusIcon = 'times-circle';
                                                            break;
                                                    }
                                                    ?>
                                                    <span class="badge bg-<?= $statusClass ?> d-flex align-items-center" style="width: fit-content;">
                                                        <i class="fas fa-<?= $statusIcon ?> me-1"></i>
                                                        <?= htmlspecialchars($car->stock ?? 'Не вказано') ?>
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="badge bg-info">
                                                        <?= htmlspecialchars($car->year ?? 'N/A') ?>
                                                    </span>
                                                </td>

                                                <td>
                                                    <div class="btn-group">
                                                        <a href="/cars/view?id=<?= $car->car_id ?>"
                                                           class="btn btn-sm btn-outline-info"
                                                           title="Переглянути">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="/cars/edit?id=<?= $car->car_id ?>"
                                                           class="btn btn-sm btn-outline-primary"
                                                           title="Редагувати">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <button class="btn btn-sm btn-outline-danger"
                                                                title="Видалити"
                                                                onclick="confirmDelete(<?= $car->car_id ?>, '<?= htmlspecialchars(($car->brand ?? '') . ' ' . ($car->model ?? '')) ?>')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>


                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- No Results Message -->
                                <div class="text-center py-5 d-none" id="noResults">
                                    <div class="mb-3">
                                        <i class="fas fa-search fa-3x text-muted"></i>
                                    </div>
                                    <h4 class="text-muted">Нічого не знайдено</h4>
                                    <p class="text-muted">Спробуйте змінити критерії пошуку</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle"></i> Підтвердження видалення
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Ви дійсно хочете видалити автомобіль <strong id="carToDelete"></strong>?</p>
                <p class="text-danger small">
                    <i class="fas fa-warning"></i> Ця дія незворотна!
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Скасувати
                </button>
                <a href="/admin/cars" id="deleteLink" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Видалити
                </a>
            </div>
        </div>
    </div>
</div>

<script src="/js/admin.js"></script>