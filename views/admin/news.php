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
                    <a class="nav-link" href="/admin/orders">
                        <i class="fas fa-shopping-cart"></i> Замовлення
                    </a>
                    <a class="nav-link  active" href="/admin/news">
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
                                Управління новинами
                            </h2>
                            <p class="text-muted mb-0">Всього новин: <strong><?= count($news ?? []) ?></strong></p>
                        </div>
                        <div>
                            <a href="/news/create" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Додати новину
                            </a>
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
                                    <h4><?= $stats['total_news'] ?? 0 ?></h4>
                                    <p class="mb-0">Всього новин</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-newspaper fa-2x"></i>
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
                                    <h4><?= $stats['published_news'] ?? 0 ?></h4>
                                    <p class="mb-0">Опубліковано</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-check-circle fa-2x"></i>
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
                                    <h4><?= $stats['draft_news'] ?? 0 ?></h4>
                                    <p class="mb-0">Чернетки</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-edit fa-2x"></i>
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
                                    <h4><?= number_format($stats['total_views'] ?? 0, 0, ',', ' ') ?></h4>
                                    <p class="mb-0">Переглядів</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-eye fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-list"></i> Список новин
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($news)): ?>
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-newspaper fa-5x text-muted"></i>
                            </div>
                            <h4 class="text-muted">Новин поки немає</h4>
                            <p class="text-muted mb-3">Створіть першу новину для вашого автосалону</p>
                            <a href="/news/create" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Створити новину
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th><i class="fa-solid fa-envelope-open"></i> Заголовок</th>
                                    <th><i class="fas fa-user"></i> Автор</th>
                                    <th><i class="fas fa-calendar"></i> Дата</th>
                                    <th><i class="fas fa-info-circle"></i> Статус</th>
                                    <th><i class="fas fa-eye"></i> Перегляди</th>
                                    <th><i class="fas fa-cogs"></i> Дії</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($news as $newsItem): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <?php if (!empty($newsItem->image_url)): ?>
                                                    <img src="<?= htmlspecialchars($newsItem->image_url) ?>"
                                                         class="me-2"
                                                         style="width: 50px; height: 40px; object-fit: cover; border-radius: 5px;"
                                                         alt="News image">
                                                <?php endif; ?>
                                                <div>
                                                    <div class="fw-bold"><?= htmlspecialchars(mb_substr($newsItem->title, 0, 50)) ?><?= mb_strlen($newsItem->title) > 50 ? '...' : '' ?></div>
                                                    <?php if (!empty($newsItem->excerpt)): ?>
                                                        <small class="text-muted"><?= htmlspecialchars(mb_substr($newsItem->excerpt, 0, 60)) ?>...</small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div>
                                                <div class="fw-bold"><?= htmlspecialchars($newsItem->author_name ?? 'Адміністратор') ?></div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="small">
                                                <?= $newsItem->formatted_date ?><br>
                                                <?php if ($newsItem->formatted_updated !== $newsItem->formatted_date): ?>
                                                    <span class="text-muted">Оновлено: <?= $newsItem->formatted_updated ?></span>
                                                <?php endif; ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?php
                                            $statusClass = 'secondary';
                                            $statusIcon = 'circle';
                                            $statusText = 'Невідомо';

                                            switch($newsItem->status) {
                                                case 'published':
                                                    $statusClass = 'success';
                                                    $statusIcon = 'check-circle';
                                                    $statusText = 'Опубліковано';
                                                    break;
                                                case 'draft':
                                                    $statusClass = 'warning';
                                                    $statusIcon = 'edit';
                                                    $statusText = 'Чернетка';
                                                    break;
                                                case 'archived':
                                                    $statusClass = 'secondary';
                                                    $statusIcon = 'archive';
                                                    $statusText = 'Архів';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge bg-<?= $statusClass ?>">
                                                <i class="fas fa-<?= $statusIcon ?>"></i> <?= $statusText ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="badge bg-info">
                                                <i class="fas fa-eye"></i> <?= number_format($newsItem->views ?? 0, 0, ',', ' ') ?> переглядів
                                            </span>
                                        </td>

                                        <td>
                                            <div class="btn-group">
                                                <a href="/news/view/<?= $newsItem->news_id ?>"
                                                   class="btn btn-sm btn-outline-info"
                                                   title="Переглянути новину">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                <a href="/news/edit/<?= $newsItem->news_id ?>"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="Редагувати новину">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <button class="btn btn-sm btn-outline-danger"
                                                        title="Видалити новину"
                                                        onclick="deleteNews(<?= $newsItem->news_id ?>, '<?= htmlspecialchars($newsItem->title) ?>')">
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

<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle"></i> Видалення новини
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Ви дійсно хочете видалити новину <strong id="newsToDelete"></strong>?</p>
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
<script>
    function deleteNews(newsId, newsTitle) {
        document.getElementById('newsToDelete').textContent = newsTitle;
        document.getElementById('deleteLink').href = '/news/delete/' + newsId;

        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    }
</script>