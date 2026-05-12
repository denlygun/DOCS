<?php

namespace controllers;

use core\Controller;
use models\Orders;
use models\Cars;
use models\Users;

class OrdersController extends Controller
{
    // orders/create
    public function actionCreate($params = [])
    {
        if (!Users::IsUserLogged()) {
            $this->session->set('flash_error', 'Для замовлення необхідно увійти в акаунт');
            $this->redirect('/users/login');
            return;
        }

        $carId = $this->extractCarId($params);
        if ($carId <= 0) {
            $this->session->set('flash_error', 'Невірний ID автомобіля');
            $this->redirect('/cars/index');
            return;
        }

        $car = Cars::getById($carId);
        if (!$car) {
            $this->session->set('flash_error', 'Автомобіль не знайдено');
            $this->redirect('/cars/index');
            return;
        }

        if ($car->stock !== 'Доступне для покупки') {
            $this->session->set('flash_error', 'Автомобіль недоступний для замовлення');
            $this->redirect('/cars/view?id=' . $carId);
            return;
        }

        $userId = $_SESSION['user_id'];

        if (!Orders::canUserOrder($userId)) {
            $this->session->set('flash_error', 'Спочатку заповніть всі дані в профілі (ПІБ, телефон)');
            $this->redirect('/users/profile');
            return;
        }

        if ($_POST) {
            $orderData = [
                'payment_method' => $_POST['payment_method'] ?? 'cash',
                'delivery_address' => $_POST['delivery_address'] ?? '',
                'notes' => $_POST['notes'] ?? ''
            ];

            $result = Orders::createOrder($userId, $carId, $orderData);

            if (isset($result['success'])) {
                $this->session->set('flash_success', 'Замовлення успішно створено! Очікуйте підтвердження адміністратора.');
                $this->redirect('/orders/my');
                return;
            } else {
                $this->template->setParam('error', $result['error']);
            }
        }

        $user = Users::findById($userId);

        $this->template->setParam('car', $car);
        $this->template->setParam('user', $user);
        return $this->render('views/orders/create.php');
    }

    // orders/my
    public function actionMy()
    {
        if (!Users::IsUserLogged()) {
            $this->session->set('flash_error', 'Для перегляду замовлень необхідно увійти в акаунт');
            $this->redirect('/users/login');
            return;
        }

        $userId = $_SESSION['user_id'];
        $orders = Orders::getByUserId($userId);

        $this->template->setParam('orders', $orders);
        return $this->render('views/orders/my.php');
    }

    // orders/view
    public function actionView($params = [])
    {
        if (!Users::IsUserLogged()) {
            $this->session->set('flash_error', 'Доступ заборонено');
            $this->redirect('/users/login');
            return;
        }

        $orderId = $this->extractOrderId($params);
        if ($orderId <= 0) {
            $this->session->set('flash_error', 'Невірний ID замовлення');
            $this->redirect('/orders/my');
            return;
        }

        $order = Orders::getById($orderId);
        if (!$order) {
            $this->session->set('flash_error', 'Замовлення не знайдено');
            $this->redirect('/orders/my');
            return;
        }

        if ($order->user_id != $_SESSION['user_id'] && !Users::IsAdmin()) {
            $this->session->set('flash_error', 'Доступ заборонено');
            $this->redirect('/orders/my');
            return;
        }

        $this->template->setParam('order', $order);
        return $this->render('views/orders/view.php');
    }

    // orders/cancel
    public function actionCancel($params = [])
    {
        if (!Users::IsUserLogged()) {
            $this->session->set('flash_error', 'Доступ заборонено');
            $this->redirect('/users/login');
            return;
        }

        $orderId = $this->extractOrderId($params);
        $order = Orders::getById($orderId);

        if (!$order) {
            $this->session->set('flash_error', 'Замовлення не знайдено');
            $redirectUrl = Users::IsAdmin() ? '/admin/orders' : '/orders/my';
            $this->redirect($redirectUrl);
            return;
        }

        if ($order->user_id != $_SESSION['user_id'] && !Users::IsAdmin()) {
            $this->session->set('flash_error', 'Доступ заборонено');
            $this->redirect('/orders/my');
            return;
        }

        if ($order->status !== 'pending') {
            $this->session->set('flash_error', 'Неможливо скасувати замовлення з поточним статусом');
            $redirectUrl = Users::IsAdmin() ? '/admin/orders' : '/orders/my';
            $this->redirect($redirectUrl);
            return;
        }

        if ($order->cancel()) {
            $this->session->set('flash_success', "Замовлення #{$order->order_id} успішно скасовано");
        } else {
            $this->session->set('flash_error', 'Помилка скасування замовлення');
        }

        $redirectUrl = Users::IsAdmin() ? '/admin/orders' : '/orders/my';
        $this->redirect($redirectUrl);
    }

    // orders/confirm
    public function actionConfirm($params = [])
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

        if ($order->status !== 'pending') {
            $this->session->set('flash_error', 'Неможливо підтвердити замовлення з поточним статусом');
            $this->redirect('/admin/orders');
            return;
        }

        if ($order->confirm()) {
            $this->session->set('flash_success', "Замовлення #{$order->order_id} успішно підтверджено");
        } else {
            $this->session->set('flash_error', 'Помилка підтвердження замовлення');
        }

        $this->redirect('/admin/orders');
    }

    // orders/delete
    public function actionDelete($params = [])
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

        if ($order->status === 'confirmed') {
            $car = Cars::getById($order->car_id);
            if ($car) {
                $car->stock = 'Резерв';
                $car->save();
            }
        } elseif ($order->status === 'pending') {
            $car = Cars::getById($order->car_id);
            if ($car) {
                $car->stock = 'Доступне для покупки';
                $car->save();
            }
        }

        if ($order->delete()) {
            $this->session->set('flash_success', "Замовлення #{$order->order_id} успішно видалено");
        } else {
            $this->session->set('flash_error', 'Помилка видалення замовлення');
        }

        $this->redirect('/admin/orders');
    }
}