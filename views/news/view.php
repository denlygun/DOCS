<?php ?>
<div class="container mt-4">
    <div class="row">
        <div class="col-lg-8">

            <article class="card shadow">
                <?php if (!empty($newsItem->image_url)): ?>
                    <img src="<?= htmlspecialchars($newsItem->image_url) ?>"
                         class="card-img-top"
                         alt="<?= htmlspecialchars($newsItem->title) ?>"
                         style="height: 400px; object-fit: cover;">
                <?php endif; ?>

                <div class="card-body">
                    <h1 class="card-title mb-3">
                        <?= htmlspecialchars($newsItem->title) ?>
                    </h1>

                    <div class="row mb-4">
                        <div class="col-md-8">
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                Опубліковано: <?= $newsItem->formatted_date ?>

                                <?php if (!empty($newsItem->author_name)): ?>
                                    <br><i class="fas fa-user me-1"></i>
                                    Автор: <?= htmlspecialchars($newsItem->author_name) ?>
                                <?php endif; ?>
                            </small>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <small class="text-muted">
                                <i class="fas fa-eye me-1"></i>
                                Переглядів: <?= $newsItem->views ?? 0 ?>
                            </small>

                            <?php if ($newsItem->status !== 'published'): ?>
                                <br><span class="badge bg-warning">
                                    <i class="fas fa-draft2digital"></i> Чернетка
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="news-content">
                        <?= nl2br(htmlspecialchars($newsItem->content)) ?>
                    </div>

                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                        <hr class="my-4">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-user-shield"></i> Панель адміністратора</h6>
                            <div class="btn-group">
                                <a href="/news/edit/<?= $newsItem->news_id ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Редагувати
                                </a>
                                <button class="btn btn-danger btn-sm"
                                        onclick="confirmDelete(<?= $newsItem->news_id ?>, '<?= htmlspecialchars($newsItem->title) ?>')">
                                    <i class="fas fa-trash"></i> Видалити
                                </button>
                                <a href="/admin/news" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-list"></i> Всі новини
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="card-footer bg-light">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <a href="/news/index" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Повернутися до новин
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        </div>

        <div class="col-lg-4">
            <div class="sticky-top" style="top: 20px;">
                <?php if (!empty($otherNews)): ?>
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-newspaper"></i> Інші новини
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <?php foreach ($otherNews as $otherNewsItem): ?>
                                <div class="d-flex p-3 border-bottom">
                                    <?php if (!empty($otherNewsItem->image_url)): ?>
                                        <div class="me-3 flex-shrink-0">
                                            <img src="<?= htmlspecialchars($otherNewsItem->image_url) ?>"
                                                 class="rounded"
                                                 style="width: 60px; height: 60px; object-fit: cover;"
                                                 alt="<?= htmlspecialchars($otherNewsItem->title) ?>">
                                        </div>
                                    <?php endif; ?>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">
                                            <a href="/news/view/<?= $otherNewsItem->news_id ?>"
                                               class="text-decoration-none text-dark">
                                                <?= htmlspecialchars(mb_substr($otherNewsItem->title, 0, 60)) ?><?= mb_strlen($otherNewsItem->title) > 60 ? '...' : '' ?>
                                            </a>
                                        </h6>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar"></i> <?= $otherNewsItem->short_date ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="card-footer text-center">
                            <a href="/news/index" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-plus"></i> Переглянути всі новини
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-link"></i> Корисні посилання
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <a href="/cars/index" class="list-group-item list-group-item-action border-0">
                                <i class="fas fa-car text-primary"></i> Каталог автомобілів
                            </a>
                            <a href="/site/about" class="list-group-item list-group-item-action border-0">
                                <i class="fas fa-info-circle text-info"></i> Про нас
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle text-danger"></i> Підтвердження видалення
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
                        <i class="fas fa-times"></i> Скасувати
                    </button>
                    <a href="#" id="deleteLink" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Видалити
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(newsId, newsTitle) {
            document.getElementById('newsToDelete').textContent = newsTitle;
            document.getElementById('deleteLink').href = '/news/delete/' + newsId;
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }
    </script>
<?php endif; ?>

<style>
    .btn-outline-purple {
        color: #665DCA;
        border-color: #665DCA;
    }
    .btn-outline-purple:hover {
        background-color: #665DCA;
        border-color: #665DCA;
        color: white;
    }

    .news-content {
        font-size: 1.1rem;
        line-height: 1.7;
        text-align: justify;
    }

    .news-content p {
        margin-bottom: 1.5rem;
    }
</style>