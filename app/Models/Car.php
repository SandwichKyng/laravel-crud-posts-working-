<?php

namespace App\Models;

class Car
{
    public string $brand;
    public string $model;
    public int $year;
    public string $color;

    public function __construct($brand, $model, $year, $color)
    {
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
        $this->color = $color;
    }

    public static function create($brand, $model, $year, $color): self
    {
        return new self($brand, $model, $year, $color);
        
    }
}