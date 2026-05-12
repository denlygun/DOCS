<?php ?>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-12 main-content">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>
                        <i class="fas fa-edit"></i> Редагування новини
                    </h2>
                    <p class="text-muted mb-0">ID: #<?= $newsItem->news_id ?> | Створено: <?= $newsItem->formatted_date ?></p>
                </div>
                <div class="btn-group">
                    <a href="/news/view/<?= $newsItem->news_id ?>"
                       class="btn btn-outline-info"
                       target="_blank">
                        <i class="fas fa-external-link-alt"></i> Переглянути
                    </a>
                    <a href="/admin/news" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Повернутися
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-edit"></i> Редагування інформації
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" id="newsForm">
                                <div class="mb-3">
                                    <label for="title" class="form-label">
                                        <i class="fas fa-heading"></i> Заголовок новини <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           class="form-control"
                                           id="title"
                                           name="title"
                                           value="<?= htmlspecialchars($newsItem->title) ?>"
                                           required
                                           maxlength="255">
                                    <div class="form-text">Максимум 255 символів</div>
                                </div>

                                <div class="mb-3">
                                    <label for="excerpt" class="form-label">
                                        <i class="fas fa-quote-left"></i> Короткий опис (витяг)
                                    </label>
                                    <textarea class="form-control"
                                              id="excerpt"
                                              name="excerpt"
                                              rows="3"
                                              maxlength="500"><?= htmlspecialchars($newsItem->excerpt) ?></textarea>
                                    <div class="form-text">Максимум 500 символів. Залиште порожнім для автогенерації</div>
                                </div>

                                <div class="mb-3">
                                    <label for="content" class="form-label">
                                        <i class="fas fa-align-left"></i> Текст новини <span class="text-danger">*</span>
                                    </label>
                                    <textarea class="form-control"
                                              id="content"
                                              name="content"
                                              rows="15"
                                              required><?= htmlspecialchars($newsItem->content) ?></textarea>
                                    <div class="form-text">Основний текст новини</div>
                                </div>

                                <div class="mb-3">
                                    <label for="image_url" class="form-label">
                                        <i class="fas fa-image"></i> URL зображення
                                    </label>
                                    <input type="url"
                                           class="form-control"
                                           id="image_url"
                                           name="image_url"
                                           value="<?= htmlspecialchars($newsItem->image_url) ?>"
                                           placeholder="https://example.com/image.jpg">
                                    <div class="form-text">Посилання на головне зображення новини</div>
                                </div>

                                <div class="mb-3" id="imagePreview" <?= !empty($newsItem->image_url) ? '' : 'style="display: none;"' ?>>
                                    <label class="form-label">Попередній перегляд:</label>
                                    <div>
                                        <img id="previewImg"
                                             src="<?= htmlspecialchars($newsItem->image_url) ?>"
                                             class="img-fluid rounded"
                                             style="max-height: 200px;"
                                             alt="Preview">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">
                                        <i class="fas fa-toggle-on"></i> Статус публікації
                                    </label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="draft" <?= $newsItem->status === 'draft' ? 'selected' : '' ?>>
                                            Чернетка
                                        </option>
                                        <option value="published" <?= $newsItem->status === 'published' ? 'selected' : '' ?>>
                                            Опубліковано
                                        </option>
                                        <option value="archived" <?= $newsItem->status === 'archived' ? 'selected' : '' ?>>
                                            Архів
                                        </option>
                                    </select>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary" onclick="previewNews()">
                                        <i class="fas fa-eye"></i> Попередній перегляд
                                    </button>

                                    <div>
                                        <button type="submit" name="status" value="draft" class="btn btn-warning">
                                            <i class="fas fa-save"></i> Зберегти як чернетку
                                        </button>
                                        <button type="submit" name="status" value="published" class="btn btn-success">
                                            <i class="fas fa-check"></i> Опублікувати
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle"></i> Інформація про новину
                            </h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td><strong>ID:</strong></td>
                                    <td>#<?= $newsItem->news_id ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Створено:</strong></td>
                                    <td><?= $newsItem->formatted_date ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Автор:</strong></td>
                                    <td><?= htmlspecialchars($newsItem->author_name ?? 'Невідомо') ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Статус:</strong></td>
                                    <td>
                                        <?php
                                        $statusClass = $newsItem->status === 'published' ? 'success' : ($newsItem->status === 'draft' ? 'warning' : 'secondary');
                                        $statusText = $newsItem->status === 'published' ? 'Опубліковано' : ($newsItem->status === 'draft' ? 'Чернетка' : 'Архів');
                                        ?>
                                        <span class="badge bg-<?= $statusClass ?>"><?= $statusText ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Перегляди:</strong></td>
                                    <td><?= number_format($newsItem->views ?? 0, 0, ',', ' ') ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-lightbulb"></i> Поради
                            </h5>
                        </div>
                        <div class="card-body">
                            <h6>Оптимізація новини:</h6>
                            <ul class="small">
                                <li>Перевірте актуальність інформації</li>
                                <li>Додайте ключові слова в заголовок</li>
                                <li>Оновіть зображення якщо необхідно</li>
                                <li>Перегляньте граматику та стиль</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-eye"></i> Попередній перегляд новини
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="previewContent"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Закрити
                </button>
            </div>
        </div>
    </div>
</div>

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
    document.getElementById('image_url').addEventListener('input', function() {
        const url = this.value;
        const preview = document.getElementById('imagePreview');
        const img = document.getElementById('previewImg');

        if (url) {
            img.src = url;
            img.onload = function() {
                preview.style.display = 'block';
            };
            img.onerror = function() {
                preview.style.display = 'none';
            };
        } else {
            preview.style.display = 'none';
        }
    });

    function previewNews() {
        const title = document.getElementById('title').value;
        const content = document.getElementById('content').value;
        const imageUrl = document.getElementById('image_url').value;
        const excerpt = document.getElementById('excerpt').value;

        if (!title || !content) {
            alert('Заповніть заголовок та текст новини для попереднього перегляду');
            return;
        }

        const previewContent = document.getElementById('previewContent');
        const currentDate = new Date().toLocaleDateString('uk-UA');

        let previewHtml = '';

        if (imageUrl) {
            previewHtml += `<img src="${imageUrl}" class="img-fluid rounded mb-3" alt="News image" style="max-height: 300px;">`;
        }

        previewHtml += `
            <h2>${title}</h2>
            <div class="text-muted mb-3">
                <small>
                    <i class="fas fa-calendar"></i> ${currentDate}
                    | <i class="fas fa-user"></i> <?= $_SESSION['username'] ?? 'Адміністратор' ?>
                </small>
            </div>
        `;

        if (excerpt) {
            previewHtml += `<p class="lead">${excerpt}</p><hr>`;
        }

        previewHtml += `<div style="white-space: pre-line;">${content}</div>`;

        previewContent.innerHTML = previewHtml;

        const modal = new bootstrap.Modal(document.getElementById('previewModal'));
        modal.show();
    }

    function confirmDelete(newsId, newsTitle) {
        document.getElementById('newsToDelete').textContent = newsTitle;
        document.getElementById('deleteLink').href = '/news/delete/' + newsId;
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    }
</script>
