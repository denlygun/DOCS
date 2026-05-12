<?php

namespace controllers;

use core\Controller;
use models\Reviews;
use models\Users;

class ReviewsController extends \core\Controller
{
    public function actionIndex()
    {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 5;

        $reviews = Reviews::GetAllReviews($page, $limit);
        $totalReviews = Reviews::GetTotalCount();
        $totalPages = ceil($totalReviews / $limit);
        $statistics = Reviews::GetStatistics();
        $userReactions = [];
        if (Users::IsUserLogged()) {
            $currentUserId = $_SESSION['user_id'];
            foreach ($reviews as $review) {
                $reaction = Reviews::GetUserReaction($review->review_id, $currentUserId);
                if ($reaction) {
                    $userReactions[$review->review_id] = $reaction->reaction_type;
                }
            }
        }

        $this->template->setParam('reviews', $reviews);
        $this->template->setParam('currentPage', $page);
        $this->template->setParam('totalPages', $totalPages);
        $this->template->setParam('statistics', $statistics);
        $this->template->setParam('userReactions', $userReactions);

        return $this->render();
    }


    public function actionAdd()
    {
        error_log("ReviewsController::actionAdd() - Method started");

        if (!Users::IsUserLogged()) {
            error_log("ReviewsController::actionAdd() - User not logged in");
            return $this->redirect('/users/login');
        }

        error_log("ReviewsController::actionAdd() - User logged in, ID: " . $_SESSION['user_id']);
        error_log("ReviewsController::actionAdd() - REQUEST_METHOD: " . $_SERVER['REQUEST_METHOD']);
        error_log("ReviewsController::actionAdd() - this->isPost: " . ($this->isPost ? 'true' : 'false'));

        if ($this->isPost) {
            error_log("ReviewsController::actionAdd() - Processing POST request");
            error_log("ReviewsController::actionAdd() - POST data: " . print_r($_POST, true));

            // Отримуємо дані з POST
            $title = trim($this->post->title ?? '');
            $content = trim($this->post->content ?? '');
            $rating = $this->post->rating ?? '';

            error_log("ReviewsController::actionAdd() - Parsed data - Title: '$title', Content length: " . strlen($content) . ", Rating: '$rating'");

            $errors = [];

            if (empty($title)) {
                $errors[] = 'Заголовок відгуку не вказано';
            } elseif (strlen($title) < 5) {
                $errors[] = 'Заголовок повинен містити принаймні 5 символів';
            } elseif (strlen($title) > 200) {
                $errors[] = 'Заголовок не повинен перевищувати 200 символів';
            }

            if (empty($content)) {
                $errors[] = 'Текст відгуку не вказано';
            } elseif (strlen($content) < 10) {
                $errors[] = 'Відгук повинен містити принаймні 10 символів';
            } elseif (strlen($content) > 2000) {
                $errors[] = 'Відгук не повинен перевищувати 2000 символів';
            }

            if (empty($rating) || !in_array($rating, ['1', '2', '3', '4', '5'])) {
                $errors[] = 'Оберіть оцінку від 1 до 5 зірок';
            }

            foreach ($errors as $error) {
                $this->addErrorMessage($error);
            }

            error_log("ReviewsController::actionAdd() - Validation errors count: " . count($errors));

            if (empty($errors)) {
                error_log("ReviewsController::actionAdd() - Validation passed, creating review");

                $currentUserId = $_SESSION['user_id'];
                $rating = (int)$rating;

                if (!Reviews::TestConnection()) {
                    error_log("ReviewsController::actionAdd() - Database connection test failed");
                    $this->addErrorMessage('Помилка підключення до бази даних');
                    return $this->render('add');
                }

                error_log("ReviewsController::actionAdd() - Creating review with data: UserID=$currentUserId, Title='$title', Rating=$rating");

                $result = Reviews::CreateReview($currentUserId, $title, $content, $rating);

                error_log("ReviewsController::actionAdd() - CreateReview result: " . ($result ? 'SUCCESS' : 'FAILED'));

                if ($result) {
                    $this->addMessage('Відгук успішно додано!');
                    return $this->redirect('/reviews/index');
                } else {
                    $this->addErrorMessage('Помилка при збереженні відгуку. Спробуйте ще раз.');
                }
            }
        }

        error_log("ReviewsController::actionAdd() - Rendering add form");
        return $this->render('');
    }

    public function actionReact()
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

        $reviewId = $_POST['review_id'] ?? null;
        $reactionType = $_POST['reaction_type'] ?? null;

        if (!$reviewId || !in_array($reactionType, ['like', 'dislike'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Неправильні дані']);
            exit;
        }

        $currentUserId = $_SESSION['user_id'];

        $review = Reviews::GetReviewById($reviewId);
        if ($review && $review->customer_id == $currentUserId) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Ви не можете оцінювати власний відгук']);
            exit;
        }

        $result = Reviews::AddReaction($reviewId, $currentUserId, $reactionType);

        if ($result) {

            $updatedReview = Reviews::GetReviewById($reviewId);
            $userReaction = Reviews::GetUserReaction($reviewId, $currentUserId);

            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'likes' => $updatedReview->likes,
                'dislikes' => $updatedReview->dislikes,
                'userReaction' => $userReaction ? $userReaction->reaction_type : null
            ]);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Помилка при збереженні оцінки']);
        }
        exit;
    }
}