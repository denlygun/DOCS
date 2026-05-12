<?php ?>
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Новини автосалону</h1>
            <p class="text-muted mb-4">Останні новини, акції та оновлення нашого автосалону</p>
        </div>
    </div>

    <?php if (empty($news)): ?>
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="fas fa-newspaper fa-5x text-muted"></i>
            </div>
            <h4 class="text-muted">Новин поки немає</h4>
            <p class="text-muted">Слідкуйте за оновленнями - скоро тут з'являться цікаві новини!</p>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-12">
                <?php foreach ($news as $index => $newsItem): ?>
                    <article class="border-bottom pb-4 mb-4 <?= $index === 0 ? 'border-top pt-4' : '' ?>">
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar"></i> <?= $newsItem->short_date ?>
                                        <?php if (!empty($newsItem->author_name)): ?>
                                            | <i class="fas fa-user"></i> <?= htmlspecialchars($newsItem->author_name) ?>
                                        <?php endif; ?>
                                        | <i class="fas fa-eye"></i> <?= $newsItem->views ?? 0 ?>
                                    </small>
                                </div>

                                <h3 class="mb-3">
                                    <a href="/news/view/<?= $newsItem->news_id ?>"
                                       class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($newsItem->title) ?>
                                    </a>
                                </h3>

                                <?php if (!empty($newsItem->image_url)): ?>
                                    <div class="mb-3">
                                        <img src="<?= htmlspecialchars($newsItem->image_url) ?>"
                                             class="img-fluid rounded"
                                             alt="<?= htmlspecialchars($newsItem->title) ?>"
                                             style="max-height: 500px; width: 100%; object-fit: cover;">
                                    </div>
                                <?php endif; ?>

                                <p class="text-muted mb-3 lead">
                                    <?= htmlspecialchars($newsItem->excerpt ?: $newsItem->generateExcerpt()) ?>
                                </p>

                                <a href="/news/view/<?= $newsItem->news_id ?>"
                                   class="btn btn-primary">
                                    <i class="fas fa-arrow-right"></i> Читати повністю
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <div class="row">
            <div class="col-12">
                <nav aria-label="Пагінація новин" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if ($currentPage > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="/news/index?page=<?= $currentPage - 1 ?>">
                                    <i class="fas fa-chevron-left"></i> Попередня
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php
                        $startPage = max(1, $currentPage - 2);
                        $endPage = min($totalPages, $currentPage + 2);
                        ?>

                        <?php if ($startPage > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="/news/index?page=1">1</a>
                            </li>
                            <?php if ($startPage > 2): ?>
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                <a class="page-link" href="/news/index?page=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($endPage < $totalPages): ?>
                            <?php if ($endPage < $totalPages - 1): ?>
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            <?php endif; ?>
                            <li class="page-item">
                                <a class="page-link" href="/news/index?page=<?= $totalPages ?>"><?= $totalPages ?></a>
                            </li>
                        <?php endif; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="/news/index?page=<?= $currentPage + 1 ?>">
                                    Наступна <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>

                <p class="text-center text-muted mt-3">
                    Показано <?= count($news) ?> з <?= $totalNews ?> новин
                </p>
            </div>
        </div>
    <?php endif; ?>
</div>