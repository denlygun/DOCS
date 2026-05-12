<?php

namespace models;

use core\Model;
use core\Core;

class Users extends \core\Model
{
    protected static $tableName = "customers";
    protected static $primaryKey = "customer_id";

    public static function FindByLoginAndPassword($login, $password)
    {
        $rows = self::findByCondition(["login" => $login, "password" => $password]);
        if(!empty($rows))
            return $rows[0];
        else
            return null;
    }

    public static function FindByLogin($login)
    {
        $rows = self::findByCondition(["login" => $login]);
        if(!empty($rows))
            return $rows[0];
        else
            return null;
    }

    public static function IsUserLogged(){
        return !empty($_SESSION['user_id']);
    }

    public static function LoginUser($user){
        $_SESSION['user_id'] = $user->customer_id;
        $_SESSION['username'] = $user->login;
        $_SESSION['role'] = $user->role ?? 'user';
        $_SESSION['user'] = $user;
    }

    public static function LogoutUser(){
        unset($_SESSION['user_id']);
        unset($_SESSION['username']);
        unset($_SESSION['role']);
        unset($_SESSION['user']);
        session_destroy();
    }

    public static function RegisterUser($login, $password, $firstName, $lastName){
        $user = new Users();
        $user->login = $login;
        $user->password = $password;
        $user->firstname = $firstName;
        $user->lastname = $lastName;
        $user->phone = '';
        $user->address = '';
        $user->role = 'user';
        $user->save();

        if (!empty($user->customer_id)) {
            self::LoginUser($user);
        }
    }

    public static function GetCurrentUser()
    {
        if (!self::IsUserLogged())
            return null;

        $userId = $_SESSION['user_id'] ?? null;

        if ($userId === null)
            return null;

        $user = self::findById($userId);
        return $user;
    }

    public static function IsAdmin()
    {
        if (!self::IsUserLogged()) {
            return false;
        }

        return ($_SESSION['role'] ?? '') === 'admin';
    }

    public static function getAll()
    {
        return Core::get()->db->select(self::$tableName);
    }

    public static function findById($id)
    {
        $rows = Core::get()->db->select(self::$tableName, ['*'], ['customer_id' => $id]);
        if (!empty($rows)) {
            return self::createFromArray((array)$rows[0]);
        }
        return null;
    }

    public static function getStatistics()
    {
        $sql = "
            SELECT
                COUNT(*) as total_users,
                SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admin_count,
                SUM(CASE WHEN role = 'customer' THEN 1 ELSE 0 END) as customer_count
            FROM customers
        ";

        return Core::get()->db->pdo->query($sql)->fetch();
    }

    public function save()
    {
        try {
            $data = [
                'login' => $this->login ?? '',
                'password' => $this->password ?? '',
                'firstname' => $this->firstname ?? '',
                'lastname' => $this->lastname ?? '',
                'phone' => $this->phone ?? '',
                'address' => $this->address ?? '',
                'role' => $this->role ?? 'user'
            ];

            if (isset($this->customer_id) && !empty($this->customer_id)) {
                $result = Core::get()->db->update(self::$tableName, $data, ['customer_id' => $this->customer_id]);
            } else {
                $result = Core::get()->db->insert(self::$tableName, $data);
                if ($result) {
                    $this->customer_id = Core::get()->db->pdo->lastInsertId();
                }
            }
            if (self::IsUserLogged() && isset($_SESSION['user_id']) &&
                $_SESSION['user_id'] == $this->customer_id) {
                self::LoginUser($this);
            }

            return $result > 0;
        } catch (\Exception $e) {
            error_log("Error saving user: " . $e->getMessage());
            return false;
        }
    }

    public static function deleteById($id)
    {
        return Core::get()->db->delete(self::$tableName, ['customer_id' => $id]);
    }

    public static function createFromArray($data)
    {
        $user = new Users();
        foreach ($data as $key => $value) {
            $user->$key = $value;
        }
        return $user;
    }

    public static function getPaginated($page = 1, $limit = 10)
    {
        $offset = ($page - 1) * $limit;
        $sql = "SELECT * FROM " . self::$tableName . " ORDER BY customer_id DESC LIMIT $limit OFFSET $offset";
        return Core::get()->db->pdo->query($sql)->fetchAll();
    }

    public static function getTotalCount()
    {
        $sql = "SELECT COUNT(*) as count FROM " . self::$tableName;
        $result = Core::get()->db->pdo->query($sql)->fetch();
        return $result->count ?? 0;
    }

    public static function UpdateUserProfile($data)
    {
        $user = self::GetCurrentUser();
        if ($user === null) {
            return false;
        }

        $user->firstname = $data->firstname ?? $user->firstname;
        $user->lastname = $data->lastname ?? $user->lastname;
        $user->phone = $data->phone ?? $user->phone;
        $user->address = $data->address ?? $user->address;

        return $user->save();
    }
}