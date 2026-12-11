<?php
abstract class Transport
{
    protected $name;
    protected $speed = 0;
    protected $maxSpeed;

    public function __construct($name, $maxSpeed)
    {
        $this->name = $name;
        $this->maxSpeed = $maxSpeed;
    }

    public function setSpeed($speed)
    {
        if ($speed < 0 || $speed > $this->maxSpeed) {
            throw new Exception("Скорость {$this->name} должна быть от 0 до {$this->maxSpeed} км/ч");
        }
        $this->speed = $speed;
    }

    public function getSpeed()
    {
        return $this->speed;
    }

    public function info()
    {
        return "{$this->name}: {$this->move()}, скорость {$this->speed} км/ч";
    }

    abstract public function move();
}

class Car extends Transport
{
    public function move()
    {
        return "едет по дороге";
    }
}

class Bicycle extends Transport
{
    public function move()
    {
        return "крутит педали по велодорожке";
    }
}

class Boat extends Transport
{
    public function move()
    {
        return "плывёт по воде";
    }
}
?>
<html>

<head>
    <meta charset="utf-8">
    <title>ЛР13 — Задание 2</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <p><a href="lab13.php">К лабораторной</a></p>
    <h1>Задание 2</h1>

    <?php
    $car = new Car("Машина", 180);
    $bicycle = new Bicycle("Велосипед", 40);
    $boat = new Boat("Лодка", 60);

    $car->setSpeed(90);
    $bicycle->setSpeed(20);
    $boat->setSpeed(35);
    ?>

    <h2>Абстракция</h2>
    <pre><?php
            try {
                $t = new Transport("Что-то", 100);
            } catch (Error $e) {
                echo "Error: ", $e->getMessage();
            }
            ?></pre>

    <h2>Наследование</h2>
    <pre><?php
            echo "Car — это Transport? ";
            var_dump($car instanceof Transport);
            ?></pre>

    <h2>Полиморфизм</h2>
    <pre><?php
            $transports = [$car, $bicycle, $boat];

            foreach ($transports as $transport) {
                echo $transport->info(), "\n";
            }
            ?></pre>

    <h2>Инкапсуляция</h2>
    <pre><?php
            echo "Прямая запись \$car->speed = 500:\n";
            try {
                $car->speed = 500;
            } catch (Error $e) {
                echo "  Error: ", $e->getMessage(), "\n";
            }

            echo "Через метод \$bicycle->setSpeed(300):\n";
            try {
                $bicycle->setSpeed(300);
            } catch (Exception $e) {
                echo "  Exception: ", $e->getMessage(), "\n";
            }

            echo "Скорость велосипеда не изменилась: ", $bicycle->getSpeed(), " км/ч";
            ?></pre>
</body>

</html>