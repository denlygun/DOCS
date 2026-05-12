<?php

use models\Users;

?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-heart"></i> Обрані автомобілі
            <?php if ($totalFavorites > 0): ?>
                <span class="badge bg-danger"><?= $totalFavorites ?></span>
            <?php endif; ?>
        </h2>

        <?php if (!empty($favorites)): ?>
            <button class="btn btn-outline-danger" onclick="confirmClearAll()">
                <i class="fas fa-trash"></i> Очистити всі
            </button>
        <?php endif; ?>
    </div>

    <?php if (empty($favorites)): ?>
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="fas fa-heart fa-5x text-muted"></i>
            </div>
            <h4 class="text-muted">У вас поки немає обраних автомобілів</h4>
            <p class="text-muted mb-4">Додайте автомобілі в обрані, щоб легко знаходити їх пізніше</p>
            <a href="/cars/index" class="btn btn-primary btn-lg">
                <i class="fas fa-car"></i> Переглянути каталог
            </a>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($favorites as $car): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="position-relative">
                            <?php if (!empty($car->image_url)): ?>
                                <img src="<?= htmlspecialchars($car->image_url) ?>"
                                     class="card-img-top"
                                     alt="<?= htmlspecialchars($car->brand . ' ' . $car->model) ?>"
                                     style="height: 250px; object-fit: cover;">
                            <?php else: ?>
                                <div class="card-img-top d-flex align-items-center justify-content-center bg-light"
                                     style="height: 250px;">
                                    <i class="fas fa-car fa-4x text-muted"></i>
                                </div>
                            <?php endif; ?>

                            <button class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 remove-favorite-btn"
                                    data-car-id="<?= $car->car_id ?>"
                                    title="Видалити з обраних">
                                <i class="fas fa-heart"></i>
                            </button>

                            <?php
                            $statusClass = 'secondary';
                            $statusIcon = 'circle';
                            switch ($car->stock ?? '') {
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
                            <div class="card-body">
                            <span class="badge bg-<?= $statusClass ?> d-flex align-items-center"
                                  style="width: fit-content;">
                                <i class="fas fa-<?= $statusIcon ?> me-1"></i>
                                <?= htmlspecialchars($car->stock ?? 'Не вказано') ?>
                            </span>
                        </div>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title text-primary">
                                <?= htmlspecialchars($car->brand . ' ' . $car->model) ?>
                            </h5>

                            <div class="row small text-muted mb-3">
                                <div class="col-6">
                                    <i class="fas fa-calendar"></i> <?= htmlspecialchars($car->year) ?>
                                </div>
                                <div class="col-6">
                                    <i class="fa-solid fa-clipboard"></i> <?= htmlspecialchars(substr($car->vin ?? '', 0, 12)) ?>...
                                </div>
                                <div class="col-6">
                                    <i class="fas fa-gas-pump"></i> <?= htmlspecialchars($car->engine_type) ?>
                                </div>
                                <div class="col-6">
                                    <i class="fas fa-cogs"></i> <?= htmlspecialchars($car->transmission) ?>
                                </div>
                            </div>

                            <h4 class="text-success mb-3">
                                <?= number_format($car->price, 0, ',', ' ') ?> грн
                            </h4>

                            <p class="small text-muted">
                                <i class="fas fa-heart"></i>
                                Додано в обрані: <?= date('d.m.Y H:i', strtotime($car->favorite_date)) ?>
                            </p>
                        </div>

                        <div class="card-footer bg-transparent">
                            <div class="d-flex gap-2 justify-content-between">
                                <a href="/cars/view/<?= $car->car_id ?>"
                                   class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-eye"></i> Деталі
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="row mt-4">
                <div class="col-12">
                    <nav aria-label="Навігація по сторінках">
                        <ul class="pagination justify-content-center">
                            <?php if ($currentPage > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="/favorites?page=<?= $currentPage - 1 ?>">
                                        <i class="fas fa-chevron-left"></i> Попередня
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php for ($page = 1; $page <= $totalPages; $page++): ?>
                                <li class="page-item <?= $page === $currentPage ? 'active' : '' ?>">
                                    <a class="page-link" href="/favorites?page=<?= $page ?>"><?= $page ?></a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($currentPage < $totalPages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="/favorites?page=<?= $currentPage + 1 ?>">
                                        Наступна <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<div class="modal fade" id="clearAllModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-warning"></i> Підтвердження очищення
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Ви дійсно хочете видалити всі обрані автомобілі?</p>
                <p class="text-warning small">
                    <i class="fas fa-info-circle"></i> Ця дія незворотна. Всі автомобілі будуть видалені зі списку
                    обраних.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Скасувати
                </button>
                <a href="/favorites/clear" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Так, очистити всі
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.remove-favorite-btn').forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();

                const carId = this.getAttribute('data-car-id');
                const card = this.closest('.card');

                if (confirm('Видалити цей автомобіль з обраних?')) {
                    fetch('/favorites/remove', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `car_id=${carId}`
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                card.style.transition = 'opacity 0.3s ease';
                                card.style.opacity = '0';

                                setTimeout(() => {
                                    card.remove();

                                    const badge = document.querySelector('h2 .badge');
                                    if (badge && data.totalFavorites !== undefined) {
                                        if (data.totalFavorites > 0) {
                                            badge.textContent = data.totalFavorites;
                                        } else {
                                            location.reload();
                                        }
                                    }
                                }, 300);

                                showToast(data.message, 'success');
                            } else {
                                showToast(data.message || 'Помилка при видаленні', 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showToast('Помилка при обробці запиту', 'error');
                        });
                }
            });
        });
    });

    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i>
        ${message}
        <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
    `;

        document.body.appendChild(toast);

        setTimeout(() => {
            if (toast.parentElement) {
                toast.remove();
            }
        }, 3000);
    }

    function confirmClearAll() {
        const modal = new bootstrap.Modal(document.getElementById('clearAllModal'));
        modal.show();
    }
</script>
