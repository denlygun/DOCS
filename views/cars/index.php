<?php ?>
<div class="container-fluid mt-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h2 mb-0">Каталог автомобілів</h1>
                    <p class="text-muted mb-0">Знайдіть ідеальний автомобіль для себе</p>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row g-3" id="filters">
                        <div class="col-md-4">
                            <label class="form-label"><i class="fa-solid fa-magnifying-glass"></i> Пошук</label>
                            <input type="text" class="form-control" id="searchInput" placeholder="Марка, модель, VIN...">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label"><i class="fa-solid fa-money-bill"></i> Ціна від</label>
                            <input type="number" class="form-control" id="priceFrom" placeholder="0">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label"><i class="fa-solid fa-money-bill"></i> Ціна до</label>
                            <input type="number" class="form-control" id="priceTo" placeholder="∞">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label"><i class="fa-solid fa-calendar-days"></i> Рік</label>
                            <select class="form-select" id="yearFilter">
                                <option value="">Всі роки</option>
                                <option value="2024">2024</option>
                                <option value="2023">2023</option>
                                <option value="2022">2022</option>
                                <option value="2021">2021</option>
                                <option value="2020">2020 і старше</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label"><i class="fa-solid fa-box"></i> Наявність</label>
                            <select class="form-select" id="stockFilter">
                                <option value="">Всі</option>
                                <option value="Доступно для покупки">Доступні</option>
                                <option value="Резерв">Резерв</option>
                                <option value="Продано">Продані</option>
                            </select>
                        </div>
                        <button class="btn btn-outline-secondary" onclick="clearFilters()">
                            <i class="fas fa-times"></i> Очистити фільтри
                        </button>
                    </div>
                </div>
            </div>

            <div class="row mb-4" id="stats">
                <div class="col-md-3">
                    <div class="card text-center border-primary">
                        <div class="card-body">
                            <h5 class="text-primary"><?= count($cars) ?></h5>
                            <p class="card-text mb-0">Всього автомобілів</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-success">
                        <div class="card-body">
                            <h5 class="text-success"><?= count(array_filter($cars, fn($car) => $car->stock === 'Доступне для покупки')) ?></h5>
                            <p class="card-text mb-0">Доступно</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-warning">
                        <div class="card-body">
                            <h5 class="text-warning"><?= count(array_filter($cars, fn($car) => $car->stock === 'Резерв')) ?></h5>
                            <p class="card-text mb-0">В резерві</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center border-danger">
                        <div class="card-body">
                            <h5 class="text-danger"><?= count(array_filter($cars, fn($car) => $car->stock === 'Продано')) ?></h5>
                            <p class="card-text mb-0">Продано</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row" id="carsContainer">
        <?php foreach ($cars as $car): ?>
            <div class="col-lg-4 col-md-6 mb-4 car-card"
                 data-brand="<?= strtolower($car->brand) ?>"
                 data-model="<?= strtolower($car->model) ?>"
                 data-vin="<?= strtolower($car->vin) ?>"
                 data-price="<?= $car->price ?>"
                 data-year="<?= $car->year ?>"
                 data-stock="<?= $car->stock ?>">

                <div class="card h-100 shadow-sm car-item">
                    <div class="position-relative overflow-hidden">
                        <?php
                        $displayImage = !empty($car->image_url) ? $car->image_url : '/images/cars/no-image.png';
                        ?>

                        <img src="<?= htmlspecialchars($displayImage) ?>"
                             class="card-img-top car-image"
                             alt="<?= htmlspecialchars($car->brand . ' ' . $car->model) ?>"
                             style="height: 300px; object-fit: cover; transition: transform 0.3s ease;"
                             onerror="this.src='/images/cars/no-image.png'; this.classList.add('placeholder-image');"
                             onclick="openImageModal('<?= htmlspecialchars($displayImage) ?>', '<?= htmlspecialchars($car->brand . ' ' . $car->model) ?>')">

                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge fs-6 <?= $car->stock == 'Доступне для покупки' ? 'bg-success' : ($car->stock == 'Продано' ? 'bg-danger' : 'bg-warning') ?>">
                                <?= htmlspecialchars($car->stock) ?>
                            </span>
                        </div>

                        <div class="position-absolute bottom-0 start-0 end-0 bg-gradient-to-t-dark p-3">
                            <h4 class="text-white mb-0 fw-bold">
                                <?= number_format($car->price, 0, ',', ' ') ?> <small class="fs-6">грн</small>
                            </h4>
                        </div>

                        <div class="position-absolute top-0 start-0 end-0 bottom-0 bg-dark bg-opacity-0 d-flex align-items-center justify-content-center car-overlay">
                            <div class="text-center text-white">
                                <i class="fas fa-search-plus fa-2x mb-2"></i>
                                <p class="mb-0">Дивитися</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <div class="mb-3">
                            <h5 class="card-title mb-1 fw-bold">
                                <?= htmlspecialchars($car->brand) ?>
                                <span class="text-primary"><?= htmlspecialchars($car->model) ?></span>
                            </h5>
                            <div class="d-flex justify-content-between text-muted">
                                <small><i class="fas fa-calendar"></i> <?= htmlspecialchars($car->year) ?> рік</small>
                                <small><i class="fas fa-palette"></i> <?= htmlspecialchars($car->color) ?></small>
                            </div>
                        </div>

                        <div class="mb-3 flex-grow-1">
                            <div class="row g-2 text-sm">
                                <div class="col-6">
                                    <small class="text-muted"><i class="fa-solid fa-bolt"></i> Двигун:</small><br>
                                    <small><?= htmlspecialchars($car->engine_type ?: 'Не вказано') ?></small>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted"><i class="fa-solid fa-screwdriver-wrench"></i> КПП:</small><br>
                                    <small><?= htmlspecialchars($car->transmission ?: 'Не вказано') ?></small>
                                </div>
                                <div class="col-12 mt-2">
                                    <small class="text-muted"><i class="fa-solid fa-clipboard"></i> VIN:</small>
                                    <code class="d-block text-break" style="font-size: 0.75em;">
                                        <?= htmlspecialchars($car->vin) ?>
                                    </code>
                                </div>
                            </div>

                            <?php if (!empty($car->description)): ?>
                                <div class="mt-2">
                                    <p class="card-text text-muted small">
                                        <?= htmlspecialchars(mb_substr($car->description, 0, 80)) ?><?= mb_strlen($car->description) > 80 ? '...' : '' ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mt-auto">
                            <div class="d-grid gap-2">
                                <a href="/cars/view?id=<?= $car->car_id ?>" class="btn btn-primary">
                                    <i class="fas fa-eye"></i> Детальніше
                                </a>

                                <div class="btn-group" role="group">
                                    <?php if ($car->stock == 'Доступно для покупки'): ?>
                                        <button class="btn btn-outline-success btn-sm">
                                            <i class="fas fa-shopping-cart"></i> Купити
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (empty($cars)): ?>
        <div class="text-center mt-5" id="emptyState">
            <div class="mb-4">
                <i class="fas fa-car fa-5x text-muted"></i>
            </div>
            <h3 class="text-muted">Автомобілів поки немає</h3>
            <p class="text-muted mb-4">Додайте перший автомобіль до каталогу</p>
            <a href="/cars/add" class="btn btn-primary btn-lg">
                <i class="fas fa-plus"></i> Додати перший автомобіль
            </a>
        </div>
    <?php endif; ?>

    <div class="text-center mt-5 d-none" id="noResults">
        <div class="mb-4">
            <i class="fas fa-search fa-5x text-muted"></i>
        </div>
        <h3 class="text-muted">Нічого не знайдено</h3>
        <p class="text-muted mb-4">Спробуйте змінити критерії пошуку</p>
        <button class="btn btn-outline-primary" onclick="clearFilters()">
            <i class="fas fa-times"></i> Очистити фільтри
        </button>
    </div>
