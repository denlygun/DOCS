<?php

namespace controllers;

use core\Controller;
use models\News;
use models\Users;

class NewsController extends Controller
{
    // news/index
    public function actionIndex($params = [])
    {
        $page = $this->extractPageFromUrl();
        $limit = 3;

        if ($page < 1) $page = 1;

        error_log("=== FIXED PAGE EXTRACTION ===");
        error_log("Extracted page: $page");
        error_log("URL: " . $_SERVER['REQUEST_URI']);

        $news = News::getPublishedNews($page, $limit);
        $totalNews = News::getPublishedCount();
        $totalPages = ceil($totalNews / $limit);

        $this->template->setParam('news', $news);
        $this->template->setParam('currentPage', $page);
        $this->template->setParam('totalPages', $totalPages);
        $this->template->setParam('totalNews', $totalNews);
        $this->template->setParam('newsPerPage', $limit);

        return $this->render('views/news/index.php');
    }

    private function extractPageFromUrl()
    {
        if (isset($_GET['page']) && is_numeric($_GET['page'])) {
            return max(1, (int)$_GET['page']);
        }

        $url = $_SERVER['REQUEST_URI'] ?? '';

        $queryStart = strpos($url, '?');
        if ($queryStart !== false) {
            $queryString = substr($url, $queryStart + 1);

            $params = [];
            parse_str($queryString, $params);

            if (isset($params['page']) && is_numeric($params['page'])) {
                return max(1, (int)$params['page']);
            }
        }

        if (preg_match('/[?&]page=(\d+)/', $url, $matches)) {
            return max(1, (int)$matches[1]);
        }

        return 1;
    }

    // news/view
    public function actionView($params = [])
    {
        $newsId = $this->extractNewsId($params);

        if ($newsId <= 0) {
            $this->session->set('flash_error', 'Новину не знайдено');
            $this->redirect('/news/index');
            return;
        }

        $newsItem = News::getById($newsId);

        if (!$newsItem) {
            $this->session->set('flash_error', 'Новину не знайдено');
            $this->redirect('/news/index');
            return;
        }

        if ($newsItem->status !== 'published' && !Users::IsAdmin()) {
            $this->session->set('flash_error', 'Новина недоступна');
            $this->redirect('/news/index');
            return;
        }

        $newsItem->incrementViews();

        $otherNews = News::getLatestNews(4);
        $otherNews = array_filter($otherNews, function($item) use ($newsId) {
            return $item->news_id != $newsId;
        });
        $otherNews = array_slice($otherNews, 0, 3);

        $this->template->setParam('newsItem', $newsItem);
        $this->template->setParam('otherNews', $otherNews);

        return $this->render('views/news/view.php');
    }

    // news/create
    public function actionCreate()
    {
        if (!Users::IsAdmin()) {
            $this->session->set('flash_error', 'Доступ заборонено');
            $this->redirect('/news/index');
            return;
        }

        if ($_POST) {
            $newsItem = new News();
            $newsItem->title = $_POST['title'] ?? '';
            $newsItem->content = $_POST['content'] ?? '';
            $newsItem->excerpt = $_POST['excerpt'] ?? '';
            $newsItem->image_url = $_POST['image_url'] ?? '';
            $newsItem->status = $_POST['status'] ?? 'draft';
            $newsItem->author_id = $_SESSION['customer_id'] ?? null;
            $newsItem->author_name = $_SESSION['username'] ?? 'Адміністратор';

            if (empty($newsItem->excerpt)) {
                $newsItem->excerpt = $newsItem->generateExcerpt();
            }

            if ($newsItem->save()) {
                $this->session->set('flash_success', 'Новину успішно створено');
                $this->redirect('/admin/news');
                return;
            } else {
                $this->template->setParam('error', 'Помилка створення новини');
            }

            $this->template->setParam('newsItem', $newsItem);
        }

        return $this->render('views/news/create.php');
    }

    // news/edit
    public function actionEdit($params = [])
    {
        if (!Users::IsAdmin()) {
            $this->session->set('flash_error', 'Доступ заборонено');
            $this->redirect('/news/index');
            return;
        }

        $newsId = $this->extractNewsId($params);

        if ($newsId <= 0) {
            $this->session->set('flash_error', 'Новину не знайдено');
            $this->redirect('/admin/news');
            return;
        }

        $newsItem = News::getById($newsId);

        if (!$newsItem) {
            $this->session->set('flash_error', 'Новину не знайдено');
            $this->redirect('/admin/news');
            return;
        }

        if ($_POST) {
            $newsItem->title = $_POST['title'] ?? '';
            $newsItem->content = $_POST['content'] ?? '';
            $newsItem->excerpt = $_POST['excerpt'] ?? '';
            $newsItem->image_url = $_POST['image_url'] ?? '';
            $newsItem->status = $_POST['status'] ?? 'draft';

            if (empty($newsItem->excerpt)) {
                $newsItem->excerpt = $newsItem->generateExcerpt();
            }

            if ($newsItem->save()) {
                $this->session->set('flash_success', 'Новину успішно оновлено');
                $this->redirect('/admin/news');
                return;
            } else {
                $this->template->setParam('error', 'Помилка оновлення новини');
            }
        }

        $this->template->setParam('newsItem', $newsItem);
        return $this->render('views//news/edit.php');
    }

    // news/delete
    public function actionDelete($params = [])
    {
        if (!Users::IsAdmin()) {
            $this->session->set('flash_error', 'Доступ заборонено');
            $this->redirect('/news/index');
            return;
        }

        $newsId = $this->extractNewsId($params);
        $newsItem = News::getById($newsId);

        if (!$newsItem) {
            $this->session->set('flash_error', 'Новину не знайдено');
            $this->redirect('/admin/news');
            return;
        }

        if ($newsItem->delete()) {
            $this->session->set('flash_success', "Новину '{$newsItem->title}' успішно видалено");
        } else {
            $this->session->set('flash_error', 'Помилка видалення новини');
        }

        $this->redirect('/admin/news');
    }

    private function extractNewsId($params)
    {
        if (is_array($params) && !empty($params[0]) && is_numeric($params[0])) {
            return (int)$params[0];
        }

        if (isset($_GET['id']) && is_numeric($_GET['id'])) {
            return (int)$_GET['id'];
        }

        $url = $_SERVER['REQUEST_URI'];

        if (preg_match('/news\/(view|edit|delete)\/(\d+)/', $url, $matches)) {
            return (int)$matches[2];
        }

        return 0;
    }
}