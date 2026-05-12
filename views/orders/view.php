<?php ?>
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>
                    <i class="fas fa-file-alt"></i> Замовлення
                </h2>

                <?php
                $statusClass = 'secondary';
                $statusIcon = 'clock';
                $statusText = 'Невідомо';

                switch($order->status) {
                    case 'pending':
                        $statusClass = 'warning';
                        $statusIcon = 'clock';
                        $statusText = 'Очікує підтвердження';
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
                <span class="badge bg-<?= $statusClass ?> fs-6 p-2">
                    <i class="fas fa-<?= $statusIcon ?>"></i> <?= $statusText ?>
                </span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-car"></i> Інформація про автомобіль
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($order->image_url)): ?>
                        <div class="text-center mb-4">
                            <img src="<?= htmlspecialchars($order->image_url) ?>"
                                 class="img-fluid rounded"
                                 alt="<?= htmlspecialchars($order->brand . ' ' . $order->model) ?>"
                                 style="max-height: 550px; width: 100%; object-fit: cover;">
                        </div>
                    <?php endif; ?>

                    <div class="text-center mb-4">
                        <h3 class="text-primary">
                            <?= htmlspecialchars($order->brand . ' ' . $order->model) ?>
                        </h3>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%"><i class="fas fa-calendar text-muted me-2"></i><strong>Рік:</strong></td>
                                    <td><?= htmlspecialchars($order->year) ?></td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-palette text-muted me-2"></i><strong>Колір:</strong></td>
                                    <td><?= htmlspecialchars($order->color ?? 'Не вказано') ?></td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-clipboard text-muted me-2"></i><strong>VIN:</strong></td>
                                    <td class="font-monospace"><?= htmlspecialchars($order->vin ?? 'Не вказано') ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%"><i class="fas fa-cog text-muted me-2"></i><strong>Двигун:</strong></td>
                                    <td><?= htmlspecialchars($order->engine_type ?? 'Не вказано') ?></td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-tachometer-alt text-muted me-2"></i><strong>Об'єм:</strong></td>
                                    <td><?= htmlspecialchars($order->engine_capacity ?? 'Не вказано') ?></td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-exchange-alt text-muted me-2"></i><strong>КПП:</strong></td>
                                    <td><?= htmlspecialchars($order->transmission ?? 'Не вказано') ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <h2 class="text-success">
                            <?= number_format($order->total_price, 0, ',', ' ') ?> грн
                        </h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle"></i> Деталі замовлення
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td><i class="fas fa-clock text-muted"></i> <strong>Дата:</strong></td>
                            <td><?= date('d.m.Y H:i', strtotime($order->order_date)) ?></td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-credit-card text-muted"></i> <strong>Оплата:</strong></td>
                            <td>
                                <?php
                                $paymentMethods = [
                                    'cash' => 'Готівка',
                                    'card' => 'Картка',
                                    'transfer' => 'Переказ',
                                    'credit' => 'Кредит'
                                ];
                                echo $paymentMethods[$order->payment_method] ?? $order->payment_method;
                                ?>
                            </td>
                        </tr>
                        <?php if (!empty($order->delivery_address)): ?>
                            <tr>
                                <td><i class="fas fa-map-marker-alt text-muted"></i> <strong>Адреса:</strong></td>
                                <td><?= htmlspecialchars($order->delivery_address) ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if (!empty($order->notes)): ?>
                            <tr>
                                <td><i class="fas fa-sticky-note text-muted"></i> <strong>Примітки:</strong></td>
                                <td><?= htmlspecialchars($order->notes) ?></td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user"></i> Контактна інформація
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td><i class="fas fa-user text-muted"></i> <strong>Ім'я:</strong></td>
                            <td><?= htmlspecialchars($order->customer_name ?? 'Не вказано') ?></td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-envelope text-muted"></i> <strong>Email:</strong></td>
                            <td>
                                <a href="mailto:<?= htmlspecialchars($order->customer_email) ?>">
                                    <?= htmlspecialchars($order->customer_email) ?>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-phone text-muted"></i> <strong>Телефон:</strong></td>
                            <td>
                                <a href="tel:<?= htmlspecialchars($order->customer_phone) ?>">
                                    <?= htmlspecialchars($order->customer_phone ?? 'Не вказано') ?>
                                </a>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-cogs"></i> Дії
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="/orders/my" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left"></i> Повернутися до списку
                        </a>

                        <?php if ($order->status === 'pending'): ?>
                            <button class="btn btn-outline-danger" onclick="confirmCancel(<?= $order->order_id ?>)">
                                <i class="fas fa-times"></i> Скасувати замовлення
                            </button>
                        <?php endif; ?>

                        <?php if ($order->status === 'confirmed'): ?>
                            <div class="alert alert-success mb-0">
                                <i class="fas fa-check-circle"></i>
                                <strong>Вітаємо!</strong><br>
                                Ваше замовлення підтверджено. Очікуйте дзвінка від менеджера.
                            </div>
                        <?php endif; ?>

                        <?php if ($order->status === 'cancelled'): ?>
                            <div class="alert alert-danger mb-0">
                                <i class="fas fa-times-circle"></i>
                                <strong>Скасовано</strong><br>
                                Замовлення було скасовано.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-warning"></i> Підтвердження скасування
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Ви дійсно хочете скасувати замовлення?</p>
                <p class="text-warning small">
                    <i class="fas fa-info-circle"></i> Після скасування автомобіль знову стане доступним для замовлення іншими покупцями.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Ні, залишити
                </button>
                <a href="#" id="cancelLink" class="btn btn-danger">
                    <i class="fas fa-check"></i> Так, скасувати
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmCancel(orderId) {
        document.getElementById('cancelLink').href = '/orders/cancel/' + orderId;
        const modal = new bootstrap.Modal(document.getElementById('cancelModal'));
        modal.show();
    }
</script>