</div>

<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Зображення автомобіля</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" class="img-fluid" alt="">
            </div>
        </div>
    </div>
</div>

<style>
    .car-item {
        transition: all 0.3s ease;
        border: none;
    }

    .car-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
    }

    .car-image {
        cursor: pointer;
    }

    .car-image:hover {
        transform: scale(1.05);
    }

    .car-overlay {
        transition: all 0.3s ease;
        opacity: 0;
    }

    .car-item:hover .car-overlay {
        opacity: 1;
        background-color: rgba(0,0,0,0.7) !important;
    }

    .bg-gradient-to-t-dark {
        background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 50%, transparent 100%);
    }

    .placeholder-image {
        background: linear-gradient(45deg, #f8f9fa 25%, transparent 25%),
        linear-gradient(-45deg, #f8f9fa 25%, transparent 25%),
        linear-gradient(45deg, transparent 75%, #f8f9fa 75%),
        linear-gradient(-45deg, transparent 75%, #f8f9fa 75%);
        background-size: 20px 20px;
        background-position: 0 0, 0 10px, 10px -10px, -10px 0px;
    }

    @media (max-width: 768px) {
        .car-item:hover {
            transform: none;
        }

        .car-image:hover {
            transform: none;
        }
    }

    .card {
        border-radius: 12px;
        overflow: hidden;
    }

    .btn {
        border-radius: 8px;
    }

    .badge {
        border-radius: 8px;
    }
</style>

<script>
    function initFilters() {
        const searchInput = document.getElementById('searchInput');
        const priceFrom = document.getElementById('priceFrom');
        const priceTo = document.getElementById('priceTo');
        const yearFilter = document.getElementById('yearFilter');
        const stockFilter = document.getElementById('stockFilter');

        function filterCars() {
            const cards = document.querySelectorAll('.car-card');
            const searchTerm = searchInput.value.toLowerCase();
            const minPrice = parseFloat(priceFrom.value) || 0;
            const maxPrice = parseFloat(priceTo.value) || Infinity;
            const selectedYear = yearFilter.value;
            const selectedStock = stockFilter.value;

            let visibleCount = 0;

            cards.forEach(card => {
                const brand = card.dataset.brand;
                const model = card.dataset.model;
                const vin = card.dataset.vin;
                const price = parseFloat(card.dataset.price);
                const year = card.dataset.year;
                const stock = card.dataset.stock;

                const matchesSearch = !searchTerm ||
                    brand.includes(searchTerm) ||
                    model.includes(searchTerm) ||
                    vin.includes(searchTerm);

                const matchesPrice = price >= minPrice && price <= maxPrice;

                const matchesYear = !selectedYear ||
                    (selectedYear === '2020' ? year <= 2020 : year == selectedYear);

                const matchesStock = !selectedStock || stock === selectedStock;

                if (matchesSearch && matchesPrice && matchesYear && matchesStock) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            const noResults = document.getElementById('noResults');
            if (visibleCount === 0 && cards.length > 0) {
                noResults.classList.remove('d-none');
            } else {
                noResults.classList.add('d-none');
            }
        }

        searchInput.addEventListener('input', filterCars);
        priceFrom.addEventListener('input', filterCars);
        priceTo.addEventListener('input', filterCars);
        yearFilter.addEventListener('change', filterCars);
        stockFilter.addEventListener('change', filterCars);
    }

    function clearFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('priceFrom').value = '';
        document.getElementById('priceTo').value = '';
        document.getElementById('yearFilter').value = '';
        document.getElementById('stockFilter').value = '';

        document.querySelectorAll('.car-card').forEach(card => {
            card.style.display = 'block';
        });

        document.getElementById('noResults').classList.add('d-none');
    }

    function openImageModal(imageSrc, title) {
        document.getElementById('modalImage').src = imageSrc;
        document.getElementById('imageModalLabel').textContent = title;
        const modal = new bootstrap.Modal(document.getElementById('imageModal'));
        modal.show();
    }

    function favoriteCar(carId) {
        alert(`Автомобіль ${carId} додано в обране!`);
    }

    function shareCar(carId) {
        const url = `${window.location.origin}/cars/view?id=${carId}`;
        if (navigator.share) {
            navigator.share({
                title: 'Подивіться на цей автомобіль',
                url: url
            });
        } else {
            navigator.clipboard.writeText(url);
            alert('Посилання скопійовано в буфер обміну!');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        initFilters();
    });
</script>