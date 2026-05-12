<?php
?>
<div id="heroCarousel" class="carousel slide vw-hero-carousel" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="/images/car6.jpg" class="d-block w-100" alt="Volkswagen Hero" style="height: 700px; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block">
                <div class="container">
                    <div class="row justify-content-center text-center">
                        <div class="col-lg-8">
                            <div class="vw-caption-card">
                                <h2 class="display-4 fw-bold mb-4">Офіційний дилер Volkswagen</h2>
                                <p class="lead mb-4">Широкий вибір нових та вживаних автомобілів Volkswagen з гарантією якості та сервісом найвищого рівня</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <img src="/images/car4.jpg" class="d-block w-100" alt="Volkswagen Service" style="height: 700px; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block">
                <div class="container">
                    <div class="row justify-content-center text-center">
                        <div class="col-lg-8">
                            <div class="vw-caption-card">
                                <h2 class="display-4 fw-bold mb-4">Сервісне обслуговування</h2>
                                <p class="lead mb-4">Професійний сервіс, оригінальні запчастини та кваліфікований персонал для вашого Volkswagen</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <img src="/images/car1.png" class="d-block w-100" alt="Volkswagen Finance" style="height: 700px; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block">
                <div class="container">
                    <div class="row justify-content-center text-center">
                        <div class="col-lg-8">
                            <div class="vw-caption-card">
                                <h2 class="display-4 fw-bold mb-4">Фінансування та лізинг</h2>
                                <p class="lead mb-4">Вигідні умови кредитування та лізингу для приватних клієнтів та бізнесу</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Попередній</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Наступний</span>
    </button>
</div>

<section class="py-5 vw-bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-12 mb-5">
                <h2 class="display-5 fw-bold vw-text-blue">Чому обирають нас?</h2>
                <p class="lead text-muted">Ми пропонуємо найкращий сервіс та умови для наших клієнтів</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 text-center shadow-sm border-0 vw-advantage-card">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-award fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title">Офіційний дилер</h5>
                        <p class="card-text">Авторизований дилер Volkswagen з повним спектром послуг</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card h-100 text-center shadow-sm border-0 vw-advantage-card">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-shield-alt fa-3x text-success"></i>
                        </div>
                        <h5 class="card-title">Гарантія якості</h5>
                        <p class="card-text">Офіційна гарантія виробника на всі автомобілі та запчастини</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card h-100 text-center shadow-sm border-0 vw-advantage-card">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-users fa-3x text-info"></i>
                        </div>
                        <h5 class="card-title">Досвідчені фахівці</h5>
                        <p class="card-text">Команда сертифікованих механіків та консультантів</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card h-100 text-center shadow-sm border-0 vw-advantage-card">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-credit-card fa-3x vw-text-accent"></i>
                        </div>
                        <h5 class="card-title vw-text-blue">Вигідне фінансування</h5>
                        <p class="card-text">Гнучкі умови кредитування та лізингу від 0.1%</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="display-5 fw-bold vw-text-blue">Популярні моделі Volkswagen</h2>
                <p class="lead text-muted">Ознайомтеся з найпопулярнішими автомобілями в нашому салоні</p>
            </div>
        </div>

        <div class="row g-4">
            <?php if (!empty($featuredCars)): ?>
                <?php foreach ($featuredCars as $car): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 shadow vw-car-card">
                            <?php if (!empty($car->image_url)): ?>
                                <img src="<?= htmlspecialchars($car->image_url) ?>"
                                     class="card-img-top"
                                     alt="<?= htmlspecialchars($car->brand . ' ' . $car->model) ?>"
                                     style="height: 250px; object-fit: cover;">
                            <?php else: ?>
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                                     style="height: 250px;">
                                    <i class="fas fa-car fa-5x vw-text-blue"></i>
                                </div>
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title vw-text-blue">
                                    <?= htmlspecialchars($car->brand . ' ' . $car->model) ?>
                                </h5>

                                <div class="mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i><?= htmlspecialchars($car->year) ?>
                                        <?php if (!empty($car->engine_type)): ?>
                                            | <i class="fas fa-cog me-1"></i><?= htmlspecialchars($car->engine_type) ?>
                                        <?php endif; ?>
                                        <?php if (!empty($car->transmission)): ?>
                                            | <i class="fas fa-exchange-alt me-1"></i><?= htmlspecialchars($car->transmission) ?>
                                        <?php endif; ?>
                                    </small>
                                </div>

                                <p class="card-text flex-grow-1">
                                    <?php if (!empty($car->description)): ?>
                                        <?= htmlspecialchars(mb_substr($car->description, 0, 120)) ?><?= mb_strlen($car->description) > 120 ? '...' : '' ?>
                                    <?php else: ?>
                                        Надійний автомобіль <?= htmlspecialchars($car->brand) ?> з відмінними характеристиками та сучасним обладнанням.
                                    <?php endif; ?>
                                </p>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 text-success mb-0">
                                        <?= number_format($car->price, 0, ',', ' ') ?> грн
                                    </span>
                                    <a href="/cars/view/<?= $car->car_id ?>" class="btn vw-btn-outline">
                                        <i class="fas fa-eye"></i> Детальніше
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">Наразі немає доступних автомобілів для показу.</p>
                    <a href="/cars/index" class="btn vw-btn-primary">
                        <i class="fas fa-car"></i> Переглянути каталог
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <div class="text-center mt-5">
            <a href="/cars/index" class="btn vw-btn-primary btn-lg">
                <i class="fas fa-car"></i> Переглянути всі автомобілі
            </a>
        </div>
    </div>
