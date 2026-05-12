<?php

namespace controllers;

use core\Controller;
use models\Favorites;
use models\Users;

class FavoritesController extends \core\Controller
{
    public function actionIndex()
    {
        if (!Users::IsUserLogged()) {
            $this->addErrorMessage('Необхідно увійти в систему');
            return $this->redirect('/users/login');
        }

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 12;

        $currentUserId = $_SESSION['user_id'];

        $favorites = Favorites::GetUserFavorites($currentUserId, $page, $limit);
        $totalFavorites = Favorites::GetUserFavoritesCount($currentUserId);
        $totalPages = ceil($totalFavorites / $limit);

        $this->template->setParam('favorites', $favorites);
        $this->template->setParam('currentPage', $page);
        $this->template->setParam('totalPages', $totalPages);
        $this->template->setParam('totalFavorites', $totalFavorites);

        return $this->render();
    }

    public function actionAdd()
    {
        if (!Users::IsUserLogged()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Необхідно увійти в систему']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Неправильний метод запиту']);
            exit;
        }

        $carId = $_POST['car_id'] ?? null;

        if (!$carId || !is_numeric($carId)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Неправильний ID автомобіля']);
            exit;
        }

        $currentUserId = $_SESSION['user_id'];
        if (Favorites::IsInFavorites($currentUserId, $carId)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Автомобіль вже в обраних']);
            exit;
        }

        $result = Favorites::AddToFavorites($currentUserId, $carId);

        if ($result) {
            $totalFavorites = Favorites::GetUserFavoritesCount($currentUserId);

            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Автомобіль додано в обрані',
                'totalFavorites' => $totalFavorites
            ]);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Помилка при додаванні в обрані']);
        }
        exit;
    }

    public function actionRemove($carId = null)
    {
        if (!Users::IsUserLogged()) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Необхідно увійти в систему']);
                exit;
            }
            $this->addErrorMessage('Необхідно увійти в систему');
            return $this->redirect('/users/login');
        }

        if (empty($carId)) {
            $carId = $_POST['car_id'] ?? $_GET['car_id'] ?? null;
        }

        if (!$carId || !is_numeric($carId)) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Неправильний ID автомобіля']);
                exit;
            }
            $this->addErrorMessage('Неправильний ID автомобіля');
            return $this->redirect('/favorites');
        }

        $currentUserId = $_SESSION['user_id'];
        $result = Favorites::RemoveFromFavorites($currentUserId, $carId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($result) {
                $totalFavorites = Favorites::GetUserFavoritesCount($currentUserId);

                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => 'Автомобіль видалено з обраних',
                    'totalFavorites' => $totalFavorites
                ]);
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Помилка при видаленні з обраних']);
            }
            exit;
        } else {
            if ($result) {
                $this->addMessage('Автомобіль видалено з обраних');
            } else {
                $this->addErrorMessage('Помилка при видаленні з обраних');
            }
            return $this->redirect('/favorites');
        }
    }

    public function actionClear()
    {
        if (!Users::IsUserLogged()) {
            $this->addErrorMessage('Необхідно увійти в систему');
            return $this->redirect('/users/login');
        }

        $currentUserId = $_SESSION['customer_id'];
        $result = Favorites::ClearUserFavorites($currentUserId);

        if ($result) {
            $this->addMessage('Всі обрані автомобілі видалено');
        } else {
            $this->addErrorMessage('Помилка при очищенні списку обраних');
        }

        return $this->redirect('/favorites');
    }

    public function actionToggle()
    {
        if (!Users::IsUserLogged()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Необхідно увійти в систему']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Неправильний метод запиту']);
            exit;
        }

        $carId = $_POST['car_id'] ?? null;

        if (!$carId || !is_numeric($carId)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Неправильний ID автомобіля']);
            exit;
        }

        $currentUserId = $_SESSION['user_id'];

        if (Favorites::IsInFavorites($currentUserId, $carId)) {
            $result = Favorites::RemoveFromFavorites($currentUserId, $carId);
            $action = 'removed';
            $message = 'Автомобіль видалено з обраних';
        } else {
            $result = Favorites::AddToFavorites($currentUserId, $carId);
            $action = 'added';
            $message = 'Автомобіль додано в обрані';
        }

        if ($result) {
            $totalFavorites = Favorites::GetUserFavoritesCount($currentUserId);
            $isInFavorites = Favorites::IsInFavorites($currentUserId, $carId);

            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => $message,
                'action' => $action,
                'isInFavorites' => $isInFavorites,
                'totalFavorites' => $totalFavorites
            ]);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Помилка при обробці запиту']);
        }
        exit;
    }
}