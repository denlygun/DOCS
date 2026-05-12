<?php
?>

<section class="py-5 vw-auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="vw-auth-card">
                    <div class="text-center mb-4">
                        <div class="vw-auth-logo mb-3">
                            <i class="fas fa-user-circle fa-4x vw-text-blue"></i>
                        </div>
                        <h2 class="vw-text-blue fw-bold">Вітаємо знову!</h2>
                        <p class="text-muted">Увійдіть до вашого облікового запису</p>
                    </div>

                    <form method="post" action="">
                        <?php if (!empty($error_message)) : ?>
                            <div class="alert alert-danger vw-alert" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <?= $error_message ?>
                            </div>
                        <?php endif; ?>

                        <div class="mb-4">
                            <label for="InputEmail1" class="form-label vw-label">
                                <i class="fas fa-envelope me-2 vw-text-accent"></i>Логін / Email
                            </label>
                            <input name="login" type="email" class="form-control vw-input" id="InputEmail1"
                                   placeholder="Введіть ваш email">
                        </div>

                        <div class="mb-4">
                            <label for="InputPassword1" class="form-label vw-label">
                                <i class="fas fa-lock me-2 vw-text-accent"></i>Пароль
                            </label>
                            <div class="position-relative">
                                <input name="password" type="password" class="form-control vw-input" id="InputPassword1"
                                       placeholder="Введіть ваш пароль">
                                <button type="button" class="vw-password-toggle" onclick="togglePassword('InputPassword1', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid mb-4">
                            <button type="submit" class="btn vw-btn-primary btn-lg text-white">
                                <i class="fas fa-sign-in-alt me-2"></i>Увійти
                            </button>
                        </div>

                        <div class="text-center">
                            <p class="text-muted">Немає облікового запису?
                                <a href="/users/register" class="vw-link fw-bold">Зареєструватися</a>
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