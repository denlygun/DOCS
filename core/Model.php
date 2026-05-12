<?php

namespace core;

class Model
{
    protected $fieldsArray;
    protected static $tableName = '';
    protected static $primaryKey = '';

    public function __construct()
    {
        $this->fieldsArray = [];
    }

    public function __set($name, $value)
    {
        $this->fieldsArray[$name] = $value;
    }

    public function __get($name)
    {
        return $this->fieldsArray[$name] ?? null;
    }

    public function __isset($name)
    {
        return isset($this->fieldsArray[$name]);
    }

    public static function deleteById($id)
    {
        Core::get()->db->delete(static::$tableName, [static::$primaryKey => $id]);
    }

    public static function deleteByCondition($conditionAssocArray)
    {
        Core::get()->db->delete(static::$tableName, $conditionAssocArray);
    }

    public static function findById($id)
    {
        $arr = Core::get()->db->select(static::$tableName, '*', [static::$primaryKey => $id]);
        if(count($arr) > 0) {
            $obj = new static();
            foreach ($arr[0] as $key => $value) {
                $obj->$key = $value;
            }
            return $obj;
        } else {
            return null;
        }
    }

    public static function findByCondition($conditionAssocArray)
    {
        $arr = Core::get()->db->select(static::$tableName, '*', $conditionAssocArray);
        if (count($arr) > 0) {
            $result = [];
            foreach ($arr as $row) {
                $obj = new static();
                foreach ($row as $key => $value) {
                    $obj->$key = $value;
                }
                $result[] = $obj;
            }
            return $result;
        } else {
            return null;
        }
    }

    public function save()
    {
        $isInsert = false;
        if(!isset($this->{static::$primaryKey}))
            $isInsert = true;
        else {
            $value = $this->{static::$primaryKey};
            if (empty($value))
                $isInsert = true;
        }

        if ($isInsert) {
            $result = Core::get()->db->insert(static::$tableName, $this->fieldsArray);
            // Отримуємо ID новоствореного запису
            if ($result) {
                $this->{static::$primaryKey} = Core::get()->db->lastInsertId();
            }
            return $result;
        } else {
            return Core::get()->db->update(static::$tableName, $this->fieldsArray, [static::$primaryKey => $this->{static::$primaryKey}]);
        }
    }

    public function toArray()
    {
        return $this->fieldsArray;
    }

    public function fromArray($data)
    {
        foreach ($data as $key => $value) {
            $this->$key = $value;
        }
    }
}