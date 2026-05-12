<?php

namespace controllers;

use core\Controller;
use core\Core;
use core\Template;
use models\Cars;

class CarsController extends Controller
{
    // cars/add
    public function actionAdd(){
        if ($_POST) {
            $car = new Cars();
            $car->brand = $_POST['brand'] ?? '';
            $car->model = $_POST['model'] ?? '';
            $car->year = $_POST['year'] ?? '';
            $car->vin = $_POST['vin'] ?? '';
            $car->price = $_POST['price'] ?? 0;
            $car->category_id = $_POST['category_id'] ?? 1;
            $car->color = $_POST['color'] ?? '';
            $car->engine_type = $_POST['engine_type'] ?? '';
            $car->engine_capacity = $_POST['engine_capacity'] ?? 0;
            $car->transmission = $_POST['transmission'] ?? '';
            $car->description = $_POST['description'] ?? '';
            $car->stock = $_POST['stock'] ?? '';
            $imageUrl = '';

            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

                $uploadDir = 'images/cars/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $originalName = $_FILES['image']['name'];
                $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                if (in_array($extension, $allowedTypes)) {

                    $filename = 'car_' . uniqid() . '_' . time() . '.' . $extension;
                    $targetPath = $uploadDir . $filename;

                    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                        $imageUrl = '/' . $targetPath;
                    } else {
                        $this->template->setParam('error', 'Помилка збереження файлу');
                        return $this->render('views/cars/add.php');
                    }
                } else {
                    $this->template->setParam('error', 'Недозволений тип файлу. Використовуйте JPG, PNG, GIF або WebP');
                    return $this->render('views/cars/add.php');
                }
            }

            $car->image_url = $imageUrl;

            try {
                if ($car->save()) {
                    $this->session->set('flash_success', "Автомобіль '{$car->brand} {$car->model}' успішно додано.");
                    $this->redirect("/admin/cars");
                } else {
                    $this->template->setParam('error', 'Помилка при збереженні автомобіля');
                }
            } catch (Exception $e) {
                if (strpos($e->getMessage(), 'Duplicate entry') !== false && strpos($e->getMessage(), 'vin') !== false) {
                    $this->template->setParam('error', 'Автомобіль з таким VIN кодом вже існує!');
                } else {
                    $this->template->setParam('error', 'Помилка: ' . $e->getMessage());
                }
            }
        }

        return $this->render('views/cars/add.php');
    }

    // cars/index
    public function actionIndex(){
        $cars = Cars::getAll();
        $this->template->setParam('cars', $cars);
        return $this->render('views/cars/index.php');
    }

    // cars/view
    public function actionView($params = []){
        $car_id = $this->extractCarId($params);

        if ($car_id <= 0) {
            echo "Помилка: не вказано ID автомобіля";
            return;
        }

        $car = Cars::getById($car_id);

        if (!$car) {
            echo "Автомобіль з ID {$car_id} не знайдено";
            return;
        }

        $this->template->setParam('car', $car);
        return $this->render('views/cars/view.php');
    }

    // cars/delete
    public function actionDelete($params = []) {

        $carId = $this->extractCarId($params);

        if ($carId <= 0) {
            $this->session->set('flash_error', 'Недійсний ID автомобіля для видалення.');
            $this->redirect('/admin/cars');
        }

        $car = Cars::getById($carId);
        if (!$car) {
            $this->session->set('flash_error', "Автомобіль з ID {$carId} не знайдено.");
            $this->redirect('/admin/cars');
        }

        try {
            if ($car->delete()) {
                $this->session->set('flash_success', "Автомобіль '{$car->brand} {$car->model}' успішно видалено.");
            } else {
                $this->session->set('flash_error', 'Помилка при видаленні автомобіля.');
            }
        } catch (\Exception $e) {
            $this->session->set('flash_error', 'Помилка видалення: ' . $e->getMessage());
        }

        $this->redirect('/admin/cars');
    }

    // cars/edit
    public function actionEdit($params = [])
    {
        $carId = $this->extractCarId($params);

        if ($carId <= 0) {
            $this->session->set('flash_error', 'Недійсний ID автомобіля.');
            $this->redirect('/admin/cars');
            return;
        }
        $car = \models\Cars::getById($carId);

        if (!$car) {
            $this->session->set('flash_error', "Автомобіль з ID {$carId} не знайдено.");
            $this->redirect('/admin/cars');
            return;
        }

        if ($_POST) {
            $car->brand = $_POST['brand'] ?? '';
            $car->model = $_POST['model'] ?? '';
            $car->year = $_POST['year'] ?? '';
            $car->vin = $_POST['vin'] ?? '';
            $car->price = $_POST['price'] ?? 0;
            $car->category_id = $_POST['category_id'] ?? 1;
            $car->color = $_POST['color'] ?? '';
            $car->engine_type = $_POST['engine_type'] ?? '';
            $car->engine_capacity = $_POST['engine_capacity'] ?? 0;
            $car->transmission = $_POST['transmission'] ?? '';
            $car->description = $_POST['description'] ?? '';
            $car->stock = $_POST['stock'] ?? '';

            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                // Створюємо папку якщо її немає
                $uploadDir = 'images/cars/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $originalName = $_FILES['image']['name'];
                $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                if (in_array($extension, $allowedTypes)) {
                    // Генеруємо унікальне ім'я
                    $filename = 'car_' . uniqid() . '_' . time() . '.' . $extension;
                    $targetPath = $uploadDir . $filename;

                    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                        if (!empty($car->image_url) && file_exists(ltrim($car->image_url, '/'))) {
                            unlink(ltrim($car->image_url, '/'));
                        }

                        $car->image_url = '/' . $targetPath; // URL для БД
                    } else {
                        $this->template->setParam('error', 'Помилка збереження файлу');
                        $this->template->setParam('car', $car);
                        return $this->render('views/cars/edit.php');
                    }
                } else {
                    $this->template->setParam('error', 'Недозволений тип файлу. Використовуйте JPG, PNG, GIF або WebP');
                    $this->template->setParam('car', $car);
                    return $this->render('views/cars/edit.php');
                }
            }

            try {
                if ($car->save()) {
                    $this->session->set('flash_success', "Автомобіль '{$car->brand} {$car->model}' успішно оновлено.");
                    $this->redirect("/admin/cars");
                } else {
                    $this->template->setParam('error', 'Помилка при збереженні автомобіля');
                }
            } catch (Exception $e) {
                if (strpos($e->getMessage(), 'Duplicate entry') !== false && strpos($e->getMessage(), 'vin') !== false) {
                    $this->template->setParam('error', 'Автомобіль з таким VIN кодом вже існує!');
                } else {
                    $this->template->setParam('error', 'Помилка: ' . $e->getMessage());
                }
            }
        }

        $this->template->setParam('car', $car);
        return $this->render('views/cars/edit.php');
    }

}