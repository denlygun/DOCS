<?php

namespace models;

use core\Model;
use core\Core;

class News extends Model
{
    protected static $tableName = 'news';
    protected static $primaryKey = 'news_id';

    public $news_id;
    public $title;
    public $content;
    public $excerpt;
    public $image_url;
    public $author_id;
    public $author_name;
    public $status;
    public $views;
    public $created_at;
    public $updated_at;

    public static function getPublishedNews($page = 1, $limit = 6)
    {
        $offset = ($page - 1) * $limit;

        $sql = "
        SELECT n.*, 
               DATE_FORMAT(n.created_at, '%d.%m.%Y %H:%i') as formatted_date,
               DATE_FORMAT(n.created_at, '%d.%m.%Y') as short_date
        FROM " . static::$tableName . " n
        WHERE n.status = 'published'
        ORDER BY n.created_at DESC, n.news_id DESC
        LIMIT " . (int)$limit . " OFFSET " . (int)$offset . "
    ";

        $result = Core::get()->db->query($sql);

        return static::convertToObjects($result);
    }

    public static function getPublishedCount()
    {
        $sql = "SELECT COUNT(*) as count FROM " . static::$tableName . " WHERE status = 'published'";
        $result = Core::get()->db->query($sql);
        return $result ? $result[0]->count : 0;
    }

    public static function getAllForAdmin()
    {
        $sql = "
            SELECT n.*, 
                   DATE_FORMAT(n.created_at, '%d.%m.%Y %H:%i') as formatted_date,
                   DATE_FORMAT(n.updated_at, '%d.%m.%Y %H:%i') as formatted_updated
            FROM " . static::$tableName . " n
            ORDER BY n.created_at DESC
        ";

        $result = Core::get()->db->query($sql);
        return static::convertToObjects($result);
    }

    public static function getById($id)
    {
        $rows = Core::get()->db->select(static::$tableName, ['*'], [static::$primaryKey => $id]);

        if (!empty($rows)) {
            $newsItem = new static();
            foreach ($rows[0] as $key => $value) {
                if (property_exists($newsItem, $key)) {
                    $newsItem->$key = $value;
                }
            }

            if ($newsItem->created_at) {
                $newsItem->formatted_date = date('d.m.Y H:i', strtotime($newsItem->created_at));
                $newsItem->short_date = date('d.m.Y', strtotime($newsItem->created_at));
            }

            return $newsItem;
        }

        return null;
    }

    public static function getLatestNews($limit = 3)
    {
        $rows = Core::get()->db->select(
            static::$tableName,
            ['*'],
            ['status' => 'published'],
            'created_at DESC LIMIT ' . (int)$limit
        );

        $news = [];
        foreach ($rows as $row) {
            $newsItem = new static();
            foreach ($row as $key => $value) {
                if (property_exists($newsItem, $key)) {
                    $newsItem->$key = $value;
                }
            }

            if ($newsItem->created_at) {
                $newsItem->short_date = date('d.m.Y', strtotime($newsItem->created_at));
            }

            $news[] = $newsItem;
        }

        return $news;
    }

    public function incrementViews()
    {
        if (empty($this->news_id)) {
            return false;
        }

        $sql = "UPDATE " . static::$tableName . " SET views = views + 1 WHERE " . static::$primaryKey . " = " . (int)$this->news_id;
        $result = Core::get()->db->query($sql);

        return true;
    }

    public function save()
    {
        $data = [
            'title' => $this->title,
            'content' => $this->content,
            'excerpt' => $this->excerpt,
            'image_url' => $this->image_url,
            'author_id' => $this->author_id,
            'author_name' => $this->author_name,
            'status' => $this->status ?? 'draft'
        ];

        if (empty($this->news_id)) {
            $result = Core::get()->db->insert(static::$tableName, $data);
            if ($result) {
                $this->news_id = Core::get()->db->lastInsertId();
                return true;
            }
        } else {
            $data['updated_at'] = date('Y-m-d H:i:s');

            $result = Core::get()->db->update(
                static::$tableName,
                $data,
                [static::$primaryKey => $this->news_id]
            );

            return $result > 0;
        }

        return false;
    }

    public function delete()
    {
        if (empty($this->news_id)) {
            return false;
        }

        $result = Core::get()->db->delete(static::$tableName, [static::$primaryKey => $this->news_id]);
        return $result > 0;
    }

    public function generateExcerpt($length = 150)
    {
        if (empty($this->content)) {
            return '';
        }

        $text = strip_tags($this->content);
        if (mb_strlen($text) <= $length) {
            return $text;
        }

        return mb_substr($text, 0, $length) . '...';
    }

    public static function getNewsStats()
    {
        $sql = "
            SELECT 
                COUNT(*) as total_news,
                SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) as published_news,
                SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft_news,
                SUM(views) as total_views
            FROM " . static::$tableName . "
        ";

        $result = Core::get()->db->query($sql);
        return $result ? (array)$result[0] : [
            'total_news' => 0,
            'published_news' => 0,
            'draft_news' => 0,
            'total_views' => 0
        ];
    }

    protected static function convertToObjects($result)
    {
        $news = [];
        if ($result) {
            foreach ($result as $row) {
                $newsItem = new static();
                foreach ($row as $key => $value) {
                    $newsItem->$key = $value;
                }
                $news[] = $newsItem;
            }
        }
        return $news;
    }

    public static function getAll()
    {
        $rows = Core::get()->db->select(static::$tableName, ['*'], null, 'created_at DESC');
        return static::convertToObjects($rows);
    }

    public static function getByStatus($status)
    {
        $rows = Core::get()->db->select(static::$tableName, ['*'], ['status' => $status], 'created_at DESC');
        return static::convertToObjects($rows);
    }
}