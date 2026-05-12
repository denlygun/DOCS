<?php

namespace controllers;

use core\Controller;
use core\Core;
use models\Cars;
use models\Orders;
use models\Users;
use models\News;

class AdminController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->isAdmin()) {
            $this->redirectToLogin();
            exit;
        }
    }

    // admin/dashboard
    public function actionDashboard()
    {
        $stats = $this->getStatistics();
        $recentOrders = Orders::getAll();
        $recentOrders = array_slice($recentOrders, 0, 5);

        $this->template->setParam('stats', $stats);
        $this->template->setParam('recentOrders', $recentOrders);
        return $this->render('views/admin/dashboard.php');
    }

    // admin/cars
    public function actionCars()
    {
        $cars = Cars::getAll();
        $this->template->setParam('cars', $cars);
        return $this->render('views/admin/cars.php');
    }

    // admin/orders
    public function actionOrders()
    {
        $orders = Orders::getAll();
        $stats = Orders::getOrderStats();

        $this->template->setParam('orders', $orders);
        $this->template->setParam('stats', $stats);
        return $this->render('views/admin/orders.php');
    }

    // admin/news
    public function actionNews()
    {
        if (!Users::IsAdmin()) {
            $this->session->set('flash_error', 'Доступ заборонено');
            $this->redirect('/');
            return;
        }
        $news = News::getAllForAdmin();
        $stats = News::getNewsStats();

        $this->template->setParam('news', $news);
        $this->template->setParam('stats', $stats);

        return $this->render('views/admin/news.php');
    }

    public function actionConfirmOrder($params = [])
    {
        if (!Users::IsAdmin()) {
            $this->session->set('flash_error', 'Доступ заборонено');
            $this->redirect('/admin/orders');
            return;
        }

        $orderId = $this->extractOrderId($params);
        $order = Orders::getById($orderId);

        if (!$order) {
            $this->session->set('flash_error', 'Замовлення не знайдено');
            $this->redirect('/admin/orders');
            return;
        }

        if ($order->confirm()) {
            $this->session->set('flash_success', "Замовлення #{$order->order_id} підтверджено");
        } else {
            $this->session->set('flash_error', 'Помилка підтвердження замовлення');
        }

        $this->redirect('/admin/orders');
    }

    public function actionCancelOrder($params = [])
    {
        if (!Users::IsAdmin()) {
            $this->session->set('flash_error', 'Доступ заборонено');
            $this->redirect('/admin/orders');
            return;
        }

        $orderId = $this->extractOrderId($params);
        $order = Orders::getById($orderId);

        if (!$order) {
            $this->session->set('flash_error', 'Замовлення не знайдено');
            $this->redirect('/admin/orders');
            return;
        }

        if ($order->cancel()) {
            $this->session->set('flash_success', "Замовлення #{$order->order_id} скасовано");
        } else {
            $this->session->set('flash_error', 'Помилка скасування замовлення');
        }

        $this->redirect('/admin/orders');
    }

    private function isAdmin()
    {
        return Users::IsAdmin();
    }

    private function redirectToLogin()
    {
        header('Location: /users/login?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    }

    private function getCurrentUserId()
    {
        return $_SESSION['customer_id'] ?? null;
    }
    private function handleImageUpload()
    {
        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            return '';
        }

        $uploadDir = 'images/cars/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $originalName = $_FILES['image']['name'];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($extension, $allowedTypes)) {
            return '';
        }

        $filename = 'car_' . uniqid() . '_' . time() . '.' . $extension;
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            return '/' . $targetPath;
        }

        return '';
    }

    private function setFlashMessage($type, $message)
    {
        $_SESSION['flash_' . $type] = $message;
    }
    private function getStatistics()
    {
        $totalCars = count(Cars::getAll());
        $availableCars = 0;
        $reservedCars = 0;
        $soldCars = 0;

        $cars = Cars::getAll();
        foreach ($cars as $car) {
            switch ($car->stock) {
                case 'Доступне для покупки':
                    $availableCars++;
                    break;
                case 'Резерв':
                    $reservedCars++;
                    break;
                case 'Продано':
                    $soldCars++;
                    break;
            }
        }

        $orderStats = Orders::getOrderStats();

        return [
            'cars' => [
                'total' => $totalCars,
                'available' => $availableCars,
                'reserved' => $reservedCars,
                'sold' => $soldCars
            ],
            'orders' => [
                'total' => $orderStats['total_orders'] ?? 0,
                'pending' => $orderStats['pending_orders'] ?? 0,
                'confirmed' => $orderStats['confirmed_orders'] ?? 0,
                'cancelled' => $orderStats['cancelled_orders'] ?? 0,
                'revenue' => $orderStats['total_revenue'] ?? 0
            ],
            'users' => [
                'total' => $customerStats['total_customers'] ?? 0,
                'active' => $customerStats['active_customers'] ?? 0,
                'blocked' => $customerStats['blocked_customers'] ?? 0,
                'new_month' => $customerStats['new_customers_month'] ?? 0,
                'admin_count' => $customerStats['admin_count'] ?? 0,
                'customer_count' => $customerStats['customer_count'] ?? 0
            ]
        ];
    }

}