<?php ?>
<link rel="stylesheet" href="/css/admin.css">
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0">
            <div class="sidebar d-flex flex-column p-3">
                <div class="mb-4 text-center">
                    <h4 class="mb-1">
                        <i class="fas fa-cogs"></i> Адмін панель
                    </h4>
                    <small>Система управління</small>
                </div>

                <nav class="nav flex-column">
                    <a class="nav-link" href="/admin/dashboard">
                        <i class="fas fa-tachometer-alt"></i> Головна
                    </a>
                    <a class="nav-link" href="/admin/cars">
                        <i class="fas fa-car"></i> Автомобілі
                    </a>
                    <a class="nav-link active" href="/admin/orders">
                        <i class="fas fa-shopping-cart"></i> Замовлення
                    </a>
                    <a class="nav-link" href="/admin/news">
                        <i class="fas fa-chart-bar"></i> Новини
                    </a>

                    <hr class="my-3" style="border-color: rgba(0, 123, 255, 0.2);">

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
                        <small><?= $_SESSION['username'] ?? 'Admin' ?></small>
                        <div class="mt-2">
                            <small>
                                <i class="fas fa-clock"></i> <span id="current-time"></span>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-10 main-content">
            <!-- Flash Messages -->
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
                            <h2 class="mb-0">
                                Управління замовленнями
                            </h2>
                            <p class="text-muted mb-0">Всього замовлень: <strong><?= count($orders ?? []) ?></strong></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4><?= $stats['total_orders'] ?? 0 ?></h4>
                                    <p class="mb-0">Всього замовлень</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-list fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4><?= $stats['pending_orders'] ?? 0 ?></h4>
                                    <p class="mb-0">Очікують підтвердження</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4><?= $stats['confirmed_orders'] ?? 0 ?></h4>
                                    <p class="mb-0">Підтверджено</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4><?= number_format($stats['total_revenue'] ?? 0, 0, ',', ' ') ?> ₴</h4>
                                    <p class="mb-0">Загальний дохід</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-hryvnia-sign fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-list"></i> Список замовлень
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($orders)): ?>
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-shopping-cart fa-5x text-muted"></i>
                            </div>
                            <h4 class="text-muted">Замовлень поки немає</h4>
                            <p class="text-muted">Коли користувачі почнуть замовляти автомобілі, вони з'являться тут</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag"></i> ID</th>
                                    <th><i class="fas fa-user"></i> Замовник</th>
                                    <th><i class="fas fa-car"></i> Автомобіль</th>
                                    <th><i class="fas fa-hryvnia-sign"></i> Сума</th>
                                    <th><i class="fas fa-calendar"></i> Дата</th>
                                    <th><i class="fas fa-info-circle"></i> Статус</th>
                                    <th><i class="fas fa-credit-card"></i> Оплата</th>
                                    <th><i class="fas fa-cogs"></i> Дії</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>
                                            <span class="fw-bold">#<?= $order->order_id ?></span>
                                        </td>

                                        <td>
                                            <div>
                                                <div class="fw-bold"><?= htmlspecialchars($order->customer_name) ?></div>
                                                <small class="text-muted"><?= htmlspecialchars($order->customer_email) ?></small><br>
                                                <small class="text-muted">
                                                    <i class="fas fa-phone"></i> <?= htmlspecialchars($order->customer_phone) ?>
                                                </small>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <?php if (!empty($order->image_url)): ?>
                                                    <img src="<?= htmlspecialchars($order->image_url) ?>"
                                                         class="me-2"
                                                         style="width: 50px; height: 40px; object-fit: cover; border-radius: 5px;"
                                                         alt="Car">
                                                <?php endif; ?>
                                                <div>
                                                    <div class="fw-bold"><?= htmlspecialchars($order->brand . ' ' . $order->model) ?></div>
                                                    <small class="text-muted"><?= htmlspecialchars($order->year) ?> р.</small>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="fw-bold text-success">
                                                <?= number_format($order->total_price, 0, ',', ' ') ?> ₴
                                            </span>
                                        </td>

                                        <td>
                                            <span class="small">
                                                <?= date('d.m.Y', strtotime($order->order_date)) ?><br>
                                                <span class="text-muted"><?= date('H:i', strtotime($order->order_date)) ?></span>
                                            </span>
                                        </td>

                                        <td>
                                            <?php
                                            $statusClass = 'secondary';
                                            $statusIcon = 'circle';
                                            $statusText = 'Невідомо';

                                            switch($order->status) {
                                                case 'pending':
                                                    $statusClass = 'warning';
                                                    $statusIcon = 'clock';
                                                    $statusText = 'Очікує';
                                                    break;
                                                case 'confirmed':
                                                    $statusClass = 'success';
                                                    $statusIcon = 'check-circle';
                                                    $statusText = 'Підтверджено';
                                                    break;
                                                case 'cancelled':
                                                    $statusClass = 'danger';
                                                    $statusIcon = 'times-circle';
                                                    $statusText = 'Скасовано';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge bg-<?= $statusClass ?>">
                                                <i class="fas fa-<?= $statusIcon ?>"></i> <?= $statusText ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?php
                                            $paymentMethods = [
                                                'cash' => 'Готівка',
                                                'card' => 'Картка',
                                                'transfer' => 'Переказ',
                                                'credit' => 'Кредит'
                                            ];
                                            ?>
                                            <span class="badge bg-info">
                                                <?= $paymentMethods[$order->payment_method] ?? $order->payment_method ?>
                                            </span>
                                        </td>

                                        <td>
                                            <div class="btn-group">
                                                <?php if ($order->status === 'pending'): ?>
                                                    <button class="btn btn-sm btn-outline-success"
                                                            title="Підтвердити замовлення"
                                                            onclick="confirmOrder(<?= $order->order_id ?>)">
                                                        <i class="fas fa-check"></i>
                                                    </button>

                                                    <button class="btn btn-sm btn-outline-warning"
                                                            title="Скасувати замовлення"
                                                            onclick="cancelOrder(<?= $order->order_id ?>)">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                <?php endif; ?>

                                                <button class="btn btn-sm btn-outline-danger"
                                                        title="Видалити замовлення"
                                                        onclick="deleteOrder(<?= $order->order_id ?>, '<?= htmlspecialchars($order->brand . ' ' . $order->model) ?>')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle"></i> Підтвердження замовлення
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Ви дійсно хочете підтвердити це замовлення?</p>
                <p class="text-success small">
                    <i class="fas fa-info-circle"></i> Після підтвердження автомобіль отримає статус "Продано".
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Скасувати
                </button>
                <a href="#" id="confirmLink" class="btn btn-success">
                    <i class="fas fa-check"></i> Підтвердити
                </a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-times-circle"></i> Скасування замовлення
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Ви дійсно хочете скасувати це замовлення?</p>
                <p class="text-warning small">
                    <i class="fas fa-info-circle"></i> Після скасування автомобіль знову стане доступним для замовлення.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Відмінити
                </button>
                <a href="#" id="cancelLink" class="btn btn-warning">
                    <i class="fas fa-times"></i> Скасувати замовлення
                </a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle"></i> Видалення замовлення
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Ви дійсно хочете видалити замовлення для <strong id="orderToDelete"></strong>?</p>
                <p class="text-danger small">
                    <i class="fas fa-exclamation-triangle"></i> Ця дія незворотна!
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Скасувати
                </button>
                <a href="#" id="deleteLink" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Видалити
                </a>
            </div>
        </div>
    </div>
</div>

<script src="/js/admin.js"></script>