<?php ?>
<div class="container-fluid">
    <div class="row">

        <div class="col-md-12 main-content">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>
                    <i class="fas fa-plus"></i> Створення новини
                </h2>
                <a href="/admin/news" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Повернутися
                </a>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-edit"></i> Основна інформація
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
                                           value="<?= isset($newsItem) ? htmlspecialchars($newsItem->title) : '' ?>"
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
                                              maxlength="500"><?= isset($newsItem) ? htmlspecialchars($newsItem->excerpt) : '' ?></textarea>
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
                                              required><?= isset($newsItem) ? htmlspecialchars($newsItem->content) : '' ?></textarea>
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
                                           value="<?= isset($newsItem) ? htmlspecialchars($newsItem->image_url) : '' ?>"
                                           placeholder="https://example.com/image.jpg">
                                    <div class="form-text">Посилання на головне зображення новини</div>
                                </div>

                                <div class="mb-3" id="imagePreview" style="display: none;">
                                    <label class="form-label">Попередній перегляд:</label>
                                    <div>
                                        <img id="previewImg" src="" class="img-fluid rounded" style="max-height: 200px;" alt="Preview">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">
                                        <i class="fas fa-toggle-on"></i> Статус публікації
                                    </label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="draft" <?= (!isset($newsItem) || $newsItem->status === 'draft') ? 'selected' : '' ?>>
                                            Чернетка
                                        </option>
                                        <option value="published" <?= (isset($newsItem) && $newsItem->status === 'published') ? 'selected' : '' ?>>
                                            Опубліковано
                                        </option>
                                        <option value="archived" <?= (isset($newsItem) && $newsItem->status === 'archived') ? 'selected' : '' ?>>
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
                                <i class="fas fa-info-circle"></i> Інструкції
                            </h5>
                        </div>
                        <div class="card-body">
                            <h6><i class="fas fa-lightbulb"></i> Поради для написання новин:</h6>
                            <ul class="small">
                                <li>Використовуйте зрозумілий та привабливий заголовок</li>
                                <li>Короткий опис повинен заохочувати до читання</li>
                                <li>Структуруйте текст абзацами</li>
                                <li>Додавайте якісні зображення</li>
                                <li>Перевіряйте текст на помилки</li>
                            </ul>

                            <hr>

                            <h6><i class="fas fa-image"></i> Рекомендації для зображень:</h6>
                            <ul class="small">
                                <li>Розмір: мінімум 800x400 пікселів</li>
                                <li>Формат: JPG, PNG</li>
                                <li>Якість: висока роздільність</li>
                                <li>Релевантність до тексту</li>
                            </ul>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="fas fa-question-circle"></i> Статуси публікації
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <span class="badge bg-warning me-2">Чернетка</span>
                                <small>Новина збережена, але не видима користувачам</small>
                            </div>
                            <div class="mb-2">
                                <span class="badge bg-success me-2">Опубліковано</span>
                                <small>Новина видима всім користувачам сайту</small>
                            </div>
                            <div>
                                <span class="badge bg-secondary me-2">Архів</span>
                                <small>Новина прихована, але збережена в системі</small>
                            </div>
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
                <div id="previewContent">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Закрити
                </button>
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

    let autosaveTimer;
    const form = document.getElementById('newsForm');

    function autosave() {
        const formData = new FormData(form);
        formData.append('autosave', '1');

        console.log('Autosave triggered');
    }

    form.addEventListener('input', function() {
        clearTimeout(autosaveTimer);
        autosaveTimer = setTimeout(autosave, 30000);
    });
</script>
