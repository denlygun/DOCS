<?php

namespace models;

use core\Model;
use core\Core;

class Favorites extends \core\Model
{
    protected static $tableName = "favorites";
    protected static $primaryKey = "favorite_id";

    public static function AddToFavorites($customerId, $carId)
    {
        try {
            error_log("Favorites::AddToFavorites() - Adding car $carId to favorites for user $customerId");

            if (empty($customerId) || empty($carId)) {
                error_log("Favorites::AddToFavorites() - Invalid parameters");
                return false;
            }

            if (self::IsInFavorites($customerId, $carId)) {
                error_log("Favorites::AddToFavorites() - Car already in favorites");
                return false;
            }

            $data = [
                'customer_id' => (int)$customerId,
                'car_id' => (int)$carId,
                'added_at' => date('Y-m-d H:i:s')
            ];

            $result = Core::get()->db->insert(self::$tableName, $data);
            error_log("Favorites::AddToFavorites() - Insert result: " . var_export($result, true));

            return $result > 0;
        } catch (\Exception $e) {
            error_log("Favorites::AddToFavorites() - Exception: " . $e->getMessage());
            return false;
        }
    }

    public static function RemoveFromFavorites($customerId, $carId)
    {
        try {
            error_log("Favorites::RemoveFromFavorites() - Removing car $carId from favorites for user $customerId");

            $result = Core::get()->db->delete(self::$tableName, [
                'customer_id' => (int)$customerId,
                'car_id' => (int)$carId
            ]);

            error_log("Favorites::RemoveFromFavorites() - Delete result: " . var_export($result, true));
            return $result > 0;
        } catch (\Exception $e) {
            error_log("Favorites::RemoveFromFavorites() - Exception: " . $e->getMessage());
            return false;
        }
    }

    public static function IsInFavorites($customerId, $carId)
    {
        try {
            $result = Core::get()->db->select(self::$tableName, '*', [
                'customer_id' => (int)$customerId,
                'car_id' => (int)$carId
            ]);

            return !empty($result);
        } catch (\Exception $e) {
            error_log("Favorites::IsInFavorites() - Exception: " . $e->getMessage());
            return false;
        }
    }

    public static function GetUserFavorites($customerId, $page = 1, $limit = 12)
    {
        try {
            error_log("Favorites::GetUserFavorites() - Getting favorites for user $customerId");

            $sql = "SELECT f.*, c.*, f.added_at as favorite_date
                    FROM " . self::$tableName . " f
                    JOIN cars c ON f.car_id = c.car_id
                    WHERE f.customer_id = ?
                    ORDER BY f.added_at DESC";

            $favorites = Core::get()->db->query($sql, [(int)$customerId]);

            error_log("Favorites::GetUserFavorites() - Found " . count($favorites) . " favorites");

            // Пагінація
            $offset = ($page - 1) * $limit;
            $result = array_slice($favorites, $offset, $limit);

            return $result;
        } catch (\Exception $e) {
            error_log("Favorites::GetUserFavorites() - Exception: " . $e->getMessage());
            return [];
        }
    }

    public static function GetUserFavoritesCount($customerId)
    {
        try {
            $favorites = Core::get()->db->select(self::$tableName, 'favorite_id', [
                'customer_id' => (int)$customerId
            ]);

            $count = count($favorites);
            error_log("Favorites::GetUserFavoritesCount() - User $customerId has $count favorites");
            return $count;
        } catch (\Exception $e) {
            error_log("Favorites::GetUserFavoritesCount() - Exception: " . $e->getMessage());
            return 0;
        }
    }

    public static function GetUserFavoriteIds($customerId)
    {
        try {
            $favorites = Core::get()->db->select(self::$tableName, 'car_id', [
                'customer_id' => (int)$customerId
            ]);

            $ids = array_map(function($item) {
                return $item->car_id;
            }, $favorites);

            return $ids;
        } catch (\Exception $e) {
            error_log("Favorites::GetUserFavoriteIds() - Exception: " . $e->getMessage());
            return [];
        }
    }


    public static function ClearUserFavorites($customerId)
    {
        try {
            error_log("Favorites::ClearUserFavorites() - Clearing all favorites for user $customerId");

            $result = Core::get()->db->delete(self::$tableName, [
                'customer_id' => (int)$customerId
            ]);

            error_log("Favorites::ClearUserFavorites() - Clear result: " . var_export($result, true));
            return $result > 0;
        } catch (\Exception $e) {
            error_log("Favorites::ClearUserFavorites() - Exception: " . $e->getMessage());
            return false;
        }
    }
}