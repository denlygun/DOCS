<?php ?>
<div class="container mt-4">
    <h2 class="mb-4">
        <i class="fas fa-list-alt"></i> Мої замовлення
    </h2>

    <?php if (empty($orders)): ?>
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="fas fa-shopping-cart fa-5x text-muted"></i>
            </div>
            <h4 class="text-muted">У вас поки немає замовлень</h4>
            <p class="text-muted mb-4">Перегляньте наш каталог автомобілів та оформіть своє перше замовлення</p>
            <a href="/cars/index" class="btn btn-primary btn-lg">
                <i class="fas fa-car"></i> Переглянути автомобілі
            </a>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($orders as $order): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Замовлення</span>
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
                            <span class="badge bg-<?= $statusClass ?>">
                                <i class="fas fa-<?= $statusIcon ?>"></i> <?= $statusText ?>
                            </span>
                        </div>

                        <div class="card-body">
                            <?php if (!empty($order->image_url)): ?>
                                <img src="<?= htmlspecialchars($order->image_url) ?>"
                                     class="img-fluid rounded mb-3"
                                     alt="<?= htmlspecialchars($order->brand . ' ' . $order->model) ?>"
                                     style="height: 300px; width: 100%; object-fit: cover;">
                            <?php endif; ?>

                            <h5 class="card-title text-primary">
                                <?= htmlspecialchars($order->brand . ' ' . $order->model) ?>
                            </h5>

                            <div class="row small text-muted mb-3">
                                <div class="col-6">
                                    <i class="fas fa-calendar"></i> <?= htmlspecialchars($order->year) ?>
                                </div>
                                <div class="col-6">
                                    <i class="fa-solid fa-clipboard"></i> <?= htmlspecialchars(substr($order->vin ?? '', 0, 8)) ?>...
                                </div>
                            </div>

                            <h4 class="text-success mb-3">
                                <?= number_format($order->total_price, 0, ',', ' ') ?> грн
                            </h4>

                            <p class="small text-muted">
                                <i class="fas fa-clock"></i>
                                Замовлено: <?= date('d.m.Y H:i', strtotime($order->order_date)) ?>
                            </p>

                            <p class="small">
                                <i class="fas fa-credit-card"></i>
                                <?php
                                $paymentMethods = [
                                    'cash' => 'Готівка',
                                    'card' => 'Картка',
                                    'transfer' => 'Переказ',
                                    'credit' => 'Кредит'
                                ];
                                echo $paymentMethods[$order->payment_method] ?? $order->payment_method;
                                ?>
                            </p>
                        </div>

                        <div class="card-footer bg-transparent">
                            <div class="d-flex gap-2 justify-content-between">
                                <a href="/orders/view/<?= $order->order_id ?>"
                                   class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-eye"></i> Деталі
                                </a>

                                <?php if ($order->status === 'pending'): ?>
                                    <button class="btn btn-outline-danger btn-sm"
                                            onclick="confirmCancel(<?= $order->order_id ?>)">
                                        <i class="fas fa-times"></i> Скасувати
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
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