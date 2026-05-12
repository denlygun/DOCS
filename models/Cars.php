<?php

namespace models;

use core\Model;
use core\Core;

class Cars extends Model
{
    public $car_id;
    public $brand;
    public $model;
    public $year;
    public $vin;
    public $price;
    public $category_id;
    public $color;
    public $engine_type;
    public $engine_capacity;
    public $transmission;
    public $description;
    public $image_url;
    public $stock;

    public static $tableName = 'cars';
    public static $primaryKey = 'car_id';

    public static function getAll()
    {
        $rows = Core::get()->db->select(self::$tableName);
        $cars = [];
        foreach ($rows as $row) {
            $car = new self();
            foreach ($row as $key => $value) {
                if (property_exists($car, $key)) {
                    $car->$key = $value;
                }
            }
            $cars[] = $car;
        }
        return $cars;
    }

    public static function getById($id)
    {
        error_log("Searching for car with ID: " . $id);

        $rows = Core::get()->db->select(self::$tableName, ['*'], [self::$primaryKey => $id]);

        error_log("Found rows: " . print_r($rows, true));

        if (!empty($rows)) {
            $data = $rows[0];
            $car = new self();
            foreach ($data as $key => $value) {
                if (property_exists($car, $key)) {
                    $car->$key = $value;
                }
            }
            return $car;
        }
        return null;
    }

    public function save()
    {
        $data = [
            'brand' => $this->brand,
            'model' => $this->model,
            'year' => $this->year,
            'vin' => $this->vin,
            'price' => $this->price,
            'category_id' => $this->category_id,
            'color' => $this->color,
            'engine_type' => $this->engine_type,
            'engine_capacity' => $this->engine_capacity,
            'transmission' => $this->transmission,
            'description' => $this->description,
            'image_url' => $this->image_url,
            'stock' => $this->stock
        ];

        if (!empty($this->car_id)) {
            return Core::get()->db->update(self::$tableName, $data, [self::$primaryKey => $this->car_id]);
        } else {
            return Core::get()->db->insert(self::$tableName, $data);
        }
    }

    public function delete()
    {
        if (empty($this->car_id)) {
            return false;
        }
        return self::deleteById($this->car_id);
    }

    public static function deleteById($id)
    {
        return Core::get()->db->delete(self::$tableName, [self::$primaryKey => $id]);
    }

}