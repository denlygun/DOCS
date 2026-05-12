<?php
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center py-4">
                        <h2 class="fw-bold mb-2">Залишити відгук</h2>
                        <p class="mb-0">Поділіться своїми враженнями</p>
                    </div>

                    <div class="card-body p-4">
                        <form method="post" action="" novalidate>
                            <div class="mb-4">
                                <label class="form-label fw-bold" for="title">
                                    <i class="fas fa-heading me-2 text-primary"></i>Заголовок відгуку <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control form-control-lg"
                                       id="title"
                                       name="title"
                                       value="<?= htmlspecialchars($this->controller->post->title ?? '') ?>"
                                       placeholder="Коротко опишіть ваші враження"
                                       maxlength="200"
                                       required>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>Мінімум 5 символів, максимум 200
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-star me-2 text-warning"></i>Оцінка <span class="text-danger">*</span>
                                </label>
                                <div class="rating-input">
                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                        <input type="radio"
                                               id="star<?= $i ?>"
                                               name="rating"
                                               value="<?= $i ?>"
                                            <?= (isset($this->controller->post->rating) && $this->controller->post->rating == $i) ? 'checked' : '' ?>>
                                        <label for="star<?= $i ?>" class="star-label">
                                            <i class="fas fa-star"></i>
                                        </label>
                                    <?php endfor; ?>
                                </div>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>Оберіть від 1 до 5 зірок
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold" for="content">
                                    <i class="fas fa-comment me-2 text-primary"></i>Текст відгуку <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control"
                                          id="content"
                                          name="content"
                                          rows="6"
                                          placeholder="Розкажіть детальніше про ваш досвід..."
                                          maxlength="2000"
                                          required><?= htmlspecialchars($this->controller->post->content ?? '') ?></textarea>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>Мінімум 10 символів, максимум 2000
                                    <span class="float-end">
                                        <span id="char-count">0</span>/2000
                                    </span>
                                </div>
                            </div>

                            <div class="alert alert-info mb-4">
                                <h6 class="alert-heading">
                                    <i class="fas fa-lightbulb me-2"></i>Рекомендації для написання відгуку:
                                </h6>
                                <ul class="mb-0 small">
                                    <li>Будьте чесними та об'єктивними</li>
                                    <li>Опишіть конкретні переваги та недоліки</li>
                                    <li>Уникайте образливих висловлювань</li>
                                    <li>Поділіться корисними деталями для інших клієнтів</li>
                                </ul>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Опублікувати відгук
                                </button>
                                <a href="/reviews" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Повернутися до відгуків
                                </a>
                            </div>

                            <p class="text-center text-muted mt-3 mb-0">
                                <small>
                                    <span class="text-danger">*</span> - обов'язкові поля
                                </small>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 5px;
        margin-bottom: 10px;
    }

    .rating-input input[type="radio"] {
        display: none;
    }

    .star-label {
        font-size: 2rem;
        color: #ddd;
        cursor: pointer;
        transition: color 0.2s ease;
    }

    .star-label:hover,
    .star-label:hover ~ .star-label {
        color: #ffc107;
    }

    .rating-input input[type="radio"]:checked ~ .star-label {
        color: #ffc107;
    }

    .card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
    }

    .card-header {
        border-bottom: none;
    }

    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    .btn-primary {
        background: linear-gradient(45deg, #0d6efd, #0b5ed7);
        border: none;
        border-radius: 10px;
        padding: 12px 24px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
    }

    .btn-outline-secondary {
        border-radius: 10px;
        padding: 12px 24px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
</style>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const contentTextarea = document.getElementById('content');
        const charCount = document.getElementById('char-count');

        if (contentTextarea && charCount) {
            function updateCharCount() {
                const count = contentTextarea.value.length;
                charCount.textContent = count;

                if (count > 1800) {
                    charCount.style.color = '#dc3545';
                } else if (count > 1500) {
                    charCount.style.color = '#fd7e14';
                } else {
                    charCount.style.color = '#6c757d';
                }
            }

            contentTextarea.addEventListener('input', updateCharCount);
            updateCharCount();
        }

        const starLabels = document.querySelectorAll('.star-label');
        const ratingInputs = document.querySelectorAll('.rating-input input[type="radio"]');

        starLabels.forEach((label, index) => {
            label.addEventListener('mouseenter', function() {
                starLabels.forEach((star, starIndex) => {
                    if (starIndex >= index) {
                        star.style.color = '#ffc107';
                    } else {
                        star.style.color = '#ddd';
                    }
                });
            });
        });

        const ratingInput = document.querySelector('.rating-input');
        if (ratingInput) {
            ratingInput.addEventListener('mouseleave', function() {
                const checkedInput = document.querySelector('.rating-input input[type="radio"]:checked');
                if (checkedInput) {
                    const checkedIndex = Array.from(ratingInputs).indexOf(checkedInput);
                    starLabels.forEach((star, starIndex) => {
                        if (starIndex >= checkedIndex) {
                            star.style.color = '#ffc107';
                        } else {
                            star.style.color = '#ddd';
                        }
                    });
                } else {
                    starLabels.forEach(star => {
                        star.style.color = '#ddd';
                    });
                }
            });
        }

        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const title = document.getElementById('title').value.trim();
                const content = contentTextarea.value.trim();
                const rating = document.querySelector('.rating-input input[type="radio"]:checked');

                let hasErrors = false;

                document.querySelectorAll('.is-invalid').forEach(el => {
                    el.classList.remove('is-invalid');
                });

                if (title.length < 5) {
                    document.getElementById('title').classList.add('is-invalid');
                    hasErrors = true;
                }

                if (content.length < 10) {
                    contentTextarea.classList.add('is-invalid');
                    hasErrors = true;
                }

                if (!rating) {
                    ratingInput.style.border = '2px solid #dc3545';
                    ratingInput.style.borderRadius = '5px';
                    hasErrors = true;
                } else {
                    ratingInput.style.border = 'none';
                }

                if (hasErrors) {
                    e.preventDefault();
                    window.scrollTo(0, 0);
                }
            });
        }
    });
</script>