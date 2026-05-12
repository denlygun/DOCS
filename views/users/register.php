<?php
?>

<section class="py-5 vw-auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="vw-auth-card">
                    <div class="text-center mb-4">
                        <div class="vw-auth-logo mb-3">
                            <i class="fas fa-user-plus fa-4x vw-text-blue"></i>
                        </div>
                        <h2 class="vw-text-blue fw-bold">Приєднуйтесь до нас!</h2>
                        <p class="text-muted">Створіть ваш обліковий запис</p>
                    </div>

                    <form method="post" action="">
                        <?php if (!empty($error_message)) : ?>
                            <div class="alert alert-danger vw-alert" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <?= $error_message ?>
                            </div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="InputFirstname" class="form-label vw-label">
                                    <i class="fas fa-user me-2 vw-text-accent"></i>Ім'я
                                </label>
                                <input value="<?= $this->controller->post->firstname ?? '' ?>"
                                       name="firstname" type="text" class="form-control vw-input"
                                       id="InputFirstname" placeholder="Ваше ім'я">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="InputLastname" class="form-label vw-label">
                                    <i class="fas fa-user me-2 vw-text-accent"></i>Прізвище
                                </label>
                                <input value="<?= $this->controller->post->lastname ?? '' ?>"
                                       name="lastname" type="text" class="form-control vw-input"
                                       id="InputLastname" placeholder="Ваше прізвище">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="InputEmail1" class="form-label vw-label">
                                <i class="fas fa-envelope me-2 vw-text-accent"></i>Email
                            </label>
                            <input value="<?= $this->controller->post->login ?? '' ?>"
                                   name="login" type="email" class="form-control vw-input"
                                   id="InputEmail1" placeholder="your@email.com">
                            <div class="form-text">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>Використовується як логін
                                </small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="InputPassword1" class="form-label vw-label">
                                <i class="fas fa-lock me-2 vw-text-accent"></i>Пароль
                            </label>
                            <div class="position-relative">
                                <input name="password" type="password" class="form-control vw-input"
                                       id="InputPassword1" placeholder="Мінімум 8 символів">
                                <button type="button" class="vw-password-toggle" onclick="togglePassword('InputPassword1', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="InputPassword2" class="form-label vw-label">
                                <i class="fas fa-lock me-2 vw-text-accent"></i>Підтвердження паролю
                            </label>
                            <div class="position-relative">
                                <input name="password2" type="password" class="form-control vw-input"
                                       id="InputPassword2" placeholder="Повторіть пароль">
                                <button type="button" class="vw-password-toggle" onclick="togglePassword('InputPassword2', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid mb-4">
                            <button type="submit" class="btn vw-btn-primary btn-lg text-white">
                                <i class="fas fa-user-plus me-2"></i>Зареєструватися
                            </button>
                        </div>

                        <div class="text-center">
                            <p class="text-muted">Вже маєте обліковий запис?
                                <a href="/users/login" class="vw-link fw-bold">Увійти</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .vw-password-toggle {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #1976d2;
        cursor: pointer;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        z-index: 10;
    }
</style>

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

</script>