</section>

<section class="py-5 vw-bg-light">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <h2 class="display-6 fw-bold mb-4 vw-text-blue">Відвідайте наш салон</h2>
                <p class="lead mb-4">Запрошуємо вас завітати до нашого сучасного автосалону Volkswagen</p>

                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <div class="d-flex align-items-center vw-contact-item">
                            <div class="vw-bg-blue text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 vw-text-blue">Адреса</h6>
                                <p class="mb-0 text-muted">м. Житомир, вул. Коростишівська, 1А</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="d-flex align-items-center vw-contact-item">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 vw-text-blue">Телефон</h6>
                                <p class="mb-0 text-muted">+38 (044) 123-12-12</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="d-flex align-items-center vw-contact-item">
                            <div class="text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background-color: #1e88e5;">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 vw-text-blue">Години роботи</h6>
                                <p class="mb-0 text-muted">Пн-Пт: 9:00-19:00, Сб: 9:00-17:00</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="ratio ratio-16x9 vw-map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2540.831!2d28.6575!3d50.2745!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x472c649d4b8b5b5b%3A0x123456789abcdef0!2z0LLRg9C70LjRhtGPINCa0L7RgNC-0YHRgtC40YjRltCy0YHRjNC60LAsIDHQkCwg0JbQuNGC0L7QvNC40YA!5e0!3m2!1suk!2sua!4v1"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            class="rounded-4 shadow-lg"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 vw-cta-section text-white">
    <div class="container px-0">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h3 class="display-6 fw-bold mb-2">Готові обрати свій Volkswagen?</h3>
                <p class="lead mb-0">Наші консультанти допоможуть вам знайти ідеальний автомобіль</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="/cars/index" class="btn btn-light btn-lg me-3 vw-cta-btn">
                    <i class="fas fa-car me-1"></i> Каталог
                </a>
                <a href="/site/contacts" class="btn btn-outline-light btn-lg vw-cta-btn">
                    <i class="fas fa-phone me-1"></i> Контакти
                </a>
            </div>
        </div>
    </div>
</section>

<style>
    .vw-bg-light {
        background-color: #f5f7fa !important;
    }

    .vw-text-blue {
        color: #1976d2 !important;
    }

    .vw-text-accent {
        color: #ff9800 !important;
    }

    .vw-bg-blue {
        background-color: #1976d2 !important;
    }

    .vw-cta-section {
        background: linear-gradient(135deg, #0d47a1 0%, #1976d2 100%);
    }

    .vw-btn-primary {
        background: linear-gradient(45deg, #1976d2, #42a5f5);
        border: none;
        border-radius: 25px;
        font-weight: 500;
        transition: all 0.3s ease;
        color: white;
        box-shadow: 0 2px 10px rgba(25, 118, 210, 0.3);
    }

    .vw-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(25, 118, 210, 0.4);
        background: linear-gradient(45deg, #42a5f5, #1976d2);
        color: white;
    }

    .vw-btn-outline {
        border: 2px solid #1976d2;
        color: #1976d2;
        background: transparent;
        border-radius: 25px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .vw-btn-outline:hover {
        background-color: #1976d2;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(25, 118, 210, 0.3);
    }

    .carousel-caption {
        background: rgba(0, 0, 0, 0.3);
        border-radius: 10px;
        padding: 2rem;
    }
    .vw-advantage-card {
        transition: all 0.3s ease;
        border-radius: 15px !important;
        overflow: hidden;
    }

    .vw-advantage-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(25, 118, 210, 0.15) !important;
    }

    .vw-car-card {
        transition: all 0.3s ease;
        border-radius: 15px !important;
        overflow: hidden;
        border: none;
    }

    .vw-car-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(25, 118, 210, 0.2) !important;
    }

    .vw-contact-item {
        padding: 1rem;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .vw-contact-item:hover {
        background-color: rgba(25, 118, 210, 0.05);
        transform: translateX(10px);
    }

    .vw-map-container {
        border-radius: 20px !important;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(25, 118, 210, 0.15) !important;
    }

    .vw-cta-btn {
        transition: all 0.3s ease;
        border-radius: 25px !important;
        font-weight: 500;
    }

    .vw-cta-btn:hover {
        transform: translateY(-3px) scale(1.05);
    }

    @media (max-width: 768px) {
        .vw-caption-card {
            padding: 1.5rem;
        }

        .display-4 {
            font-size: 2.5rem;
        }

        .vw-cta-btn {
            margin-bottom: 0.5rem;
            width: 100%;
        }

        .vw-contact-item {
            margin-bottom: 1rem;
        }
    }
</style>