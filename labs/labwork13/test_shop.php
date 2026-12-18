<?php

class Animal
{
    private $age, $name;
    const MAX_AGE = 30;
    private static $count = 0;
    private $id;

    public function __construct($name, $age)
    {
        $this->setAge($age);
        self::$count += 1;
        $this->id = self::$count;
        $this->name = $name;
    }
    public function info()
    {
        return "№ " . $this->id . ". {$this->name}, возраст {$this->age}";
    }
    public function getName()
    {
        return $this->name;
    }
    public function getAge()
    {
        return $this->age;
    }
    public function setAge($age)
    {
        if ($age > self::MAX_AGE || $age < 0) {
            throw new Exception("Возраст должен быть от 0 до " . self::MAX_AGE);
        } else {

            $this->age = $age;
        }
    }
    public static function getCount()
    {
        return self::$count;
    }
}
