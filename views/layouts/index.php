<?php
/** @var string $Title */
/** @var string $Content */

use models\Users;

if (empty($Title))
    $Title = '';
if (empty($Content))
    $Content = '';
$isFluid = false;
$requestUri = $_SERVER['REQUEST_URI'];

$requestUri = parse_url($requestUri, PHP_URL_PATH);

if (str_contains($requestUri, '/admin/dashboard') ||
    str_contains($requestUri, '/admin/cars') ||
    str_contains($requestUri, '/admin/orders') ||
    str_contains($requestUri, '/admin/news') ||
    str_contains($requestUri, '/admin/customers') ||
    str_contains($requestUri, '/site/about') ||
    str_contains($requestUri, '/site/contacts') ||
    $requestUri === '/' ||
    $requestUri === '') {
    $isFluid = true;
}

$containerClass = $isFluid ? 'container-fluid px-0 homepage-container' : 'container';
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= $Title ?> | Volkswagen Житомир</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO"
            crossorigin="anonymous"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            line-height: 1.6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --vw-blue: #001e50;
            --vw-light-blue: #005eb8;
            --vw-gray: #53565a;
            --vw-light-gray: #f5f5f5;
            --vw-accent: #ff9800;
        }

        .vw-header {
            background: linear-gradient(135deg, var(--vw-blue) 0%, var(--vw-light-blue) 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .vw-logo {
            font-weight: bold;
            font-size: 1.3rem;
            text-decoration: none !important;
            color: white !important;
            transition: all 0.3s ease;
        }

        .vw-logo:hover {
            transform: scale(1.02);
            color: var(--vw-accent) !important;
        }

        .vw-logo img {
            transition: all 0.3s ease;
            border-radius: 8px;
        }

        .vw-logo:hover img {
            transform: rotate(5deg) scale(1.1);
        }

        .vw-nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            border-radius: 8px;
            margin: 0 2px;
        }

        .vw-nav-link:hover {
            color: #ffd700 !important;
            background-color: rgba(255,255,255,0.1);
            transform: translateY(-2px);
        }

        .vw-nav-link.active {
            color: #ffd700 !important;
            background-color: rgba(255,255,255,0.15);
        }

        .vw-search-form {
            position: relative;
        }

        .vw-search-input {
            background-color: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            border-radius: 25px;
            padding-left: 2.5rem;
            transition: all 0.3s ease;
        }

        .vw-search-input::placeholder {
            color: rgba(255,255,255,0.7);
        }

        .vw-search-input:focus {
            background-color: rgba(255,255,255,0.25);
            border-color: #ffd700;
            box-shadow: 0 0 0 0.25rem rgba(255, 215, 0, 0.25);
            color: white;
        }

        .vw-search-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.7);
        }

        .vw-btn-primary {
            background: linear-gradient(45deg, var(--vw-blue), var(--vw-light-blue));
            border: none;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .vw-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,30,80,0.3);
        }

        .vw-btn-outline {
            border: 2px solid #ffd700;
            color: #ffd700;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .vw-btn-outline:hover {
            background-color: #ffd700;
            color: var(--vw-blue);
            transform: translateY(-2px);
        }

        .vw-btn-danger {
            background: linear-gradient(45deg, #dc3545, #c82333);
            border: none;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .vw-btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220,53,69,0.3);
        }

        .vw-dropdown-menu {
            background-color: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            margin-top: 0.5rem;
        }

        .vw-dropdown-item {
            padding: 0.75rem 1.25rem;
            color: var(--vw-gray);
            transition: all 0.3s ease;
            border-radius: 10px;
            margin: 0.25rem;
        }

        .vw-dropdown-item:hover {
            background-color: var(--vw-light-gray);
            color: var(--vw-blue);
            transform: translateX(5px);
        }

        .vw-footer {
            background: linear-gradient(135deg, var(--vw-blue) 0%, #001a40 100%);
            color: white;
            margin-top: auto;
        }

        .vw-footer-top {
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 3rem 0;
        }

        .vw-footer-bottom {
            padding: 1.5rem 0;
            background-color: rgba(0,0,0,0.2);
        }

        .vw-footer h5 {
            color: #ffd700;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .vw-footer-link {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .vw-footer-link:hover {
            color: #ffd700;
            transform: translateX(5px);
        }

        .vw-social-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 5px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .vw-social-icon:hover {
            transform: translateY(-3px) scale(1.1);
        }

        .vw-social-facebook { background: #3b5998; color: white; }
        .vw-social-instagram { background: linear-gradient(45deg, #405de6, #5851db, #833ab4, #c13584, #e1306c, #fd1d1d); color: white; }
        .vw-social-youtube { background: #ff0000; color: white; }
        .vw-social-telegram { background: #0088cc; color: white; }

        /* Основний контент */
        .homepage-content {
            margin: 0;
            padding: 0;
        }

        .homepage-content h1 {
            display: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .vw-nav-link {
                text-align: center;
                margin: 0.25rem 0;
            }

            .vw-search-form {
                margin: 1rem 0;
            }

            .vw-footer-top {
                text-align: center;
            }

            .vw-footer-top .col-md-3 {
                margin-bottom: 2rem;
            }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<header class="vw-header">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <a class="vw-logo navbar-brand d-flex align-items-center" href="/">
                <img src="/images/logo.png" alt="Volkswagen Logo" width="50" height="50" class="me-2">
                <div>
                    <strong>Volkswagen</strong> <span class="text-warning">Житомир</span>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link vw-nav-link <?= str_contains($requestUri, '/cars/') ? 'active' : '' ?>" href="/cars/index">
                            <i class="fas fa-car me-1"></i> Каталог авто
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link vw-nav-link <?= str_contains($requestUri, '/news/') ? 'active' : '' ?>" href="/news/index">
                            <i class="fas fa-newspaper me-1"></i> Новини
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link vw-nav-link" href="/reviews/index">
                            <i class="fas fa-star me-1"></i> Відгуки
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link vw-nav-link <?= str_contains($requestUri, '/site/about') ? 'active' : '' ?>" href="/site/about">
                            <i class="fas fa-info-circle me-1"></i> Про нас
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link vw-nav-link <?= str_contains($requestUri, '/site/contacts') ? 'active' : '' ?>" href="/site/contacts">
                            <i class="fas fa-phone me-1"></i> Контакти
                        </a>
                    </li>
                    <?php if (\models\Users::IsAdmin()): ?>
                        <li class="nav-item">
                            <a class="nav-link vw-nav-link <?= str_contains($requestUri, '/admin/') ? 'active' : '' ?>" href="/admin/dashboard">
                                <i class="fas fa-cogs me-1"></i> Адмін панель
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="d-flex align-items-center">
                    <?php if (!Users::IsUserLogged()) : ?>
                        <a href="/users/login" class="btn vw-btn-outline me-2">
                            <i class="fas fa-sign-in-alt me-1"></i> Вхід
                        </a>
                        <a href="/users/register" class="btn vw-btn-outline me-2">
                            <i class="fas fa-user-plus me-1"></i> Реєстрація
                        </a>
                    <?php else : ?>
                        <div class="dropdown">
                            <button class="btn vw-btn-outline dropdown-toggle" type="button" id="profileDropdown" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i> Профіль
                            </button>
                            <ul class="dropdown-menu vw-dropdown-menu" aria-labelledby="profileDropdown">
                                <li>
                                    <a class="dropdown-item vw-dropdown-item" href="/users/profile">
                                        <i class="fas fa-user-circle me-2"></i> Мій профіль
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item vw-dropdown-item" href="/orders/my">
                                        <i class="fas fa-shopping-cart me-2"></i> Мої замовлення
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item vw-dropdown-item" href="/favorites/index">
                                        <i class="fas fa-heart me-2"></i> Обрані авто
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item vw-dropdown-item text-danger" href="/users/logout">
                                        <i class="fas fa-sign-out-alt me-2"></i> Вихід
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </div>
</header>

<main class="flex-grow-1">
    <div class="<?= $containerClass ?> <?= $isFluid ? 'homepage-content' : 'py-4' ?>">
        <?php if (!$isFluid): ?>
            <h1 class="mb-4"><?= $Title ?></h1>
        <?php endif; ?>
        <?= $Content ?>
    </div>
</main>

<footer class="vw-footer mt-auto">

    <div class="vw-footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">© 2025 Volkswagen Житомир. Всі права захищені.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">Created by Denys Lyhun.</p>
                </div>
            </div>
        </div>
    </div>
</footer>

</body>
</html>