<?php ?>
<link rel="stylesheet" href="/css/admin.css?v=<?= time() ?>">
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
                    <a class="nav-link  active" href="/admin/dashboard">
                        <i class="fas fa-tachometer-alt"></i> Головна
                    </a>
                    <a class="nav-link" href="/admin/cars">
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
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-0">Панель управління</h2>
                        </div>
                           <span class="nav-item">
                            <span class="nav-link">
                                <i class="fas fa-calendar text-primary"></i>
                                <strong><?= date('d.m.Y') ?></strong>
                            </span>
                        </span>
                    </div>
                </div>
            </div>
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
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">
                                <i class="fas fa-bolt text-warning"></i> Швидкі дії
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="quick-action-card p-4 text-center h-100">
                                        <div class="mb-3">
                                            <i class="fas fa-plus fa-2x text-success"></i>
                                        </div>
                                        <h6 class="mb-2">Додати автомобіль</h6>
                                        <p class="text-muted small mb-3">Додайте новий автомобіль до каталогу</p>
                                        <a href="/cars/add" class="btn btn-success btn-sm">
                                            <i class="fas fa-plus"></i> Додати
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="quick-action-card p-4 text-center h-100">
                                        <div class="mb-3">
                                            <i class="fas fa-eye fa-2x text-primary"></i>
                                        </div>
                                        <h6 class="mb-2">Переглянути замовлення</h6>
                                        <p class="text-muted small mb-3">Керуйте замовленнями клієнтів</p>
                                        <a href="/admin/orders" class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye"></i> Переглянути
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="quick-action-card p-4 text-center h-100">
                                        <div class="mb-3">
                                            <i class="fas fa-chart-bar fa-2x text-info"></i>
                                        </div>
                                        <h6 class="mb-2">Переглянути новини</h6>
                                        <p class="text-muted small mb-3">Керуйте новинами</p>
                                        <a href="/admin/news" class="btn btn-info btn-sm">
                                            <i class="fas fa-chart-bar"></i> Новини
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-clock text-primary"></i> Останні замовлення
                            </h5>
                            <a href="/admin/orders" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-external-link-alt"></i> Всі замовлення
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th><i class="fas fa-hashtag"></i> ID</th>
                                        <th><i class="fas fa-user"></i> Клієнт</th>
                                        <th><i class="fas fa-car"></i> Автомобіль</th>
                                        <th><i class="fas fa-hryvnia-sign"></i> Сума</th>
                                        <th><i class="fas fa-info-circle"></i> Статус</th>
                                        <th><i class="fas fa-calendar"></i> Дата</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php if (empty($recentOrders ?? [])): ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                <div class="mb-3">
                                                    <i class="fas fa-inbox fa-3x text-muted"></i>
                                                </div>
                                                <h5 class="text-muted">Замовлень поки немає</h5>
                                                <p class="text-muted">Коли з'являться нові замовлення, вони будуть відображені тут</p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($recentOrders as $order): ?>
                                            <tr class="table-row-hover">
                                                <td>
                                                    <strong class="text-primary">#<?= $order->order_id ?></strong>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                            <?= strtoupper(substr($order->customer_name ?? 'N', 0, 1)) ?>
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold"><?= htmlspecialchars($order->customer_name ?? 'N/A') ?></div>
                                                            <small class="text-muted"><?= htmlspecialchars($order->customer_email ?? '') ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold"><?= htmlspecialchars(($order->brand ?? '') . ' ' . ($order->model ?? '')) ?></div>
                                                    <small class="text-muted"><?= htmlspecialchars($order->year ?? '') ?> рік</small>
                                                </td>
                                                <td>
                                                    <span class="fw-bold text-success">
                                                        <?= number_format($order->total_price ?? 0, 0, ',', ' ') ?> ₴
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
                                                    <div><?= date('d.m.Y', strtotime($order->created_at ?? 'now')) ?></div>
                                                    <small class="text-muted"><?= date('H:i', strtotime($order->created_at ?? 'now')) ?></small>
                                                </td>

                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="/js/admin.js"></script>