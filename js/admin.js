function updateTime() {
    const now = new Date();
    const hours = now.getHours().toString().padStart(2, '0');
    const minutes = now.getMinutes().toString().padStart(2, '0');
    const seconds = now.getSeconds().toString().padStart(2, '0');
    document.getElementById('current-time').textContent = `${hours}:${minutes}:${seconds}`;
}

updateTime();

setInterval(updateTime, 1000);
function initFilters() {
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const yearFilter = document.getElementById('yearFilter');
    const priceFrom = document.getElementById('priceFrom');
    const priceTo = document.getElementById('priceTo');

    function filterCars() {
        const rows = document.querySelectorAll('.car-row');
        const searchTerm = searchInput.value.toLowerCase();
        const selectedStatus = statusFilter.value;
        const selectedYear = yearFilter.value;
        const minPrice = parseFloat(priceFrom.value) || 0;
        const maxPrice = parseFloat(priceTo.value) || Infinity;

        let visibleCount = 0;

        rows.forEach(row => {
            const brand = row.dataset.brand;
            const model = row.dataset.model;
            const vin = row.dataset.vin;
            const price = parseFloat(row.dataset.price);
            const year = row.dataset.year;
            const stock = row.dataset.stock;

            const matchesSearch = !searchTerm ||
                brand.includes(searchTerm) ||
                model.includes(searchTerm) ||
                vin.includes(searchTerm);

            const matchesStatus = !selectedStatus || stock === selectedStatus;
            const matchesYear = !selectedYear ||
                (selectedYear === '2020' ? year <= 2020 : year == selectedYear);
            const matchesPrice = price >= minPrice && price <= maxPrice;

            if (matchesSearch && matchesStatus && matchesYear && matchesPrice) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        const noResults = document.getElementById('noResults');
        if (visibleCount === 0 && rows.length > 0) {
            noResults.classList.remove('d-none');
        } else {
            noResults.classList.add('d-none');
        }
    }

    searchInput.addEventListener('input', filterCars);
    statusFilter.addEventListener('change', filterCars);
    yearFilter.addEventListener('change', filterCars);
    priceFrom.addEventListener('input', filterCars);
    priceTo.addEventListener('input', filterCars);
}

function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('yearFilter').value = '';
    document.getElementById('priceFrom').value = '';
    document.getElementById('priceTo').value = '';

    document.querySelectorAll('.car-row').forEach(row => {
        row.style.display = '';
    });

    document.getElementById('noResults').classList.add('d-none');
}

function confirmDelete(carId, carName) {
    document.getElementById('carToDelete').textContent = carName;
    document.getElementById('deleteLink').href = '/cars/delete/' + carId;

    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

setTimeout(function() {
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        var bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);

document.addEventListener('DOMContentLoaded', function() {
    initFilters();

    // Set active nav link
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.sidebar .nav-link');

    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });
});
function showLoading(button) {
    const originalHtml = button.innerHTML;
    button.innerHTML = '<span class="loading-spinner"></span> Завантаження...';
    button.disabled = true;

    setTimeout(() => {
        button.innerHTML = originalHtml;
        button.disabled = false;
    }, 2000);
}

document.querySelectorAll('.btn[href*="admin"]').forEach(btn => {
    btn.addEventListener('click', function() {
        if (!this.classList.contains('dropdown-toggle')) {
            showLoading(this);
        }
    });
});

// Підтвердження замовлення (тільки для адміна)
function confirmOrder(orderId) {
    const confirmLink = document.getElementById('confirmLink');
    if (confirmLink) {
        confirmLink.href = '/orders/confirm/' + orderId;
    }

    const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
    modal.show();
}

// Скасування замовлення (для адміна і користувачів)
function cancelOrder(orderId) {
    const cancelLink = document.getElementById('cancelLink');
    if (cancelLink) {
        cancelLink.href = '/orders/cancel/' + orderId;
    }

    const modal = new bootstrap.Modal(document.getElementById('cancelModal'));
    modal.show();
}

// Видалення замовлення (тільки для адміна)
function deleteOrder(orderId, carName) {
    const orderToDelete = document.getElementById('orderToDelete');
    const deleteLink = document.getElementById('deleteLink');

    if (orderToDelete) orderToDelete.textContent = carName;
    if (deleteLink) deleteLink.href = '/orders/delete/' + orderId;

    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}


