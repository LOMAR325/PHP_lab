<?php

namespace Shop;

use Exception;

interface HasPrice
{
    public function getPrice();
}
class Product implements HasPrice
{

    protected $name;
    protected $price;

    public function __construct($name, $price)
    {
        $this->name = $name;
        if ($price < 0) {
            throw new Exception("Цена не может быть отризательной");
        } else {
            $this->price = $price;
        }
    }
    public function getPrice()
    {
        return $this->price;
    }
}
class Delivery implements HasPrice
{

    public $city;
    public function __construct($city)
    {
        $this->city = $city;
    }
    public function getPrice()
    {
        if ($this->city == "Minsk") {
            return 5;
        } else {
            return 15;
        }
    }
}
class Cart implements HasPrice {
    protected $items = [];
    public function add(HasPrice $item) {
        $this->
    }
}
