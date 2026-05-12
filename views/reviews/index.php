<?php
use models\Users;
?>

<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12">
                <div class="text-center">
                    <h1 class="display-4 fw-bold mb-3">Відгуки клієнтів</h1>
                    <p class="lead text-muted">Що думають наші клієнти про нас</p>
                </div>
            </div>
        </div>

        <?php if ($statistics && $statistics->total_reviews > 0): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <h5>Загальна статистика</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <h3 class="text-warning"><?= number_format($statistics->average_rating, 1) ?> ★</h3>
                                    <p class="text-muted">Середня оцінка з <?= $statistics->total_reviews ?> відгуків</p>
                                </div>
                                <div class="col-md-6">
                                    <?php for ($star = 5; $star >= 1; $star--): ?>
                                        <?php
                                        $starField = '';
                                        switch($star) {
                                            case 1: $starField = 'one_star'; break;
                                            case 2: $starField = 'two_star'; break;
                                            case 3: $starField = 'three_star'; break;
                                            case 4: $starField = 'four_star'; break;
                                            case 5: $starField = 'five_star'; break;
                                        }
                                        $count = $statistics->$starField ?? 0;
                                        $percentage = $statistics->total_reviews > 0 ? ($count / $statistics->total_reviews) * 100 : 0;
                                        ?>
                                        <div class="d-flex align-items-center mb-1">
                                            <span class="me-2"><?= $star ?> ★</span>
                                            <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                                <div class="progress-bar bg-warning" style="width: <?= $percentage ?>%"></div>
                                            </div>
                                            <small class="text-muted"><?= $count ?></small>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (Users::IsUserLogged()): ?>
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <a href="/reviews/add" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i>Залишити відгук
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <a href="/users/login" class="alert-link">Увійдіть в систему</a>, щоб залишити відгук
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="col-12 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5 class="card-title mb-1"><?= htmlspecialchars($review->title) ?></h5>
                                        <div class="text-warning mb-2">
                                            <?php for ($star = 1; $star <= 5; $star++): ?>
                                                <?php if ($star <= $review->rating): ?>
                                                    <i class="fas fa-star"></i>
                                                <?php else: ?>
                                                    <i class="far fa-star"></i>
                                                <?php endif; ?>
                                            <?php endfor; ?>
                                            <span class="ms-1 text-muted">(<?= $review->rating ?>/5)</span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted d-block">
                                            <?= htmlspecialchars($review->firstname . ' ' . $review->lastname) ?>
                                        </small>
                                        <small class="text-muted">
                                            <?= date('d.m.Y H:i', strtotime($review->created_at)) ?>
                                        </small>
                                    </div>
                                </div>

                                <p class="card-text"><?= nl2br(htmlspecialchars($review->content)) ?></p>

                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group" role="group">
                                        <?php
                                        $currentUserId = $_SESSION['user_id'] ?? $_SESSION['customer_id'] ?? null;
                                        ?>
                                        <?php if (Users::IsUserLogged() && $currentUserId != $review->customer_id): ?>
                                            <button type="button"
                                                    class="btn btn-outline-success btn-sm reaction-btn"
                                                    data-review-id="<?= $review->review_id ?>"
                                                    data-reaction="like"
                                                <?= (isset($userReactions[$review->review_id]) && $userReactions[$review->review_id] === 'like') ? 'style="background-color: #198754; color: white;"' : '' ?>>
                                                <i class="fas fa-thumbs-up"></i>
                                                <span class="likes-count"><?= $review->likes ?></span>
                                            </button>

                                            <button type="button"
                                                    class="btn btn-outline-danger btn-sm reaction-btn"
                                                    data-review-id="<?= $review->review_id ?>"
                                                    data-reaction="dislike"
                                                <?= (isset($userReactions[$review->review_id]) && $userReactions[$review->review_id] === 'dislike') ? 'style="background-color: #dc3545; color: white;"' : '' ?>>
                                                <i class="fas fa-thumbs-down"></i>
                                                <span class="dislikes-count"><?= $review->dislikes ?></span>
                                            </button>
                                        <?php else: ?>
                                            <span class="btn btn-outline-success btn-sm disabled">
                                                <i class="fas fa-thumbs-up"></i> <?= $review->likes ?>
                                            </span>
                                            <span class="btn btn-outline-danger btn-sm disabled">
                                                <i class="fas fa-thumbs-down"></i> <?= $review->dislikes ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if ($totalPages > 1): ?>
                    <div class="col-12">
                        <nav aria-label="Навігація по сторінках">
                            <ul class="pagination justify-content-center">
                                <?php if ($currentPage > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="/reviews?page=<?= $currentPage - 1 ?>">Попередня</a>
                                    </li>
                                <?php endif; ?>

                                <?php for ($page = 1; $page <= $totalPages; $page++): ?>
                                    <li class="page-item <?= $page === $currentPage ? 'active' : '' ?>">
                                        <a class="page-link" href="/reviews?page=<?= $page ?>"><?= $page ?></a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($currentPage < $totalPages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="/reviews?page=<?= $currentPage + 1 ?>">Наступна</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">Поки що немає відгуків</h4>
                        <p class="text-muted">Станьте першим, хто залишить відгук!</p>
                        <?php if (Users::IsUserLogged()): ?>
                            <a href="/reviews/add" class="btn btn-primary">Залишити відгук</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const reactionButtons = document.querySelectorAll('.reaction-btn');

        reactionButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();

                const reviewId = this.dataset.reviewId;
                const reactionType = this.dataset.reaction;

                fetch('/reviews/react', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `review_id=${reviewId}&reaction_type=${reactionType}`
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const reviewContainer = this.closest('.btn-group');
                            const likeBtn = reviewContainer.querySelector('[data-reaction="like"]');
                            const dislikeBtn = reviewContainer.querySelector('[data-reaction="dislike"]');

                            likeBtn.querySelector('.likes-count').textContent = data.likes;
                            dislikeBtn.querySelector('.dislikes-count').textContent = data.dislikes;

                            likeBtn.style.backgroundColor = '';
                            likeBtn.style.color = '';
                            dislikeBtn.style.backgroundColor = '';
                            dislikeBtn.style.color = '';

                            if (data.userReaction === 'like') {
                                likeBtn.style.backgroundColor = '#198754';
                                likeBtn.style.color = 'white';
                            } else if (data.userReaction === 'dislike') {
                                dislikeBtn.style.backgroundColor = '#dc3545';
                                dislikeBtn.style.color = 'white';
                            }
                        } else {
                            alert(data.message || 'Помилка при обробці запиту');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Помилка при обробці запиту');
                    });
            });
        });
    });
</script>