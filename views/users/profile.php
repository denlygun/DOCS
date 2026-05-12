<?php
?>

<section class="py-5 vw-profile-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-6">
                <div class="vw-profile-card">
                    <div class="vw-profile-header">
                        <h2 class="fw-bold mb-2">Профіль користувача</h2>
                        <p class="mb-0">Керуйте своїми особистими даними</p>
                    </div>

                    <?php if (!empty($success_message)) : ?>
                        <div class="vw-profile-body" style="padding-bottom: 0;">
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <?= $success_message ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($error_message)) : ?>
                        <div class="vw-profile-body" style="padding-bottom: 0;">
                            <div class="alert alert-danger" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <?= $error_message ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="vw-profile-body">
                        <form method="post" action="" novalidate>
                            <div class="mb-4">
                                <label class="form-label vw-label" for="login">
                                    <i class="fas fa-envelope me-2 vw-text-accent"></i>Логін
                                </label>
                                <input type="text"
                                       class="form-control"
                                       id="login"
                                       value="<?= htmlspecialchars($user->login ?? '') ?>"
                                       readonly>
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle me-1"></i>Логін не можна змінити
                                </small>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="firstname">
                                        <i class="fas fa-user me-2 vw-text-accent"></i>Ім'я <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           class="form-control"
                                           id="firstname"
                                           name="firstname"
                                           value="<?= htmlspecialchars($this->controller->isPost ? ($this->controller->post->firstname ?? '') : ($user->firstname ?? '')) ?>"
                                           placeholder="Ваше ім'я"
                                           required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="lastname">
                                        <i class="fas fa-user me-2 vw-text-accent"></i>Прізвище <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           class="form-control"
                                           id="lastname"
                                           name="lastname"
                                           value="<?= htmlspecialchars($this->controller->isPost ? ($this->controller->post->lastname ?? '') : ($user->lastname ?? '')) ?>"
                                           placeholder="Ваше прізвище"
                                           required>
                                </div>
                            </div>

                            <hr class="my-4">

                            <h5 class="mb-3">
                                <i class="fas fa-address-book me-2"></i>Контактна інформація
                            </h5>

                            <div class="mb-4">
                                <label class="form-label" for="phone">
                                    <i class="fas fa-phone me-2"></i>Номер телефону
                                </label>
                                <input type="tel"
                                       class="form-control"
                                       id="phone"
                                       name="phone"
                                       value="<?= htmlspecialchars($this->controller->isPost ? ($this->controller->post->phone ?? '') : ($user->phone ?? '')) ?>"
                                       placeholder="+380 XX XXX XX XX">
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle me-1"></i>Формат: +380 XX XXX XX XX
                                </small>
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="address">
                                    <i class="fas fa-map-marker-alt me-2"></i>Адреса
                                </label>
                                <textarea class="form-control"
                                          id="address"
                                          name="address"
                                          rows="3"
                                          placeholder="Введіть вашу повну адресу"><?= htmlspecialchars($this->controller->isPost ? ($this->controller->post->address ?? '') : ($user->address ?? '')) ?></textarea>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn vw-btn-primary btn-lg text-white">
                                    <i class="fas fa-save me-2"></i>Зберегти зміни
                                </button>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const phoneInput = document.getElementById('phone');

        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');

                if (value.startsWith('380')) {
                    value = value.substring(3);
                } else if (value.startsWith('0')) {
                    value = value.substring(1);
                }

                if (value.length > 0) {
                    let formatted = '+380';
                    if (value.length > 0) formatted += ' ' + value.substring(0, 2);
                    if (value.length > 2) formatted += ' ' + value.substring(2, 5);
                    if (value.length > 5) formatted += ' ' + value.substring(5, 7);
                    if (value.length > 7) formatted += ' ' + value.substring(7, 9);

                    e.target.value = formatted;
                }
            });
        }
    });
</script>