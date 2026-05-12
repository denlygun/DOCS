<?php

namespace models;

use core\Model;
use core\Core;

class Orders extends Model
{
    public $order_id;
    public $user_id;
    public $car_id;
    public $customer_name;
    public $customer_email;
    public $customer_phone;
    public $order_date;
    public $status;
    public $total_price;
    public $payment_method;
    public $delivery_address;
    public $notes;

    public $brand;
    public $model;
    public $year;
    public $engine_type;
    public $engine_capacity;
    public $transmission;
    public $image_url;
    public $user_name;
    public $vin;
    public $color;
    public $user_email;

    public static $tableName = 'orders';
    public static $primaryKey = 'order_id';

    public static function getAll()
    {
        $rows = Core::get()->db->select(self::$tableName, ['*'], null, 'order_date DESC');
        $orders = [];
        foreach ($rows as $row) {
            $order = new self();
            foreach ($row as $key => $value) {
                if (property_exists($order, $key)) {
                    $order->$key = $value;
                }
            }

            if (!empty($order->car_id)) {
                $car = Cars::getById($order->car_id);
                if ($car) {
                    $order->brand = $car->brand;
                    $order->model = $car->model;
                    $order->year = $car->year;
                    $order->engine_type = $car->engine_type;
                    $order->engine_capacity = $car->engine_capacity;
                    $order->transmission = $car->transmission;
                    $order->image_url = $car->image_url;
                    $order->vin = $car->vin;
                }
            }

            if (!empty($order->user_id)) {
                $user = Users::findById($order->user_id);
                if ($user) {
                    $order->user_name = ($user->firstname ?? '') . ' ' . ($user->lastname ?? '') ?: ($user->login ?? 'Невідомий користувач');
                }
            }

            $orders[] = $order;
        }
        return $orders;
    }

    public static function getById($id)
    {
        $rows = Core::get()->db->select(self::$tableName, ['*'], [self::$primaryKey => $id]);

        if (!empty($rows)) {
            $data = $rows[0];
            $order = new self();
            foreach ($data as $key => $value) {
                if (property_exists($order, $key)) {
                    $order->$key = $value;
                }
            }

            if (!empty($order->car_id)) {
                $car = Cars::getById($order->car_id);
                if ($car) {
                    $order->brand = $car->brand;
                    $order->model = $car->model;
                    $order->year = $car->year;
                    $order->engine_type = $car->engine_type;
                    $order->engine_capacity = $car->engine_capacity;
                    $order->transmission = $car->transmission;
                    $order->image_url = $car->image_url;
                    $order->vin = $car->vin;
                    $order->color = $car->color;
                }
            }

            if (!empty($order->user_id)) {
                $user = Users::findById($order->user_id);
                if ($user) {
                    $order->user_name = ($user->firstname ?? '') . ' ' . ($user->lastname ?? '') ?: ($user->login ?? 'Невідомий користувач');
                    $order->user_email = $user->login ?? '';
                }
            }

            return $order;
        }
        return null;
    }

    public static function getByUserId($userId)
    {
        $rows = Core::get()->db->select(self::$tableName, ['*'], ['user_id' => $userId], 'order_date DESC');
        $orders = [];
        foreach ($rows as $row) {
            $order = new self();
            foreach ($row as $key => $value) {
                if (property_exists($order, $key)) {
                    $order->$key = $value;
                }
            }

            if (!empty($order->car_id)) {
                $car = Cars::getById($order->car_id);
                if ($car) {
                    $order->brand = $car->brand;
                    $order->model = $car->model;
                    $order->year = $car->year;
                    $order->image_url = $car->image_url;
                    $order->vin = $car->vin;
                }
            }

            $orders[] = $order;
        }
        return $orders;
    }

    public function save()
    {
        $data = [
            'user_id' => $this->user_id,
            'car_id' => $this->car_id,
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email,
            'customer_phone' => $this->customer_phone,
            'order_date' => $this->order_date ?: date('Y-m-d H:i:s'),
            'status' => $this->status ?: 'pending',
            'total_price' => $this->total_price,
            'payment_method' => $this->payment_method,
            'delivery_address' => $this->delivery_address,
            'notes' => $this->notes,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if (!empty($this->order_id)) {
            return Core::get()->db->update(self::$tableName, $data, [self::$primaryKey => $this->order_id]);
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $result = Core::get()->db->insert(self::$tableName, $data);
            if ($result) {
                $this->order_id = Core::get()->db->lastInsertId();
            }
            return $result;
        }
    }

    public function confirm()
    {
        $this->status = 'confirmed';
        if ($this->save()) {

            $car = Cars::getById($this->car_id);
            if ($car) {
                $car->stock = 'Продано';
                return $car->save();
            }
        }
        return false;
    }

    public function cancel()
    {
        $this->status = 'cancelled';
        if ($this->save()) {
            $car = Cars::getById($this->car_id);
            if ($car) {
                $car->stock = 'Доступне для покупки';
                return $car->save();
            }
        }
        return false;
    }

    public function delete()
    {
        if (empty($this->order_id)) {
            return false;
        }
        return Core::get()->db->delete(self::$tableName, [self::$primaryKey => $this->order_id]);
    }
    public static function canUserOrder($userId)
    {
        $user = Users::findById($userId);
        if (!$user) return false;

        return !empty($user->firstname) &&
            !empty($user->lastname) &&
            !empty($user->phone);

    }

    public static function createOrder($userId, $carId, $orderData = [])
    {
        if (!self::canUserOrder($userId)) {
            return ['error' => 'Заповніть профіль повністю перед замовленням'];
        }

        $car = Cars::getById($carId);
        if (!$car || $car->stock !== 'Доступне для покупки') {
            return ['error' => 'Автомобіль недоступний для замовлення'];
        }

        $user = Users::findById($userId);

        $order = new self();
        $order->user_id = $userId;
        $order->car_id = $carId;
        $order->customer_name = $orderData['customer_name'] ?? ($user->firstname . ' ' . $user->lastname);
        $order->customer_email = $orderData['customer_email'] ?? $user->login;
        $order->customer_phone = $orderData['customer_phone'] ?? $user->phone;
        $order->total_price = $car->price;
        $order->payment_method = $orderData['payment_method'] ?? 'cash';
        $order->delivery_address = $orderData['delivery_address'] ?? ($user->address ?? '');
        $order->notes = $orderData['notes'] ?? '';
        $order->status = 'pending';

        if ($order->save()) {
            $car->stock = 'Резерв';
            $car->save();

            return ['success' => true, 'order_id' => $order->order_id];
        }

        return ['error' => 'Помилка створення замовлення'];
    }

    public static function getOrderStats()
    {
        $orders = self::getAll();

        $stats = [
            'total_orders' => 0,
            'pending_orders' => 0,
            'confirmed_orders' => 0,
            'cancelled_orders' => 0,
            'total_revenue' => 0
        ];

        foreach ($orders as $order) {
            $stats['total_orders']++;

            switch ($order->status) {
                case 'pending':
                    $stats['pending_orders']++;
                    break;
                case 'confirmed':
                    $stats['confirmed_orders']++;
                    $stats['total_revenue'] += $order->total_price;
                    break;
                case 'cancelled':
                    $stats['cancelled_orders']++;
                    break;
            }
        }

        return $stats;
    }
}